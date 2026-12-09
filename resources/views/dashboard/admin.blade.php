{{--
File: resources/views/dashboard/admin.blade.php
Fungsi: Tampilan Blade: dashboard/admin
Deskripsi: Menyajikan antarmuka visual pengguna untuk fitur dashboard - admin dengan identitas visual resmi SEIWA.
--}}
@extends('layouts.app')

@section('title', 'Dashboard QC')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Sistem Manajemen Kualitas V-Belt PT. Seiwa Indonesia - Monitoring Real-Time')

@section('content')
    <div class="space-y-6">

        <!-- Top Greeting Banner (SEIWA Deep Blue to Cyan Gradient) -->
        <div
            class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 bg-gradient-to-r from-[#003B64] via-[#005B94] to-[#007BBF] text-white p-6 rounded-2xl shadow-xl relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-[#00A3E0]/20 rounded-full blur-3xl pointer-events-none">
            </div>
            <div class="relative z-10 flex-1 min-w-0">
                <div class="flex items-center space-x-2 mb-2">
                    <span
                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#00A3E0]/30 text-sky-100 border border-[#00A3E0]/40">
                        {{ __('Enterprise QC Dashboard') }}
                    </span>
                    @if($stats['overdue'] > 0)
                        <span
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-500 text-white animate-pulse">
                            {{ $stats['overdue'] }} Overdue
                        </span>
                    @endif
                </div>
                <h2 class="text-xl sm:text-2xl font-black tracking-tight text-white !text-white drop-shadow-sm"
                    style="color: #ffffff !important;">{{ __('Selamat Datang, :name', ['name' => Auth::user()->name]) }}
                </h2>
                <p class="text-xs sm:text-sm text-sky-100/90 mt-1 max-w-xl leading-relaxed">
                    {{ __('Pemantauan mutu presisi tinggi V-Belt standar JIS K 6323. Semua metrik dan grafik tersinkronisasi otomatis dengan basis data.') }}
                </p>
            </div>
            <div class="relative z-10 flex items-center gap-2 flex-wrap sm:flex-nowrap flex-shrink-0">
                <a href="{{ route('reports.pdf') }}" target="_blank"
                    class="h-9 px-3.5 bg-rose-600 hover:bg-rose-500 text-white rounded-xl text-xs font-semibold shadow-sm transition inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>{{ __('Export PDF') }}</span>
                </a>
                <a href="{{ route('kanban.index') }}"
                    class="h-9 px-3.5 bg-[#00A3E0] hover:bg-[#008ec3] text-white rounded-xl text-xs font-semibold shadow-sm transition inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2" />
                    </svg>
                    <span>{{ __('Papan Kanban') }}</span>
                </a>
                <a href="{{ route('inspections.create') }}"
                    class="h-9 px-3.5 bg-white text-slate-900 hover:bg-slate-100 rounded-xl text-xs font-semibold shadow-sm transition inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                    <svg class="w-3.5 h-3.5 flex-shrink-0 text-slate-700" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>{{ __('Inspeksi Baru') }}</span>
                </a>
            </div>
        </div>

        <!-- 6 KPI Cards in 1 Row (Font Presisi Tanpa Terpotong) -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-3.5">
            <!-- 1. Total Inspeksi -->
            <div class="card-animate stagger-1 bg-white p-3.5 rounded-2xl border border-slate-200/90 shadow-sm flex flex-col justify-between overflow-hidden">
                <div class="flex items-center justify-between gap-1">
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider whitespace-nowrap">{{ __('Total Inspeksi') }}</span>
                    <div class="w-7 h-7 rounded-xl bg-sky-50 text-[#005B94] flex items-center justify-center flex-shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-base sm:text-lg font-black text-slate-900 tracking-tight whitespace-nowrap">{{ number_format($stats['total_inspections']) }}</div>
                    <div class="text-[10px] text-slate-400 font-medium mt-0.5 whitespace-nowrap">{{ __('Batch aktif') }}</div>
                </div>
            </div>

            <!-- 2. Total Produksi -->
            <div class="card-animate stagger-2 bg-white p-3.5 rounded-2xl border border-slate-200/90 shadow-sm flex flex-col justify-between overflow-hidden">
                <div class="flex items-center justify-between gap-1">
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider whitespace-nowrap">{{ __('Total Produksi') }}</span>
                    <div class="w-7 h-7 rounded-xl bg-sky-50 text-[#00A3E0] flex items-center justify-center flex-shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-base sm:text-lg font-black text-slate-900 tracking-tight whitespace-nowrap">
                        {{ number_format($stats['total_quantity']) }} <span class="text-[10px] font-normal text-slate-400">pcs</span>
                    </div>
                    <div class="text-[10px] text-slate-400 font-medium mt-0.5 whitespace-nowrap">{{ __('Volume aktual') }}</div>
                </div>
            </div>

            <!-- 3. Barang Lulus -->
            <div class="card-animate stagger-3 bg-white p-3.5 rounded-2xl border border-slate-200/90 shadow-sm flex flex-col justify-between overflow-hidden">
                <div class="flex items-center justify-between gap-1">
                    <span class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider whitespace-nowrap">{{ __('Barang Lulus') }}</span>
                    <div class="w-7 h-7 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-base sm:text-lg font-black text-emerald-600 tracking-tight whitespace-nowrap">
                        {{ number_format($stats['total_ok']) }} <span class="text-[10px] font-normal text-slate-400">pcs</span>
                    </div>
                    <div class="flex items-center gap-1.5 mt-1">
                        <span class="px-1.5 py-0.5 rounded text-[9px] font-extrabold bg-emerald-100 text-emerald-800 flex-shrink-0">{{ $stats['pass_rate'] }}%</span>
                        <span class="text-[10px] text-emerald-700 font-semibold whitespace-nowrap truncate">{{ __('Standar mutu (OK)') }}</span>
                    </div>
                </div>
            </div>

            <!-- 4. Barang Reject -->
            <div class="card-animate stagger-4 bg-white p-3.5 rounded-2xl border border-slate-200/90 shadow-sm flex flex-col justify-between overflow-hidden">
                <div class="flex items-center justify-between gap-1">
                    <span class="text-[10px] font-bold text-rose-700 uppercase tracking-wider whitespace-nowrap">{{ __('Barang Reject') }}</span>
                    <div class="w-7 h-7 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-base sm:text-lg font-black text-rose-600 tracking-tight whitespace-nowrap">
                        {{ number_format($stats['total_ng']) }} <span class="text-[10px] font-normal text-slate-400">pcs</span>
                    </div>
                    <div class="flex items-center gap-1.5 mt-1">
                        <span class="px-1.5 py-0.5 rounded text-[9px] font-extrabold bg-rose-100 text-rose-800 flex-shrink-0">{{ $stats['reject_rate'] }}%</span>
                        <span class="text-[10px] text-rose-700 font-semibold whitespace-nowrap truncate">{{ __('DIBUANG') }}</span>
                    </div>
                </div>
            </div>

            <!-- 5. Belum Diperiksa -->
            <div class="card-animate stagger-5 bg-white p-3.5 rounded-2xl border border-amber-300 shadow-sm flex flex-col justify-between overflow-hidden group hover:border-amber-400 transition-all">
                <div class="flex items-center justify-between gap-1">
                    <span class="text-[10px] font-bold text-amber-800 uppercase tracking-wider whitespace-nowrap">{{ __('Belum Diperiksa') }}</span>
                    <div class="w-7 h-7 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center border border-amber-200 flex-shrink-0">
                        <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-base sm:text-lg font-black text-amber-600 tracking-tight whitespace-nowrap">
                        {{ number_format($stats['uninspected']) }} <span class="text-[10px] font-normal text-slate-400">pcs</span>
                    </div>
                    <div class="flex items-center gap-1.5 mt-1">
                        <span class="px-1.5 py-0.5 rounded text-[9px] font-extrabold bg-amber-100 text-amber-800 border border-amber-200 flex-shrink-0">{{ $stats['uninspected_rate'] }}%</span>
                        <span class="text-[10px] text-amber-700 font-semibold whitespace-nowrap truncate">{{ __('Antrean QC') }}</span>
                    </div>
                </div>
            </div>

            <!-- 6. Inspeksi Overdue -->
            <div class="card-animate stagger-6 bg-white p-3.5 rounded-2xl border border-slate-200/90 shadow-sm flex flex-col justify-between overflow-hidden">
                <div class="flex items-center justify-between gap-1">
                    <span class="text-[10px] font-bold text-slate-600 uppercase tracking-wider whitespace-nowrap">{{ __('Inspeksi Overdue') }}</span>
                    <div class="w-7 h-7 rounded-xl {{ $stats['overdue'] > 0 ? 'bg-rose-50 text-rose-600' : 'bg-slate-50 text-slate-400' }} flex items-center justify-center flex-shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-base sm:text-lg font-black {{ $stats['overdue'] > 0 ? 'text-rose-600' : 'text-slate-800' }} tracking-tight whitespace-nowrap">
                        {{ number_format($stats['overdue']) }}
                    </div>
                    <div class="flex items-center gap-1.5 mt-1">
                        @if($stats['overdue'] > 0)
                            <span class="px-1.5 py-0.5 rounded text-[9px] font-extrabold bg-rose-600 text-white uppercase tracking-wider shadow-sm animate-pulse flex-shrink-0">{{ __('TERLAMBAT') }}</span>
                        @else
                            <span class="px-1.5 py-0.5 rounded text-[9px] font-extrabold bg-emerald-100 text-emerald-800 flex-shrink-0">{{ __('Tepat Waktu') }}</span>
                        @endif
                        <span class="text-[10px] text-slate-400 font-medium whitespace-nowrap truncate">{{ __('Lewat deadline') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ROW: Pemantauan Produksi Harian (Diagram & Tabel) -->
        <div class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <div class="flex items-center space-x-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#00A3E0] animate-pulse"></span>
                        <h3 class="text-base font-black text-slate-900 tracking-tight">
                            {{ __('Pemantauan Produksi Harian') }}</h3>
                        <span
                            class="px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-sky-50 text-[#005B94] border border-sky-200">
                            {{ __('Real-Time JIS K 6323') }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ __('Monitoring volume output lini produksi, verifikasi mutu QC harian, dan tingkat kelulusan batch.') }}
                    </p>
                </div>
                <a href="{{ route('tracking.index') }}"
                    class="inline-flex items-center space-x-1.5 text-xs font-bold text-[#005B94] hover:text-[#00A3E0] px-3 py-1.5 rounded-xl bg-sky-50 border border-sky-100 transition shadow-sm self-start sm:self-auto">
                    <span>{{ __('Lihat Tracking Produksi Penuh') }}</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                <!-- Diagram Produksi Harian (5 cols) -->
                <div
                    class="lg:col-span-5 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <div>
                                <h4 class="text-xs font-black uppercase tracking-wider text-slate-800">
                                    {{ __('Diagram Output & Mutu Harian') }}</h4>
                                <p class="text-[11px] text-slate-500">
                                    {{ __('Perbandingan Produksi, Lulus (OK), & Reject (NG)') }}</p>
                            </div>
                            <span
                                class="text-[10px] font-bold text-[#00A3E0] bg-sky-50 px-2 py-0.5 rounded-md border border-sky-200">{{ __('10 Hari Terakhir') }}</span>
                        </div>

                        <div class="my-4 h-64 w-full relative">
                            <canvas id="dailyProdChart"></canvas>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-2 pt-3 border-t border-slate-100 text-center">
                        <div class="p-2 rounded-xl bg-sky-50/70 border border-sky-100">
                            <div class="text-[10px] font-bold text-[#005B94] uppercase">{{ __('Produksi') }}</div>
                            <div class="w-2 h-2 rounded-full bg-[#00A3E0] mx-auto my-1"></div>
                            <span class="text-[11px] font-extrabold text-slate-800">Total Produksi</span>
                        </div>
                        <div class="p-2 rounded-xl bg-emerald-50/70 border border-emerald-100">
                            <div class="text-[10px] font-bold text-emerald-800 uppercase">{{ __('OK') }}</div>
                            <div class="w-2 h-2 rounded-full bg-[#16A34A] mx-auto my-1"></div>
                            <span class="text-[11px] font-extrabold text-emerald-700">Lulus Uji</span>
                        </div>
                        <div class="p-2 rounded-xl bg-rose-50/70 border border-rose-100">
                            <div class="text-[10px] font-bold text-rose-800 uppercase">{{ __('NG') }}</div>
                            <div class="w-2 h-2 rounded-full bg-[#DC2626] mx-auto my-1"></div>
                            <span class="text-[11px] font-extrabold text-rose-700">Reject Cacat</span>
                        </div>
                    </div>
                </div>

                <!-- Tabel Pemantauan Produksi Harian (7 cols) -->
                <div
                    class="lg:col-span-7 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-3">
                            <div>
                                <h4 class="text-xs font-black uppercase tracking-wider text-slate-800">
                                    {{ __('Tabel Rincian Produksi Harian') }}</h4>
                                <p class="text-[11px] text-slate-500">{{ __('Data log historis per tanggal kerja') }}</p>
                            </div>
                            <span class="text-xs font-bold text-slate-600 bg-slate-100 px-2 py-0.5 rounded-md">
                                {{ count($dailyProductionSummary) }} {{ __('Hari Kerja') }}
                            </span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead>
                                    <tr
                                        class="border-b border-slate-200 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider bg-slate-50/80">
                                        <th class="py-2.5 px-3 rounded-l-lg">{{ __('Tanggal') }}</th>
                                        <th class="py-2.5 px-2 text-center">{{ __('Lot') }}</th>
                                        <th class="py-2.5 px-2 text-right">{{ __('Produksi') }}</th>
                                        <th class="py-2.5 px-2 text-right text-emerald-700">{{ __('Lulus') }}</th>
                                        <th class="py-2.5 px-2 text-right text-rose-700">{{ __('Reject') }}</th>
                                        <th class="py-2.5 px-2 text-center">{{ __('Pass Rate') }}</th>
                                        <th class="py-2.5 px-3 text-center rounded-r-lg">{{ __('Status') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse($dailyProductionSummary as $item)
                                        <tr class="hover:bg-sky-50/30 transition-colors">
                                            <td class="py-2.5 px-3 font-bold text-slate-900 whitespace-nowrap">
                                                {{ $item['date_label'] }}
                                            </td>
                                            <td class="py-2.5 px-2 text-center">
                                                <span
                                                    class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 font-mono text-[10px] font-bold">
                                                    {{ $item['total_lots'] }} lot
                                                </span>
                                            </td>
                                            <td class="py-2.5 px-2 text-right font-black text-slate-800">
                                                {{ number_format($item['total_qty']) }}
                                            </td>
                                            <td class="py-2.5 px-2 text-right font-bold text-emerald-600">
                                                {{ number_format($item['ok_qty']) }}
                                            </td>
                                            <td class="py-2.5 px-2 text-right font-bold text-rose-600">
                                                {{ number_format($item['ng_qty']) }}
                                            </td>
                                            <td class="py-2.5 px-2 text-center">
                                                <div class="inline-flex items-center space-x-1">
                                                    <span
                                                        class="font-extrabold {{ $item['pass_rate'] >= 90 ? 'text-emerald-600' : ($item['pass_rate'] >= 70 ? 'text-amber-600' : 'text-rose-600') }}">
                                                        {{ $item['pass_rate'] }}%
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="py-2.5 px-3 text-center">
                                                @if($item['status'] === 'Sangat Baik')
                                                    <span
                                                        class="px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                        {{ $item['status'] }}
                                                    </span>
                                                @elseif($item['status'] === 'Optimal')
                                                    <span
                                                        class="px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-sky-100 text-[#005B94] border border-sky-200">
                                                        {{ $item['status'] }}
                                                    </span>
                                                @elseif($item['status'] === 'Menunggu QC')
                                                    <span
                                                        class="px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-amber-100 text-amber-800 border border-amber-200">
                                                        {{ $item['status'] }}
                                                    </span>
                                                @else
                                                    <span
                                                        class="px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-rose-100 text-rose-800 border border-rose-200">
                                                        {{ $item['status'] }}
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="py-6 text-center text-slate-400 text-xs">
                                                {{ __('Belum ada catatan produksi harian') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div
                        class="pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                        <span>{{ __('Menampilkan log 10 hari produksi terbaru') }}</span>
                        <span class="font-semibold text-slate-700">{{ __('Standar Lulus JIS: ≥ 90%') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ROW 3: Hasil QC (Donut Chart) & Tren QC (Line Chart with Filters) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Donut Chart: Hasil QC -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900 tracking-tight">
                                {{ __('Hasil Quality Control') }}</h3>
                            <p class="text-xs text-slate-600 font-medium">{{ __('Perbandingan Barang Lulus vs Reject') }}
                            </p>
                        </div>
                        <span
                            class="text-xs font-bold px-2 py-0.5 rounded-full bg-sky-50 text-[#005B94] border border-sky-200">{{ __('Dinamis') }}</span>
                    </div>

                    <div class="my-5 relative flex items-center justify-center h-64 w-full">
                        <canvas id="qcDonutChart"></canvas>
                    </div>
                </div>

                <!-- Chart Legends -->
                <div class="grid grid-cols-2 gap-3 pt-3 border-t border-slate-100">
                    <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200">
                        <div class="flex items-center space-x-1.5 text-xs font-extrabold text-emerald-900">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                            <span>{{ __('Lulus (OK)') }}</span>
                        </div>
                        <div class="text-lg font-black text-emerald-700 mt-1">{{ number_format($qcDistribution['ok']) }} pcs
                        </div>
                        <div class="text-xs text-emerald-800 font-bold">{{ $qcDistribution['ok_rate'] }}% Yield</div>
                    </div>

                    <div class="p-3 rounded-xl bg-rose-50 border border-rose-200">
                        <div class="flex items-center space-x-1.5 text-xs font-extrabold text-rose-900">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-600"></span>
                            <span>{{ __('Reject (NG)') }}</span>
                        </div>
                        <div class="text-lg font-black text-rose-700 mt-1">{{ number_format($qcDistribution['ng']) }} pcs
                        </div>
                        <div class="text-xs text-rose-800 font-bold">{{ $qcDistribution['ng_rate'] }}% Defect</div>
                    </div>
                </div>
            </div>

            <!-- Line Chart: Tren Hasil QC -->
            <div
                class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-200/90 shadow-sm flex flex-col justify-between">
                <div>
                    <div
                        class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-3 border-b border-slate-100 gap-2">
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900 tracking-tight">{{ __('Tren Hasil QC') }}</h3>
                            <p class="text-xs text-slate-600 font-medium">
                                {{ __('Fluktuasi jumlah barang Lulus dan Reject berdasarkan tanggal') }}</p>
                        </div>

                        <!-- Period & Month Filter Form -->
                        <form method="GET" action="{{ route('dashboard') }}" class="flex items-center flex-wrap gap-2">
                            <input type="hidden" name="tab" value="trend">

                            <!-- Month Picker Dropdown -->
                            <div class="flex items-center space-x-1">
                                <label
                                    class="text-[11px] font-semibold text-slate-500 hidden sm:inline">{{ __('Bulan:') }}</label>
                                <select name="trend_month" onchange="this.form.submit()"
                                    class="px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#00A3E0]">
                                    <option value="">-- {{ __('Pilih Bulan') }} --</option>
                                    @foreach($trendMonthsList as $ym)
                                        @php
                                            $carbonMonth = \Carbon\Carbon::createFromFormat('Y-m', $ym);
                                            $labelMonth = $carbonMonth->translatedFormat('F Y');
                                        @endphp
                                        <option value="{{ $ym }}" {{ $trendMonth == $ym ? 'selected' : '' }}>
                                            {{ $labelMonth }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Quick Period Dropdown -->
                            <div class="flex items-center space-x-1">
                                <select name="trend_period"
                                    onchange="if(this.value) { this.form.trend_month.value=''; } this.form.submit()"
                                    class="px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#00A3E0]">
                                    <option value="today" {{ $trendPeriod == 'today' && empty($trendMonth) ? 'selected' : '' }}>{{ __('Hari Ini') }}</option>
                                    <option value="7days" {{ $trendPeriod == '7days' && empty($trendMonth) ? 'selected' : '' }}>{{ __('7 Hari Terakhir') }}</option>
                                    <option value="30days" {{ $trendPeriod == '30days' && empty($trendMonth) ? 'selected' : '' }}>{{ __('30 Hari Terakhir') }}</option>
                                    <option value="this_month" {{ $trendPeriod == 'this_month' && empty($trendMonth) ? 'selected' : '' }}>{{ __('Bulan Ini') }}</option>
                                    <option value="last_month" {{ $trendPeriod == 'last_month' && empty($trendMonth) ? 'selected' : '' }}>{{ __('Bulan Lalu') }}</option>
                                    <option value="all" {{ $trendPeriod == 'all' && empty($trendMonth) ? 'selected' : '' }}>
                                        {{ __('Semua Waktu') }}</option>
                                </select>
                            </div>
                        </form>
                    </div>

                    <div class="my-4 h-72 w-full relative">
                        <canvas id="qcTrendLineChart"></canvas>
                    </div>
                </div>

                <div
                    class="flex items-center justify-between text-xs font-semibold text-slate-700 pt-3 border-t border-slate-100 flex-wrap gap-2">
                    <span class="flex items-center gap-1.5"><span class="w-3.5 h-1.5 bg-emerald-600 rounded"></span> <strong
                            class="text-emerald-800">{{ __('Hijau:') }}</strong> {{ __('Barang Lulus') }}</span>
                    <span class="flex items-center gap-1.5"><span class="w-3.5 h-1.5 bg-rose-600 rounded"></span> <strong
                            class="text-rose-800">{{ __('Merah:') }}</strong> {{ __('Barang Reject') }}</span>
                    <span class="text-slate-600 font-medium">{{ __('Data tersinkronisasi dengan inspections') }}</span>
                </div>
            </div>
        </div>

        <!-- ROW 4: Pareto Defect & Reject Rate per Line -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Analisis Pareto Defect -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900 tracking-tight">{{ __('Analisis Pareto Defect') }}
                        </h3>
                        <p class="text-xs text-slate-600 font-medium">
                            {{ __('Urutan jenis defect dari frekuensi tertinggi ke terendah') }}</p>
                    </div>
                    <span
                        class="text-xs font-bold text-rose-700 bg-rose-50 px-2.5 py-1 rounded-lg border border-rose-200">{{ __('Defect Terbanyak') }}</span>
                </div>

                <div class="h-68 w-full relative">
                    <canvas id="paretoChart"></canvas>
                </div>
            </div>

            <!-- Reject Rate per Line Produksi -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900 tracking-tight">
                            {{ __('Reject Rate per Line Produksi') }}</h3>
                        <p class="text-xs text-slate-600 font-medium">
                            {{ __('Persentase barang reject pada masing-masing jalur perakitan') }}</p>
                    </div>
                    <span
                        class="text-xs font-bold text-[#005B94] bg-sky-50 px-2.5 py-1 rounded-lg border border-sky-200">{{ __('Line Efficiency') }}</span>
                </div>

                <div class="h-68 w-full relative">
                    <canvas id="lineRejectChart"></canvas>
                </div>
            </div>
        </div>

        <!-- ROW 5: Inspection Terbaru, Reject Terbaru, Aktivitas Terbaru -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- 1. Inspection Terbaru -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">{{ __('Inspeksi Terbaru') }}</h3>
                    <a href="{{ route('inspections.index') }}"
                        class="text-[11px] text-[#005B94] hover:text-[#00A3E0] font-semibold">{{ __('Lihat Semua') }}
                        &rarr;</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($recentInspections as $ins)
                        <div class="py-2.5 flex items-center justify-between">
                            <div>
                                <a href="{{ route('inspections.show', $ins->id) }}"
                                    class="text-xs font-bold text-[#005B94] hover:text-[#00A3E0] font-mono">
                                    {{ $ins->inspection_code }}
                                </a>
                                <div class="text-[11px] font-semibold text-slate-800 truncate max-w-[150px]">
                                    {{ $ins->part_number }}</div>
                                <div class="text-[10px] text-slate-400">{{ $ins->production_line }} &bull;
                                    {{ number_format($ins->quantity) }} pcs</div>
                            </div>
                            <div class="text-right">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold border {{ $ins->status_badge_class }}">
                                    {{ __($ins->status) }}
                                </span>
                                <div class="text-[10px] text-slate-400 mt-1">{{ $ins->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="py-6 text-center text-xs text-slate-400">{{ __('Belum ada inspeksi') }}</div>
                    @endforelse
                </div>
            </div>

            <!-- 2. Reject Terbaru -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-rose-700">{{ __('Reject Terbaru') }}</h3>
                    <a href="{{ route('discarded-stocks.index') }}"
                        class="text-[11px] text-rose-600 hover:text-rose-800 font-semibold">{{ __('Data Reject') }}
                        &rarr;</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($recentRejects as $rej)
                        <div class="py-2.5 flex items-center justify-between">
                            <div>
                                <div class="flex items-center space-x-1.5">
                                    <span class="text-xs font-bold text-rose-600 font-mono">{{ $rej->inspection_code }}</span>
                                    <span
                                        class="px-1.5 py-0.2 rounded text-[9px] font-extrabold bg-rose-600 text-white">{{ __('DIBUANG') }}</span>
                                </div>
                                <div class="text-[11px] font-semibold text-slate-800 truncate max-w-[150px]">
                                    {{ $rej->part_number }}</div>
                                <div class="text-[10px] text-rose-600 font-medium">{{ __('Defect:') }}
                                    {{ $rej->defect ?? __('Cacat Mutu') }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-black text-rose-600">{{ number_format($rej->ng_quantity) }} pcs</div>
                                <div class="text-[10px] text-slate-400 mt-0.5">{{ $rej->updated_at->diffForHumans() }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="py-6 text-center text-xs text-slate-400">{{ __('Tidak ada barang reject terbaru') }}</div>
                    @endforelse
                </div>
            </div>

            <!-- 3. Aktivitas Terbaru (Audit Trail) -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">{{ __('Aktivitas Sistem') }}</h3>
                    <a href="{{ route('activities.index') }}"
                        class="text-[11px] text-[#005B94] hover:text-[#00A3E0] font-semibold">{{ __('Audit Trail') }}
                        &rarr;</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($recentActivities as $act)
                        <div class="py-2.5">
                            <div class="flex items-center justify-between text-[11px]">
                                <span class="font-bold text-slate-800">{{ $act->user->name ?? __('Sistem') }}</span>
                                <span class="text-[10px] text-slate-400">{{ $act->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-[11px] text-slate-600 mt-0.5 line-clamp-2">{{ $act->description }}</p>
                        </div>
                    @empty
                        <div class="py-6 text-center text-xs text-slate-400">{{ __('Belum ada aktivitas tercatat') }}</div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    <!-- Chart.js Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Chart.defaults.font.family = "'Inter', system-ui, -apple-system, sans-serif";
            Chart.defaults.color = '#334155';
            Chart.defaults.plugins.tooltip.animation = { duration: 250 };
            Chart.defaults.hover = { mode: 'nearest', intersect: true, animationDuration: 300 };

            // Helper ringkas label defect agar lurus horizontal tanpa serong atau bertabrakan
            function shortenDefectLabel(label, maxLen = 12) {
                if (!label) return '-';
                let text = String(label).trim();
                if (text.includes(',')) {
                    const parts = text.split(',').map(s => s.trim()).filter(Boolean);
                    text = parts.length > 1 ? `${parts[0]} (+${parts.length - 1})` : parts[0];
                }
                return text.length > maxLen ? text.slice(0, maxLen - 1).trim() + '…' : text;
            }

            // 1. Donut Chart (Hasil Quality Control)
            const donutCanvas = document.getElementById('qcDonutChart');
            if (donutCanvas) {
                const donutCtx = donutCanvas.getContext('2d');
                new Chart(donutCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['{{ __('Barang Lulus (OK)') }}', '{{ __('Barang Reject (NG)') }}'],
                        datasets: [{
                            data: [{{ $qcDistribution['ok'] }}, {{ $qcDistribution['ng'] }}],
                            backgroundColor: ['#16A34A', '#DC2626'],
                            borderWidth: 4,
                            borderColor: '#FFFFFF',
                            hoverOffset: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        layout: { padding: 8 },
                        cutout: '70%',
                        interaction: { mode: 'nearest', intersect: true },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#003B64',
                                titleFont: { size: 12, weight: 'bold' },
                                bodyFont: { size: 11 },
                                padding: 10,
                                cornerRadius: 8,
                                callbacks: {
                                    title: () => 'Proporsi Hasil Quality Control',
                                    label: function (context) {
                                        const val = context.raw || 0;
                                        const total = {{ $qcDistribution['ok'] + $qcDistribution['ng'] }} || 1;
                                        const pct = ((val / total) * 100).toFixed(1);
                                        return ` ${context.label}: ${val.toLocaleString('id-ID')} pcs (${pct}%)`;
                                    },
                                    afterLabel: function (context) {
                                        return context.dataIndex === 0
                                            ? ' Keterangan: Memenuhi standar JIS K 6323 (Siap Gudang)'
                                            : ' Keterangan: Tidak lolos uji mutu (Tindakan: DIBUANG)';
                                    }
                                }
                            }
                        },
                        animation: {
                            animateScale: true,
                            animateRotate: true,
                            duration: 1300,
                            easing: 'easeOutQuart'
                        }
                    }
                });
            }

            // 2. Line Chart (Tren Hasil QC)
            const lineCanvas = document.getElementById('qcTrendLineChart');
            if (lineCanvas) {
                const lineCtx = lineCanvas.getContext('2d');
                new Chart(lineCtx, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode($trendLabels) !!},
                        datasets: [
                            {
                                label: '{{ __('Lulus (OK)') }}',
                                data: {!! json_encode($trendOkData) !!},
                                borderColor: '#16A34A',
                                backgroundColor: 'rgba(22, 163, 74, 0.12)',
                                fill: true,
                                tension: 0.38,
                                borderWidth: 2.5,
                                pointRadius: 4,
                                pointHoverRadius: 7,
                                pointBackgroundColor: '#16A34A'
                            },
                            {
                                label: '{{ __('Reject (NG)') }}',
                                data: {!! json_encode($trendNgData) !!},
                                borderColor: '#DC2626',
                                backgroundColor: 'rgba(220, 38, 38, 0.12)',
                                fill: true,
                                tension: 0.38,
                                borderWidth: 2.5,
                                pointRadius: 4,
                                pointHoverRadius: 7,
                                pointBackgroundColor: '#DC2626'
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        layout: { padding: { top: 12, right: 12, bottom: 4, left: 4 } },
                        interaction: {
                            intersect: false,
                            mode: 'index'
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: '#E2E8F0' },
                                ticks: {
                                    color: '#475569',
                                    font: { size: 11, weight: '600' },
                                    padding: 6,
                                    callback: function (v) { return v >= 1000 ? (v / 1000) + 'k' : v; }
                                }
                            },
                            x: {
                                grid: { display: false },
                                ticks: {
                                    color: '#475569',
                                    font: { size: 11, weight: '600' },
                                    maxRotation: 0,
                                    autoSkip: true,
                                    maxTicksLimit: 12
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                                align: 'end',
                                labels: {
                                    boxWidth: 14,
                                    font: { size: 11, weight: 'bold' },
                                    color: '#1E293B',
                                    padding: 12
                                }
                            },
                            tooltip: {
                                backgroundColor: '#003B64',
                                titleFont: { size: 12, weight: 'bold' },
                                bodyFont: { size: 11 },
                                padding: 10,
                                cornerRadius: 8,
                                callbacks: {
                                    title: (items) => `Tanggal Uji: ${items[0]?.label || '-'}`,
                                    label: (c) => ` ${c.dataset.label}: ${(c.raw || 0).toLocaleString('id-ID')} pcs`,
                                    afterBody: (items) => {
                                        const ok = items[0]?.raw || 0;
                                        const ng = items[1]?.raw || 0;
                                        const tot = ok + ng;
                                        const rate = tot > 0 ? ((ok / tot) * 100).toFixed(1) : '0.0';
                                        return `Pass Rate Harian: ${rate}% (${tot.toLocaleString('id-ID')} pcs diuji)`;
                                    }
                                }
                            }
                        },
                        animation: {
                            duration: 1200,
                            easing: 'easeOutQuart'
                        }
                    }
                });
            }

            // 3. Pareto Defect Bar Chart (Label lurus 0° & ringkas, detail lengkap di hover tooltip)
            const paretoCanvas = document.getElementById('paretoChart');
            if (paretoCanvas) {
                const paretoFullLabels = {!! json_encode($paretoLabels) !!};
                const paretoValuesData = {!! json_encode($paretoValues) !!};
                const paretoTotal = paretoValuesData.reduce((a, b) => a + Number(b || 0), 0) || 1;
                const paretoCtx = paretoCanvas.getContext('2d');
                new Chart(paretoCtx, {
                    type: 'bar',
                    data: {
                        labels: paretoFullLabels.map(l => shortenDefectLabel(l, 12)),
                        datasets: [{
                            label: 'Jumlah Defect',
                            data: paretoValuesData,
                            backgroundColor: '#DC2626',
                            hoverBackgroundColor: '#B91C1C',
                            borderRadius: 8,
                            maxBarThickness: 40
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        layout: { padding: { top: 10, right: 10, bottom: 4, left: 4 } },
                        interaction: {
                            mode: 'index',
                            intersect: false
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: '#E2E8F0' },
                                ticks: {
                                    color: '#475569',
                                    font: { size: 11, weight: '600' },
                                    padding: 6
                                }
                            },
                            x: {
                                grid: { display: false },
                                ticks: {
                                    color: '#1E293B',
                                    font: { size: 10.5, weight: '700' },
                                    maxRotation: 0,
                                    minRotation: 0,
                                    autoSkip: false
                                }
                            }
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#003B64',
                                titleFont: { size: 11.5, weight: 'bold' },
                                bodyFont: { size: 11 },
                                padding: 10,
                                cornerRadius: 8,
                                callbacks: {
                                    title: (items) => {
                                        const idx = items[0]?.dataIndex ?? 0;
                                        return `Jenis Defect: ${paretoFullLabels[idx] || '-'}`;
                                    },
                                    label: function (c) {
                                        const val = Number(c.raw || 0);
                                        const pct = ((val / paretoTotal) * 100).toFixed(1);
                                        return ` Jumlah Cacat: ${val.toLocaleString('id-ID')} pcs (${pct}% dari defect)`;
                                    },
                                    afterLabel: () => ' Keterangan: Kategori cacat mutu terbanyak (Pareto)'
                                }
                            }
                        },
                        animation: {
                            duration: 1100,
                            easing: 'easeOutQuart'
                        }
                    }
                });
            }

            // 5. Daily Production Chart (SEIWA Cyan, Emerald, Rose)
            const dailyProdCanvas = document.getElementById('dailyProdChart');
            if (dailyProdCanvas) {
                const dailyCtx = dailyProdCanvas.getContext('2d');
                new Chart(dailyCtx, {
                    type: 'bar',
                    data: {
                        labels: {!! json_encode($dailyChartLabels) !!},
                        datasets: [
                            {
                                label: '{{ __('Total Produksi') }}',
                                data: {!! json_encode($dailyChartProd) !!},
                                backgroundColor: '#00A3E0',
                                hoverBackgroundColor: '#008ec3',
                                borderRadius: 6,
                                maxBarThickness: 20
                            },
                            {
                                label: '{{ __('Lulus (OK)') }}',
                                data: {!! json_encode($dailyChartOk) !!},
                                backgroundColor: '#16A34A',
                                hoverBackgroundColor: '#15803D',
                                borderRadius: 6,
                                maxBarThickness: 20
                            },
                            {
                                label: '{{ __('Reject (NG)') }}',
                                data: {!! json_encode($dailyChartNg) !!},
                                backgroundColor: '#DC2626',
                                hoverBackgroundColor: '#B91C1C',
                                borderRadius: 6,
                                maxBarThickness: 20
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        layout: { padding: { top: 8, right: 8, bottom: 4, left: 4 } },
                        interaction: {
                            mode: 'index',
                            intersect: false
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: '#F1F5F9' },
                                ticks: {
                                    color: '#64748B',
                                    font: { size: 10, weight: '600' },
                                    padding: 6,
                                    callback: function (v) { return v >= 1000 ? (v / 1000) + 'k' : v; }
                                }
                            },
                            x: {
                                grid: { display: false },
                                ticks: {
                                    color: '#334155',
                                    font: { size: 10, weight: '600' },
                                    maxRotation: 0,
                                    minRotation: 0
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                                align: 'end',
                                labels: {
                                    boxWidth: 10,
                                    font: { size: 10, weight: 'bold' },
                                    color: '#1E293B',
                                    padding: 8
                                }
                            },
                            tooltip: {
                                backgroundColor: '#003B64',
                                titleFont: { size: 11, weight: 'bold' },
                                bodyFont: { size: 11 },
                                padding: 9,
                                cornerRadius: 8,
                                callbacks: {
                                    title: (items) => `Produksi Tanggal: ${items[0]?.label || '-'}`,
                                    label: function (c) {
                                        return ` ${c.dataset.label}: ${(c.raw || 0).toLocaleString('id-ID')} pcs`;
                                    },
                                    afterBody: (items) => {
                                        const prod = items[0]?.raw || 0;
                                        const ok = items[1]?.raw || 0;
                                        const ng = items[2]?.raw || 0;
                                        const rate = prod > 0 ? ((ok / prod) * 100).toFixed(1) : '0.0';
                                        return `Yield Harian: ${rate}% (${ng.toLocaleString('id-ID')} reject)`;
                                    }
                                }
                            }
                        },
                        animation: {
                            duration: 1100,
                            easing: 'easeOutQuart'
                        }
                    }
                });
            }

            // 4. Line Reject Rate Bar Chart (Using SEIWA Cyan #00A3E0)
            const lineRejectCanvas = document.getElementById('lineRejectChart');
            if (lineRejectCanvas) {
                const lineRejectCtx = lineRejectCanvas.getContext('2d');
                new Chart(lineRejectCtx, {
                    type: 'bar',
                    data: {
                        labels: {!! json_encode($lineLabels) !!},
                        datasets: [{
                            label: 'Reject Rate (%)',
                            data: {!! json_encode($lineRejectRates) !!},
                            backgroundColor: '#00A3E0',
                            hoverBackgroundColor: '#008ec3',
                            borderRadius: 8,
                            maxBarThickness: 38
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        layout: { padding: { top: 10, right: 10, bottom: 4, left: 4 } },
                        interaction: {
                            mode: 'index',
                            intersect: false
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: '#E2E8F0' },
                                ticks: {
                                    color: '#475569',
                                    font: { size: 11, weight: '600' },
                                    padding: 6,
                                    callback: function (v) { return v + '%'; }
                                }
                            },
                            x: {
                                grid: { display: false },
                                ticks: {
                                    color: '#1E293B',
                                    font: { size: 11, weight: '700' },
                                    maxRotation: 0,
                                    minRotation: 0
                                }
                            }
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#003B64',
                                padding: 10,
                                cornerRadius: 8,
                                callbacks: {
                                    title: (items) => `Jalur Perakitan: ${items[0]?.label || '-'}`,
                                    label: function (c) { return ` Reject Rate: ${c.raw}%`; },
                                    afterLabel: () => ' Keterangan: Persentase barang cacat terhadap produksi line'
                                }
                            }
                        },
                        animation: {
                            duration: 1100,
                            easing: 'easeOutQuart'
                        }
                    }
                });
            }
        });
    </script>
@endsection