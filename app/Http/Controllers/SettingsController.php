<?php

/**
 * File: app/Http/Controllers/SettingsController.php
 * Fungsi: Controller pengaturan sistem
 * Deskripsi: Mengelola preferensi pengguna seperti bahasa antarmuka, format waktu, alert audio/toast, dan konfigurasi ambang batas QC.
 */

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class SettingsController extends Controller
{
    /**
     * Display the settings page (profile, security, language, preferences, company info).
     */
    public function index()
    {
        $user = Auth::user();
        $rejectRateThreshold = (float) SystemSetting::get('reject_rate_threshold', 3.0);

        $savedPrefs = SystemSetting::get('user_pref_'.$user->id);
        $preferences = $savedPrefs ? json_decode($savedPrefs, true) : [
            'language' => session('app_locale', 'id'),
            'date_format' => 'd/m/Y',
            'time_format' => '24',
            'sound_alert' => true,
            'toast_alert' => true,
            'table_density' => 'standard',
        ];

        if (request()->routeIs('profile.*')) {
            $recentActivities = ActivityLog::where('user_id', $user->id)
                ->latest()
                ->take(5)
                ->get();
            $inspectionCount = $user->inspections()->count();
            $createdInspectionCount = $user->createdInspections()->count();

            return view('profile.index', compact(
                'user',
                'preferences',
                'recentActivities',
                'inspectionCount',
                'createdInspectionCount'
            ));
        }

        return view('settings.index', compact('user', 'rejectRateThreshold', 'preferences'));
    }

    /**
     * Switch application language quickly.
     */
    public function switchLocale(string $lang)
    {
        if (in_array($lang, ['id', 'en', 'ja'])) {
            session(['app_locale' => $lang]);
            if (Auth::check()) {
                $savedPrefs = SystemSetting::get('user_pref_'.Auth::id());
                $preferences = $savedPrefs ? json_decode($savedPrefs, true) : [];
                $preferences['language'] = $lang;
                SystemSetting::set('user_pref_'.Auth::id(), json_encode($preferences), 'Preferensi pengguna '.Auth::user()->name);
                session(['user_preferences' => $preferences]);
            }
        }

        return redirect()->back();
    }

    /**
     * Update user preferences (language, sound alerts, display format).
     */
    public function updatePreferences(Request $request)
    {
        $validated = $request->validate([
            'language' => ['required', 'string', 'in:id,en,ja'],
            'date_format' => ['required', 'string', 'in:d/m/Y,Y-m-d,d M Y'],
            'time_format' => ['required', 'string', 'in:24,12'],
            'sound_alert' => ['nullable', 'boolean'],
            'toast_alert' => ['nullable', 'boolean'],
            'table_density' => ['required', 'string', 'in:standard,compact'],
        ]);

        $preferences = [
            'language' => $validated['language'],
            'date_format' => $validated['date_format'],
            'time_format' => $validated['time_format'],
            'sound_alert' => $request->boolean('sound_alert'),
            'toast_alert' => $request->boolean('toast_alert'),
            'table_density' => $validated['table_density'],
        ];

        SystemSetting::set('user_pref_'.Auth::id(), json_encode($preferences), 'Preferensi pengguna '.Auth::user()->name);
        session(['user_preferences' => $preferences, 'app_locale' => $validated['language']]);
        App::setLocale($validated['language']);

        ActivityLog::log(
            'update_preferences',
            "Memperbarui preferensi pengguna: Bahasa {$validated['language']}, format tanggal {$validated['date_format']}, densitas tabel {$validated['table_density']}",
            'User',
            Auth::id()
        );

        return redirect()
            ->back()
            ->with('success', __('Preferensi bahasa dan pengaturan aplikasi berhasil disimpan.'));
    }

    /**
     * Update system configuration (Admin only).
     */
    public function updateSystem(Request $request)
    {
        if (! Auth::user()->isAdmin()) {
            abort(403, 'Hanya Administrator yang dapat mengubah pengaturan sistem.');
        }

        $validated = $request->validate([
            'reject_rate_threshold' => ['required', 'numeric', 'min:0.1', 'max:100'],
        ], [
            'reject_rate_threshold.required' => 'Batas reject rate wajib diisi.',
            'reject_rate_threshold.numeric' => 'Batas reject rate harus berupa angka.',
            'reject_rate_threshold.min' => 'Batas reject rate minimal 0.1%.',
            'reject_rate_threshold.max' => 'Batas reject rate maksimal 100%.',
        ]);

        $oldVal = SystemSetting::get('reject_rate_threshold', 3.0);
        SystemSetting::set('reject_rate_threshold', $validated['reject_rate_threshold'], 'Batas maksimal persentase reject harian (%)');

        ActivityLog::log(
            'update_system_settings',
            "Memperbarui batas toleransi Reject Rate: {$oldVal}% → {$validated['reject_rate_threshold']}%",
            'SystemSetting',
            null,
            ['threshold' => $oldVal],
            ['threshold' => $validated['reject_rate_threshold']]
        );

        return redirect()
            ->route('settings.index')
            ->with('success', 'Pengaturan batas reject rate sistem berhasil disimpan.');
    }

    /**
     * Update the authenticated user's profile (name, email, and optionally password).
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email,'.$user->id],
            'profile_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ];

        // Jika user mengisi kata sandi baru
        if ($request->filled('password') || $request->filled('current_password')) {
            $rules['current_password'] = ['required', 'string'];
            $rules['password'] = ['required', 'string', Password::min(6), 'confirmed'];
        }

        $validated = $request->validate($rules, [
            'name.required' => 'Username / nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email sudah digunakan oleh pengguna lain.',
            'profile_photo.image' => 'File foto profil harus berupa gambar.',
            'profile_photo.mimes' => 'Format foto profil harus berupa JPEG, PNG, JPG, atau WEBP.',
            'profile_photo.max' => 'Ukuran foto profil maksimal 2MB.',
            'current_password.required' => 'Kata sandi saat ini wajib diisi untuk mengubah sandi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
        ]);

        // Verifikasi password saat ini jika ada pergantian password
        if ($request->filled('password')) {
            if (! Hash::check($validated['current_password'], $user->password)) {
                throw ValidationException::withMessages([
                    'current_password' => 'Kata sandi saat ini tidak sesuai.',
                ]);
            }
            $user->password = $validated['password'];
        }

        // Handle hapus foto profil
        if ($request->boolean('remove_photo')) {
            if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                Storage::disk('public')->delete($user->profile_photo);
            }
            $user->profile_photo = null;
        }

        // Handle upload foto profil baru
        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                Storage::disk('public')->delete($user->profile_photo);
            }
            $path = $request->file('profile_photo')->store('profile-photos', 'public');
            $user->profile_photo = $path;
        }

        $oldName = $user->name;
        $user->name = $validated['name'];
        $user->email = $validated['email'];

        $dirty = $user->isDirty();
        $user->save();

        if ($dirty) {
            $msg = $request->filled('password')
                ? "Memperbarui profil ({$oldName} → {$user->name}) dan kata sandi akun"
                : "Memperbarui profil pengguna ({$oldName} → {$user->name})";

            ActivityLog::log(
                'update_profile',
                $msg,
                'User',
                $user->id
            );
        }

        return redirect()
            ->back()
            ->with('success', 'Data profil dan akun berhasil diperbarui.');
    }

    /**
     * Update the authenticated user's password.
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', Password::min(6), 'confirmed'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
        ]);

        if (! Hash::check($validated['current_password'], $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Kata sandi saat ini tidak sesuai.',
            ]);
        }

        $user->password = $validated['password'];
        $user->save();

        ActivityLog::log(
            'update_password',
            "Memperbarui kata sandi akun ({$user->email})",
            'User',
            $user->id
        );

        return redirect()
            ->back()
            ->with('success', 'Kata sandi berhasil diperbarui.');
    }
}
