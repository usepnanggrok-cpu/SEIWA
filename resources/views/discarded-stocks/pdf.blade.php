{{--
    File: resources/views/discarded-stocks/pdf.blade.php
    Fungsi: Template cetak dokumen PDF: discarded-stocks
    Deskripsi: Menata tata letak (layout) cetak PDF untuk dokumen discarded-stocks agar rapi dan siap cetak/arsip.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Reject (QC Scrap) - PT. Seiwa Indonesia</title>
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
            border-bottom: 2.5px solid #005B94;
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
            background-color: #dc2626;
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
        .kpi-card.danger {
            border-color: #fca5a5;
            background-color: #fef2f2;
        }
        .kpi-card.primary {
            border-color: #93c5fd;
            background-color: #eff6ff;
        }
        .kpi-val {
            font-size: 13px;
            font-weight: bold;
            color: #005B94;
            line-height: 1.1;
        }
        .kpi-lbl {
            font-size: 7px;
            color: #64748b;
            text-transform: uppercase;
            font-weight: bold;
            margin-top: 2px;
        }
        .notice-box {
            border-left: 3.5px solid #dc2626;
            background-color: #fef2f2;
            padding: 6px 10px;
            font-size: 8px;
            color: #991b1b;
            margin-bottom: 10px;
            line-height: 1.3;
        }
        .section-header {
            font-size: 9px;
            font-weight: bold;
            color: #005B94;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-left: 3px solid #dc2626;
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
            background-color: #005B94;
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
        .badge-danger {
            background-color: #dc2626;
            color: #ffffff;
            padding: 1.5px 4px;
            border-radius: 2px;
            font-weight: bold;
            font-size: 7px;
        }
        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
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
            color: #005B94;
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
        thead {
            display: table-header-group;
        }
        tr {
            page-break-inside: avoid;
        }
        .footer {
            margin-top: 10px;
            border-top: 1px solid #cbd5e1;
            padding-top: 4px;
            font-size: 7px;
            color: #64748b;
            width: 100%;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .font-mono { font-family: monospace; }
        .font-bold { font-weight: bold; }
    </style>
</head>
<body>

    <!-- Header Table with Official SEIWA Logo -->
    <table class="header-table">
        <tr>
            <td style="width: 50%;">
                <img src="{{ public_path('images/seiwa-pdf-logo.png') }}" style="width: 175px; height: auto; display: block; margin-bottom: 6px;" alt="SEIWA Logo">
                <div class="company-sub">
                    <strong>PT. SEIWA INDONESIA</strong><br>
                    Kawasan Industri MM2100, Cikarang Barat, Bekasi 17520, Jawa Barat, Indonesia
                </div>
            </td>
            <td style="width: 50%; vertical-align: top;">
                <div class="report-title-box">LAPORAN DATA REJECT (QC SCRAP)</div>
                <table class="meta-table" style="width: 100%; margin-top: 6px;">
                    <tr>
                        <td style="width: 40%; text-align: right; color: #64748b;">No. Dokumen:</td>
                        <td style="width: 60%; text-align: right; font-weight: bold; font-family: monospace;">QC-DISC-{{ date('Ymd') }}-{{ str_pad($stocks->count(), 3, '0', STR_PAD_LEFT) }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: right; color: #64748b;">Waktu Cetak:</td>
                        <td style="text-align: right;">{{ now()->translatedFormat('d F Y H:i:s') }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: right; color: #64748b;">Dicetak Oleh:</td>
                        <td style="text-align: right;"><strong>{{ auth()->user()->name ?? 'System' }}</strong></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="notice-box">
        <strong>PEMBERITAHUAN KEBIJAKAN MUTU PERUSAHAAN:</strong> Seluruh item dalam laporan ini berstatus <strong>DIBUANG</strong> sesuai prosedur Quality Control PT. Seiwa Indonesia. Tidak diperbolehkan untuk digunakan kembali, dijual, atau dialihkan ke proses produksi.
    </div>

    <!-- Executive KPI Summary Cards -->
    <table class="kpi-table">
        <tr>
            <td class="kpi-card danger" style="width: 25%;">
                <div class="kpi-val" style="color: #dc2626;">{{ number_format($totalQty) }} <span style="font-size: 8px; font-weight: normal;">pcs</span></div>
                <div class="kpi-lbl" style="color: #991b1b;">Total Item Dibuang</div>
            </td>
            <td class="kpi-card" style="width: 25%;">
                <div class="kpi-val">{{ number_format($totalRecords) }}</div>
                <div class="kpi-lbl">Total Kejadian Reject</div>
            </td>
            <td class="kpi-card primary" style="width: 25%;">
                <div class="kpi-val" style="color: #2563eb;">{{ $partCount }}</div>
                <div class="kpi-lbl" style="color: #2563eb;">Part Terdampak</div>
            </td>
            <td class="kpi-card" style="width: 25%;">
                <div class="kpi-val">{{ $defectCount }}</div>
                <div class="kpi-lbl">Jenis Defect Ditemukan</div>
            </td>
        </tr>
    </table>

    <!-- Main Data Table -->
    <div class="section-header">Rincian Barang Reject yang Dibuang</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 20px;" class="text-center">No</th>
                <th style="width: 75px;">No. Inspeksi</th>
                <th style="width: 55px;">Tgl Reject</th>
                <th style="width: 75px;">Part Number</th>
                <th>Nama Produk</th>
                <th style="width: 55px;">Line</th>
                <th style="width: 50px;" class="text-right">Qty (pcs)</th>
                <th style="width: 110px;">Jenis Defect</th>
                <th>Alasan Reject</th>
                <th style="width: 55px;" class="text-center">Tindakan</th>
                <th style="width: 65px;">Inspector</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stocks as $index => $item)
                <tr>
                    <td class="text-center font-mono">{{ $index + 1 }}</td>
                    <td class="font-mono font-bold" style="color: #005B94;">{{ $item->inspection->inspection_number ?? ($item->inspection->inspection_code ?? '-') }}</td>
                    <td>{{ $item->discarded_at ? \Carbon\Carbon::parse($item->discarded_at)->format('d/m/Y') : ($item->created_at ? $item->created_at->format('d/m/Y') : '-') }}</td>
                    <td class="font-bold">{{ $item->part_number }}</td>
                    <td>{{ $item->part_name ?? $item->product_name }}</td>
                    <td>{{ $item->line_code ?? ($item->inspection->production_line ?? '-') }}</td>
                    <td class="text-right font-bold" style="color: #dc2626;">{{ number_format($item->quantity) }}</td>
                    <td class="font-bold" style="color: #b91c1c;">{{ $item->defect_type ?? ($item->defect_name ?? '-') }}</td>
                    <td>{{ $item->reason ?? ($item->reject_reason ?? '-') }}</td>
                    <td class="text-center">
                        <span class="badge-danger">{{ $item->action ?? 'DIBUANG' }}</span>
                    </td>
                    <td>{{ $item->inspector_name ?? ($item->inspector->name ?? '-') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="text-center" style="padding: 15px; color: #94a3b8;">Tidak ada data reject yang sesuai dengan filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Formal 3-Signatures Block -->
    <table class="signature-table">
        <tr>
            <td style="width: 5%;"></td>
            <td class="signature-box">
                <div class="signature-role">Dibuat Oleh (QC Inspector)</div>
                <div class="signature-name">{{ auth()->user()->name ?? 'QC Inspector' }}</div>
                <div class="signature-date">Tanggal: {{ date('d/m/Y') }}</div>
            </td>
            <td style="width: 5%;"></td>
            <td class="signature-box">
                <div class="signature-role">Diperiksa Oleh (Supervisor)</div>
                <div class="signature-name">Fauzi</div>
                <div class="signature-date">Tanggal: {{ date('d/m/Y') }}</div>
            </td>
            <td style="width: 5%;"></td>
            <td class="signature-box">
                <div class="signature-role">Disetujui Oleh (QC Manager)</div>
                <div class="signature-name">Fakhri yahwan</div>
                <div class="signature-date">Tanggal: {{ date('d/m/Y') }}</div>
            </td>
            <td style="width: 5%;"></td>
        </tr>
    </table>

    <!-- Footer -->
    <table class="footer">
        <tr>
            <td style="width: 60%;">
                Standar Pemusnahan Barang Cacat: <strong>SOP-QC-DISC-01 &bull; PT. Seiwa Indonesia</strong>
            </td>
            <td style="width: 40%; text-align: right;">
                PT. SEIWA INDONESIA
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
