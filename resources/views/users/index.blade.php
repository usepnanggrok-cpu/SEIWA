{{--
    File: resources/views/users/index.blade.php
    Fungsi: Halaman utama modul users
    Deskripsi: Menampilkan antarmuka daftar data, filter pencarian, dan ringkasan informasi modul users.
--}}
@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Pengguna')
@section('page_subtitle', 'Kelola akun dan hak akses pengguna QC Vanbelt.')

@section('content')
<div class="space-y-6">

    <!-- Top Stats Bar -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
        <!-- Total Pengguna -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Total Pengguna</span>
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-slate-900 mt-2">{{ number_format($stats['total']) }}</div>
            <div class="text-[10px] text-slate-400 mt-1">Akun Terdaftar</div>
        </div>

        <!-- Admin -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold text-amber-600 uppercase tracking-wider">Administrator</span>
                <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-amber-600 mt-2">{{ number_format($stats['admin']) }}</div>
            <div class="text-[10px] text-amber-600/80 mt-1">Role Admin</div>
        </div>

        <!-- User -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold text-blue-600 uppercase tracking-wider">User / Inspector</span>
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-blue-600 mt-2">{{ number_format($stats['user']) }}</div>
            <div class="text-[10px] text-blue-600/80 mt-1">Role Inspector</div>
        </div>

        <!-- Pengguna Aktif -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold text-emerald-600 uppercase tracking-wider">Pengguna Aktif</span>
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-emerald-600 mt-2">{{ number_format($stats['active']) }}</div>
            <div class="text-[10px] text-emerald-600/80 mt-1">Status Aktif</div>
        </div>

        <!-- Pengguna Nonaktif -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md col-span-2 sm:col-span-1">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Pengguna Nonaktif</span>
                <div class="w-8 h-8 rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                    </svg>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-slate-500 mt-2">{{ number_format($stats['inactive']) }}</div>
            <div class="text-[10px] text-slate-400 mt-1">Status Nonaktif</div>
        </div>
    </div>

    <!-- Search & Filter Controls Card -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <form method="GET" action="{{ route('users.index') }}" class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-3">
            <!-- Search Input -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 mb-1">Pencarian</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email pengguna..." class="w-full pl-8 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Role Filter -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 mb-1">Filter Role</label>
                <select name="role" onchange="this.form.submit()" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition">
                    <option value="">Semua Role</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>User</option>
                </select>
            </div>

            <!-- Status Filter -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 mb-1">Filter Status</label>
                <select name="status" onchange="this.form.submit()" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
        </form>

        <a href="{{ route('users.create') }}" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white rounded-xl text-xs font-semibold shadow-md shadow-blue-500/25 transition duration-200 flex items-center justify-center space-x-1.5 self-stretch md:self-auto hover:scale-[1.02]">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
            </svg>
            <span> Tambah Pengguna</span>
        </a>
    </div>

    <!-- Desktop & Tablet Table (Hidden on Mobile) -->
    <div class="hidden md:block bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase font-semibold text-[11px] tracking-wider">
                        <th class="py-3.5 px-4">Nama Lengkap</th>
                        <th class="py-3.5 px-4">Email</th>
                        <th class="py-3.5 px-4">Role</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Tanggal Bergabung</th>
                        <th class="py-3.5 px-4">Terakhir Login</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse ($users as $u)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-4 font-semibold text-slate-900">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 rounded-full {{ $u->isAdmin() ? 'bg-amber-100 text-amber-700' : 'bg-blue-100 text-blue-700' }} font-bold text-xs flex items-center justify-center flex-shrink-0">
                                        {{ strtoupper(substr($u->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <a href="{{ route('users.show', $u->id) }}" class="hover:text-blue-600 transition">
                                            {{ $u->name }}
                                        </a>
                                        @if($u->id === Auth::id())
                                            <span class="ml-1 text-[9px] px-1.5 py-0.2 rounded bg-slate-100 text-slate-500 font-normal">(Anda)</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $u->email }}</td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold border {{ $u->isAdmin() ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-blue-50 text-blue-700 border-blue-200' }}">
                                    {{ $u->isAdmin() ? 'Admin' : 'User' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold border {{ $u->isActive() ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-300' }}">
                                    {{ $u->isActive() ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">{{ format_app_date($u->created_at) }}</td>
                            <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">
                                {{ $u->last_login_at ? format_app_datetime($u->last_login_at) : '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center space-x-1">
                                    <!-- Detail -->
                                    <a href="{{ route('users.show', $u->id) }}" class="p-1.5 text-slate-500 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Lihat Detail">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>

                                    <!-- Edit -->
                                    <a href="{{ route('users.edit', $u->id) }}" class="p-1.5 text-slate-500 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition" title="Edit Pengguna">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>

                                    <!-- Toggle Status -->
                                    @if($u->id !== Auth::id())
                                        <button onclick="confirmToggleStatus({{ $u->id }}, '{{ addslashes($u->name) }}', '{{ $u->status }}')" class="p-1.5 text-slate-500 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition" title="{{ $u->isActive() ? 'Nonaktifkan Account' : 'Aktifkan Account' }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/>
                                            </svg>
                                        </button>
                                    @endif

                                    <!-- Reset Password -->
                                    <button onclick="openResetPasswordModal({{ $u->id }}, '{{ addslashes($u->name) }}')" class="p-1.5 text-slate-500 hover:text-[#00A3E0] hover:bg-sky-50 rounded-lg transition" title="Reset Password">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                        </svg>
                                    </button>

                                    <!-- Delete (Admin) -->
                                    @if($u->id !== Auth::id())
                                        <form method="POST" action="{{ route('users.destroy', $u->id) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna {{ $u->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Hapus Pengguna">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                Tidak ada data pengguna yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-200 bg-slate-50 flex items-center justify-between text-xs text-slate-500">
            <div>Menampilkan {{ $users->firstItem() ?? 0 }} - {{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} pengguna</div>
            <div>{{ $users->links() }}</div>
        </div>
    </div>

    <!-- Mobile Card View (Section 44 Responsive User Management) -->
    <div class="block md:hidden space-y-3">
        @forelse ($users as $u)
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                <div class="flex items-start justify-between">
                    <div>
                        <a href="{{ route('users.show', $u->id) }}" class="font-bold text-sm text-slate-900 hover:text-blue-600">
                            {{ $u->name }}
                        </a>
                        <div class="text-xs text-slate-500 mt-0.5">{{ $u->email }}</div>
                    </div>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold border {{ $u->isActive() ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-300' }}">
                        {{ $u->isActive() ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-2 text-xs pt-2 border-t border-slate-100">
                    <div>
                        <span class="text-slate-400 text-[10px] block uppercase font-semibold">Role</span>
                        <span class="font-semibold text-slate-700">{{ $u->isAdmin() ? 'Admin' : 'User' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 text-[10px] block uppercase font-semibold">Terakhir Login</span>
                        <span class="text-slate-600">{{ $u->last_login_at ? format_app_datetime($u->last_login_at) : '-' }}</span>
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-2 pt-2 border-t border-slate-100">
                    <a href="{{ route('users.show', $u->id) }}" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold">
                        Lihat
                    </a>
                    <a href="{{ route('users.edit', $u->id) }}" class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white rounded-lg text-xs font-semibold">
                        Edit
                    </a>
                    @if($u->id !== Auth::id())
                        <button onclick="confirmToggleStatus({{ $u->id }}, '{{ addslashes($u->name) }}', '{{ $u->status }}')" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-900 text-white rounded-lg text-xs font-semibold">
                            {{ $u->isActive() ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white p-8 rounded-2xl border border-slate-200 text-center text-slate-400 text-xs">
                Tidak ada data pengguna.
            </div>
        @endforelse
    </div>

</div>

<!-- Confirmation Toggle Status Modal -->
<div id="statusModal" class="fixed inset-0 bg-slate-900/60 z-50 flex items-center justify-center hidden p-4 animate-fade-in">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 max-w-sm w-full p-6 text-center">
        <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-600 mx-auto flex items-center justify-center mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        <h3 id="statusModalTitle" class="text-base font-bold text-slate-900 mb-2">Konfirmasi Status</h3>
        <p id="statusModalDesc" class="text-xs text-slate-600 mb-6">Apakah Anda yakin ingin mengubah status pengguna ini?</p>

        <div class="flex items-center space-x-3">
            <button onclick="closeStatusModal()" class="flex-1 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition">
                Batal
            </button>
            <button id="confirmStatusBtn" onclick="submitToggleStatus()" class="flex-1 py-2.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold rounded-xl shadow-md transition">
                Ya, Lanjutkan
            </button>
        </div>
    </div>
</div>

<!-- Reset Password Modal -->
<div id="resetPasswordModal" class="fixed inset-0 bg-slate-900/60 z-50 flex items-center justify-center hidden p-4 animate-fade-in">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 max-w-md w-full p-6">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
            <h3 class="text-base font-bold text-slate-900">Reset Password Pengguna</h3>
            <button onclick="closeResetPasswordModal()" class="text-slate-400 hover:text-slate-600">&times;</button>
        </div>

        <p id="resetModalUserText" class="text-xs text-slate-600 mb-4 font-medium"></p>

        <form id="resetPasswordForm" onsubmit="submitResetPassword(event)" class="space-y-4">
            <input type="hidden" id="resetUserId">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Password Baru</label>
                <input type="password" id="newPassword" required minlength="8" placeholder="Minimal 8 karakter..." class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-600 outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Password Baru</label>
                <input type="password" id="newPasswordConfirmation" required minlength="8" placeholder="Ulangi password baru..." class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-600 outline-none">
            </div>

            <div class="flex items-center justify-end space-x-3 pt-3">
                <button type="button" onclick="closeResetPasswordModal()" class="px-4 py-2 bg-slate-100 text-slate-700 text-xs font-semibold rounded-xl">Batal</button>
                <button type="submit" class="px-4 py-2 bg-[#005B94] hover:bg-[#004b7a] text-white text-xs font-semibold rounded-xl shadow">Reset Password</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    let activeToggleUserId = null;

    function confirmToggleStatus(id, name, currentStatus) {
        activeToggleUserId = id;
        const isDeactivating = currentStatus === 'active';
        document.getElementById('statusModalTitle').innerText = isDeactivating ? 'Nonaktifkan pengguna ini?' : 'Aktifkan pengguna ini?';
        document.getElementById('statusModalDesc').innerText = isDeactivating
            ? `Pengguna "${name}" tidak dapat login atau beraktivitas baru, tetapi riwayat inspeksi tetap tersimpan.`
            : `Pengguna "${name}" akan dapat login kembali dan menggunakan sistem.`;
        document.getElementById('confirmStatusBtn').innerText = isDeactivating ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan';
        document.getElementById('statusModal').classList.remove('hidden');
    }

    function closeStatusModal() {
        document.getElementById('statusModal').classList.add('hidden');
    }

    function submitToggleStatus() {
        if (!activeToggleUserId) return;
        fetch(`/users/${activeToggleUserId}/toggle-status`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            closeStatusModal();
            if (data.success) {
                showToast(data.message, 'success');
                setTimeout(() => location.reload(), 800);
            } else {
                showToast(data.message || 'Gagal mengubah status pengguna.', 'error');
            }
        })
        .catch(err => {
            closeStatusModal();
            showToast('Terjadi kesalahan koneksi server.', 'error');
        });
    }

    function openResetPasswordModal(id, name) {
        document.getElementById('resetUserId').value = id;
        document.getElementById('resetModalUserText').innerText = `Reset password untuk pengguna: ${name}`;
        document.getElementById('newPassword').value = '';
        document.getElementById('newPasswordConfirmation').value = '';
        document.getElementById('resetPasswordModal').classList.remove('hidden');
    }

    function closeResetPasswordModal() {
        document.getElementById('resetPasswordModal').classList.add('hidden');
    }

    function submitResetPassword(e) {
        e.preventDefault();
        const id = document.getElementById('resetUserId').value;
        const password = document.getElementById('newPassword').value;
        const password_confirmation = document.getElementById('newPasswordConfirmation').value;

        if (!password) {
            showToast('Kata sandi baru wajib diisi!', 'error');
            return;
        }

        if (password.length < 6) {
            showToast('Kata sandi baru minimal 6 karakter!', 'error');
            return;
        }

        if (password !== password_confirmation) {
            showToast('Konfirmasi password tidak cocok!', 'error');
            return;
        }

        fetch(`/users/${id}/reset-password`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ password, password_confirmation })
        })
        .then(async res => {
            const data = await res.json().catch(() => ({}));
            if (!res.ok) {
                const errMsg = data.errors ? Object.values(data.errors).flat().join(', ') : (data.message || 'Gagal mereset password.');
                throw new Error(errMsg);
            }
            return data;
        })
        .then(data => {
            closeResetPasswordModal();
            showToast(data.message || 'Kata sandi pengguna berhasil direset.', 'success');
        })
        .catch(err => {
            showToast(err.message || 'Terjadi kesalahan saat reset password.', 'error');
        });
    }
</script>
@endpush
@endsection
