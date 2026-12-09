{{--
    File: resources/views/users/show.blade.php
    Fungsi: Halaman rincian data modul users
    Deskripsi: Menampilkan informasi mendetail dan status riwayat terkait entitas spesifik pada modul users.
--}}
@extends('layouts.app')

@section('title', 'Detail Pengguna')
@section('page_title', 'Detail Pengguna')
@section('page_subtitle', 'Informasi profil lengkap, statistik performa, dan riwayat inspeksi pengguna.')

@section('content')
<div class="space-y-6 max-w-6xl mx-auto">

    <!-- Top Back Navigation -->
    <div class="flex items-center justify-between">
        <a href="{{ route('users.index') }}" class="inline-flex items-center space-x-2 text-xs font-semibold text-slate-500 hover:text-slate-800 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali ke Manajemen Pengguna</span>
        </a>

        <div class="flex items-center space-x-2">
            <a href="{{ route('users.edit', $user->id) }}" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-xl text-xs font-semibold shadow-sm transition flex items-center space-x-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                <span>Edit Pengguna</span>
            </a>
        </div>
    </div>

    <!-- User Profile Header Card -->
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div class="flex items-center space-x-4">
            <div class="w-16 h-16 rounded-2xl {{ $user->isAdmin() ? 'bg-amber-500 text-white' : 'bg-blue-600 text-white' }} font-bold text-2xl flex items-center justify-center shadow-lg shadow-blue-500/20 flex-shrink-0">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
            <div>
                <div class="flex items-center space-x-2">
                    <h2 class="text-xl font-extrabold text-slate-900">{{ $user->name }}</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $user->isAdmin() ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-blue-50 text-blue-700 border-blue-200' }}">
                        {{ $user->isAdmin() ? 'Administrator' : 'QC Inspector' }}
                    </span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $user->isActive() ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-300' }}">
                        {{ $user->isActive() ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-1 font-mono">{{ $user->email }}</p>
            </div>
        </div>

        <!-- Dates meta -->
        <div class="grid grid-cols-2 gap-4 border-t md:border-t-0 md:border-l border-slate-100 pt-4 md:pt-0 md:pl-6 text-xs text-slate-600 w-full md:w-auto">
            <div>
                <span class="text-slate-400 text-[10px] block uppercase font-bold">Tanggal Bergabung</span>
                <span class="font-semibold text-slate-800 mt-0.5 block">{{ $user->created_at->format('d F Y') }}</span>
            </div>
            <div>
                <span class="text-slate-400 text-[10px] block uppercase font-bold">Terakhir Login</span>
                <span class="font-semibold text-slate-800 mt-0.5 block">
                    {{ $user->last_login_at ? $user->last_login_at->format('d M Y, H:i') . ' WIB' : '-' }}
                </span>
            </div>
        </div>
    </div>

    <!-- User Inspection Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <!-- Total Inspeksi -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Total Inspeksi</span>
            <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ number_format($userStats['total']) }}</div>
            <div class="text-[10px] text-slate-400 mt-1">Ditangani</div>
        </div>

        <!-- Inspeksi Lulus -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
            <span class="text-[11px] font-semibold text-emerald-600 uppercase tracking-wider">Inspeksi Lulus</span>
            <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ number_format($userStats['lulus']) }}</div>
            <div class="text-[10px] text-emerald-600/80 mt-1">QC Passed</div>
        </div>

        <!-- Inspeksi Ditolak -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
            <span class="text-[11px] font-semibold text-rose-600 uppercase tracking-wider">Inspeksi Ditolak</span>
            <div class="text-2xl font-extrabold text-rose-600 mt-1">{{ number_format($userStats['ditolak']) }}</div>
            <div class="text-[10px] text-rose-600/80 mt-1">QC Rejected</div>
        </div>

        <!-- Inspeksi Dalam Proses -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
            <span class="text-[11px] font-semibold text-amber-600 uppercase tracking-wider">Dalam Proses</span>
            <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ number_format($userStats['proses']) }}</div>
            <div class="text-[10px] text-amber-600/80 mt-1">In Progress</div>
        </div>
    </div>

    <!-- Riwayat Inspeksi Pengguna -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-200">
            <h3 class="text-sm font-bold text-slate-900">Riwayat Inspeksi Pengguna</h3>
            <p class="text-xs text-slate-500 mt-0.5">Daftar seluruh aktivitas pemeriksaan QC yang ditangani oleh {{ $user->name }}.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase font-semibold text-[11px] tracking-wider">
                        <th class="py-3.5 px-4">Kode Inspeksi</th>
                        <th class="py-3.5 px-4">Nomor Part</th>
                        <th class="py-3.5 px-4">Nama Produk</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Prioritas</th>
                        <th class="py-3.5 px-4">Tanggal</th>
                        <th class="py-3.5 px-4 text-right">Hasil (OK / NG)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse ($inspections as $item)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-blue-600">
                                <a href="{{ route('inspections.show', $item->id) }}" class="hover:underline">
                                    {{ $item->inspection_code }}
                                </a>
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-slate-900">{{ $item->part_number }}</td>
                            <td class="py-3.5 px-4 text-slate-600 truncate max-w-[180px]">{{ $item->product_name }}</td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold border {{ $item->status_badge_class }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold border {{ $item->priority_badge_class }}">
                                    {{ $item->priority }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">
                                {{ $item->inspection_date ? $item->inspection_date->format('d M Y') : $item->created_at->format('d M Y') }}
                            </td>
                            <td class="py-3.5 px-4 text-right font-semibold">
                                <span class="text-emerald-600">{{ number_format($item->ok_quantity) }} OK</span> / 
                                <span class="text-rose-600">{{ number_format($item->ng_quantity) }} NG</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                Pengguna ini belum memiliki riwayat inspeksi QC.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-200 bg-slate-50 flex items-center justify-between text-xs text-slate-500">
            <div>Menampilkan {{ $inspections->firstItem() ?? 0 }} - {{ $inspections->lastItem() ?? 0 }} dari {{ $inspections->total() }} inspeksi</div>
            <div>{{ $inspections->links() }}</div>
        </div>
    </div>

</div>
@endsection
