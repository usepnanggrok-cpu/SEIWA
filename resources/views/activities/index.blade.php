{{--
    File: resources/views/activities/index.blade.php
    Fungsi: Halaman utama modul activities
    Deskripsi: Menampilkan antarmuka daftar data, filter pencarian, dan ringkasan informasi modul activities.
--}}
@extends('layouts.app')

@section('title', 'Audit Trail Aktivitas Sistem - PT. Seiwa Indonesia')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-navy">Audit Trail & Log Aktivitas</h1>
            <p class="text-sm text-slate-500 mt-1">Rekam jejak seluruh aktivitas pengguna, verifikasi QC, dan mutasi stok di sistem.</p>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="bg-white p-5 rounded-xl border border-slate-100 shadow-sm">
        <form method="GET" action="{{ route('activities.index') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Cari Keterangan</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari aksi..." class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Pengguna / User</label>
                <select name="user_id" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="">Semua Pengguna</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }} ({{ $u->role }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Jenis Aksi</label>
                <select name="action" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="">Semua Aksi</option>
                    @foreach($actions as $act)
                        <option value="{{ $act }}" {{ request('action') == $act ? 'selected' : '' }}>{{ $act }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal</label>
                <input type="date" name="date" value="{{ request('date') }}" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 px-4 py-2 bg-navy text-white text-sm font-medium rounded-lg hover:bg-slate-800 transition">Filter</button>
                <a href="{{ route('activities.index') }}" class="px-3 py-2 bg-slate-100 text-slate-600 text-sm font-medium rounded-lg hover:bg-slate-200 transition">Reset</a>
            </div>
        </form>
    </div>

    <!-- Table Logs -->
    <div class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs font-semibold text-slate-500 uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Waktu</th>
                        <th class="px-4 py-3">Pengguna</th>
                        <th class="px-4 py-3">Aksi</th>
                        <th class="px-4 py-3">Keterangan / Detail Aktivitas</th>
                        <th class="px-4 py-3">Entitas Terkait</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap">
                                <div>{{ format_app_datetime($log->created_at, true) }}</div>
                                <div class="text-[10px] text-slate-400">{{ $log->created_at->diffForHumans() }}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="font-medium text-slate-800 text-xs">{{ $log->user->name ?? 'Sistem Otomatis' }}</div>
                                <div class="text-[10px] text-slate-400">{{ $log->user->role ?? 'System' }}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-mono font-medium bg-slate-100 text-slate-700">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-700">
                                {{ $log->description }}
                            </td>
                            <td class="px-4 py-3 text-xs font-mono text-slate-400 whitespace-nowrap">
                                @if($log->subject_type)
                                    {{ class_basename($log->subject_type) }} #{{ $log->subject_id }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-10 text-slate-400 text-xs">
                                Tidak ada log aktivitas yang tercatat sesuai kriteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
            <div class="px-4 py-3 border-t border-slate-100">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
