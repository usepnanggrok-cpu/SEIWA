<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kualitas QC Vanbelt - PT. Seiwa Indonesia</title>
    <style>
        @page {
            margin: 22px 28px 36px 28px;
        }
        body {
            font-family: DejaVu Sans, 'Helvetica Neue', Arial, sans-serif;
            font-size: 8.5px;
            color: #0f172a;
            line-height: 1.35;
            background-color: #ffffff;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2.5px solid #011c40;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }
        .header-table td {
            vertical-align: middle;
        }
        .company-sub {
            font-size: 7.5px;
            color: #64748b;
            margin-top: 2px;
            line-height: 1.2;
        }
        .report-title-box {
            background-color: #011c40;
            color: #ffffff;
            padding: 5px 10px;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            text-align: center;
            border-radius: 3px;
            margin-top: 6px;
            text-transform: uppercase;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8px;
            color: #334155;
            margin-top: 4px;
        }
        .meta-table td {
            padding: 1.5px 0;
            vertical-align: top;
        }
        .kpi-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .kpi-card {
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            padding: 6px 4px;
            text-align: center;
        }
        .kpi-card.success {
            border-color: #86efac;
            background-color: #f0fdf4;
        }
        .kpi-card.danger {
            border-color: #fca5a5;
            background-color: #fef2f2;
        }
        .kpi-card.warning {
            border-color: #fde68a;
            background-color: #fffbeb;
        }
        .kpi-card.primary {
            border-color: #93c5fd;
            background-color: #eff6ff;
        }
        .kpi-val {
            font-size: 13px;
            font-weight: bold;
            color: #011c40;
            line-height: 1.1;
        }
        .kpi-lbl {
            font-size: 7px;
            color: #64748b;
            text-transform: uppercase;
            font-weight: bold;
            margin-top: 2px;
        }
        .section-header {
            font-size: 9px;
            font-weight: bold;
            color: #011c40;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-left: 3px solid #2563eb;
            padding-left: 6px;
            margin-bottom: 5px;
            margin-top: 6px;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #cbd5e1;
            padding: 4px 5px;
            text-align: left;
            font-size: 8px;
        }
        table.data-table th {
            background-color: #011c40;
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 7.5px;
            letter-spacing: 0.3px;
            white-space: nowrap;
        }
        table.data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .badge {
            display: inline-block;
            padding: 1.5px 4px;
            border-radius: 2px;
            font-weight: bold;
            font-size: 7px;
            text-transform: uppercase;
        }
        .badge-lulus {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }
        .badge-ditolak {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        .badge-proses {
            background-color: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }
        .badge-dibuang {
            background-color: #dc2626;
            color: #ffffff;
            padding: 1px 3px;
            border-radius: 2px;
            font-weight: bold;
            font-size: 6.5px;
        }
        .badge-appr {
            background-color: #e0e7ff;
            color: #3730a3;
            font-size: 7px;
            padding: 1px 4px;
            border-radius: 2px;
            font-weight: bold;
        }
        thead {
            display: table-header-group;
        }
        tfoot {
            display: table-footer-group;
        }
        tr {
            page-break-inside: avoid;
        }
        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            page-break-inside: avoid;
        }
        .signature-box {
            width: 30%;
            text-align: center;
            border: 1px solid #cbd5e1;
            background-color: #ffffff;
            padding: 5px;
        }
        .signature-role {
            font-weight: bold;
            font-size: 8px;
            color: #011c40;
            text-transform: uppercase;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 3px;
            margin-bottom: 35px;
        }
        .signature-name {
            font-weight: bold;
            font-size: 8px;
            color: #0f172a;
            border-bottom: 1px solid #94a3b8;
            padding-bottom: 1px;
            display: inline-block;
            width: 80%;
        }
        .signature-date {
            font-size: 7px;
            color: #64748b;
            margin-top: 2px;
        }
        .footer {
            margin-top: 10px;
            border-top: 1px solid #cbd5e1;
            padding-top: 4px;
            font-size: 7px;
            color: #64748b;
            width: 100%;
        }
        .pagenum:before {
            content: counter(page);
        }
        .pagecount:before {
            content: counter(pages);
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-mono { font-family: monospace; }
        .font-bold { font-weight: bold; }
    </style>
</head>
<body>

    <!-- Header Table with Official Mitsuboshi & PT. Seiwa Indonesia Identity -->
    <table class="header-table">
        <tr>
            <td style="width: 50%;">
                <img src="{{ public_path('images/mitsuboshi-print-logo.svg') }}" height="42" alt="Mitsuboshi Logo" style="display: block;">
                <div class="company-sub">
                    <strong>PT. SEIWA INDONESIA</strong> (A Member of Mitsuboshi Belting Group)<br>
                    Kawasan Industri MM2100, Cikarang Barat, Bekasi 17520, Jawa Barat, Indonesia
                </div>
            </td>
            <td style="width: 50%; text-align: right;">
                <div class="report-title-box">LAPORAN INSPEKSI MUTU QC VANBELT</div>
                <table class="meta-table" style="float: right; width: 90%;">
                    <tr>
                        <td style="width: 40%; text-align: right; color: #64748b;">No. Dokumen:</td>
                        <td style="width: 60%; text-align: right; font-weight: bold; font-family: monospace;">QC-RPT-{{ date('Ymd') }}-{{ str_pad($inspections->count(), 3, '0', STR_PAD_LEFT) }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: right; color: #64748b;">Periode Filter:</td>
                        <td style="text-align: right; font-weight: bold;">
                            @if(!empty($filterParams['start_date']) || !empty($filterParams['end_date']))
                                {{ $filterParams['start_date'] ? date('d/m/Y', strtotime($filterParams['start_date'])) : 'Awal' }} s/d {{ $filterParams['end_date'] ? date('d/m/Y', strtotime($filterParams['end_date'])) : 'Sekarang' }}
                            @else
                                Semua Periode (Akumulatif)
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: right; color: #64748b;">Waktu Cetak:</td>
                        <td style="text-align: right;">{{ $generatedAt ?? now()->translatedFormat('d F Y H:i:s') }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: right; color: #64748b;">Dicetak Oleh:</td>
                        <td style="text-align: right;"><strong>{{ $generatedBy ?? (auth()->user()->name ?? 'System') }}</strong></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Executive KPI Summary Cards -->
    <table class="kpi-table">
        <tr>
            <td class="kpi-card" style="width: 16.6%;">
                <div class="kpi-val">{{ number_format($summary['total']) }}</div>
                <div class="kpi-lbl">Total Batch Lot</div>
            </td>
            <td class="kpi-card success" style="width: 16.6%;">
                <div class="kpi-val" style="color: #166534;">{{ number_format($summary['total_ok']) }} <span style="font-size: 8px; font-weight: normal;">pcs</span></div>
                <div class="kpi-lbl" style="color: #166534;">Total Lulus (OK)</div>
            </td>
            <td class="kpi-card danger" style="width: 16.6%;">
                <div class="kpi-val" style="color: #991b1b;">{{ number_format($summary['total_ng']) }} <span style="font-size: 8px; font-weight: normal;">pcs</span></div>
                <div class="kpi-lbl" style="color: #991b1b;">Total Reject [DIBUANG]</div>
            </td>
            <td class="kpi-card primary" style="width: 16.6%;">
                <div class="kpi-val" style="color: #1d4ed8;">{{ $summary['pass_rate'] ?? ($summary['pct_ok'] ?? 0) }}%</div>
                <div class="kpi-lbl" style="color: #1d4ed8;">Pass Rate (Yield)</div>
            </td>
            <td class="kpi-card danger" style="width: 16.6%;">
                <div class="kpi-val" style="color: #b91c1c;">{{ $summary['reject_rate'] ?? ($summary['pct_ng'] ?? 0) }}%</div>
                <div class="kpi-lbl" style="color: #b91c1c;">Reject Rate</div>
            </td>
            <td class="kpi-card warning" style="width: 16.6%;">
                <div class="kpi-val" style="color: #b45309;">{{ number_format($summary['total_qty']) }} <span style="font-size: 8px; font-weight: normal;">pcs</span></div>
                <div class="kpi-lbl" style="color: #b45309;">Total Item Diuji</div>
            </td>
        </tr>
    </table>

    <!-- Main Data Table -->
    <div class="section-header">Data Rekapitulasi Inspeksi Quality Control</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 20px;" class="text-center">No</th>
                <th style="width: 75px;">No. Inspeksi</th>
                <th style="width: 70px;">Part Number</th>
                <th>Nama Produk / Tipe Belt</th>
                <th style="width: 60px;">Lot No</th>
                <th style="width: 55px;">Line</th>
                <th style="width: 45px;" class="text-right">Qty</th>
                <th style="width: 45px;" class="text-right">OK</th>
                <th style="width: 45px;" class="text-right">NG</th>
                <th style="width: 85px;">Jenis Defect</th>
                <th style="width: 50px;" class="text-center">Status</th>
                <th style="width: 50px;" class="text-center">Verifikasi</th>
                <th style="width: 60px;">Inspector</th>
                <th style="width: 55px;">Tgl Uji</th>
            </tr>
        </thead>
        <tbody>
            @forelse($inspections as $index => $item)
                <tr>
                    <td class="text-center font-mono">{{ $index + 1 }}</td>
                    <td class="font-mono font-bold" style="color: #011c40;">{{ $item->inspection_number ?? $item->inspection_code }}</td>
                    <td class="font-bold">{{ $item->part_number }}</td>
                    <td>{{ $item->product_name }}</td>
                    <td class="font-mono">{{ $item->lot_number }}</td>
                    <td>{{ $item->production_line }}</td>
                    <td class="text-right font-bold">{{ number_format($item->quantity) }}</td>
                    <td class="text-right font-bold" style="color: #16a34a;">{{ number_format($item->ok_quantity) }}</td>
                    <td class="text-right font-bold" style="color: #dc2626;">{{ number_format($item->ng_quantity) }}</td>
                    <td>
                        @if($item->ng_quantity > 0)
                            <span style="font-weight: bold; color: #dc2626;">{{ $item->defect ?? ($item->defect_type ?? 'Cacat Mutu') }}</span>
                            <span class="badge-dibuang">DIBUANG</span>
                        @else
                            <span style="color: #94a3b8;">-</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($item->status === 'Lulus')
                            <span class="badge badge-lulus">Lulus</span>
                        @elseif($item->status === 'Ditolak')
                            <span class="badge badge-ditolak">Ditolak</span>
                        @else
                            <span class="badge badge-proses">{{ $item->status }}</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($item->verification_status === 'approved')
                            <span class="badge-appr">Approved</span>
                        @elseif($item->verification_status === 'rejected')
                            <span class="badge badge-ditolak">Rejected</span>
                        @else
                            <span style="color: #94a3b8; font-size: 7px;">Pending</span>
                        @endif
                    </td>
                    <td>{{ $item->inspector->name ?? '-' }}</td>
                    <td>{{ $item->inspection_date ? \Carbon\Carbon::parse($item->inspection_date)->format('d/m/Y') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="14" class="text-center" style="padding: 15px; color: #94a3b8;">Tidak ada data inspeksi yang memenuhi kriteria filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Formal 3-Signatures Block -->
    <table class="signature-table">
        <tr>
            <td style="width: 5%;"></td>
            <td class="signature-box">
                <div class="signature-role">Dibuat Oleh (Inspector)</div>
                <div class="signature-name">{{ auth()->user()->name ?? 'QC Inspector' }}</div>
                <div class="signature-date">Tanggal: {{ date('d/m/Y') }}</div>
            </td>
            <td style="width: 5%;"></td>
            <td class="signature-box">
                <div class="signature-role">Diperiksa Oleh (Supervisor)</div>
                <div class="signature-name">Fajar Nur</div>
                <div class="signature-date">Tanggal: {{ date('d/m/Y') }}</div>
            </td>
            <td style="width: 5%;"></td>
            <td class="signature-box">
                <div class="signature-role">Disetujui Oleh (QC Manager)</div>
                <div class="signature-name">Fakhri Nur Fauzi</div>
                <div class="signature-date">Tanggal: {{ date('d/m/Y') }}</div>
            </td>
            <td style="width: 5%;"></td>
        </tr>
    </table>

    <!-- Footer with Quality Standard Notice -->
    <table class="footer">
        <tr>
            <td style="width: 60%;">
                Standar Kualitas Mutu: <strong>JIS K 6323 / ISO 9001:2015</strong> &bull; Seluruh barang reject otomatis dimutasi ke sistem limbah dengan tindakan <strong>DIBUANG</strong>.
            </td>
            <td style="width: 40%; text-align: right;">
                PT. SEIWA INDONESIA - MITSUBOSHI BELTING GROUP
            </td>
        </tr>
    </table>

    <script type="text/php">
        if (isset($pdf)) {
            $font = $fontMetrics->get_font("DejaVu Sans, Helvetica, Arial", "normal");
            $size = 7.5;
            $text = "Halaman {PAGE_NUM} dari {PAGE_COUNT}";
            $width = $fontMetrics->get_text_width("Halaman 99 dari 99", $font, $size);
            $x = $pdf->get_width() - 28 - $width;
            $y = $pdf->get_height() - 22;
            $pdf->page_text($x, $y, $text, $font, $size, array(0.39, 0.45, 0.55));
        }
    </script>

</body>
</html>
