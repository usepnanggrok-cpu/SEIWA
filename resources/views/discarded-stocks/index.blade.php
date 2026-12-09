{{--
    File: resources/views/discarded-stocks/index.blade.php
    Fungsi: Halaman utama modul discarded-stocks
    Deskripsi: Menampilkan antarmuka daftar data, filter pencarian, dan ringkasan informasi modul discarded-stocks.
--}}
@extends('layouts.app')

@section('title', __('Dashboard Data Reject'))
@section('page_title', __('Data Reject'))
@section('page_subtitle', 'Pendataan barang reject hasil inspeksi QC dengan tindakan DIBUANG - Terintegrasi otomatis.')

@section('content')
    <div class="space-y-6">

        <!-- Top KPI Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <!-- 1. Total Barang Reject -->
            <div class="card-animate bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <span class="text-[11px] font-bold text-rose-700 uppercase tracking-wider block">{{ __('Total Barang Reject') }}</span>
                <div class="text-2xl sm:text-3xl font-black text-rose-600 mt-2">{{ number_format($kpi['total_quantity']) }}
                    <span class="text-xs font-normal text-slate-400">pcs</span>
                </div>
                <span class="text-[10px] text-slate-400 mt-1 block">Akumulasi seluruh reject</span>
            </div>

            <!-- 2. Total Lot Dibuang -->
            <div class="card-animate bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">{{ __('Total Lot Reject') }}</span>
                <div class="text-2xl sm:text-3xl font-black text-slate-900 mt-2">{{ number_format($kpi['total_lots']) }}
                    <span class="text-xs font-normal text-slate-400">lot</span>
                </div>
                <span class="text-[10px] text-slate-400 mt-1 block">Batch produksi cacat</span>
            </div>

            <!-- 3. Total Part Dibuang -->
            <div class="card-animate bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">{{ __('Varian Part Reject') }}</span>
                <div class="text-2xl sm:text-3xl font-black text-slate-900 mt-2">{{ number_format($kpi['total_parts']) }}
                    <span class="text-xs font-normal text-slate-400">part</span>
                </div>
                <span class="text-[10px] text-slate-400 mt-1 block">Item spesifikasi</span>
            </div>
        </div>

        <!-- Charts Grid (Tren, per Part, per Line, Defect Terbanyak) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- A. Tren Barang Dibuang -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-3 border-b border-slate-100 mb-3 gap-2">
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">{{ __('Tren Data Reject') }}</h3>
                        <span class="text-[10px] text-slate-400">Fluktuasi kuantitas barang cacat (pcs)</span>
                    </div>
                    <form method="GET" action="{{ route('discarded-stocks.index') }}" class="flex flex-wrap items-center gap-1.5">
                        @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
                        @if(request('part_number')) <input type="hidden" name="part_number" value="{{ request('part_number') }}"> @endif
                        @if(request('production_line')) <input type="hidden" name="production_line" value="{{ request('production_line') }}"> @endif
                        @if(request('inspector_id')) <input type="hidden" name="inspector_id" value="{{ request('inspector_id') }}"> @endif
                        @if(request('defect_name')) <input type="hidden" name="defect_name" value="{{ request('defect_name') }}"> @endif
                        @if(request('period')) <input type="hidden" name="period" value="{{ request('period') }}"> @endif

                        <!-- Filter Bulan Spesifik -->
                        <select name="trend_month" onchange="this.form.submit()" class="px-2 py-1 bg-slate-50 border border-slate-200 rounded-lg text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-600">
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

                        <!-- Quick Period Dropdown -->
                        <select name="trend_period" onchange="if(this.value) { this.form.trend_month.value=''; } this.form.submit()" class="px-2 py-1 bg-slate-50 border border-slate-200 rounded-lg text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-600">
                            <option value="today" {{ $trendPeriod == 'today' && empty($trendMonth) ? 'selected' : '' }}>{{ __('Hari Ini') }}</option>
                            <option value="7days" {{ $trendPeriod == '7days' && empty($trendMonth) ? 'selected' : '' }}>{{ __('7 Hari Terakhir') }}</option>
                            <option value="30days" {{ $trendPeriod == '30days' && empty($trendMonth) ? 'selected' : '' }}>{{ __('30 Hari Terakhir') }}</option>
                            <option value="this_month" {{ $trendPeriod == 'this_month' && empty($trendMonth) ? 'selected' : '' }}>{{ __('Bulan Ini') }}</option>
                            <option value="last_month" {{ $trendPeriod == 'last_month' && empty($trendMonth) ? 'selected' : '' }}>{{ __('Bulan Lalu') }}</option>
                            <option value="all" {{ $trendPeriod == 'all' && empty($trendMonth) ? 'selected' : '' }}>{{ __('Semua Waktu') }}</option>
                        </select>
                    </form>
                </div>
                <div class="h-60">
                    <canvas id="trendDiscardedChart"></canvas>
                </div>
            </div>

            <!-- B. Barang Dibuang per Part -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">Barang Dibuang per Part Number
                    </h3>
                    <span class="text-[11px] text-slate-400">Top Part</span>
                </div>
                <div class="h-60">
                    <canvas id="partDiscardedChart"></canvas>
                </div>
            </div>

            <!-- C. Barang Dibuang per Line -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">Barang Dibuang per Line Produksi
                    </h3>
                    <span class="text-[11px] text-slate-400">Volume per Line</span>
                </div>
                <div class="h-60">
                    <canvas id="lineDiscardedChart"></canvas>
                </div>
            </div>

            <!-- D. Jenis Defect Terbanyak -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-rose-700">Jenis Defect Terbanyak</h3>
                    <span class="text-[11px] text-rose-600 font-bold bg-rose-50 px-2 py-0.5 rounded">Pareto Defect</span>
                </div>
                <div class="h-60">
                    <canvas id="defectDiscardedChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Filter & Action Controls -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-sm">
            <form method="GET" action="{{ route('discarded-stocks.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3">
                    <!-- Search -->
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-500 mb-1">Pencarian</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari inspeksi, part, lot..."
                            class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600">
                    </div>

                    <!-- Part -->
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-500 mb-1">Part Number</label>
                        <select name="part_number"
                            class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600">
                            <option value="">Semua Part</option>
                            @foreach($parts as $p)
                                <option value="{{ $p->part_number }}" {{ request('part_number') == $p->part_number ? 'selected' : '' }}>{{ $p->part_number }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Line -->
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-500 mb-1">Line Produksi</label>
                        <select name="production_line"
                            class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600">
                            <option value="">Semua Line</option>
                            @foreach($lines as $ln)
                                @php $lineName = is_object($ln) ? ($ln->line_name ?? $ln->name ?? '') : $ln; @endphp
                                <option value="{{ $lineName }}" {{ request('production_line') == $lineName ? 'selected' : '' }}>{{ $lineName }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Defect -->
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-500 mb-1">Jenis Defect</label>
                        <select name="defect_name"
                            class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600">
                            <option value="">Semua Defect</option>
                            @foreach($defects as $df)
                                <option value="{{ $df->defect_name }}" {{ request('defect_name') == $df->defect_name ? 'selected' : '' }}>{{ $df->defect_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Periode -->
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-500 mb-1">Periode Waktu</label>
                        <select name="period"
                            class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600">
                            <option value="all">Semua Waktu</option>
                            <option value="today" {{ request('period') == 'today' ? 'selected' : '' }}>Hari Ini</option>
                            <option value="7days" {{ request('period') == '7days' ? 'selected' : '' }}>7 Hari Terakhir
                            </option>
                            <option value="30days" {{ request('period') == '30days' ? 'selected' : '' }}>30 Hari Terakhir
                            </option>
                            <option value="this_month" {{ request('period') == 'this_month' ? 'selected' : '' }}>Bulan Ini
                            </option>
                        </select>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-slate-100">
                    <div class="flex items-center gap-2">
                        <button type="submit" class="btn-primary">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                            </svg>
                            <span>Terapkan Filter</span>
                        </button>
                        @if(request()->hasAny(['search', 'part_number', 'production_line', 'defect_name', 'period']))
                            <a href="{{ route('discarded-stocks.index') }}" class="btn-outline">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                <span>Reset</span>
                            </a>
                        @endif
                    </div>

                    <!-- Export Buttons (Section 9) -->
                    <div class="flex items-center gap-2">
                        <a href="{{ route('discarded-stocks.pdf', request()->query()) }}" class="btn-danger">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Export PDF</span>
                        </a>
                        <a href="{{ route('discarded-stocks.excel', request()->query()) }}" class="btn-success">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Export Excel</span>
                        </a>
                        <a href="{{ route('discarded-stocks.csv', request()->query()) }}" class="btn-outline">
                            <svg class="w-3.5 h-3.5 text-[#005B94]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Export CSV</span>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Data Table: Data Reject -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="font-bold text-slate-900 text-sm">Daftar Rekapitulasi Barang Dibuang</h3>
                <span class="text-xs text-slate-500 font-semibold">Total {{ $items->total() }} Record</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="px-4 py-3">Kode Inspeksi</th>
                            <th class="px-4 py-3">Part Number</th>
                            <th class="px-4 py-3">Nomor Lot</th>
                            <th class="px-4 py-3">Line</th>
                            <th class="px-4 py-3 text-right">Qty Reject</th>
                            <th class="px-4 py-3">Jenis Defect</th>
                            <th class="px-4 py-3">Alasan Reject</th>
                            <th class="px-4 py-3 text-center">Tindakan</th>
                            <th class="px-4 py-3">Inspector</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($items as $row)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-4 py-3 font-mono font-bold text-blue-600">
                                    <a href="{{ route('inspections.show', $row->inspection_id) }}" class="hover:underline">
                                        {{ $row->inspection->inspection_code ?? '-' }}
                                    </a>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-bold text-slate-800">{{ $row->part_number }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $row->product_name }}</div>
                                </td>
                                <td class="px-4 py-3 font-mono font-semibold text-slate-700">{{ $row->lot_number }}</td>
                                <td class="px-4 py-3 font-medium">{{ $row->production_line }}</td>
                                <td class="px-4 py-3 text-right font-black text-rose-600 text-sm">
                                    {{ number_format($row->quantity) }} pcs
                                </td>
                                <td class="px-4 py-3 font-semibold text-slate-800">{{ $row->defect_name ?? '-' }}</td>
                                <td class="px-4 py-3 text-slate-600 max-w-xs truncate" title="{{ $row->reject_reason }}">
                                    {{ $row->reject_reason ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span
                                        class="px-2 py-0.5 rounded text-[10px] font-black bg-rose-600 text-white uppercase shadow-sm">
                                        {{ $row->action }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 font-medium">{{ $row->inspector->name ?? '-' }}</td>
                                <td class="px-4 py-3 font-mono text-slate-600">
                                    {{ format_app_date($row->discarded_date) }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ route('discarded-stocks.show', $row->id) }}"
                                        class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold transition">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="px-4 py-8 text-center text-slate-400 text-xs">
                                    Tidak ada data reject yang sesuai dengan kriteria filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($items->hasPages())
                <div class="px-6 py-4 border-t border-slate-200">
                    {{ $items->links() }}
                </div>
            @endif
        </div>

    </div>

    <!-- Chart.js Scripts for Data Reject -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const shortenLabel = (label, maxLen = 11) => {
                if (!label) return '-';
                let txt = String(label).trim();
                if (txt.includes(',')) {
                    const parts = txt.split(',').map(s => s.trim()).filter(Boolean);
                    txt = parts.length > 1 ? `${parts[0]} (+${parts.length - 1})` : parts[0];
                }
                return txt.length > maxLen ? txt.slice(0, maxLen - 1).trim() + '…' : txt;
            };

            // A. Trend Line
            new Chart(document.getElementById('trendDiscardedChart').getContext('2d'), {
                type: 'line',
                data: {
                    labels: {!! json_encode($trendDates) !!},
                    datasets: [{
                        label: 'Barang Reject (pcs)',
                        data: {!! json_encode($trendValues) !!},
                        borderColor: '#DC2626',
                        backgroundColor: 'rgba(220, 38, 38, 0.08)',
                        fill: true,
                        tension: 0.35,
                        borderWidth: 2.5,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#DC2626'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#F1F5F9' }, ticks: { font: { size: 10 } } },
                        x: { grid: { display: false }, ticks: { font: { size: 10 }, maxRotation: 0, minRotation: 0 } }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#003B64',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                title: (items) => `Tanggal: ${items[0]?.label || '-'}`,
                                label: (c) => ` Reject Dibuang: ${(c.raw || 0).toLocaleString('id-ID')} pcs`,
                                afterLabel: () => ' Keterangan: Total item cacat mutu tercatat harian'
                            }
                        }
                    }
                }
            });

            // B. Per Part Bar
            const partFullLabels = {!! json_encode($partLabels) !!};
            new Chart(document.getElementById('partDiscardedChart').getContext('2d'), {
                type: 'bar',
                data: {
                    labels: partFullLabels.map(l => shortenLabel(l, 12)),
                    datasets: [{
                        label: 'Qty Dibuang (pcs)',
                        data: {!! json_encode($partValues) !!},
                        backgroundColor: '#DC2626',
                        hoverBackgroundColor: '#B91C1C',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#F1F5F9' }, ticks: { font: { size: 10 } } },
                        x: { grid: { display: false }, ticks: { font: { size: 10 }, maxRotation: 0, minRotation: 0, autoSkip: false } }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#003B64',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                title: (items) => `Part Number: ${partFullLabels[items[0]?.dataIndex ?? 0] || '-'}`,
                                label: (c) => ` Qty Dibuang: ${(c.raw || 0).toLocaleString('id-ID')} pcs`,
                                afterLabel: () => ' Keterangan: Akumulasi barang reject per tipe part'
                            }
                        }
                    }
                }
            });

            // C. Per Line Bar
            const lineFullLabels = {!! json_encode($lineLabels) !!};
            new Chart(document.getElementById('lineDiscardedChart').getContext('2d'), {
                type: 'bar',
                data: {
                    labels: lineFullLabels,
                    datasets: [{
                        label: 'Qty Dibuang (pcs)',
                        data: {!! json_encode($lineValues) !!},
                        backgroundColor: '#005B94',
                        hoverBackgroundColor: '#003B64',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#F1F5F9' }, ticks: { font: { size: 10 } } },
                        x: { grid: { display: false }, ticks: { font: { size: 10 }, maxRotation: 0, minRotation: 0 } }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#003B64',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                title: (items) => `Line Produksi: ${lineFullLabels[items[0]?.dataIndex ?? 0] || '-'}`,
                                label: (c) => ` Qty Dibuang: ${(c.raw || 0).toLocaleString('id-ID')} pcs`,
                                afterLabel: () => ' Keterangan: Total barang reject pada line ini'
                            }
                        }
                    }
                }
            });

            // D. Defect Pareto Bar (Top 6, label lurus 0° & ringkas, detail penuh di tooltip)
            const defectFullLabels = {!! json_encode($defectLabels) !!};
            const defectValuesData = {!! json_encode($defectValues) !!};
            const defectTotalQty = defectValuesData.reduce((a, b) => a + Number(b || 0), 0) || 1;
            new Chart(document.getElementById('defectDiscardedChart').getContext('2d'), {
                type: 'bar',
                data: {
                    labels: defectFullLabels.map(l => shortenLabel(l, 10)),
                    datasets: [{
                        label: 'Defect (pcs)',
                        data: defectValuesData,
                        backgroundColor: '#F59E0B',
                        hoverBackgroundColor: '#D97706',
                        borderRadius: 6,
                        maxBarThickness: 32
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#F1F5F9' }, ticks: { font: { size: 10 }, color: '#64748B' } },
                        x: { grid: { display: false }, ticks: { font: { size: 10, weight: '700' }, color: '#334155', maxRotation: 0, minRotation: 0, autoSkip: false } }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#003B64',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                title: (items) => `Jenis Defect: ${defectFullLabels[items[0]?.dataIndex ?? 0] || '-'}`,
                                label: (c) => {
                                    const val = Number(c.raw || 0);
                                    const pct = ((val / defectTotalQty) * 100).toFixed(1);
                                    return ` Jumlah Cacat: ${val.toLocaleString('id-ID')} pcs (${pct}%)`;
                                },
                                afterLabel: () => ' Keterangan: Jenis cacat terbanyak yang dibuang'
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection