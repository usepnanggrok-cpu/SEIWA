{{--
    File: resources/views/tracking/index.blade.php
    Fungsi: Halaman utama modul tracking
    Deskripsi: Menampilkan antarmuka daftar data, filter pencarian, dan ringkasan informasi modul tracking.
--}}
@extends('layouts.app')

@section('title', __('Tracking V-Belt'))
@section('page_title', __('Tracking V-Belt'))
@section('page_subtitle', __('Pantau jumlah produksi V-Belt dan hasil QC setiap hari.'))

@section('content')
<div class="space-y-6 animate-fade-in" id="trackingApp">

    <!-- Flash message -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center justify-between text-emerald-800 text-xs font-semibold shadow-sm animate-fade-in">
            <div class="flex items-center space-x-2.5">
                <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 text-sm font-bold">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-2xl flex items-center justify-between text-rose-800 text-xs font-semibold shadow-sm animate-fade-in">
            <div class="flex items-center space-x-2.5">
                <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('error') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900 text-sm font-bold">&times;</button>
        </div>
    @endif

    <!-- Alert Reject Rate Threshold (Section 18) -->
    @if($alertReject)
        <div id="rejectAlertBanner" class="p-4 bg-rose-500 text-white rounded-2xl shadow-lg shadow-rose-500/25 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 border border-rose-400 animate-fade-in">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div>
                    <h4 class="text-sm font-extrabold tracking-wide">{{ __('PERINGATAN: REJECT RATE HARI INI MELEBIHI BATAS TOLERANSI') }}</h4>
                    <p class="text-xs text-rose-100 mt-0.5">
                        {{ __('Tingkat reject saat ini mencapai') }} <span class="font-bold underline text-white">{{ number_format($kpi['reject_rate'], 2, ',', '.') }}%</span>, {{ __('melebihi batas sistem') }} <span class="font-bold underline text-white">{{ number_format($rejectThreshold, 2, ',', '.') }}%</span>. {{ __('Segera lakukan evaluasi pada proses produksi dan line terkait.') }}
                    </p>
                </div>
            </div>
            <div class="flex items-center space-x-2 self-end sm:self-center">
                <button onclick="openRejectDetailsModal()" class="px-3.5 py-1.5 bg-white text-rose-700 hover:bg-rose-50 text-xs font-bold rounded-xl transition shadow-sm">
                    {{ __('Lihat Detail Reject') }}
                </button>
            </div>
        </div>
    @endif

    <!-- Page Header & Action -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center space-x-3">
            <div class="w-11 h-11 rounded-2xl bg-[#00A3E0] text-white flex items-center justify-center shadow-lg shadow-[#00A3E0]/25 flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <nav class="flex items-center space-x-1.5 text-xs text-slate-500 font-medium">
                    <a href="{{ route('dashboard') }}" class="hover:text-[#00A3E0] transition">{{ __('Dashboard') }}</a>
                    <span>&rsaquo;</span>
                    <span class="text-slate-800 font-semibold">{{ __('Tracking V-Belt') }}</span>
                </nav>
                <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight leading-none mt-1">{{ __('Tracking V-Belt') }}</h1>
                <p class="text-xs text-slate-500 mt-1">{{ __('Pantau jumlah produksi V-Belt dan hasil QC setiap hari secara real-time.') }}</p>
            </div>
        </div>

        <div class="flex items-center space-x-2">
            <button onclick="openProductionModal()" class="px-4 py-2.5 bg-[#00A3E0] hover:bg-[#008ec3] text-white text-xs font-semibold rounded-xl shadow-lg shadow-[#00A3E0]/25 transition flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>{{ __('Catat Produksi Harian') }}</span>
            </button>
        </div>
    </div>

    <!-- Filter Bar (Sections 1, 2, 3, 9, 10, 11, 13, 16, 18, 19) -->
    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/90 shadow-sm space-y-4">
        
        <!-- Header Active Filter Label -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-3 border-b border-slate-100 gap-2">
            <div class="flex items-center space-x-2">
                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-black bg-sky-50 text-[#005B94] border border-sky-200">
                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>{{ __('Periode Aktif:') }}</span>
                </span>
                <span class="text-sm font-black text-slate-800" id="activeFilterHeading">{{ $periodLabel }}</span>
            </div>
            <div class="text-xs text-slate-500 font-medium">
                {{ __('Timezone:') }} <span class="font-bold text-slate-700">WIB (Asia/Jakarta)</span>
            </div>
        </div>

        <form method="GET" action="{{ route('tracking.index') }}" id="filterForm" class="space-y-4">
            <input type="hidden" name="period" id="periodInput" value="{{ $period }}">
            <input type="hidden" name="date" id="dateInput" value="{{ $dateParam }}">

            <!-- Row 1: Fast Filter Buttons [ Hari Ini ] [ Kemarin ] [ Pilih Tanggal ] [ Semua Waktu ] -->
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="inline-flex p-1 bg-slate-100 rounded-xl space-x-1 flex-wrap gap-y-1">
                    <button type="button" onclick="setQuickDate('today')"
                       class="px-4 py-2 rounded-lg text-xs font-extrabold transition {{ ($period === 'today' || $dateParam === 'today') ? 'bg-[#00A3E0] text-white shadow-md shadow-[#00A3E0]/25' : 'text-slate-700 hover:text-slate-900 hover:bg-white/70' }}">
                        {{ __('Hari Ini') }}
                    </button>
                    <button type="button" onclick="setQuickDate('yesterday')"
                       class="px-4 py-2 rounded-lg text-xs font-extrabold transition {{ ($period === 'yesterday' || $dateParam === 'yesterday') ? 'bg-[#00A3E0] text-white shadow-md shadow-[#00A3E0]/25' : 'text-slate-700 hover:text-slate-900 hover:bg-white/70' }}">
                        {{ __('Kemarin') }}
                    </button>
                    <button type="button" onclick="openDatePicker()"
                       class="px-4 py-2 rounded-lg text-xs font-extrabold transition {{ ($period === 'custom' || (!in_array($dateParam, ['today', 'yesterday', 'all']) && $dateParam)) ? 'bg-[#00A3E0] text-white shadow-md shadow-[#00A3E0]/25' : 'text-slate-700 hover:text-slate-900 hover:bg-white/70' }}">
                        {{ __('Pilih Tanggal') }}
                    </button>
                    <button type="button" onclick="setQuickDate('all')"
                       class="px-3.5 py-2 rounded-lg text-xs font-semibold transition {{ ($period === 'all' || $dateParam === 'all') ? 'bg-slate-800 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-white/70' }}">
                        {{ __('Semua Waktu') }}
                    </button>
                </div>

                <!-- Toggle Compare Section Button -->
                <button type="button" onclick="toggleComparisonSection()" class="px-3.5 py-2 rounded-xl text-xs font-bold border border-sky-200 bg-sky-50/70 hover:bg-sky-100 text-[#005B94] transition flex items-center space-x-1.5 shadow-sm">
                    <svg class="w-4 h-4 text-[#00A3E0]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span>{{ __('Perbandingan Produksi') }}</span>
                </button>
            </div>

            <!-- Row 2: Date Pickers & Dimensional Filters [Tanggal Mulai] [Tanggal Akhir] [Line] [Shift] [Part Number] [Lot] -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
                <!-- Tanggal Mulai -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">{{ __('Tanggal Mulai') }}</label>
                    <input type="date" name="start_date" id="startDateInput" value="{{ $startDate }}"
                           class="w-full px-3 py-2 text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#00A3E0] transition">
                </div>

                <!-- Tanggal Akhir -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">{{ __('Tanggal Akhir') }}</label>
                    <input type="date" name="end_date" id="endDateInput" value="{{ $endDate }}"
                           class="w-full px-3 py-2 text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#00A3E0] transition">
                </div>

                <!-- Line Produksi -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">{{ __('Line Produksi') }}</label>
                    <select name="line" class="w-full px-3 py-2 text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#00A3E0] transition">
                        <option value="">{{ __('Semua Line') }}</option>
                        @foreach($lines as $l)
                            <option value="{{ $l }}" {{ $filterLine === $l ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Shift -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">{{ __('Shift') }}</label>
                    <select name="shift" class="w-full px-3 py-2 text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#00A3E0] transition">
                        <option value="">{{ __('Semua Shift') }}</option>
                        @foreach($shifts as $s)
                            <option value="{{ $s }}" {{ $filterShift === $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Part Number -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">{{ __('Part Number') }}</label>
                    <select name="part_number" class="w-full px-3 py-2 text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#00A3E0] transition">
                        <option value="">{{ __('Semua V-Belt') }}</option>
                        @foreach($parts as $part)
                            <option value="{{ $part->part_number }}" {{ $filterPart === $part->part_number ? 'selected' : '' }}>
                                {{ $part->part_number }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Lot Number -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">{{ __('Lot Number') }}</label>
                    <select name="lot_number" class="w-full px-3 py-2 text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#00A3E0] transition">
                        <option value="">{{ __('Semua Lot') }}</option>
                        @foreach($lots as $lot)
                            <option value="{{ $lot }}" {{ $filterLot === $lot ? 'selected' : '' }}>
                                {{ $lot }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Row 3: Action Buttons [ Terapkan Filter ] [ Reset ] -->
            <div class="flex items-center justify-end space-x-2 pt-2 border-t border-slate-100">
                <a href="{{ route('tracking.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition flex items-center space-x-1.5 border border-slate-200">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <span>{{ __('Reset') }}</span>
                </a>
                <button type="submit" class="px-5 py-2 bg-[#00A3E0] hover:bg-[#008ec3] text-white text-xs font-bold rounded-xl shadow-md shadow-[#00A3E0]/25 transition flex items-center space-x-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    <span>{{ __('Terapkan Filter') }}</span>
                </button>
            </div>
        </form>
    </div>

    <!-- KPI CARDS (Section 1 - Exactly matching User Screenshot) -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3.5">
        
        <!-- 1. Total Produksi -->
        <div class="card-animate bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200/90 shadow-sm flex flex-col justify-between overflow-hidden">
            <div class="flex items-center justify-between gap-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-wider truncate">{{ __('Total Produksi') }}</span>
                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-blue-50 text-[#00A3E0] flex items-center justify-center flex-shrink-0">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
            </div>
            <div class="mt-2.5">
                <div class="text-lg sm:text-2xl font-black text-slate-900 tracking-tight truncate" id="kpiTotalProduction">
                    {{ number_format($kpi['total_production'], 0, ',', '.') }} <span class="text-[10px] sm:text-xs font-semibold text-slate-500">pcs</span>
                </div>
                <div class="text-[10px] text-slate-400 font-medium mt-0.5 truncate">{{ __('Periode terpilih') }}</div>
            </div>
        </div>

        <!-- 2. Sudah Diperiksa -->
        <div class="card-animate bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200/90 shadow-sm flex flex-col justify-between overflow-hidden">
            <div class="flex items-center justify-between gap-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-wider truncate">{{ __('Sudah Diperiksa') }}</span>
                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
            </div>
            <div class="mt-2.5">
                <div class="text-lg sm:text-2xl font-black text-slate-900 tracking-tight truncate" id="kpiTotalInspected">
                    {{ number_format($kpi['total_inspected'], 0, ',', '.') }} <span class="text-[10px] sm:text-xs font-semibold text-slate-500">pcs</span>
                </div>
                <div class="text-[10px] text-sky-600 font-bold mt-0.5 truncate" id="kpiInspectedPct">
                    {{ number_format($kpi['inspected_percentage'], 2, ',', '.') }}% <span class="font-normal text-slate-400">{{ __('dari total') }}</span>
                </div>
            </div>
        </div>

        <!-- 3. Lulus (OK) -->
        <div class="card-animate bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200/90 shadow-sm flex flex-col justify-between overflow-hidden">
            <div class="flex items-center justify-between gap-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-wider truncate">{{ __('Lulus (OK)') }}</span>
                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div class="mt-2.5">
                <div class="text-lg sm:text-2xl font-black text-emerald-600 tracking-tight truncate" id="kpiTotalOk">
                    {{ number_format($kpi['total_ok'], 0, ',', '.') }} <span class="text-[10px] sm:text-xs font-semibold text-slate-500">pcs</span>
                </div>
                <div class="text-[10px] text-emerald-600 font-bold mt-0.5 truncate" id="kpiPassPct">
                    {{ number_format($kpi['pass_rate'], 1, ',', '.') }}% <span class="font-normal text-slate-400">{{ __('dari total') }}</span>
                </div>
            </div>
        </div>

        <!-- 4. Reject (NG) - Clickable to open Reject Modal -->
        <div onclick="openRejectDetailsModal()" class="card-animate bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200/90 shadow-sm flex flex-col justify-between cursor-pointer hover:border-rose-300 group overflow-hidden">
            <div class="flex items-center justify-between gap-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-wider group-hover:text-rose-600 transition truncate">{{ __('Reject (NG)') }}</span>
                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center group-hover:bg-rose-100 transition flex-shrink-0">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div class="mt-2.5">
                <div class="text-lg sm:text-2xl font-black text-rose-600 tracking-tight flex items-baseline justify-between gap-1 truncate" id="kpiTotalNg">
                    <span class="truncate">{{ number_format($kpi['total_ng'], 0, ',', '.') }} <span class="text-[10px] sm:text-xs font-semibold text-slate-500">pcs</span></span>
                    <span class="text-[9px] text-rose-500 font-bold underline opacity-0 group-hover:opacity-100 transition flex-shrink-0">{{ __('Detail') }} &rsaquo;</span>
                </div>
                <div class="text-[10px] text-rose-600 font-bold mt-0.5 truncate" id="kpiRejectPct">
                    {{ number_format($kpi['reject_rate'], 1, ',', '.') }}% <span class="font-normal text-slate-400">{{ __('dari total') }}</span>
                </div>
            </div>
        </div>

        <!-- 5. Belum Diperiksa -->
        <div class="card-animate bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200/90 shadow-sm flex flex-col justify-between overflow-hidden">
            <div class="flex items-center justify-between gap-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-wider truncate">{{ __('Belum Diperiksa') }}</span>
                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div class="mt-2.5">
                <div class="text-lg sm:text-2xl font-black text-amber-600 tracking-tight truncate" id="kpiUninspected">
                    {{ number_format($kpi['uninspected'], 0, ',', '.') }} <span class="text-[10px] sm:text-xs font-semibold text-slate-500">pcs</span>
                </div>
                <div class="text-[10px] text-amber-600 font-bold mt-0.5 truncate" id="kpiUninspectedPct">
                    {{ number_format($kpi['uninspected_percentage'], 2, ',', '.') }}% <span class="font-normal text-slate-400">{{ __('dari total') }}</span>
                </div>
            </div>
        </div>

        <!-- 6. Rates Card with Progress Bars -->
        <div class="card-animate bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200/90 shadow-sm flex flex-col justify-between overflow-hidden">
            <div class="space-y-2.5">
                <!-- Pass Rate -->
                <div>
                    <div class="flex items-center justify-between text-[11px] font-bold mb-1">
                        <span class="text-slate-600 truncate">{{ __('Pass Rate') }}</span>
                        <span class="text-emerald-700 ml-1 flex-shrink-0" id="ratePassVal">{{ number_format($kpi['pass_rate'], 2, ',', '.') }}%</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                        <div id="ratePassBar" class="bg-emerald-500 h-1.5 rounded-full transition-all duration-700" style="width: {{ min(100, $kpi['pass_rate']) }}%"></div>
                    </div>
                </div>

                <!-- Reject Rate -->
                <div>
                    <div class="flex items-center justify-between text-[11px] font-bold mb-1">
                        <span class="text-slate-600 truncate">{{ __('Reject Rate') }}</span>
                        <span class="text-rose-700 ml-1 flex-shrink-0" id="rateRejectVal">{{ number_format($kpi['reject_rate'], 2, ',', '.') }}%</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                        <div id="rateRejectBar" class="bg-rose-500 h-1.5 rounded-full transition-all duration-700" style="width: {{ min(100, $kpi['reject_rate']) }}%"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Ringkasan Produksi Hari Ini (Section 17) -->
    <div class="bg-slate-900 text-white p-4 rounded-2xl shadow-md border border-slate-800 flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div class="flex items-center space-x-3">
            <div class="w-8 h-8 rounded-xl bg-blue-500/20 text-blue-400 flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-blue-400">{{ __('Ringkasan Produksi Hari Ini') }}</span>
                <div class="text-xs text-slate-300 font-medium">{{ __('Tanggal:') }} <span class="font-bold text-white">{{ $todaySummary['date'] }}</span></div>
            </div>
        </div>

        <div class="grid grid-cols-3 sm:grid-cols-6 gap-3 text-center border-t md:border-t-0 border-slate-800 pt-3 md:pt-0">
            <div class="bg-slate-800/60 p-2 rounded-xl">
                <div class="text-[10px] text-slate-400 font-semibold">{{ __('Produksi') }}</div>
                <div class="text-xs font-bold text-white">{{ number_format($todaySummary['total_production'], 0, ',', '.') }}</div>
            </div>
            <div class="bg-slate-800/60 p-2 rounded-xl">
                <div class="text-[10px] text-slate-400 font-semibold">{{ __('Diperiksa') }}</div>
                <div class="text-xs font-bold text-sky-400">{{ number_format($todaySummary['total_inspected'], 0, ',', '.') }}</div>
            </div>
            <div class="bg-slate-800/60 p-2 rounded-xl">
                <div class="text-[10px] text-slate-400 font-semibold">{{ __('Lulus') }}</div>
                <div class="text-xs font-bold text-emerald-400">{{ number_format($todaySummary['total_ok'], 0, ',', '.') }}</div>
            </div>
            <div class="bg-slate-800/60 p-2 rounded-xl">
                <div class="text-[10px] text-slate-400 font-semibold">{{ __('Reject') }}</div>
                <div class="text-xs font-bold text-rose-400">{{ number_format($todaySummary['total_ng'], 0, ',', '.') }}</div>
            </div>
            <div class="bg-slate-800/60 p-2 rounded-xl">
                <div class="text-[10px] text-slate-400 font-semibold">{{ __('Belum') }}</div>
                <div class="text-xs font-bold text-amber-400">{{ number_format($todaySummary['uninspected'], 0, ',', '.') }}</div>
            </div>
            <div class="bg-slate-800/60 p-2 rounded-xl">
                <div class="text-[10px] text-slate-400 font-semibold">{{ __('Pass Rate') }}</div>
                <div class="text-xs font-bold text-emerald-300">{{ number_format($todaySummary['pass_rate'], 2, ',', '.') }}%</div>
            </div>
        </div>
    </div>

    <!-- CHARTS SECTION (Section 3, 4, 8, 9 - Penataan Rapi 2 Baris Presisi) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        
        <!-- Chart 1: Tracking Produksi & Hasil QC (Section 3 - Luas & Jelas Tanpa Shift) -->
        <div class="lg:col-span-7 bg-white p-5 rounded-2xl border border-slate-200/90 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3 gap-2">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Tracking Produksi & Hasil QC</h3>
                    <p class="text-[11px] text-slate-500">Perbandingan volume harian Produksi, Lulus, Reject, dan Belum Diperiksa</p>
                </div>
                <button type="button" onclick="openChartModal('trend')" class="btn-outline !h-7 !px-2.5 !text-[11px] flex-shrink-0 inline-flex items-center gap-1 hover:text-[#00A3E0] hover:border-blue-300">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span>Lihat Detail</span>
                </button>
            </div>
            <div class="relative w-full h-64">
                <canvas id="trendChartCanvas"></canvas>
            </div>
            <div class="flex items-center justify-center space-x-4 mt-3 pt-2 border-t border-slate-100 text-[11px] font-semibold text-slate-600 flex-wrap gap-y-1">
                <div class="flex items-center space-x-1.5"><span class="w-3 h-3 rounded-full bg-[#00A3E0] inline-block"></span><span>Produksi</span></div>
                <div class="flex items-center space-x-1.5"><span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span><span>Lulus</span></div>
                <div class="flex items-center space-x-1.5"><span class="w-3 h-3 rounded-full bg-rose-500 inline-block"></span><span>Reject</span></div>
                <div class="flex items-center space-x-1.5"><span class="w-3 h-3 rounded-full bg-amber-400 inline-block"></span><span>Belum Diperiksa</span></div>
            </div>
        </div>

        <!-- Chart 2: Perbandingan OK vs Reject (Section 4 - Proporsi Kualitas Donut) -->
        <div class="lg:col-span-5 bg-white p-5 rounded-2xl border border-slate-200/90 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between mb-2 gap-2">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Perbandingan OK vs Reject</h3>
                    <p class="text-[11px] text-slate-500">Proporsi kualitas V-Belt yang sudah diperiksa</p>
                </div>
                <button type="button" onclick="openChartModal('donut')" class="btn-outline !h-7 !px-2.5 !text-[11px] flex-shrink-0 inline-flex items-center gap-1 hover:text-[#00A3E0] hover:border-blue-300">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span>Lihat Detail</span>
                </button>
            </div>
            <div class="relative w-full h-56 flex items-center justify-center">
                <canvas id="donutChartCanvas"></canvas>
                <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                    <span class="text-base sm:text-lg font-black text-slate-900 leading-tight" id="donutCenterCount">
                        {{ number_format($kpi['total_inspected'], 0, ',', '.') }}
                    </span>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Diperiksa</span>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3 pt-2.5 border-t border-slate-100 text-xs font-semibold">
                <div class="p-2.5 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-800">
                    <div class="flex items-center space-x-1.5 text-[11px] font-extrabold">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        <span>Lulus (OK)</span>
                    </div>
                    <div class="text-sm font-black text-emerald-700 mt-1">{{ number_format($kpi['total_ok'], 0, ',', '.') }} pcs</div>
                    <div class="text-[10px] text-emerald-600 font-bold">{{ number_format($kpi['pass_rate'], 1, ',', '.') }}% dari diperiksa</div>
                </div>
                <div class="p-2.5 rounded-xl bg-rose-50 border border-rose-100 text-rose-800">
                    <div class="flex items-center space-x-1.5 text-[11px] font-extrabold">
                        <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                        <span>Reject (NG)</span>
                    </div>
                    <div class="text-sm font-black text-rose-700 mt-1">{{ number_format($kpi['total_ng'], 0, ',', '.') }} pcs</div>
                    <div class="text-[10px] text-rose-600 font-bold">{{ number_format($kpi['reject_rate'], 1, ',', '.') }}% dari diperiksa</div>
                </div>
            </div>
        </div>

        <!-- Chart 3: Reject per Line Produksi (Section 8 - Lebar Proporsional 6 Kolom) -->
        <div class="lg:col-span-6 bg-white p-5 rounded-2xl border border-slate-200/90 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between mb-2 gap-2">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Distribusi Reject per Line</h3>
                    <p class="text-[11px] text-slate-500">Jumlah produk cacat pada setiap line produksi</p>
                </div>
                <button type="button" onclick="openChartModal('line')" class="btn-outline !h-7 !px-2.5 !text-[11px] flex-shrink-0 inline-flex items-center gap-1 hover:text-[#00A3E0] hover:border-blue-300">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span>Detail</span>
                </button>
            </div>
            <div class="relative w-full h-64">
                <canvas id="lineChartCanvas"></canvas>
            </div>
            <div class="text-center text-[11px] text-slate-500 font-medium pt-2 border-t border-slate-100 flex items-center justify-between px-1">
                <span>Evaluasi efisiensi per line</span>
                <span class="font-bold text-[#005B94]">Standar Mutu JIS</span>
            </div>
        </div>

        <!-- Chart 4: Jenis Defect Terbanyak (Section 9 - Lebar Proporsional 6 Kolom) -->
        <div class="lg:col-span-6 bg-white p-5 rounded-2xl border border-slate-200/90 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between mb-2 gap-2">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">5 Jenis Defect Terbanyak</h3>
                    <p class="text-[11px] text-slate-500">Peringkat cacat produk untuk prioritas perbaikan</p>
                </div>
                <button type="button" onclick="openChartModal('defect')" class="btn-outline !h-7 !px-2.5 !text-[11px] flex-shrink-0 inline-flex items-center gap-1 hover:text-[#00A3E0] hover:border-blue-300">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span>Detail</span>
                </button>
            </div>
            <div class="relative w-full h-64">
                <canvas id="defectChartCanvas"></canvas>
            </div>
            <div class="text-center text-[11px] text-slate-500 font-medium pt-2 border-t border-slate-100 flex items-center justify-between px-1">
                <span>Pareto analisis QC</span>
                <span class="font-bold text-rose-600">Fokus Eliminasi Cacat</span>
            </div>
        </div>

    </div>

    <!-- SECTION 8: PERBANDINGAN PRODUKSI (Hari Ini, Minggu Ini, Bulan Ini) -->
    <div id="comparisonSection" class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-sm space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between pb-3.5 border-b border-slate-100 gap-3.5">
            <div class="flex items-center space-x-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center font-bold flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <div class="min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h3 class="text-sm font-bold text-slate-900" id="comparisonTitle">{{ __($comparison['title'] ?? 'Perbandingan Produksi') }}</h3>
                        <span class="text-[11px] font-bold text-blue-700 bg-blue-50 border border-blue-200/80 px-2.5 py-0.5 rounded-full whitespace-nowrap" id="comparisonDateRange">
                            {{ $comparison['current_label'] ?? $comparison['today_date'] }} vs {{ $comparison['previous_label'] ?? $comparison['yesterday_date'] }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5 truncate" id="comparisonSubtitle">{{ __($comparison['subtitle'] ?? 'Evaluasi performa output dan kualitas antar periode') }}</p>
                </div>
            </div>

            <!-- Mode Selector Tabs: Daily / Weekly / Monthly -->
            <div class="inline-flex p-1 bg-slate-100 rounded-xl space-x-1 flex-shrink-0 self-start lg:self-center">
                <button type="button" onclick="switchComparisonMode('daily')" id="btnCompDaily"
                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition whitespace-nowrap {{ ($comparison['current_mode'] ?? 'daily') === 'daily' ? 'bg-[#00A3E0] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-white/70' }}">
                    {{ __('Hari Ini vs Kemarin') }}
                </button>
                <button type="button" onclick="switchComparisonMode('weekly')" id="btnCompWeekly"
                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition whitespace-nowrap {{ ($comparison['current_mode'] ?? 'daily') === 'weekly' ? 'bg-[#00A3E0] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-white/70' }}">
                    {{ __('Minggu Ini vs Minggu Kemarin') }}
                </button>
                <button type="button" onclick="switchComparisonMode('monthly')" id="btnCompMonthly"
                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition whitespace-nowrap {{ ($comparison['current_mode'] ?? 'daily') === 'monthly' ? 'bg-[#00A3E0] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-white/70' }}">
                    {{ __('Bulan Ini vs Bulan Kemarin') }}
                </button>
            </div>
        </div>

        @foreach($comparison['modes'] as $mKey => $mData)
            <div id="comparisonCard_{{ $mKey }}" class="comparison-mode-panel grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 {{ ($comparison['current_mode'] ?? 'daily') === $mKey ? '' : 'hidden' }}">
                <!-- Produksi -->
                <div class="p-4 rounded-xl bg-slate-50/80 border border-slate-200/80 flex flex-col justify-between">
                    <div class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">{{ __('Total Produksi') }}</div>
                    <div class="flex items-center justify-between mt-2.5 gap-2">
                        <div class="flex items-baseline gap-1.5 min-w-0">
                            <span class="text-lg sm:text-xl font-black text-slate-900 whitespace-nowrap leading-none">{{ number_format($mData['production']['current'], 0, ',', '.') }}</span>
                            <span class="text-[10px] text-slate-400 font-semibold whitespace-nowrap">vs {{ number_format($mData['production']['previous'], 0, ',', '.') }}</span>
                        </div>
                        <div class="flex-shrink-0">
                            @if($mData['production']['stat']['direction'] === 'up')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-extrabold bg-emerald-100 text-emerald-800 whitespace-nowrap">
                                    &uarr; {{ $mData['production']['stat']['percent'] }}%
                                </span>
                            @elseif($mData['production']['stat']['direction'] === 'down')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-extrabold bg-rose-100 text-rose-800 whitespace-nowrap">
                                    &darr; {{ $mData['production']['stat']['percent'] }}%
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-extrabold bg-slate-200 text-slate-700 whitespace-nowrap">&rarr; {{ __('Tetap') }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- OK -->
                <div class="p-4 rounded-xl bg-slate-50/80 border border-slate-200/80 flex flex-col justify-between">
                    <div class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">{{ __('Lulus (OK)') }}</div>
                    <div class="flex items-center justify-between mt-2.5 gap-2">
                        <div class="flex items-baseline gap-1.5 min-w-0">
                            <span class="text-lg sm:text-xl font-black text-emerald-600 whitespace-nowrap leading-none">{{ number_format($mData['ok']['current'], 0, ',', '.') }}</span>
                            <span class="text-[10px] text-slate-400 font-semibold whitespace-nowrap">vs {{ number_format($mData['ok']['previous'], 0, ',', '.') }}</span>
                        </div>
                        <div class="flex-shrink-0">
                            @if($mData['ok']['stat']['direction'] === 'up')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-extrabold bg-emerald-100 text-emerald-800 whitespace-nowrap">
                                    &uarr; {{ $mData['ok']['stat']['percent'] }}%
                                </span>
                            @elseif($mData['ok']['stat']['direction'] === 'down')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-extrabold bg-rose-100 text-rose-800 whitespace-nowrap">
                                    &darr; {{ $mData['ok']['stat']['percent'] }}%
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-extrabold bg-slate-200 text-slate-700 whitespace-nowrap">&rarr; {{ __('Tetap') }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Reject -->
                <div class="p-4 rounded-xl bg-slate-50/80 border border-slate-200/80 flex flex-col justify-between">
                    <div class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">{{ __('Reject (NG)') }}</div>
                    <div class="flex items-center justify-between mt-2.5 gap-2">
                        <div class="flex items-baseline gap-1.5 min-w-0">
                            <span class="text-lg sm:text-xl font-black text-rose-600 whitespace-nowrap leading-none">{{ number_format($mData['reject']['current'], 0, ',', '.') }}</span>
                            <span class="text-[10px] text-slate-400 font-semibold whitespace-nowrap">vs {{ number_format($mData['reject']['previous'], 0, ',', '.') }}</span>
                        </div>
                        <div class="flex-shrink-0">
                            @if($mData['reject']['stat']['direction'] === 'up')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-extrabold bg-emerald-100 text-emerald-800 whitespace-nowrap">
                                    &uarr; {{ $mData['reject']['stat']['percent'] }}%
                                </span>
                            @elseif($mData['reject']['stat']['direction'] === 'down')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-extrabold bg-rose-100 text-rose-800 whitespace-nowrap">
                                    &darr; {{ $mData['reject']['stat']['percent'] }}%
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-extrabold bg-slate-200 text-slate-700 whitespace-nowrap">&rarr; {{ __('Tetap') }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Reject Rate -->
                <div class="p-4 rounded-xl bg-slate-50/80 border border-slate-200/80 flex flex-col justify-between">
                    <div class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">{{ __('Reject Rate') }}</div>
                    <div class="flex items-center justify-between mt-2.5 gap-2">
                        <div class="flex items-baseline gap-1.5 min-w-0">
                            <span class="text-lg sm:text-xl font-black text-slate-900 whitespace-nowrap leading-none">{{ number_format($mData['reject_rate']['current'], 2, ',', '.') }}%</span>
                            <span class="text-[10px] text-slate-400 font-semibold whitespace-nowrap">vs {{ number_format($mData['reject_rate']['previous'], 2, ',', '.') }}%</span>
                        </div>
                        <div class="flex-shrink-0">
                            @if($mData['reject_rate']['direction'] === 'up')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-extrabold bg-emerald-100 text-emerald-800 whitespace-nowrap">
                                    &uarr; +{{ number_format(abs($mData['reject_rate']['diff']), 2, ',', '.') }}%
                                </span>
                            @elseif($mData['reject_rate']['direction'] === 'down')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-extrabold bg-rose-100 text-rose-800 whitespace-nowrap">
                                    &darr; -{{ number_format(abs($mData['reject_rate']['diff']), 2, ',', '.') }}%
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-extrabold bg-slate-200 text-slate-700 whitespace-nowrap">&rarr; {{ __('Tetap') }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- DETAIL PRODUKSI HARIAN (Section 6, 7, 12, 13, 17) -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden" id="tableContainer">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-base font-bold text-slate-900">Detail Produksi Harian</h3>
                <p class="text-xs text-slate-500">Rincian data produksi dan evaluasi inspeksi QC per batch lot (Klik Nomor Lot untuk melihat modal detail)</p>
            </div>

            <!-- Export Buttons (Aligned Single Row) -->
            <div class="flex items-center gap-2 flex-wrap sm:flex-nowrap flex-shrink-0">
                <!-- Orientasi PDF Dropdown -->
                <div class="flex items-center bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-1 text-xs">
                    <span class="text-slate-500 mr-1.5 font-medium">Orientasi:</span>
                    <select id="trackingOrientationSelect" onchange="updateTrackingExportLinks()" class="bg-transparent text-slate-800 font-semibold focus:outline-none cursor-pointer">
                        <option value="landscape" {{ request('orientation', 'landscape') === 'landscape' ? 'selected' : '' }}>Landscape</option>
                        <option value="portrait" {{ request('orientation') === 'portrait' ? 'selected' : '' }}>Portrait</option>
                    </select>
                </div>

                <!-- Tombol Print PDF Langsung -->
                <button type="button" onclick="printTrackingPdf()"
                   class="h-8 px-3.5 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-semibold shadow-sm transition inline-flex items-center justify-center gap-1.5 whitespace-nowrap"
                   title="Print Laporan Tracking PDF Langsung">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>Print PDF</span>
                </button>

                <a id="btnTrackingDownloadPdf" href="{{ route('tracking.pdf', array_merge(request()->query(), ['orientation' => request('orientation', 'landscape')])) }}" target="_blank"
                   class="h-8 px-3.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-semibold shadow-sm transition inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Export PDF</span>
                </a>
                <a href="{{ route('tracking.excel', request()->query()) }}"
                   class="h-8 px-3.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold shadow-sm transition inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>Export Excel</span>
                </a>
                <a href="{{ route('tracking.csv', request()->query()) }}"
                   class="h-8 px-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-semibold shadow-sm transition inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    <span>Export CSV</span>
                </a>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto relative">
            <!-- Table loading overlay -->
            <div id="tableLoadingOverlay" class="absolute inset-0 bg-white/70 backdrop-blur-xs flex items-center justify-center hidden z-10">
                <div class="flex items-center space-x-2 bg-white px-4 py-2.5 rounded-xl border border-slate-200 shadow-md">
                    <svg class="w-5 h-5 animate-spin text-[#00A3E0]" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span class="text-xs font-bold text-slate-700">Memperbarui tabel...</span>
                </div>
            </div>

            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="py-3.5 px-4">Tanggal</th>
                        <th class="py-3.5 px-4">Lot Number</th>
                        <th class="py-3.5 px-4">Part Number</th>
                        <th class="py-3.5 px-4">Line</th>
                        <th class="py-3.5 px-4">Shift</th>
                        <th class="py-3.5 px-4 text-right">Total Produksi</th>
                        <th class="py-3.5 px-4 text-right">Diperiksa</th>
                        <th class="py-3.5 px-4 text-right text-emerald-700">OK</th>
                        <th class="py-3.5 px-4 text-right text-rose-700">Reject</th>
                        <th class="py-3.5 px-4 text-right text-amber-700">Belum Diperiksa</th>
                        <th class="py-3.5 px-4 text-right">Pass Rate</th>
                        <th class="py-3.5 px-4 text-right">Reject Rate</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-800" id="recordsTableBody">
                    @forelse($records as $row)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-4 font-semibold whitespace-nowrap">
                                {{ format_app_date($row->production_date) }}
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <button type="button" onclick="openLotModal('{{ $row->lot_number }}')"
                                        class="font-mono font-extrabold text-[#00A3E0] hover:text-blue-800 hover:underline flex items-center space-x-1"
                                        title="Klik untuk melihat detail Lot">
                                    <span>{{ $row->lot_number }}</span>
                                    <svg class="w-3 h-3 text-blue-400 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </button>
                            </td>
                            <td class="py-3.5 px-4 font-extrabold text-slate-900 whitespace-nowrap">
                                {{ $row->part_number }}
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                    {{ $row->production_line }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap font-semibold text-slate-600">
                                {{ $row->shift ?? 'Shift 1' }}
                            </td>
                            <td class="py-3.5 px-4 text-right font-bold whitespace-nowrap">
                                {{ number_format($row->quantity, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-right font-bold text-sky-700 whitespace-nowrap">
                                {{ number_format($row->row_inspected, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-right font-bold text-emerald-600 whitespace-nowrap">
                                {{ number_format($row->row_ok, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                @if($row->row_ng > 0)
                                    <button onclick="openRejectDetailsModal('{{ $row->lot_number }}', '{{ $row->part_number }}')"
                                            class="font-black text-rose-600 hover:text-rose-800 underline transition"
                                            title="Klik untuk melihat rincian reject">
                                        {{ number_format($row->row_ng, 0, ',', '.') }}
                                    </button>
                                @else
                                    <span class="text-slate-400">0</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right font-bold text-amber-600 whitespace-nowrap">
                                {{ number_format($row->row_uninspected, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold {{ $row->row_pass_rate >= 95 ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ number_format($row->row_pass_rate, 2, ',', '.') }}%
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold {{ $row->row_reject_rate > $rejectThreshold ? 'bg-rose-100 text-rose-700 font-black' : 'bg-slate-100 text-slate-700' }}">
                                    {{ number_format($row->row_reject_rate, 2, ',', '.') }}%
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black {{ ($row->row_status ?? 'Selesai') === 'Selesai' ? 'bg-emerald-100 text-emerald-800' : (($row->row_status ?? '') === 'Sedang Inspeksi' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800') }}">
                                    {{ $row->row_status ?? 'Selesai' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="13" class="py-14 text-center text-slate-500 font-medium bg-slate-50/50">
                                <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mx-auto mb-3 border border-amber-200">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                </div>
                                <h4 class="text-sm font-bold text-slate-800">Tidak ada data produksi pada tanggal ini.</h4>
                                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Silakan pilih tanggal lain atau kembali ke filter hari ini.</p>
                                <div class="mt-4">
                                    <a href="{{ route('tracking.index', ['date' => 'today']) }}" class="inline-flex items-center space-x-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition shadow-md shadow-blue-600/20">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                                        <span>Kembali ke Hari Ini</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($records->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $records->links() }}
            </div>
        @endif
    </div>

    <!-- Footer Information Box & Live Sync Status -->
    <div class="p-4 bg-sky-50/70 border border-sky-200/80 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
        <div class="flex items-center space-x-2.5 text-[#003B64]">
            <svg class="w-5 h-5 text-[#00A3E0] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="font-medium">
                <strong>Informasi:</strong> Data tracking diambil dari hasil produksi dan hasil inspeksi QC. Barang reject yang diberi tindakan "DIBUANG" otomatis masuk ke Data Reject.
            </span>
        </div>
        <div class="flex items-center space-x-2 text-slate-500 font-semibold self-end sm:self-center">
            <button onclick="refreshTrackingData()" class="p-1.5 hover:bg-white rounded-lg text-[#00A3E0] hover:text-blue-800 transition" title="Refresh Data Sekarang">
                <svg class="w-4 h-4" id="refreshIcon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            </button>
            <span class="text-[11px]">Terakhir diperbarui: <span id="lastUpdatedTime">{{ now()->translatedFormat('d M Y H:i') }}</span></span>
        </div>
    </div>

</div>

<!-- ============================================================ -->
<!-- MODAL 1: DETAIL REJECT (Section 9) -->
<!-- ============================================================ -->
<div id="rejectModal" class="fixed inset-0 bg-slate-900/60 z-50 hidden flex items-start justify-center p-3 sm:p-4 pt-4 sm:pt-8 backdrop-blur-sm transition-opacity overflow-y-auto">
    <div class="bg-white rounded-2xl max-w-4xl w-full max-h-[88vh] flex flex-col shadow-2xl border border-slate-200 overflow-hidden animate-fade-in my-auto sm:my-0">
        
        <div class="p-4 sm:p-5 border-b border-slate-200 bg-rose-50/50 flex items-center justify-between flex-shrink-0">
            <div class="flex items-center space-x-3">
                <div class="w-9 h-9 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center font-bold flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Rincian Barang Reject (NG)</h3>
                    <p class="text-xs text-slate-500">Detail defect, alasan, dan tindakan barang cacat yang tercatat</p>
                </div>
            </div>
            <button onclick="closeRejectModal()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition">
                &times;
            </button>
        </div>

        <div class="p-5 overflow-y-auto flex-1">
            <div id="rejectModalLoading" class="py-12 text-center text-slate-400">
                <svg class="w-8 h-8 animate-spin mx-auto text-[#00A3E0] mb-2" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                <span>Memuat detail reject...</span>
            </div>

            <div id="rejectModalContent" class="hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider text-[10px]">
                            <tr>
                                <th class="py-3 px-3">Kode Ins.</th>
                                <th class="py-3 px-3">Part Number</th>
                                <th class="py-3 px-3">Lot</th>
                                <th class="py-3 px-3">Line</th>
                                <th class="py-3 px-3 text-right">Jumlah Reject</th>
                                <th class="py-3 px-3">Defect</th>
                                <th class="py-3 px-3">Alasan Reject</th>
                                <th class="py-3 px-3">Tindakan</th>
                                <th class="py-3 px-3">Inspector</th>
                                <th class="py-3 px-3">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody id="rejectModalTableBody" class="divide-y divide-slate-100 text-slate-800">
                            <!-- Populated via JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="p-4 border-t border-slate-200 bg-slate-50 flex items-center justify-between">
            <span class="text-xs text-slate-500 font-medium" id="rejectModalSummary">0 item reject</span>
            <div class="flex items-center space-x-2">
                <a href="{{ route('discarded-stocks.index') }}" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-xl shadow-sm transition flex items-center space-x-1.5">
                    <span>Buka Dashboard Data Reject</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
                <button type="button" onclick="closeRejectModal()" class="px-4 py-2 bg-white hover:bg-slate-100 text-slate-700 text-xs font-semibold rounded-xl border border-slate-200 transition">
                    Tutup
                </button>
            </div>
        </div>

    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL 2: CATAT PRODUKSI HARIAN (Section 12) -->
<!-- ============================================================ -->
<div id="productionModal" class="fixed inset-0 bg-slate-900/60 z-50 hidden flex items-start justify-center p-3 sm:p-4 pt-4 sm:pt-8 backdrop-blur-sm transition-opacity overflow-y-auto">
    <div class="bg-white rounded-2xl max-w-lg w-full max-h-[88vh] flex flex-col shadow-2xl border border-slate-200 overflow-hidden animate-fade-in my-auto sm:my-0">
        
        <div class="p-4 sm:p-5 border-b border-slate-200 bg-blue-50/50 flex items-center justify-between flex-shrink-0">
            <div class="flex items-center space-x-3">
                <div class="w-9 h-9 rounded-xl bg-blue-100 text-[#00A3E0] flex items-center justify-center font-bold flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Catat Total Produksi V-Belt</h3>
                    <p class="text-xs text-slate-500">Catat jumlah output produksi harian untuk dipantau dengan hasil QC</p>
                </div>
            </div>
            <button onclick="closeProductionModal()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition">
                &times;
            </button>
        </div>

        <form action="{{ route('tracking.production.store') }}" method="POST" class="p-4 sm:p-5 space-y-4 overflow-y-auto flex-1">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Produksi *</label>
                    <input type="date" name="production_date" value="{{ now()->toDateString() }}" required
                           class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#00A3E0]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Lot *</label>
                    <input type="text" name="lot_number" placeholder="Contoh: L260926-07" required
                           class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#00A3E0]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Part Number *</label>
                    <select name="part_number" required class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#00A3E0]">
                        <option value="">Pilih Part Number</option>
                        @foreach($parts as $part)
                            <option value="{{ $part->part_number }}">{{ $part->part_number }} - {{ $part->product_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Line Produksi *</label>
                    <select name="production_line" required class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#00A3E0]">
                        <option value="">Pilih Line Produksi</option>
                        @foreach($lines as $line)
                            <option value="{{ $line }}">{{ $line }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Shift Produksi *</label>
                    <select name="shift" required class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#00A3E0]">
                        <option value="Shift 1">Shift 1</option>
                        <option value="Shift 2">Shift 2</option>
                        <option value="Shift 3">Shift 3</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Total Jumlah Produksi (pcs) *</label>
                <input type="number" name="quantity" min="1" placeholder="Contoh: 3000" required
                       class="w-full px-3 py-2 text-xs font-bold bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#00A3E0]">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Tambahan</label>
                <textarea name="notes" rows="2" placeholder="Catatan shift atau spesifikasi tambahan..."
                          class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#00A3E0]"></textarea>
            </div>

            <div class="flex items-center justify-end space-x-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeProductionModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl shadow-md shadow-blue-600/20 transition flex items-center space-x-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Simpan Produksi</span>
                </button>
            </div>
        </form>

    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL 3: LIHAT DETAIL GRAFIK DATA (Chart Inspection Modal)   -->
<!-- ============================================================ -->
<div id="chartDetailModal" class="fixed inset-0 bg-slate-900/60 z-50 hidden flex items-start justify-center p-3 sm:p-4 pt-4 sm:pt-8 backdrop-blur-sm transition-opacity overflow-y-auto">
    <div class="bg-white rounded-2xl max-w-4xl w-full max-h-[88vh] flex flex-col shadow-2xl border border-slate-200 overflow-hidden animate-fade-in my-auto sm:my-0">
        
        <div class="p-4 sm:p-5 border-b border-slate-200 bg-slate-50 flex items-center justify-between flex-shrink-0">
            <div class="flex items-center space-x-3">
                <div class="w-9 h-9 rounded-xl bg-blue-100 text-[#00A3E0] flex items-center justify-center font-bold flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900" id="chartModalTitle">Detail Grafik</h3>
                    <p class="text-xs text-slate-500" id="chartModalSubtitle">Visualisasi resolusi tinggi dan rincian tabel angka data aktual</p>
                </div>
            </div>
            <button onclick="closeChartModal()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200/60 flex items-center justify-center transition">
                &times;
            </button>
        </div>

        <div class="p-6 overflow-y-auto flex-1 space-y-6">
            <!-- Expanded Canvas Container -->
            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200">
                <div class="relative w-full h-80">
                    <canvas id="chartModalCanvas"></canvas>
                </div>
            </div>

            <!-- Tabular Breakdown of Chart Data -->
            <div>
                <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-2 flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-[#00A3E0]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Rincian Angka & Persentase Data</span>
                </h4>
                <div class="overflow-x-auto rounded-xl border border-slate-200">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-100 text-slate-700 font-bold uppercase tracking-wider text-[10px]" id="chartModalTableHead">
                            <!-- Populated dynamically -->
                        </thead>
                        <tbody id="chartModalTableBody" class="divide-y divide-slate-100 bg-white">
                            <!-- Populated dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="p-4 border-t border-slate-200 bg-slate-50 flex items-center justify-end flex-shrink-0">
                <button type="button" onclick="closeChartModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL 4: DETAIL LOT NUMBER (Section 13)                      -->
<!-- ============================================================ -->
<div id="lotModal" class="fixed inset-0 bg-slate-900/60 z-50 hidden flex items-start justify-center p-3 sm:p-4 pt-4 sm:pt-8 backdrop-blur-sm transition-opacity overflow-y-auto">
    <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[88vh] flex flex-col shadow-2xl border border-slate-200 overflow-hidden animate-fade-in my-auto sm:my-0">
        
        <div class="p-4 sm:p-5 border-b border-slate-200 bg-blue-50/50 flex items-center justify-between flex-shrink-0">
            <div class="flex items-center space-x-3">
                <div class="w-9 h-9 rounded-xl bg-blue-100 text-[#00A3E0] flex items-center justify-center font-bold flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Detail Batch Lot: <span id="lotModalTitle" class="font-mono text-blue-700">-</span></h3>
                    <p class="text-xs text-slate-500">Informasi komprehensif batch produksi, riwayat inspeksi, dan hasil kualitas QC</p>
                </div>
            </div>
            <button onclick="closeLotModal()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition">
                &times;
            </button>
        </div>

        <div class="p-5 overflow-y-auto flex-1">
            <div id="lotModalLoading" class="py-12 text-center text-slate-400">
                <svg class="w-8 h-8 animate-spin mx-auto text-[#00A3E0] mb-2" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                <span>Memuat data Lot...</span>
            </div>

            <div id="lotModalContent" class="hidden space-y-4">
                <!-- Lot Summary Info Grid -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 bg-slate-50 p-4 rounded-xl border border-slate-200">
                    <div>
                        <div class="text-[10px] text-slate-400 uppercase font-bold">Tanggal Produksi</div>
                        <div class="text-xs font-bold text-slate-800 mt-0.5" id="lotModalDate">-</div>
                    </div>
                    <div>
                        <div class="text-[10px] text-slate-400 uppercase font-bold">Part Number</div>
                        <div class="text-xs font-bold text-blue-700 mt-0.5" id="lotModalPart">-</div>
                    </div>
                    <div>
                        <div class="text-[10px] text-slate-400 uppercase font-bold">Line Produksi</div>
                        <div class="text-xs font-bold text-slate-800 mt-0.5" id="lotModalLine">-</div>
                    </div>
                    <div>
                        <div class="text-[10px] text-slate-400 uppercase font-bold">Shift</div>
                        <div class="text-xs font-bold text-slate-800 mt-0.5" id="lotModalShift">-</div>
                    </div>
                    <div>
                        <div class="text-[10px] text-slate-400 uppercase font-bold">Total Produksi</div>
                        <div class="text-xs font-black text-slate-900 mt-0.5" id="lotModalQty">-</div>
                    </div>
                    <div>
                        <div class="text-[10px] text-slate-400 uppercase font-bold">Lulus (OK)</div>
                        <div class="text-xs font-black text-emerald-600 mt-0.5" id="lotModalOk">-</div>
                    </div>
                    <div>
                        <div class="text-[10px] text-slate-400 uppercase font-bold">Reject (NG)</div>
                        <div class="text-xs font-black text-rose-600 mt-0.5" id="lotModalNg">-</div>
                    </div>
                    <div>
                        <div class="text-[10px] text-slate-400 uppercase font-bold">Belum Diperiksa</div>
                        <div class="text-xs font-black text-amber-600 mt-0.5" id="lotModalUnins">-</div>
                    </div>
                    <div>
                        <div class="text-[10px] text-slate-400 uppercase font-bold">Pass Rate</div>
                        <div class="text-xs font-black text-emerald-700 mt-0.5" id="lotModalPassRate">-</div>
                    </div>
                    <div>
                        <div class="text-[10px] text-slate-400 uppercase font-bold">Reject Rate</div>
                        <div class="text-xs font-black text-rose-700 mt-0.5" id="lotModalRejectRate">-</div>
                    </div>
                    <div>
                        <div class="text-[10px] text-slate-400 uppercase font-bold">Inspector</div>
                        <div class="text-xs font-bold text-slate-800 mt-0.5 truncate" id="lotModalInspector">-</div>
                    </div>
                    <div>
                        <div class="text-[10px] text-slate-400 uppercase font-bold">Status Batch</div>
                        <div class="text-xs font-black mt-0.5" id="lotModalStatus">-</div>
                    </div>
                </div>

                <!-- Defect Breakdown in this Lot -->
                <div class="bg-rose-50/50 p-3.5 rounded-xl border border-rose-200">
                    <div class="text-[11px] font-bold text-rose-800 flex items-center space-x-1.5">
                        <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span>Temuan Defect:</span>
                    </div>
                    <div class="text-xs text-rose-900 mt-1 font-semibold" id="lotModalDefects">-</div>
                </div>

                <!-- Inspections list table -->
                <div>
                    <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Riwayat Transaksi QC</h4>
                    <div class="overflow-x-auto rounded-xl border border-slate-200">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-600 font-bold uppercase text-[10px] border-b border-slate-200">
                                <tr>
                                    <th class="py-2 px-3">Kode Ins.</th>
                                    <th class="py-2 px-3">Tanggal</th>
                                    <th class="py-2 px-3 text-right">OK</th>
                                    <th class="py-2 px-3 text-right">NG</th>
                                    <th class="py-2 px-3">Defect</th>
                                    <th class="py-2 px-3">Inspector</th>
                                    <th class="py-2 px-3">Status</th>
                                </tr>
                            </thead>
                            <tbody id="lotModalInspectionsBody" class="divide-y divide-slate-100">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-4 border-t border-slate-200 bg-slate-50 flex items-center justify-end">
            <button type="button" onclick="closeLotModal()" class="btn-outline">
                Tutup
            </button>
        </div>

    </div>
</div>

@push('scripts')
<script>
    function updateTrackingExportLinks() {
        const orientation = document.getElementById('trackingOrientationSelect').value;
        const baseParams = new URLSearchParams(window.location.search);
        baseParams.set('orientation', orientation);
        const newUrl = `{{ route('tracking.pdf') }}?` + baseParams.toString();
        
        const btn = document.getElementById('btnTrackingDownloadPdf');
        if (btn) btn.href = newUrl;
    }

    function printTrackingPdf() {
        const orientation = document.getElementById('trackingOrientationSelect').value;
        const params = new URLSearchParams(window.location.search);
        params.set('orientation', orientation);
        params.set('action', 'print');
        window.open(`{{ route('tracking.pdf') }}?` + params.toString(), '_blank');
    }

    // --- Chart Data from Backend ---
    const trendData = @json($trendChart);
    const donutData = @json($donutChart);
    const lineChartData = @json($lineChart);
    const defectChartData = @json($defectChart);

    let trendChartInstance = null;
    let donutChartInstance = null;
    let lineChartInstance = null;
    let defectChartInstance = null;
    let fpPicker = null;

    document.addEventListener('DOMContentLoaded', () => {
        if (typeof Chart !== 'undefined') {
            Chart.defaults.plugins.tooltip.animation = { duration: 250 };
            Chart.defaults.hover = { mode: 'nearest', intersect: true, animationDuration: 300 };
        }
        initCharts();
        initDateRangePicker();

        // Listen for custom date changes
        const sInput = document.getElementById('startDateInput');
        const eInput = document.getElementById('endDateInput');
        const filterForm = document.getElementById('filterForm');

        if (sInput) {
            sInput.addEventListener('change', () => {
                document.getElementById('periodInput').value = 'custom';
                document.getElementById('dateInput').value = '';
            });
        }
        if (eInput) {
            eInput.addEventListener('change', () => {
                document.getElementById('periodInput').value = 'custom';
                document.getElementById('dateInput').value = '';
            });
        }
        if (filterForm) {
            filterForm.addEventListener('submit', () => {
                const s = sInput ? sInput.value : '';
                const e = eInput ? eInput.value : '';
                const p = document.getElementById('periodInput').value;
                if (s && e && p !== 'today' && p !== 'yesterday' && p !== 'all') {
                    document.getElementById('periodInput').value = 'custom';
                    document.getElementById('dateInput').value = '';
                }
            });
        }
        // Setup 30s auto-refresh polling (Section 15: Tracking Real-Time)
        setInterval(refreshTrackingData, 30000);
    });

    function initDateRangePicker() {
        if (typeof flatpickr !== 'undefined') {
            const startVal = '{{ $startDate }}';
            const endVal = '{{ $endDate }}';
            fpPicker = flatpickr('#trackingDateRange', {
                mode: 'range',
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: 'j M Y',
                defaultDate: [startVal, endVal],
                locale: typeof flatpickr.l10ns !== 'undefined' && flatpickr.l10ns.id ? flatpickr.l10ns.id : 'default',
                onClose: function(selectedDates, dateStr, instance) {
                    if (selectedDates.length === 2) {
                        const s = instance.formatDate(selectedDates[0], 'Y-m-d');
                        const e = instance.formatDate(selectedDates[1], 'Y-m-d');
                        document.getElementById('hiddenStartDate').value = s;
                        document.getElementById('hiddenEndDate').value = e;
                        document.getElementById('periodInput').value = 'custom';
                        document.getElementById('filterForm').submit();
                    }
                }
            });
        }
    }

    function openDatePicker() {
        const sInput = document.getElementById('startDateInput');
        if (sInput) {
            document.getElementById('periodInput').value = 'custom';
            document.getElementById('dateInput').value = '';
            if (typeof sInput.showPicker === 'function') {
                sInput.showPicker();
            } else {
                sInput.focus();
            }
        }
    }

    function initCharts() {
        // 1. Line/Bar Trend Chart: Produksi vs Hasil QC (Animation: 800-1200ms)
        const ctxTrend = document.getElementById('trendChartCanvas').getContext('2d');
        trendChartInstance = new Chart(ctxTrend, {
            type: 'line',
            data: {
                labels: trendData.labels,
                datasets: [
                    {
                        label: 'Produksi',
                        data: trendData.production,
                        borderColor: '#00A3E0',
                        backgroundColor: 'rgba(0, 163, 224, 0.1)',
                        fill: true,
                        tension: 0.35,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        borderWidth: 2.5
                    },
                    {
                        label: 'Lulus',
                        data: trendData.ok,
                        borderColor: '#10B981',
                        backgroundColor: 'transparent',
                        tension: 0.35,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        borderWidth: 2.5
                    },
                    {
                        label: 'Reject',
                        data: trendData.ng,
                        borderColor: '#EF4444',
                        backgroundColor: 'transparent',
                        tension: 0.35,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        borderWidth: 2.5
                    },
                    {
                        label: 'Belum Diperiksa',
                        data: trendData.uninspected,
                        borderColor: '#F59E0B',
                        backgroundColor: 'transparent',
                        tension: 0.35,
                        pointRadius: 3,
                        borderDash: [4, 4],
                        borderWidth: 2
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: { padding: { top: 8, right: 8, bottom: 4, left: 4 } },
                interaction: { mode: 'index', intersect: false },
                animation: { duration: 1000, easing: 'easeInOutQuart' },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        padding: 10,
                        backgroundColor: '#003B64',
                        cornerRadius: 8,
                        callbacks: {
                            title: (items) => `Periode: ${items[0]?.label || '-'}`,
                            label: (ctx) => ` ${ctx.dataset.label}: ${new Intl.NumberFormat('id-ID').format(ctx.raw)} pcs`,
                            afterBody: (items) => {
                                const prod = items[0]?.raw || 0;
                                const ok = items[1]?.raw || 0;
                                const ng = items[2]?.raw || 0;
                                const rate = prod > 0 ? ((ok / prod) * 100).toFixed(1) : '0.0';
                                return `Pass Rate: ${rate}% (Lulus: ${new Intl.NumberFormat('id-ID').format(ok)} pcs, Reject: ${new Intl.NumberFormat('id-ID').format(ng)} pcs)`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#E2E8F0' },
                        ticks: {
                            color: '#475569',
                            font: { size: 10, weight: '600' },
                            padding: 6,
                            callback: (v) => v >= 1000 ? (v / 1000) + 'k' : v
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            color: '#475569',
                            font: { size: 10, weight: '600' }
                        }
                    }
                }
            }
        });

        // 2. Donut Chart: OK vs Reject
        const ctxDonut = document.getElementById('donutChartCanvas').getContext('2d');
        donutChartInstance = new Chart(ctxDonut, {
            type: 'doughnut',
            data: {
                labels: donutData.labels,
                datasets: [{
                    data: donutData.data,
                    backgroundColor: ['#10B981', '#EF4444'],
                    borderWidth: 3,
                    borderColor: '#FFFFFF',
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: { padding: 6 },
                cutout: '72%',
                animation: { duration: 1100, easing: 'easeInOutQuart' },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0F172A',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: (ctx) => {
                                const val = ctx.raw;
                                const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                const pct = total > 0 ? ((val / total) * 100).toFixed(2) : 0;
                                return ` ${ctx.label}: ${new Intl.NumberFormat('id-ID').format(val)} pcs (${pct}%)`;
                            },
                            afterLabel: (ctx) => {
                                return ctx.dataIndex === 0
                                    ? ' Keterangan: Memenuhi standar mutu JIS K 6323 (Siap Distribusi)'
                                    : ' Keterangan: Cacat spesifikasi fisik (Tindakan: DIBUANG)';
                            }
                        }
                    }
                }
            }
        });

        // 3. Bar Chart: Reject per Line Produksi
        const ctxLine = document.getElementById('lineChartCanvas').getContext('2d');
        lineChartInstance = new Chart(ctxLine, {
            type: 'bar',
            data: {
                labels: lineChartData.labels,
                datasets: [{
                    data: lineChartData.data,
                    backgroundColor: '#00A3E0',
                    hoverBackgroundColor: '#008ec3',
                    borderRadius: 6,
                    maxBarThickness: 32
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: { padding: { top: 6, right: 6, bottom: 4, left: 4 } },
                interaction: { mode: 'index', intersect: false },
                animation: { duration: 900, easing: 'easeInOutQuart' },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#003B64',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            title: (items) => `Line Produksi: ${items[0]?.label || '-'}`,
                            label: (ctx) => ` Total Reject: ${new Intl.NumberFormat('id-ID').format(ctx.raw)} pcs`,
                            afterLabel: () => ' Keterangan: Distribusi cacat pada jalur produksi'
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#E2E8F0' },
                        ticks: {
                            color: '#475569',
                            font: { size: 10, weight: '600' },
                            padding: 4
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            color: '#1E293B',
                            font: { size: 10, weight: '700' },
                            maxRotation: 0,
                            minRotation: 0
                        }
                    }
                }
            }
        });

        // 4. Bar Chart: Jenis Defect Terbanyak (Label lurus 0° & ringkas, detail lengkap di hover tooltip)
        const ctxDefect = document.getElementById('defectChartCanvas').getContext('2d');
        const fullTrackingDefectLabels = [...defectChartData.labels];
        const shortenTrackDefect = (label, maxLen = 10) => {
            if (!label) return '-';
            let txt = String(label).trim();
            if (txt.includes(',')) {
                const parts = txt.split(',').map(s => s.trim()).filter(Boolean);
                txt = parts.length > 1 ? `${parts[0]} (+${parts.length - 1})` : parts[0];
            }
            return txt.length > maxLen ? txt.slice(0, maxLen - 1).trim() + '…' : txt;
        };
        const trackDefectTotal = defectChartData.data.reduce((a, b) => a + Number(b || 0), 0) || 1;
        defectChartInstance = new Chart(ctxDefect, {
            type: 'bar',
            data: {
                labels: fullTrackingDefectLabels.map(l => shortenTrackDefect(l, 10)),
                datasets: [{
                    data: defectChartData.data,
                    backgroundColor: '#EF4444',
                    hoverBackgroundColor: '#B91C1C',
                    borderRadius: 6,
                    maxBarThickness: 32
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: { padding: { top: 6, right: 6, bottom: 4, left: 4 } },
                interaction: { mode: 'index', intersect: false },
                animation: { duration: 900, easing: 'easeInOutQuart' },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#003B64',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            title: (items) => `Jenis Defect: ${fullTrackingDefectLabels[items[0]?.dataIndex ?? 0] || '-'}`,
                            label: (ctx) => {
                                const val = Number(ctx.raw || 0);
                                const pct = ((val / trackDefectTotal) * 100).toFixed(1);
                                return ` Jumlah: ${new Intl.NumberFormat('id-ID').format(val)} pcs (${pct}%)`;
                            },
                            afterLabel: () => ' Keterangan: Frekuensi cacat mutu ditemukan'
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#E2E8F0' },
                        ticks: {
                            color: '#475569',
                            font: { size: 10, weight: '600' },
                            padding: 4
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            color: '#1E293B',
                            font: { size: 10, weight: '700' },
                            maxRotation: 0,
                            minRotation: 0,
                            autoSkip: false
                        }
                    }
                }
            }
        });
    }

    // Set Quick Date filter ('today', 'yesterday', 'all')
    function setQuickDate(preset) {
        document.getElementById('periodInput').value = preset;
        document.getElementById('dateInput').value = preset;
        if (preset === 'today' || preset === 'yesterday' || preset === 'all') {
            document.getElementById('startDateInput').value = '';
            document.getElementById('endDateInput').value = '';
        }
        document.getElementById('filterForm').submit();
    }

    // Toggle Comparison Section (Section 8)
    function toggleComparisonSection() {
        const sec = document.getElementById('comparisonSection');
        if (sec) {
            sec.classList.toggle('hidden');
            if (!sec.classList.contains('hidden')) {
                sec.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }
    }

    // Switch Comparison Mode (Daily, Weekly, Monthly)
    const comparisonMeta = {
        daily: {
            title: @json(__('Perbandingan Produksi: Hari Ini vs Kemarin')),
            subtitle: @json(__('Evaluasi performa output dan kualitas antar dua hari kerja berturut-turut')),
            range: @json(($comparison['modes']['daily']['current_label'] ?? '') . ' vs ' . ($comparison['modes']['daily']['previous_label'] ?? ''))
        },
        weekly: {
            title: @json(__('Perbandingan Produksi: Minggu Ini vs Minggu Kemarin')),
            subtitle: @json(__('Evaluasi performa output dan kualitas antar dua minggu berturut-turut')),
            range: @json(($comparison['modes']['weekly']['current_label'] ?? '') . ' vs ' . ($comparison['modes']['weekly']['previous_label'] ?? ''))
        },
        monthly: {
            title: @json(__('Perbandingan Produksi: Bulan Ini vs Bulan Kemarin')),
            subtitle: @json(__('Evaluasi performa output dan kualitas antar dua bulan berturut-turut')),
            range: @json(($comparison['modes']['monthly']['current_label'] ?? '') . ' vs ' . ($comparison['modes']['monthly']['previous_label'] ?? ''))
        }
    };

    function switchComparisonMode(mode) {
        ['daily', 'weekly', 'monthly'].forEach(m => {
            const panel = document.getElementById('comparisonCard_' + m);
            const btn = document.getElementById('btnComp' + m.charAt(0).toUpperCase() + m.slice(1));
            if (panel) {
                if (m === mode) {
                    panel.classList.remove('hidden');
                } else {
                    panel.classList.add('hidden');
                }
            }
            if (btn) {
                if (m === mode) {
                    btn.className = 'px-3 py-1.5 rounded-lg text-xs font-bold transition bg-[#00A3E0] text-white shadow-sm';
                } else {
                    btn.className = 'px-3 py-1.5 rounded-lg text-xs font-bold transition text-slate-600 hover:text-slate-900 hover:bg-white/70';
                }
            }
        });

        if (comparisonMeta[mode]) {
            const titleEl = document.getElementById('comparisonTitle');
            const subEl = document.getElementById('comparisonSubtitle');
            const rangeEl = document.getElementById('comparisonDateRange');
            if (titleEl) titleEl.textContent = comparisonMeta[mode].title;
            if (subEl) subEl.textContent = comparisonMeta[mode].subtitle;
            if (rangeEl) rangeEl.textContent = comparisonMeta[mode].range;
        }
    }

    // Modal Catat Produksi
    function openProductionModal() {
        document.getElementById('productionModal').classList.remove('hidden');
    }
    function closeProductionModal() {
        document.getElementById('productionModal').classList.add('hidden');
    }

    // Modal Detail Lot Number (Section 13)
    function openLotModal(lotNumber) {
        const modal = document.getElementById('lotModal');
        const loading = document.getElementById('lotModalLoading');
        const content = document.getElementById('lotModalContent');
        const titleEl = document.getElementById('lotModalTitle');

        if (!modal || !lotNumber) return;

        titleEl.textContent = lotNumber;
        modal.classList.remove('hidden');
        loading.classList.remove('hidden');
        content.classList.add('hidden');

        fetch(`{{ route('tracking.lot-details') }}?lot_number=${encodeURIComponent(lotNumber)}`)
            .then(res => res.json())
            .then(data => {
                loading.classList.add('hidden');
                if (!data.success) {
                    alert(data.message || 'Data Lot tidak ditemukan');
                    closeLotModal();
                    return;
                }

                content.classList.remove('hidden');
                const lot = data.lot;
                const numFormat = new Intl.NumberFormat('id-ID');

                document.getElementById('lotModalDate').textContent = lot.production_date;
                document.getElementById('lotModalPart').textContent = lot.part_number;
                document.getElementById('lotModalLine').textContent = lot.line;
                document.getElementById('lotModalShift').textContent = lot.shift;
                document.getElementById('lotModalQty').textContent = numFormat.format(lot.quantity) + ' pcs';
                document.getElementById('lotModalOk').textContent = numFormat.format(lot.ok) + ' pcs';
                document.getElementById('lotModalNg').textContent = numFormat.format(lot.ng) + ' pcs';
                document.getElementById('lotModalUnins').textContent = numFormat.format(lot.uninspected) + ' pcs';
                document.getElementById('lotModalPassRate').textContent = lot.pass_rate.toFixed(2) + '%';
                document.getElementById('lotModalRejectRate').textContent = lot.reject_rate.toFixed(2) + '%';
                document.getElementById('lotModalInspector').textContent = lot.inspectors || '-';

                const statusEl = document.getElementById('lotModalStatus');
                statusEl.textContent = lot.status;
                if (lot.status === 'Selesai') {
                    statusEl.className = 'text-xs font-black text-emerald-600 mt-0.5';
                } else if (lot.status === 'Sedang Inspeksi') {
                    statusEl.className = 'text-xs font-black text-[#00A3E0] mt-0.5';
                } else {
                    statusEl.className = 'text-xs font-black text-amber-600 mt-0.5';
                }

                // Defects summary
                const defEl = document.getElementById('lotModalDefects');
                if (data.defect_summary && data.defect_summary.length > 0) {
                    defEl.innerHTML = data.defect_summary.map(d => `<span class="inline-block mr-2 px-2 py-0.5 rounded bg-rose-100 text-rose-800 text-[11px] font-bold">${d.defect}: ${d.count} pcs</span>`).join('');
                } else {
                    defEl.textContent = 'Tidak ada defect tercatat (100% OK)';
                }

                // Inspection history rows
                const tbody = document.getElementById('lotModalInspectionsBody');
                tbody.innerHTML = '';
                if (!data.inspections || data.inspections.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="7" class="py-4 text-center text-slate-400">Belum ada riwayat inspeksi QC untuk lot ini.</td></tr>';
                } else {
                    data.inspections.forEach(ins => {
                        const tr = document.createElement('tr');
                        tr.className = 'hover:bg-slate-50 transition';
                        tr.innerHTML = `
                            <td class="py-2.5 px-3 font-mono font-bold text-blue-700">${ins.inspection_code}</td>
                            <td class="py-2.5 px-3 whitespace-nowrap text-slate-600">${ins.inspection_date}</td>
                            <td class="py-2.5 px-3 text-right font-bold text-emerald-600">${numFormat.format(ins.ok_quantity)}</td>
                            <td class="py-2.5 px-3 text-right font-bold text-rose-600">${numFormat.format(ins.ng_quantity)}</td>
                            <td class="py-2.5 px-3"><span class="px-1.5 py-0.5 rounded text-[10px] font-bold ${ins.defect !== '-' ? 'bg-rose-50 text-rose-700' : 'bg-slate-100 text-slate-500'}">${ins.defect}</span></td>
                            <td class="py-2.5 px-3 text-slate-700">${ins.inspector}</td>
                            <td class="py-2.5 px-3"><span class="px-2 py-0.5 rounded text-[10px] font-bold ${ins.status === 'OK' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800'}">${ins.status}</span></td>
                        `;
                        tbody.appendChild(tr);
                    });
                }
            })
            .catch(err => {
                loading.classList.add('hidden');
                alert('Gagal mengambil data Lot: ' + err.message);
                closeLotModal();
            });
    }

    function closeLotModal() {
        const modal = document.getElementById('lotModal');
        if (modal) modal.classList.add('hidden');
    }

    // Modal Detail Reject (Section 9)
    function openRejectDetailsModal(lotNumber = '', partNumber = '') {
        const modal = document.getElementById('rejectModal');
        const loading = document.getElementById('rejectModalLoading');
        const content = document.getElementById('rejectModalContent');
        const tbody = document.getElementById('rejectModalTableBody');
        const summary = document.getElementById('rejectModalSummary');

        modal.classList.remove('hidden');
        loading.classList.remove('hidden');
        content.classList.add('hidden');
        tbody.innerHTML = '';

        // Query reject details via API
        let url = `{{ route('tracking.reject-details') }}?`;
        if (lotNumber) url += `lot_number=${encodeURIComponent(lotNumber)}&`;
        if (partNumber) url += `part_number=${encodeURIComponent(partNumber)}&`;

        fetch(url)
            .then(res => res.json())
            .then(data => {
                loading.classList.add('hidden');
                content.classList.remove('hidden');

                if (data.items.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="10" class="py-8 text-center text-slate-400">Tidak ada rincian barang reject pada filter ini.</td></tr>`;
                    summary.textContent = '0 item reject';
                    return;
                }

                summary.textContent = `Menampilkan ${data.count} transaksi reject (Total: ${new Intl.NumberFormat('id-ID').format(data.total_reject)} pcs)`;

                data.items.forEach(item => {
                    const row = document.createElement('tr');
                    row.className = 'hover:bg-slate-50 transition';
                    row.innerHTML = `
                        <td class="py-2.5 px-3 font-mono font-bold text-blue-700">${item.inspection_code}</td>
                        <td class="py-2.5 px-3 font-semibold">${item.part_number}</td>
                        <td class="py-2.5 px-3 font-mono text-slate-500">${item.lot_number}</td>
                        <td class="py-2.5 px-3">${item.production_line}</td>
                        <td class="py-2.5 px-3 text-right font-black text-rose-600">${new Intl.NumberFormat('id-ID').format(item.ng_quantity)} pcs</td>
                        <td class="py-2.5 px-3"><span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700">${item.defect}</span></td>
                        <td class="py-2.5 px-3 text-slate-600 max-w-xs truncate" title="${item.reject_reason}">${item.reject_reason}</td>
                        <td class="py-2.5 px-3">
                            <span class="px-2 py-0.5 rounded text-[10px] font-black ${item.reject_action === 'DIBUANG' ? 'bg-rose-600 text-white' : 'bg-slate-100 text-slate-700'}">
                                ${item.reject_action}
                            </span>
                        </td>
                        <td class="py-2.5 px-3 text-slate-700">${item.inspector}</td>
                        <td class="py-2.5 px-3 text-slate-500 whitespace-nowrap">${item.inspection_date}</td>
                    `;
                    tbody.appendChild(row);
                });
            })
            .catch(err => {
                loading.classList.add('hidden');
                content.classList.remove('hidden');
                tbody.innerHTML = `<tr><td colspan="10" class="py-6 text-center text-rose-600">Gagal mengambil data reject. Silakan coba lagi.</td></tr>`;
            });
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').classList.add('hidden');
    }

    // Refresh Tracking Data via API (Section 15 Real-Time AJAX)
    function refreshTrackingData() {
        const refreshIcon = document.getElementById('refreshIcon');
        if (refreshIcon) refreshIcon.classList.add('animate-spin');

        const queryParams = new URLSearchParams(window.location.search).toString();
        fetch(`{{ route('tracking.data') }}?${queryParams}`)
            .then(res => res.json())
            .then(res => {
                if (refreshIcon) refreshIcon.classList.remove('animate-spin');
                if (!res.success) return;

                // Update timestamp
                const timeEl = document.getElementById('lastUpdatedTime');
                if (timeEl) timeEl.textContent = res.timestamp;

                // Update KPI Cards
                const numFormat = new Intl.NumberFormat('id-ID');
                document.getElementById('kpiTotalProduction').innerHTML = `${numFormat.format(res.kpi.total_production)} <span class="text-xs font-semibold text-slate-500">pcs</span>`;
                document.getElementById('kpiTotalInspected').innerHTML = `${numFormat.format(res.kpi.total_inspected)} <span class="text-xs font-semibold text-slate-500">pcs</span>`;
                document.getElementById('kpiTotalOk').innerHTML = `${numFormat.format(res.kpi.total_ok)} <span class="text-xs font-semibold text-slate-500">pcs</span>`;
                document.getElementById('kpiTotalNg').innerHTML = `<span>${numFormat.format(res.kpi.total_ng)} <span class="text-xs font-semibold text-slate-500">pcs</span></span><span class="text-[10px] text-rose-500 font-bold underline opacity-0 group-hover:opacity-100 transition">Detail &rsaquo;</span>`;
                document.getElementById('kpiUninspected').innerHTML = `${numFormat.format(res.kpi.uninspected)} <span class="text-xs font-semibold text-slate-500">pcs</span>`;

                document.getElementById('kpiInspectedPct').innerHTML = `${res.kpi.inspected_percentage.toFixed(2)}% <span class="font-normal text-slate-400">dari total</span>`;
                document.getElementById('kpiPassPct').innerHTML = `${res.kpi.pass_rate.toFixed(2)}% <span class="font-normal text-slate-400">dari diperiksa</span>`;
                document.getElementById('kpiRejectPct').innerHTML = `${res.kpi.reject_rate.toFixed(2)}% <span class="font-normal text-slate-400">dari diperiksa</span>`;
                document.getElementById('kpiUninspectedPct').innerHTML = `${res.kpi.uninspected_percentage.toFixed(2)}% <span class="font-normal text-slate-400">dari total</span>`;

                document.getElementById('ratePassVal').textContent = `${res.kpi.pass_rate.toFixed(2)}%`;
                document.getElementById('rateRejectVal').textContent = `${res.kpi.reject_rate.toFixed(2)}%`;
                document.getElementById('ratePassBar').style.width = `${Math.min(100, res.kpi.pass_rate)}%`;
                document.getElementById('rateRejectBar').style.width = `${Math.min(100, res.kpi.reject_rate)}%`;

                // Update Donut Center Count
                const donutCount = document.getElementById('donutCenterCount');
                if (donutCount) donutCount.textContent = numFormat.format(res.kpi.total_inspected);

                // Update Charts
                if (trendChartInstance && res.trend_chart) {
                    trendChartInstance.data.labels = res.trend_chart.labels;
                    trendChartInstance.data.datasets[0].data = res.trend_chart.production;
                    trendChartInstance.data.datasets[1].data = res.trend_chart.ok;
                    trendChartInstance.data.datasets[2].data = res.trend_chart.ng;
                    trendChartInstance.data.datasets[3].data = res.trend_chart.uninspected;
                    trendChartInstance.update();
                }

                if (donutChartInstance && res.donut_chart) {
                    donutChartInstance.data.datasets[0].data = res.donut_chart.data;
                    donutChartInstance.update();
                }

                if (lineChartInstance && res.line_chart) {
                    lineChartInstance.data.labels = res.line_chart.labels;
                    lineChartInstance.data.datasets[0].data = res.line_chart.data;
                    lineChartInstance.update();
                }

                if (defectChartInstance && res.defect_chart) {
                    defectChartInstance.data.labels = res.defect_chart.labels;
                    defectChartInstance.data.datasets[0].data = res.defect_chart.data;
                    defectChartInstance.update();
                }
            })
            .catch(() => {
                if (refreshIcon) refreshIcon.classList.remove('animate-spin');
            });
    }

    // --- Detail Modal for Charts ---
    let modalChartInstance = null;

    function openChartModal(type) {
        const modal = document.getElementById('chartDetailModal');
        const title = document.getElementById('chartModalTitle');
        const subtitle = document.getElementById('chartModalSubtitle');
        const tableHead = document.getElementById('chartModalTableHead');
        const tableBody = document.getElementById('chartModalTableBody');
        const canvas = document.getElementById('chartModalCanvas');

        if (!modal || !canvas) return;

        if (modalChartInstance) {
            modalChartInstance.destroy();
            modalChartInstance = null;
        }

        const ctx = canvas.getContext('2d');
        const numFormat = new Intl.NumberFormat('id-ID');

        if (type === 'trend') {
            title.textContent = 'Detail Grafik: Tracking Produksi & Hasil QC';
            subtitle.textContent = 'Tren harian volume produksi pabrik, barang lulus (OK), reject (NG), serta yang belum diperiksa.';

            tableHead.innerHTML = `
                <tr>
                    <th class="py-2.5 px-3">Tanggal / Periode</th>
                    <th class="py-2.5 px-3 text-right">Total Produksi</th>
                    <th class="py-2.5 px-3 text-right text-emerald-700">Lulus (OK)</th>
                    <th class="py-2.5 px-3 text-right text-rose-700">Reject (NG)</th>
                    <th class="py-2.5 px-3 text-right text-amber-700">Belum Diperiksa</th>
                    <th class="py-2.5 px-3 text-right">Pass Rate (%)</th>
                </tr>
            `;

            let rowsHtml = '';
            for (let i = 0; i < trendData.labels.length; i++) {
                const prod = trendData.production[i] || 0;
                const ok = trendData.ok[i] || 0;
                const ng = trendData.ng[i] || 0;
                const unins = trendData.uninspected[i] || 0;
                const inspected = ok + ng;
                const rate = inspected > 0 ? ((ok / inspected) * 100).toFixed(2) : '0.00';

                rowsHtml += `
                    <tr class="hover:bg-slate-50 transition">
                        <td class="py-2.5 px-3 font-semibold text-slate-800">${trendData.labels[i]}</td>
                        <td class="py-2.5 px-3 text-right font-bold">${numFormat.format(prod)} pcs</td>
                        <td class="py-2.5 px-3 text-right font-bold text-emerald-600">${numFormat.format(ok)} pcs</td>
                        <td class="py-2.5 px-3 text-right font-bold text-rose-600">${numFormat.format(ng)} pcs</td>
                        <td class="py-2.5 px-3 text-right font-bold text-amber-600">${numFormat.format(unins)} pcs</td>
                        <td class="py-2.5 px-3 text-right font-extrabold ${Number(rate) >= 95 ? 'text-emerald-700' : 'text-amber-700'}">${rate}%</td>
                    </tr>
                `;
            }
            tableBody.innerHTML = rowsHtml;

            modalChartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: trendData.labels,
                    datasets: [
                        {
                            label: 'Total Produksi',
                            data: trendData.production,
                            borderColor: '#00A3E0',
                            backgroundColor: 'rgba(0, 163, 224, 0.1)',
                            fill: true,
                            tension: 0.35,
                            borderWidth: 2.5,
                            pointRadius: 5
                        },
                        {
                            label: 'Lulus (OK)',
                            data: trendData.ok,
                            borderColor: '#10B981',
                            tension: 0.35,
                            borderWidth: 2.5,
                            pointRadius: 5
                        },
                        {
                            label: 'Reject (NG)',
                            data: trendData.ng,
                            borderColor: '#EF4444',
                            tension: 0.35,
                            borderWidth: 2.5,
                            pointRadius: 5
                        },
                        {
                            label: 'Belum Diperiksa',
                            data: trendData.uninspected,
                            borderColor: '#F59E0B',
                            borderDash: [5, 5],
                            tension: 0.35,
                            borderWidth: 2,
                            pointRadius: 4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: true, position: 'top' },
                        tooltip: { mode: 'index', intersect: false }
                    }
                }
            });

        } else if (type === 'donut') {
            title.textContent = 'Detail Grafik: Proporsi Kualitas OK vs Reject';
            subtitle.textContent = 'Persentase komparasi produk lulus uji inspeksi mutu versus barang yang terkena reject.';

            const total = (donutData.data[0] || 0) + (donutData.data[1] || 0);
            const okPct = total > 0 ? (((donutData.data[0] || 0) / total) * 100).toFixed(2) : 0;
            const ngPct = total > 0 ? (((donutData.data[1] || 0) / total) * 100).toFixed(2) : 0;

            tableHead.innerHTML = `
                <tr>
                    <th class="py-2.5 px-3">Kategori Kualitas</th>
                    <th class="py-2.5 px-3 text-right">Jumlah (pcs)</th>
                    <th class="py-2.5 px-3 text-right">Persentase</th>
                    <th class="py-2.5 px-3">Keterangan</th>
                </tr>
            `;

            tableBody.innerHTML = `
                <tr class="hover:bg-slate-50 transition">
                    <td class="py-2.5 px-3 font-bold text-emerald-700 flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span>
                        <span>Lulus Inspeksi (OK)</span>
                    </td>
                    <td class="py-2.5 px-3 text-right font-black text-emerald-600">${numFormat.format(donutData.data[0] || 0)} pcs</td>
                    <td class="py-2.5 px-3 text-right font-extrabold text-emerald-700">${okPct}%</td>
                    <td class="py-2.5 px-3 text-slate-500">Siap transfer ke Finished Goods Gudang</td>
                </tr>
                <tr class="hover:bg-slate-50 transition">
                    <td class="py-2.5 px-3 font-bold text-rose-700 flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-rose-500 inline-block"></span>
                        <span>Reject / Cacat (NG)</span>
                    </td>
                    <td class="py-2.5 px-3 text-right font-black text-rose-600">${numFormat.format(donutData.data[1] || 0)} pcs</td>
                    <td class="py-2.5 px-3 text-right font-extrabold text-rose-700">${ngPct}%</td>
                    <td class="py-2.5 px-3 text-slate-500">Masuk ke evaluasi atau Data Reject</td>
                </tr>
                <tr class="bg-slate-50 font-bold">
                    <td class="py-2.5 px-3 text-slate-900">Total Diperiksa</td>
                    <td class="py-2.5 px-3 text-right text-slate-900 font-black">${numFormat.format(total)} pcs</td>
                    <td class="py-2.5 px-3 text-right text-slate-900">100.00%</td>
                    <td class="py-2.5 px-3 text-slate-500">Akumulasi sesi</td>
                </tr>
            `;

            modalChartInstance = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Lulus (OK)', 'Reject (NG)'],
                    datasets: [{
                        data: donutData.data,
                        backgroundColor: ['#10B981', '#EF4444'],
                        borderWidth: 2,
                        hoverOffset: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: true, position: 'bottom' }
                    }
                }
            });

        } else if (type === 'line') {
            title.textContent = 'Detail Grafik: Distribusi Reject per Line Produksi';
            subtitle.textContent = 'Analisis beban cacat per jalur mesin produksi untuk identifikasi titik masalah.';

            const totalNgLine = lineChartData.data.reduce((a, b) => a + b, 0);

            tableHead.innerHTML = `
                <tr>
                    <th class="py-2.5 px-3">Line Produksi</th>
                    <th class="py-2.5 px-3 text-right">Jumlah Reject (pcs)</th>
                    <th class="py-2.5 px-3 text-right">Kontribusi Cacat (%)</th>
                </tr>
            `;

            let rowsHtml = '';
            for (let i = 0; i < lineChartData.labels.length; i++) {
                const val = lineChartData.data[i] || 0;
                const contrib = totalNgLine > 0 ? ((val / totalNgLine) * 100).toFixed(2) : 0;
                rowsHtml += `
                    <tr class="hover:bg-slate-50 transition">
                        <td class="py-2.5 px-3 font-bold text-slate-800">${lineChartData.labels[i]}</td>
                        <td class="py-2.5 px-3 text-right font-black text-rose-600">${numFormat.format(val)} pcs</td>
                        <td class="py-2.5 px-3 text-right font-bold text-slate-700">${contrib}%</td>
                    </tr>
                `;
            }
            tableBody.innerHTML = rowsHtml || `<tr><td colspan="3" class="text-center py-4 text-slate-400">Tidak ada reject tercatat pada line.</td></tr>`;

            modalChartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: lineChartData.labels,
                    datasets: [{
                        label: 'Jumlah Reject',
                        data: lineChartData.data,
                        backgroundColor: '#EF4444',
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#003B64',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                title: (items) => `Line Produksi: ${items[0]?.label || '-'}`,
                                label: (c) => ` Jumlah Reject: ${new Intl.NumberFormat('id-ID').format(c.raw)} pcs`
                            }
                        }
                    },
                    scales: { y: { beginAtZero: true }, x: { ticks: { maxRotation: 0, minRotation: 0 } } }
                }
            });

        } else if (type === 'defect') {
            title.textContent = 'Detail Grafik: Peringkat Jenis Defect Terbanyak';
            subtitle.textContent = 'Pareto cacat produk V-Belt untuk evaluasi tindakan korektif QC dan produksi.';

            const totalDefects = defectChartData.data.reduce((a, b) => a + b, 0);

            tableHead.innerHTML = `
                <tr>
                    <th class="py-2.5 px-3">Peringkat</th>
                    <th class="py-2.5 px-3">Jenis Defect / Cacat</th>
                    <th class="py-2.5 px-3 text-right">Total Ditemukan (pcs)</th>
                    <th class="py-2.5 px-3 text-right">Persentase</th>
                </tr>
            `;

            let rowsHtml = '';
            for (let i = 0; i < defectChartData.labels.length; i++) {
                const val = defectChartData.data[i] || 0;
                const pct = totalDefects > 0 ? ((val / totalDefects) * 100).toFixed(2) : 0;
                rowsHtml += `
                    <tr class="hover:bg-slate-50 transition">
                        <td class="py-2.5 px-3 font-bold text-slate-500">#${i + 1}</td>
                        <td class="py-2.5 px-3 font-bold text-slate-800">${defectChartData.labels[i]}</td>
                        <td class="py-2.5 px-3 text-right font-black text-rose-600">${numFormat.format(val)} pcs</td>
                        <td class="py-2.5 px-3 text-right font-bold text-slate-700">${pct}%</td>
                    </tr>
                `;
            }
            tableBody.innerHTML = rowsHtml || `<tr><td colspan="4" class="text-center py-4 text-slate-400">Tidak ada cacat ditemukan.</td></tr>`;

            modalChartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: defectChartData.labels,
                    datasets: [{
                        label: 'Frekuensi Defect',
                        data: defectChartData.data,
                        backgroundColor: '#F59E0B',
                        borderRadius: 8
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'nearest', intersect: false },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#003B64',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: (c) => ` Total Defect: ${new Intl.NumberFormat('id-ID').format(c.raw)} pcs`
                            }
                        }
                    },
                    scales: { x: { beginAtZero: true } }
                }
            });
        }

        modal.classList.remove('hidden');
    }

    function closeChartModal() {
        const modal = document.getElementById('chartDetailModal');
        if (modal) modal.classList.add('hidden');
        if (modalChartInstance) {
            modalChartInstance.destroy();
            modalChartInstance = null;
        }
    }
</script>
@endpush
@endsection
