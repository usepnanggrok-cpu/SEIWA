{{--
    File: resources/views/reports/index.blade.php
    Fungsi: Halaman utama modul reports
    Deskripsi: Menampilkan antarmuka daftar data, filter pencarian, dan ringkasan informasi modul reports.
--}}
@extends('layouts.app')

@section('title', 'Laporan Kualitas QC - PT. Seiwa Indonesia')
@section('page_title', 'Laporan Quality Control')
@section('page_subtitle', 'Rekapitulasi komprehensif data hasil inspeksi QC Vanbelt standar JIS K 6323.')

@section('content')
<div class="space-y-6">

    <!-- Header Banner / Card -->
    <div class="bg-gradient-to-r from-navy-950 via-navy-900 to-blue-900 rounded-2xl p-6 text-white shadow-xl relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5 relative z-10">
            <div class="max-w-xl">
                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-blue-500/20 text-blue-300 text-xs font-semibold mb-3 border border-blue-400/30">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>EXPORT & AUDIT QUALITY REPORT</span>
                </div>
                <h2 class="text-2xl font-extrabold tracking-tight">Laporan Quality Control Inspeksi</h2>
                <p class="text-xs sm:text-sm text-slate-300 mt-1 leading-relaxed">
                    Rekapitulasi komprehensif data hasil inspeksi QC Vanbelt. Filter berdasarkan periode tanggal, jenis defect, line, part, dan status untuk diekspor ke PDF, Excel, atau CSV.
                </p>
            </div>
            
            <!-- Action Toolbar (Sejajar, Presisi, Elegan & Modern) -->
            <div class="flex items-center gap-2 flex-wrap sm:flex-nowrap flex-shrink-0 self-start lg:self-center">
                <!-- Orientasi Pill Dropdown -->
                <div class="h-9 inline-flex items-center bg-slate-900/90 hover:bg-slate-900 border border-slate-700/80 rounded-xl px-3 text-xs text-slate-300 shadow-sm transition">
                    <span class="text-slate-400 mr-2 font-medium">Orientasi:</span>
                    <select id="reportOrientationSelect" onchange="updateReportExportLinks()" class="bg-transparent text-white font-semibold focus:outline-none cursor-pointer pr-1">
                        <option value="landscape" class="bg-slate-900 text-white" {{ request('orientation', 'landscape') === 'landscape' ? 'selected' : '' }}>Landscape</option>
                        <option value="portrait" class="bg-slate-900 text-white" {{ request('orientation') === 'portrait' ? 'selected' : '' }}>Portrait</option>
                    </select>
                </div>

                <!-- Print PDF Button -->
                <button type="button" onclick="printReportPdf()" class="h-9 px-3.5 bg-sky-600 hover:bg-sky-500 active:bg-sky-700 text-white font-semibold text-xs rounded-xl shadow-md shadow-sky-600/25 transition inline-flex items-center justify-center gap-1.5 whitespace-nowrap" title="Print Laporan PDF Langsung">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    <span>Print PDF</span>
                </button>

                <!-- Cetak PDF Button -->
                <a id="btnReportDownloadPdf" href="{{ route('reports.pdf', array_merge(request()->query(), ['orientation' => request('orientation', 'landscape')])) }}" target="_blank" class="h-9 px-3.5 bg-rose-600 hover:bg-rose-500 active:bg-rose-700 text-white font-semibold text-xs rounded-xl shadow-md shadow-rose-600/25 transition inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    <span>Cetak PDF</span>
                </a>

                <!-- Excel Button -->
                <a href="{{ route('reports.excel', request()->query()) }}" class="h-9 px-3.5 bg-emerald-600 hover:bg-emerald-500 active:bg-emerald-700 text-white font-semibold text-xs rounded-xl shadow-sm transition inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Excel</span>
                </a>

                <!-- CSV Button -->
                <a href="{{ route('reports.csv', request()->query()) }}" class="h-9 px-3.5 bg-slate-800/90 hover:bg-slate-700 active:bg-slate-900 text-white font-semibold text-xs rounded-xl shadow-sm transition inline-flex items-center justify-center gap-1.5 whitespace-nowrap border border-slate-700/80">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>CSV</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <h3 class="text-xs font-bold text-navy uppercase tracking-wider mb-4 flex items-center space-x-2">
            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
            </svg>
            <span>Filter Kriteria Laporan Lengkap</span>
        </h3>

        <form id="reportFilterForm" method="GET" action="{{ route('reports.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 text-xs">
                <!-- Preset Period -->
                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Periode Waktu Cepat</label>
                    <select name="period" onchange="this.form.submit()" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600">
                        <option value="">Custom Tanggal</option>
                        <option value="today" {{ request('period') === 'today' ? 'selected' : '' }}>Hari Ini</option>
                        <option value="this_week" {{ request('period') === 'this_week' ? 'selected' : '' }}>Minggu Ini</option>
                        <option value="this_month" {{ request('period') === 'this_month' ? 'selected' : '' }}>Bulan Ini</option>
                        <option value="this_year" {{ request('period') === 'this_year' ? 'selected' : '' }}>Tahun Ini</option>
                    </select>
                </div>

                <!-- Tanggal Mulai -->
                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>

                <!-- Tanggal Akhir -->
                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Tanggal Akhir</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>

                <!-- Line Produksi -->
                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Line Produksi</label>
                    <select name="production_line" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600">
                        <option value="">Semua Line</option>
                        @foreach ($lines as $line)
                            <option value="{{ $line }}" {{ request('production_line') == $line ? 'selected' : '' }}>{{ $line }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Hasil QC (Lulus / Ditolak) -->
                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Hasil Akhir QC</label>
                    <select name="qc_result" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600">
                        <option value="">Semua Hasil</option>
                        <option value="Lulus" {{ request('qc_result') === 'Lulus' ? 'selected' : '' }}>Lulus QC</option>
                        <option value="Ditolak" {{ request('qc_result') === 'Ditolak' ? 'selected' : '' }}>Ditolak (Reject)</option>
                    </select>
                </div>

                <!-- Jenis Defect -->
                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Jenis Defect</label>
                    <select name="defect" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600">
                        <option value="">Semua Jenis Defect</option>
                        @foreach ($defects as $defect)
                            <option value="{{ $defect->defect_name }}" {{ request('defect') == $defect->defect_name ? 'selected' : '' }}>{{ $defect->defect_name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Inspector -->
                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Inspector</label>
                    <select name="inspector_id" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600">
                        <option value="">Semua Inspector</option>
                        @foreach ($inspectors as $inspector)
                            <option value="{{ $inspector->id }}" {{ request('inspector_id') == $inspector->id ? 'selected' : '' }}>{{ $inspector->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Status Kanban -->
                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Status Alur Kerja</label>
                    <select name="status" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600">
                        <option value="">Semua Alur Kerja</option>
                        @foreach ($statuses as $st)
                            <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Nomor Part -->
                <div class="sm:col-span-2">
                    <label class="block font-semibold text-slate-600 mb-1">Pilih / Cari Part</label>
                    <select name="part_number" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600">
                        <option value="">Semua Part Number</option>
                        @foreach ($parts as $part)
                            <option value="{{ $part->part_number }}" {{ request('part_number') == $part->part_number ? 'selected' : '' }}>{{ $part->part_number }} - {{ $part->product_name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Prioritas -->
                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Prioritas</label>
                    <select name="priority" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600">
                        <option value="">Semua Prioritas</option>
                        @foreach ($priorities as $p)
                            <option value="{{ $p }}" {{ request('priority') == $p ? 'selected' : '' }}>{{ $p }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 py-2 px-3 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold text-xs rounded-xl shadow-sm transition">
                        Terapkan Filter
                    </button>
                    <a href="{{ route('reports.index') }}" class="py-2 px-3 bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold text-xs rounded-xl transition">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm text-center">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Inspeksi</div>
            <div class="text-xl font-bold text-slate-900 mt-1">{{ number_format($summary['total']) }}</div>
            <div class="text-[10px] text-slate-400 mt-0.5">batch lot</div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm text-center">
            <div class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider">Lulus (OK)</div>
            <div class="text-xl font-bold text-emerald-600 mt-1">{{ number_format($summary['lulus']) }}</div>
            <div class="text-[10px] text-emerald-600/80 font-semibold mt-0.5">{{ $summary['pass_rate'] }}% pass rate</div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm text-center">
            <div class="text-[10px] font-bold text-rose-600 uppercase tracking-wider">Ditolak (Reject)</div>
            <div class="text-xl font-bold text-rose-600 mt-1">{{ number_format($summary['ditolak']) }}</div>
            <div class="text-[10px] text-rose-600/80 font-semibold mt-0.5">{{ $summary['reject_rate'] }}% reject rate</div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm text-center">
            <div class="text-[10px] font-bold text-blue-600 uppercase tracking-wider">Total Qty OK</div>
            <div class="text-xl font-bold text-blue-600 mt-1">{{ number_format($summary['total_ok']) }}</div>
            <div class="text-[10px] text-slate-400 mt-0.5">pcs lulus</div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm text-center">
            <div class="text-[10px] font-bold text-rose-600 uppercase tracking-wider">Total Qty Reject</div>
            <div class="text-xl font-bold text-rose-600 mt-1">{{ number_format($summary['total_ng']) }}</div>
            <div class="text-[10px] text-slate-400 mt-0.5">pcs dibuang</div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm text-center">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Fisik Item</div>
            <div class="text-xl font-bold text-slate-900 mt-1">{{ number_format($summary['total_qty']) }}</div>
            <div class="text-[10px] text-slate-400 mt-0.5">pcs diinspeksi</div>
        </div>
    </div>

    <!-- Preview Table Container -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
        <div class="p-4 sm:p-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Preview Hasil Inspeksi Laporan</h3>
                <p class="text-xs text-slate-500 mt-0.5">Menampilkan {{ $inspections->count() }} data inspeksi yang memenuhi parameter filter.</p>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" onclick="printReportPdf()" class="px-3.5 py-1.5 bg-sky-600 hover:bg-sky-700 active:bg-sky-800 text-white rounded-xl text-xs font-semibold shadow-sm transition flex items-center space-x-1.5" title="Print Laporan PDF">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    <span>Print PDF</span>
                </button>
                <a id="btnReportPreviewDownloadPdf" href="{{ route('reports.pdf', array_merge(request()->query(), ['orientation' => request('orientation', 'landscape')])) }}" target="_blank" class="px-3.5 py-1.5 bg-rose-600 hover:bg-rose-700 active:bg-rose-800 text-white rounded-xl text-xs font-semibold shadow-sm shadow-rose-600/25 transition flex items-center space-x-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    <span>Download PDF</span>
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase font-semibold text-[10px] tracking-wider">
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">No. Inspeksi</th>
                        <th class="py-3 px-4">Part & Produk</th>
                        <th class="py-3 px-4">Lot No</th>
                        <th class="py-3 px-4">Line</th>
                        <th class="py-3 px-4 text-right">Total Qty</th>
                        <th class="py-3 px-4 text-right text-emerald-600">OK</th>
                        <th class="py-3 px-4 text-right text-rose-600">NG</th>
                        <th class="py-3 px-4">Defect & Tindakan</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse ($inspections as $index => $item)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3 px-4 font-mono text-slate-400">{{ $index + 1 }}</td>
                            <td class="py-3 px-4 font-mono font-bold text-blue-600">
                                <a href="{{ route('inspections.show', $item->id) }}" class="hover:underline">
                                    {{ $item->inspection_number }}
                                </a>
                                <div class="text-[10px] text-slate-400 font-normal">
                                    {{ format_app_date($item->inspection_date) }}
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-semibold text-navy">{{ $item->part_number }}</div>
                                <div class="text-[11px] text-slate-500 truncate max-w-[150px]">{{ $item->product_name }}</div>
                            </td>
                            <td class="py-3 px-4 font-mono text-slate-600">{{ $item->lot_number }}</td>
                            <td class="py-3 px-4">{{ $item->production_line }}</td>
                            <td class="py-3 px-4 text-right font-bold text-navy">{{ number_format($item->quantity) }}</td>
                            <td class="py-3 px-4 text-right font-bold text-emerald-600">{{ number_format($item->ok_quantity) }}</td>
                            <td class="py-3 px-4 text-right font-bold text-rose-600">{{ number_format($item->ng_quantity) }}</td>
                            <td class="py-3 px-4">
                                @if($item->ng_quantity > 0)
                                    <div class="font-medium text-rose-600">{{ $item->defect_type ?? 'Defect QC' }}</div>
                                    <div class="text-[10px] text-rose-500 font-semibold">[DIBUANG]</div>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold border {{ $item->status_badge_class }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                @php
                                    $isReportApproved = $item->status === 'Lulus' || ($item->status !== 'Ditolak' && $item->verification_status === 'approved');
                                @endphp
                                @if($isReportApproved)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">Approved</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-200">Rejected</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="py-12 text-center text-slate-400">
                                Tidak ada data inspeksi yang memenuhi kriteria filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@push('scripts')
<script>
    function updateReportExportLinks() {
        const orientation = document.getElementById('reportOrientationSelect').value;
        const baseParams = new URLSearchParams(window.location.search);
        baseParams.set('orientation', orientation);
        const newUrl = `{{ route('reports.pdf') }}?` + baseParams.toString();
        
        const btn1 = document.getElementById('btnReportDownloadPdf');
        if (btn1) btn1.href = newUrl;
        const btn2 = document.getElementById('btnReportPreviewDownloadPdf');
        if (btn2) btn2.href = newUrl;
    }

    function printReportPdf() {
        const orientation = document.getElementById('reportOrientationSelect').value;
        const params = new URLSearchParams(window.location.search);
        params.set('orientation', orientation);
        params.set('action', 'print');
        window.open(`{{ route('reports.pdf') }}?` + params.toString(), '_blank');
    }
</script>
@endpush
@endsection
