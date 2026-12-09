{{--
    File: resources/views/dashboard/user.blade.php
    Fungsi: Tampilan Blade: dashboard/user
    Deskripsi: Menyajikan antarmuka visual pengguna untuk fitur dashboard - user dengan identitas visual resmi SEIWA.
--}}
@extends('layouts.app')

@section('title', __('Dashboard Inspector'))
@section('page_title', __('Tugas & Jadwal Inspeksi'))
@section('page_subtitle', __('Panel kerja khusus Inspector QC V-Belt PT. Seiwa Indonesia'))

@section('content')
<div class="space-y-6">

    <!-- Greeting Banner (SEIWA Deep Blue to Cyan Gradient) -->
    <div class="bg-gradient-to-r from-[#003B64] via-[#005B94] to-[#007BBF] text-white p-6 rounded-2xl shadow-xl relative overflow-hidden flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-[#00A3E0]/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="relative z-10 flex-1 min-w-0">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 mb-2">
                {{ __('Inspector Aktif') }}
            </span>
            <h2 class="text-xl sm:text-2xl font-black tracking-tight text-white !text-white drop-shadow-sm" style="color: #ffffff !important;">{{ __('Halo, :name', ['name' => Auth::user()->name]) }}</h2>
            <p class="text-xs sm:text-sm text-sky-100/90 mt-1 max-w-xl leading-relaxed">
                {{ __('Anda memiliki') }} <span class="font-bold text-amber-300">{{ $myTasks->count() }} {{ __('tugas inspeksi') }}</span> {{ __('yang perlu diselesaikan. Pastikan pengujian sesuai standar mutu JIS K 6323.') }}
            </p>
        </div>
        <div class="relative z-10 flex items-center gap-2 flex-wrap sm:flex-nowrap flex-shrink-0">
            <a href="{{ route('dashboard.export-pdf') }}" target="_blank" class="h-9 px-3.5 bg-rose-600 hover:bg-rose-500 text-white rounded-xl text-xs font-semibold shadow-sm transition inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>{{ __('Export PDF') }}</span>
            </a>
            <a href="{{ route('kanban.index') }}" class="h-9 px-3.5 bg-[#00A3E0] hover:bg-[#008ec3] text-white rounded-xl text-xs font-semibold shadow-sm transition inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/>
                </svg>
                <span>{{ __('Papan Kanban') }}</span>
            </a>
            <a href="{{ route('inspections.create') }}" class="h-9 px-3.5 bg-white text-slate-900 hover:bg-slate-100 rounded-xl text-xs font-semibold shadow-sm transition inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                <svg class="w-3.5 h-3.5 flex-shrink-0 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>{{ __('Inspeksi Baru') }}</span>
            </a>
        </div>
    </div>

    <!-- Stat Cards User Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        <!-- 1. Tugas Saya -->
        <div class="card-animate bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">{{ __('Tugas Saya') }}</span>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ number_format($myTasks->count()) }}</div>
            <span class="text-[10px] text-[#005B94] font-semibold">{{ __('Tugas Aktif') }}</span>
        </div>

        <!-- 2. Inspeksi Saya -->
        <div class="card-animate bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">{{ __('Inspeksi Saya') }}</span>
            <div class="text-2xl font-black text-slate-900 mt-1">{{ number_format($stats['total']) }}</div>
            <span class="text-[10px] text-slate-400">{{ __('Total Ditugaskan') }}</span>
        </div>

        <!-- 3. Barang Lulus -->
        <div class="card-animate bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <span class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider block">{{ __('Barang Lulus') }}</span>
            <div class="text-2xl font-black text-emerald-600 mt-1">{{ number_format($stats['ok_quantity']) }} <span class="text-xs font-normal text-slate-400">pcs</span></div>
            <span class="text-[10px] text-emerald-600 font-semibold">{{ number_format($stats['lulus']) }} {{ __('Batch Lulus') }}</span>
        </div>

        <!-- 4. Barang Reject -->
        <div class="card-animate bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <span class="text-[11px] font-bold text-rose-700 uppercase tracking-wider block">{{ __('Barang Reject') }}</span>
            <div class="text-2xl font-black text-rose-600 mt-1">{{ number_format($stats['ng_quantity']) }} <span class="text-xs font-normal text-slate-400">pcs</span></div>
            <span class="text-[10px] text-rose-600 font-semibold">{{ number_format($stats['ditolak']) }} {{ __('Batch Ditolak') }}</span>
        </div>

        <!-- 5. Belum Diperiksa (Inspector) -->
        <div class="card-animate bg-amber-50/60 p-4 rounded-2xl border border-amber-200 shadow-sm">
            <span class="text-[11px] font-bold text-amber-800 uppercase tracking-wider block">{{ __('Belum Diperiksa') }}</span>
            <div class="text-2xl font-black text-amber-600 mt-1">{{ number_format($stats['uninspected'] ?? 0) }} <span class="text-xs font-normal text-slate-400">pcs</span></div>
            <div class="flex items-center gap-1.5 mt-1">
                <span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-500 text-white flex-shrink-0">{{ $stats['uninspected_rate'] ?? 0 }}%</span>
                <span class="text-[10px] text-amber-700 font-semibold truncate">{{ number_format($stats['pending']) }} {{ __('Batch Dalam Proses') }}</span>
            </div>
        </div>

        <!-- 6. Terlambat -->
        <div class="card-animate bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <span class="text-[11px] font-bold text-rose-700 uppercase tracking-wider block">{{ __('TERLAMBAT') }}</span>
            <div class="text-2xl font-black text-rose-600 mt-1">{{ number_format($stats['overdue']) }}</div>
            @if($stats['overdue'] > 0)
                <span class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-rose-600 text-white animate-pulse">{{ __('TERLAMBAT') }}</span>
            @else
                <span class="text-[10px] text-emerald-600 font-semibold">{{ __('Tepat Waktu') }}</span>
            @endif
        </div>
    </div>

    <!-- Warehouse & Discarded Stock Integration Cards for Inspector -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Data Gudang Card -->
        <div class="bg-gradient-to-r from-[#003B64] to-[#005B94] text-white p-4 sm:p-5 rounded-2xl shadow-sm flex flex-col justify-between gap-3 border border-sky-900/60">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-sky-500/20 text-sky-200 flex items-center justify-center flex-shrink-0 border border-sky-400/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-sky-200">{{ __('Integrasi Stok Gudang (Finished Goods)') }}</h4>
                        <p class="text-[11px] text-sky-100/80 mt-0.5">{{ __('V-Belt lulus uji otomatis tercatat siap distribusi.') }}</p>
                    </div>
                </div>
                <a href="{{ route('warehouse.index') }}" class="px-3 py-1.5 bg-[#00A3E0] hover:bg-[#008ec3] text-white rounded-lg text-xs font-semibold transition whitespace-nowrap">
                    {{ __('Buka Gudang') }} &rarr;
                </a>
            </div>
            <div class="flex items-center gap-4 text-xs pt-2 border-t border-sky-800/60">
                <div>
                    <span class="text-sky-200/80 block text-[10px] uppercase font-bold">{{ __('Lulus dari Anda') }}</span>
                    <span class="font-black text-emerald-300 text-base">{{ number_format($warehouseStats['my_passed_stock']) }} pcs</span>
                </div>
                <div class="border-l border-sky-800/60 pl-4">
                    <span class="text-sky-200/80 block text-[10px] uppercase font-bold">{{ __('Total Stok Gudang') }}</span>
                    <span class="font-black text-white text-base">{{ number_format($warehouseStats['total_stock']) }} pcs</span>
                </div>
            </div>
        </div>

        <!-- Data Reject Card -->
        <div class="bg-gradient-to-r from-slate-900 to-rose-950 text-white p-4 sm:p-5 rounded-2xl shadow-sm flex flex-col justify-between gap-3 border border-rose-950/60">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-rose-500/20 text-rose-300 flex items-center justify-center flex-shrink-0 border border-rose-400/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-rose-300">{{ __('Data Reject (Scrap QC)') }}</h4>
                        <p class="text-[11px] text-slate-300 mt-0.5">{{ __('Arsip barang cacat yang telah diverifikasi untuk pembuangan.') }}</p>
                    </div>
                </div>
                <a href="{{ route('discarded-stocks.index') }}" class="px-3 py-1.5 bg-rose-600 hover:bg-rose-500 text-white rounded-lg text-xs font-semibold transition whitespace-nowrap">
                    {{ __('Buka Data Reject') }} &rarr;
                </a>
            </div>
            <div class="flex items-center gap-4 text-xs pt-2 border-t border-slate-800">
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase font-bold">{{ __('Reject dari Anda') }}</span>
                    <span class="font-black text-rose-400 text-base">{{ number_format($stats['ng_quantity']) }} pcs</span>
                </div>
                <div class="border-l border-slate-700 pl-4">
                    <span class="text-slate-400 block text-[10px] uppercase font-bold">{{ __('Status Pembuangan') }}</span>
                    <span class="font-bold text-amber-300 text-xs mt-1 block">{{ __('Tercatat di Sistem') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Section: Tugas Saya & Jadwal Inspeksi -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left 2 Cols: "Tugas Saya" Table -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col justify-between">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 text-sm">{{ __('Tugas Saya') }}</h3>
                    <p class="text-[11px] text-slate-500">{{ __('Daftar inspeksi yang sedang aktif ditugaskan kepada Anda') }}</p>
                </div>
                <a href="{{ route('inspections.index') }}" class="text-xs font-semibold text-[#005B94] hover:text-[#00A3E0]">
                    {{ __('Lihat Semua') }} &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="px-4 py-3">{{ __('Kode') }}</th>
                            <th class="px-4 py-3">{{ __('Part Number') }}</th>
                            <th class="px-4 py-3">{{ __('Line') }}</th>
                            <th class="px-4 py-3 text-center">{{ __('Status') }}</th>
                            <th class="px-4 py-3">{{ __('Deadline') }}</th>
                            <th class="px-4 py-3 text-right">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($myTasks as $task)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-4 py-3 font-mono font-bold text-[#005B94]">
                                    <a href="{{ route('inspections.show', $task->id) }}" class="hover:underline">
                                        {{ $task->inspection_code }}
                                    </a>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-bold text-slate-800">{{ $task->part_number }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $task->product_name }}</div>
                                </td>
                                <td class="px-4 py-3 font-semibold text-slate-700">{{ $task->production_line }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold border {{ $task->status_badge_class }}">
                                        {{ __($task->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($task->deadline)
                                        <span class="{{ $task->isOverdue() ? 'text-rose-600 font-bold' : 'text-slate-600' }}">
                                            {{ format_app_date($task->deadline) }}
                                        </span>
                                        @if ($task->isOverdue())
                                            <span class="block text-[9px] text-rose-500 font-extrabold uppercase">{{ __('TERLAMBAT') }}</span>
                                        @endif
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('inspections.edit', $task->id) }}" class="px-2.5 py-1 bg-sky-50 text-[#005B94] hover:bg-[#00A3E0] hover:text-white rounded-lg text-[11px] font-bold transition">
                                        {{ __('Input QC') }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-slate-400 text-xs">
                                    {{ __('Tidak ada tugas aktif yang tertunda saat ini. Kerja bagus!') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right Col: Jadwal / Deadline Terdekat -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="font-bold text-slate-900 text-sm">{{ __('Batas Waktu Terdekat') }}</h3>
                    <span class="text-[10px] font-bold bg-amber-100 text-amber-800 px-2 py-0.5 rounded-full">{{ __('Urgen') }}</span>
                </div>

                <div class="space-y-3">
                    @forelse ($upcomingDeadlines as $dead)
                        <div class="p-3 rounded-xl border {{ $dead->isOverdue() ? 'border-rose-200 bg-rose-50/50' : 'border-slate-100 bg-slate-50/70' }}">
                            <div class="flex items-center justify-between text-xs mb-1">
                                <span class="font-mono font-bold text-[#005B94]">{{ $dead->inspection_code }}</span>
                                <span class="font-bold text-[11px] {{ $dead->isOverdue() ? 'text-rose-600' : 'text-slate-700' }}">
                                    {{ format_app_date($dead->deadline) }}
                                </span>
                            </div>
                            <div class="text-[11px] font-bold text-slate-800">{{ $dead->part_number }}</div>
                            <div class="flex items-center justify-between text-[10px] text-slate-500 mt-2">
                                <span>Line: {{ $dead->production_line }}</span>
                                <span class="px-1.5 py-0.2 rounded border {{ $dead->status_badge_class }}">{{ __($dead->status) }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-xs text-slate-400">
                            {{ __('Tidak ada jadwal deadline yang mendesak.') }}
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
