<?php

/**
 * File: app/Http/Controllers/UserManagementController.php
 * Fungsi: Controller manajemen pengguna
 * Deskripsi: Menangani registrasi akun, edit profil, perubahan role, penguncian status akun, dan reset password oleh admin.
 */

namespace App\Http\Controllers;

use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = User::withCount('inspections');

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($qry) use ($q) {
                $qry->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        }
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => User::count(),
            'admin' => User::where('role', 'admin')->count(),
            'user' => User::where('role', 'user')->count(),
            'active' => User::where('status', 'active')->count(),
            'inactive' => User::where('status', 'inactive')->count(),
        ];

        return view('users.index', compact('users', 'stats'));
    }

    public function show(User $user)
    {
        $inspectionsQuery = $user->inspections();

        $userStats = [
            'total' => (clone $inspectionsQuery)->count(),
            'lulus' => (clone $inspectionsQuery)->where('status', 'Lulus')->count(),
            'ditolak' => (clone $inspectionsQuery)->where('status', 'Ditolak')->count(),
            'proses' => (clone $inspectionsQuery)->whereNotIn('status', ['Lulus', 'Ditolak'])->count(),
        ];

        $inspections = (clone $inspectionsQuery)->latest()->paginate(10);

        return view('users.show', compact('user', 'userStats', 'inspections'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(StoreUserRequest $request)
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'status' => $validated['status'] ?? 'active',
        ]);

        ActivityLog::log('create_user', "Membuat pengguna baru: {$user->name} ({$user->email})", 'User', $user->id);

        return redirect()->route('users.index')->with('success', "Pengguna {$user->name} berhasil ditambahkan.");
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $validated = $request->validated();

        // Guard: minimal 1 admin aktif jika role/status diubah
        if ($user->role === 'admin' && ($validated['role'] !== 'admin' || $validated['status'] !== 'active')) {
            $adminCount = User::where('role', 'admin')->where('status', 'active')->where('id', '!=', $user->id)->count();
            if ($adminCount < 1) {
                return back()->with('error', 'Operasi tidak dapat dilakukan. Sistem harus memiliki minimal satu Admin aktif.');
            }
        }

        $oldRole = $user->role;
        $oldStatus = $user->status;
        $user->update($validated);

        ActivityLog::log(
            'update_user',
            "Memperbarui profil pengguna {$user->name}",
            'User',
            $user->id,
            ['role' => $oldRole, 'status' => $oldStatus],
            ['role' => $user->role, 'status' => $user->status]
        );

        return redirect()->route('users.index')->with('success', "Data pengguna {$user->name} berhasil diperbarui.");
    }

    public function toggleStatus(Request $request, User $user)
    {
        if ($user->role === 'admin' && $user->status === 'active') {
            $activeAdminCount = User::where('role', 'admin')->where('status', 'active')->where('id', '!=', $user->id)->count();
            if ($activeAdminCount < 1) {
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json(['success' => false, 'message' => 'Operasi tidak dapat dilakukan. Sistem harus memiliki minimal satu Admin aktif.'], 422);
                }

                return back()->with('error', 'Operasi tidak dapat dilakukan. Sistem harus memiliki minimal satu Admin aktif.');
            }
        }

        if ($user->id === Auth::id()) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.'], 422);
            }

            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $newStatus = $user->status === 'active' ? 'inactive' : 'active';
        $user->update(['status' => $newStatus]);

        ActivityLog::log(
            'toggle_user_status',
            "Mengubah status pengguna {$user->name} menjadi: {$newStatus}",
            'User',
            $user->id
        );

        $msg = "Status pengguna {$user->name} berhasil diubah menjadi ".($newStatus === 'active' ? 'Aktif' : 'Non-aktif').'.';

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => $msg]);
        }

        return back()->with('success', $msg);
    }

    public function resetPassword(Request $request, User $user)
    {
        $validated = $request->validate([
            'password' => 'required|string|min:6|confirmed',
        ], [
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        ActivityLog::log('reset_password', "Mereset kata sandi pengguna {$user->name}", 'User', $user->id);

        $msg = "Kata sandi pengguna {$user->name} berhasil direset.";

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => $msg]);
        }

        return back()->with('success', $msg);
    }

    public function destroy(User $user)
    {
        if ($user->role === 'admin') {
            $adminCount = User::where('role', 'admin')->where('status', 'active')->where('id', '!=', $user->id)->count();
            if ($adminCount < 1) {
                return back()->with('error', 'Operasi tidak dapat dilakukan. Sistem harus memiliki minimal satu Admin aktif.');
            }
        }

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $name = $user->name;
        $id = $user->id;
        $user->delete();

        ActivityLog::log('delete_user', "Menghapus pengguna: {$name}", 'User', $id);

        return redirect()->route('users.index')->with('success', "Pengguna {$name} berhasil dihapus dari sistem.");
    }
}
