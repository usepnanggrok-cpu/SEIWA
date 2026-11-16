@extends('layouts.app')

@section('title', 'Dashboard QC')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Sistem Manajemen Kualitas V-Belt PT. Seiwa Indonesia - Monitoring Real-Time')

@section('content')
<div class="space-y-6">

    <!-- Top Greeting Banner -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 bg-gradient-to-r from-navy-950 via-navy-900 to-blue-900 text-white p-6 rounded-2xl shadow-xl relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="relative z-10 flex-1 min-w-0">
            <div class="flex items-center space-x-2 mb-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-500/30 text-blue-200 border border-blue-400/30">
                    {{ __('Enterprise QC Dashboard') }}
                </span>
                @if($stats['overdue'] > 0)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-500 text-white animate-pulse">
                        {{ $stats['overdue'] }} Overdue
                    </span>
                @endif
            </div>
            <h2 class="text-2xl sm:text-3xl font-black tracking-tight text-white !text-white drop-shadow-sm" style="color: #ffffff !important;">{{ __('Selamat Datang, :name', ['name' => Auth::user()->name]) }}</h2>
            <p class="text-xs sm:text-sm text-slate-300 mt-1 max-w-xl leading-relaxed">
                {{ __('Pemantauan mutu presisi tinggi V-Belt standar JIS K 6323. Semua metrik dan grafik tersinkronisasi otomatis dengan basis data.') }}
            </p>
        </div>
        <div class="relative z-10 flex items-center gap-2 flex-wrap sm:flex-nowrap flex-shrink-0">
            <a href="{{ route('reports.pdf') }}" target="_blank" class="h-9 px-3.5 bg-rose-600 hover:bg-rose-500 text-white rounded-xl text-xs font-semibold shadow-sm transition inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>{{ __('Export PDF') }}</span>
            </a>
            <a href="{{ route('kanban.index') }}" class="h-9 px-3.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-semibold shadow-sm transition inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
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

    <!-- ROW 1: Total Inspeksi, Total Barang, Barang Lulus, Barang Reject -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- 1. Total Inspeksi -->
        <div class="card-animate bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">{{ __('Total Inspeksi') }}</span>
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-2xl sm:text-3xl font-black text-slate-900">{{ number_format($stats['total_inspections']) }}</div>
                <div class="text-[11px] text-slate-500 mt-1">{{ __('Batch pemeriksaan aktif') }}</div>
            </div>
        </div>

        <!-- 2. Total Produksi -->
        <div class="card-animate bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">{{ __('Total Produksi') }}</span>
                <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-2xl sm:text-3xl font-black text-slate-900">{{ number_format($stats['total_quantity']) }} <span class="text-xs font-normal text-slate-400">pcs</span></div>
                <div class="text-[11px] text-slate-500 mt-1">{{ __('Volume produksi aktual tracking') }}</div>
            </div>
        </div>

        <!-- 3. Barang Lulus -->
        <div class="card-animate bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider">{{ __('Barang Lulus') }}</span>
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <div class="text-2xl sm:text-3xl font-black text-emerald-600">{{ number_format($stats['total_ok']) }} <span class="text-xs font-normal text-slate-400">pcs</span></div>
                <span class="px-2 py-0.5 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-800">{{ $stats['pass_rate'] }}%</span>
            </div>
            <div class="text-[11px] text-emerald-700 font-semibold mt-1">{{ __('Memenuhi standar mutu (OK)') }}</div>
        </div>

        <!-- 4. Barang Reject -->
        <div class="card-animate bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-rose-700 uppercase tracking-wider">{{ __('Barang Reject') }}</span>
                <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </div>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <div class="text-2xl sm:text-3xl font-black text-rose-600">{{ number_format($stats['total_ng']) }} <span class="text-xs font-normal text-slate-400">pcs</span></div>
                <span class="px-2 py-0.5 rounded-full text-xs font-extrabold bg-rose-100 text-rose-800">{{ $stats['reject_rate'] }}%</span>
            </div>
            <div class="text-[11px] text-rose-700 font-semibold mt-1">{{ __('Tindakan: DIBUANG') }}</div>
        </div>
    </div>

    <!-- ROW 2: Pass Rate, Reject Rate, Belum Diperiksa (Ganti Pending), Overdue -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Pass Rate -->
        <div class="card-animate bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">{{ __('Pass Rate') }}</span>
            <div class="mt-2 flex items-center justify-between">
                <div class="text-2xl sm:text-3xl font-black text-emerald-600">{{ $stats['pass_rate'] }}%</div>
                <div class="w-12 h-2 bg-emerald-100 rounded-full overflow-hidden">
                    <div class="bg-emerald-600 h-full transition-all duration-500" style="width: {{ min(100, $stats['pass_rate']) }}%"></div>
                </div>
            </div>
            <div class="text-[10px] text-slate-400 mt-1">{{ __('Total OK / Total Produksi × 100') }}</div>
        </div>

        <!-- Reject Rate -->
        <div class="card-animate bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-sm">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">{{ __('Reject Rate') }}</span>
            <div class="mt-2 flex items-center justify-between">
                <div class="text-2xl sm:text-3xl font-black text-rose-600">{{ $stats['reject_rate'] }}%</div>
                <div class="w-12 h-2 bg-rose-100 rounded-full overflow-hidden">
                    <div class="bg-rose-600 h-full transition-all duration-500" style="width: {{ min(100, $stats['reject_rate']) }}%"></div>
                </div>
            </div>
            <div class="text-[10px] text-slate-400 mt-1">{{ __('Total NG / Total Produksi × 100') }}</div>
        </div>

        <!-- BELUM DIPERIKSA (Pengganti Kartu Inspeksi Pending) -->
        <div class="card-animate bg-white p-4 sm:p-5 rounded-2xl border border-amber-300 shadow-sm relative overflow-hidden group hover:border-amber-500 transition-all duration-300">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-amber-800 uppercase tracking-wider">{{ __('Belum Diperiksa') }}</span>
                <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center border border-amber-200">
                    <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
            </div>
            <div class="mt-2 flex items-baseline justify-between">
                <div class="text-2xl sm:text-3xl font-black text-amber-600">
                    {{ number_format($stats['uninspected']) }} <span class="text-xs font-normal text-slate-400">pcs</span>
                </div>
                <span class="px-2 py-0.5 rounded-full text-xs font-extrabold bg-amber-100 text-amber-800 border border-amber-300 shadow-sm">
                    {{ $stats['uninspected_rate'] }}%
                </span>
            </div>
            <div class="mt-2 w-full bg-amber-100 rounded-full h-1.5 overflow-hidden">
                <div class="bg-amber-500 h-full rounded-full transition-all duration-500" style="width: {{ min(100, $stats['uninspected_rate']) }}%"></div>
            </div>
            <div class="text-[10px] text-amber-700 font-semibold mt-1 flex items-center justify-between">
                <span>{{ __('Total Belum Diperiksa / Total Produksi × 100') }}</span>
                <span class="text-[9px] uppercase font-bold text-amber-700 bg-amber-50 px-1.5 py-0.2 rounded border border-amber-200">{{ __('Peringatan') }}</span>
            </div>
        </div>

        <!-- Overdue Inspeksi -->
        <div class="card-animate bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-sm">
            <span class="text-[11px] font-bold text-rose-700 uppercase tracking-wider">{{ __('Inspeksi Overdue') }}</span>
            <div class="mt-2 flex items-baseline justify-between">
                <div class="text-2xl sm:text-3xl font-black text-rose-600">{{ number_format($stats['overdue']) }}</div>
                @if($stats['overdue'] > 0)
                    <span class="px-2 py-0.5 rounded-lg text-xs font-bold bg-rose-600 text-white uppercase tracking-wider shadow-sm animate-pulse">{{ __('TERLAMBAT') }}</span>
                @else
                    <span class="px-2 py-0.5 rounded-lg text-xs font-semibold bg-emerald-100 text-emerald-800">{{ __('Tepat Waktu') }}</span>
                @endif
            </div>
            <div class="text-[10px] text-slate-400 mt-1">{{ __('Melewati tanggal deadline') }}</div>
        </div>
    </div>



    <!-- ROW 3: Hasil QC (Donut Chart) & Tren QC (Line Chart with Filters) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Donut Chart: Hasil QC -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900 tracking-tight">{{ __('Hasil Quality Control') }}</h3>
                        <p class="text-xs text-slate-600 font-medium">{{ __('Perbandingan Barang Lulus vs Reject') }}</p>
                    </div>
                    <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200">{{ __('Dinamis') }}</span>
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
                    <div class="text-lg font-black text-emerald-700 mt-1">{{ number_format($qcDistribution['ok']) }} pcs</div>
                    <div class="text-xs text-emerald-800 font-bold">{{ $qcDistribution['ok_rate'] }}% Yield</div>
                </div>

                <div class="p-3 rounded-xl bg-rose-50 border border-rose-200">
                    <div class="flex items-center space-x-1.5 text-xs font-extrabold text-rose-900">
                        <span class="w-2.5 h-2.5 rounded-full bg-rose-600"></span>
                        <span>{{ __('Reject (NG)') }}</span>
                    </div>
                    <div class="text-lg font-black text-rose-700 mt-1">{{ number_format($qcDistribution['ng']) }} pcs</div>
                    <div class="text-xs text-rose-800 font-bold">{{ $qcDistribution['ng_rate'] }}% Defect</div>
                </div>
            </div>
        </div>

        <!-- Line Chart: Tren Hasil QC -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-200/90 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-3 border-b border-slate-100 gap-2">
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900 tracking-tight">{{ __('Tren Hasil QC') }}</h3>
                        <p class="text-xs text-slate-600 font-medium">{{ __('Fluktuasi jumlah barang Lulus dan Reject berdasarkan tanggal') }}</p>
                    </div>

                    <!-- Period & Month Filter Form -->
                    <form method="GET" action="{{ route('dashboard') }}" class="flex items-center flex-wrap gap-2">
                        <input type="hidden" name="tab" value="trend">
                        
                        <!-- Month Picker Dropdown -->
                        <div class="flex items-center space-x-1">
                            <label class="text-[11px] font-semibold text-slate-500 hidden sm:inline">{{ __('Bulan:') }}</label>
                            <select name="trend_month" onchange="this.form.submit()" class="px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600">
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
                            <select name="trend_period" onchange="if(this.value) { this.form.trend_month.value=''; } this.form.submit()" class="px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600">
                                <option value="today" {{ $trendPeriod == 'today' && empty($trendMonth) ? 'selected' : '' }}>{{ __('Hari Ini') }}</option>
                                <option value="7days" {{ $trendPeriod == '7days' && empty($trendMonth) ? 'selected' : '' }}>{{ __('7 Hari Terakhir') }}</option>
                                <option value="30days" {{ $trendPeriod == '30days' && empty($trendMonth) ? 'selected' : '' }}>{{ __('30 Hari Terakhir') }}</option>
                                <option value="this_month" {{ $trendPeriod == 'this_month' && empty($trendMonth) ? 'selected' : '' }}>{{ __('Bulan Ini') }}</option>
                                <option value="last_month" {{ $trendPeriod == 'last_month' && empty($trendMonth) ? 'selected' : '' }}>{{ __('Bulan Lalu') }}</option>
                                <option value="all" {{ $trendPeriod == 'all' && empty($trendMonth) ? 'selected' : '' }}>{{ __('Semua Waktu') }}</option>
                            </select>
                        </div>
                    </form>
                </div>

                <div class="my-4 h-72 w-full relative">
                    <canvas id="qcTrendLineChart"></canvas>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs font-semibold text-slate-700 pt-3 border-t border-slate-100 flex-wrap gap-2">
                <span class="flex items-center gap-1.5"><span class="w-3.5 h-1.5 bg-emerald-600 rounded"></span> <strong class="text-emerald-800">{{ __('Hijau:') }}</strong> {{ __('Barang Lulus') }}</span>
                <span class="flex items-center gap-1.5"><span class="w-3.5 h-1.5 bg-rose-600 rounded"></span> <strong class="text-rose-800">{{ __('Merah:') }}</strong> {{ __('Barang Reject') }}</span>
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
                    <h3 class="text-sm font-extrabold text-slate-900 tracking-tight">{{ __('Analisis Pareto Defect') }}</h3>
                    <p class="text-xs text-slate-600 font-medium">{{ __('Urutan jenis defect dari frekuensi tertinggi ke terendah') }}</p>
                </div>
                <span class="text-xs font-bold text-rose-700 bg-rose-50 px-2.5 py-1 rounded-lg border border-rose-200">{{ __('Defect Terbanyak') }}</span>
            </div>

            <div class="h-68 w-full relative">
                <canvas id="paretoChart"></canvas>
            </div>
        </div>

        <!-- Reject Rate per Line Produksi -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900 tracking-tight">{{ __('Reject Rate per Line Produksi') }}</h3>
                    <p class="text-xs text-slate-600 font-medium">{{ __('Persentase barang reject pada masing-masing jalur perakitan') }}</p>
                </div>
                <span class="text-xs font-bold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-lg border border-blue-200">{{ __('Line Efficiency') }}</span>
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
                <a href="{{ route('inspections.index') }}" class="text-[11px] text-blue-600 hover:text-blue-800 font-semibold">{{ __('Lihat Semua') }} &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentInspections as $ins)
                    <div class="py-2.5 flex items-center justify-between">
                        <div>
                            <a href="{{ route('inspections.show', $ins->id) }}" class="text-xs font-bold text-blue-600 hover:text-blue-800 font-mono">
                                {{ $ins->inspection_code }}
                            </a>
                            <div class="text-[11px] font-semibold text-slate-800 truncate max-w-[150px]">{{ $ins->part_number }}</div>
                            <div class="text-[10px] text-slate-400">{{ $ins->production_line }} &bull; {{ number_format($ins->quantity) }} pcs</div>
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
                <a href="{{ route('discarded-stocks.index') }}" class="text-[11px] text-rose-600 hover:text-rose-800 font-semibold">{{ __('Data Reject') }} &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentRejects as $rej)
                    <div class="py-2.5 flex items-center justify-between">
                        <div>
                            <div class="flex items-center space-x-1.5">
                                <span class="text-xs font-bold text-rose-600 font-mono">{{ $rej->inspection_code }}</span>
                                <span class="px-1.5 py-0.2 rounded text-[9px] font-extrabold bg-rose-600 text-white">{{ __('DIBUANG') }}</span>
                            </div>
                            <div class="text-[11px] font-semibold text-slate-800 truncate max-w-[150px]">{{ $rej->part_number }}</div>
                            <div class="text-[10px] text-rose-600 font-medium">{{ __('Defect:') }} {{ $rej->defect ?? __('Cacat Mutu') }}</div>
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
                <a href="{{ route('activities.index') }}" class="text-[11px] text-blue-600 hover:text-blue-800 font-semibold">{{ __('Audit Trail') }} &rarr;</a>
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
    document.addEventListener('DOMContentLoaded', function() {
        // Global Chart Defaults for Crisp Readability
        Chart.defaults.font.family = "'Inter', system-ui, -apple-system, sans-serif";
        Chart.defaults.color = '#334155'; // Darker, crisp text for contrast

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
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: { padding: 8 },
                    cutout: '70%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0F172A',
                            titleFont: { size: 12, weight: 'bold' },
                            bodyFont: { size: 11 },
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: function(context) {
                                    const val = context.raw || 0;
                                    const total = {{ $qcDistribution['ok'] + $qcDistribution['ng'] }} || 1;
                                    const pct = ((val / total) * 100).toFixed(1);
                                    return ` ${context.label}: ${val.toLocaleString('id-ID')} pcs (${pct}%)`;
                                }
                            }
                        }
                    },
                    animation: { duration: 1000 }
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
                            tension: 0.35,
                            borderWidth: 2.5,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            pointBackgroundColor: '#16A34A'
                        },
                        {
                            label: '{{ __('Reject (NG)') }}',
                            data: {!! json_encode($trendNgData) !!},
                            borderColor: '#DC2626',
                            backgroundColor: 'rgba(220, 38, 38, 0.12)',
                            fill: true,
                            tension: 0.35,
                            borderWidth: 2.5,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            pointBackgroundColor: '#DC2626'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: { padding: { top: 12, right: 12, bottom: 4, left: 4 } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: '#E2E8F0' },
                            ticks: {
                                color: '#475569',
                                font: { size: 11, weight: '600' },
                                padding: 6,
                                callback: function(v) { return v >= 1000 ? (v / 1000) + 'k' : v; }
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
                            backgroundColor: '#0F172A',
                            padding: 10,
                            cornerRadius: 8
                        }
                    },
                    animation: { duration: 1000 }
                }
            });
        }

        // 3. Pareto Defect Bar Chart
        const paretoCanvas = document.getElementById('paretoChart');
        if (paretoCanvas) {
            const paretoCtx = paretoCanvas.getContext('2d');
            new Chart(paretoCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($paretoLabels) !!},
                    datasets: [{
                        label: 'Jumlah Defect',
                        data: {!! json_encode($paretoValues) !!},
                        backgroundColor: '#DC2626',
                        hoverBackgroundColor: '#B91C1C',
                        borderRadius: 8,
                        maxBarThickness: 38
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: { padding: { top: 10, right: 10, bottom: 4, left: 4 } },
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
                                font: { size: 11, weight: '700' },
                                maxRotation: 25,
                                minRotation: 0
                            }
                        }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0F172A',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: function(c) { return ` Jumlah Cacat: ${c.raw.toLocaleString('id-ID')} pcs`; }
                            }
                        }
                    },
                    animation: { duration: 1000 }
                }
            });
        }

        // 4. Line Reject Rate Bar Chart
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
                        backgroundColor: '#2563EB',
                        hoverBackgroundColor: '#1D4ED8',
                        borderRadius: 8,
                        maxBarThickness: 38
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: { padding: { top: 10, right: 10, bottom: 4, left: 4 } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: '#E2E8F0' },
                            ticks: {
                                color: '#475569',
                                font: { size: 11, weight: '600' },
                                padding: 6,
                                callback: function(v) { return v + '%'; }
                            }
                        },
                        x: {
                            grid: { display: false },
                            ticks: {
                                color: '#1E293B',
                                font: { size: 11, weight: '700' }
                            }
                        }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0F172A',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: function(c) { return ` Reject Rate: ${c.raw}%`; }
                            }
                        }
                    },
                    animation: { duration: 1000 }
                }
            });
        }
    });
</script>
@endsection
