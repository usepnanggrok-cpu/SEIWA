{{--
    File: resources/views/tracking/pdf.blade.php
    Fungsi: Template cetak dokumen PDF: tracking
    Deskripsi: Menata tata letak (layout) cetak PDF untuk dokumen tracking agar rapi dan siap cetak/arsip.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Quality Control Production Tracking Report - PT. Seiwa Indonesia</title>
    <style>
        @page {
            size: a4 {{ $orientation ?? 'landscape' }};
            margin: {{ ($orientation ?? 'landscape') === 'portrait' ? '18px 18px 30px 18px' : '22px 28px 36px 28px' }};
        }
        body {
            font-family: DejaVu Sans, 'Helvetica Neue', Arial, sans-serif;
            font-size: {{ ($orientation ?? 'landscape') === 'portrait' ? '7px' : '8px' }};
            color: #0f172a;
            line-height: 1.35;
            background-color: #ffffff;
        }
        table {
            page-break-inside: auto;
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
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2.5px solid #005B94;
            padding-bottom: 6px;
            margin-bottom: 8px;
        }
        .header-table td {
            vertical-align: middle;
        }
        .brand-seiwa {
            font-size: 15px;
            font-weight: bold;
            color: #005B94;
            letter-spacing: 0.5px;
        }
        .brand-seiwa-sub {
            font-size: 10px;
            font-weight: bold;
            color: #00A3E0;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        .brand-app {
            display: inline-block;
            background-color: #005B94;
            color: #ffffff;
            font-size: 8px;
            font-weight: bold;
            padding: 2px 6px;
            border-radius: 3px;
            margin-left: 4px;
        }
        .company-sub {
            font-size: 7px;
            color: #64748b;
            margin-top: 2px;
        }
        .report-title-box {
            background-color: #005B94;
            color: #ffffff;
            padding: 5px 10px;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 0.8px;
            text-align: center;
            border-radius: 3px;
            text-transform: uppercase;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 7.5px;
            color: #334155;
            margin-top: 4px;
            margin-bottom: 8px;
        }
        .meta-table td {
            padding: 2px 0;
            vertical-align: top;
        }

        /* KPI Section */
        .kpi-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .kpi-card {
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            padding: 5px 4px;
            text-align: center;
        }
        .kpi-card.primary {
            border-color: #93c5fd;
            background-color: #eff6ff;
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
        .kpi-title {
            font-size: 6.5px;
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 2px;
        }
        .kpi-val {
            font-size: 12px;
            font-weight: bold;
            color: #005B94;
            line-height: 1.1;
        }
        .kpi-sub {
            font-size: 6.5px;
            color: #64748b;
            margin-top: 1px;
        }

        /* Tables */
        .section-heading {
            font-size: 9px;
            font-weight: bold;
            color: #005B94;
            border-bottom: 1.5px solid #2563eb;
            padding-bottom: 2px;
            margin-top: 8px;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 7.5px;
            margin-bottom: 8px;
        }
        .data-table th {
            background-color: #005B94;
            color: #ffffff;
            font-weight: bold;
            padding: 4px 5px;
            text-align: left;
            border: 0.5px solid #cbd5e1;
        }
        .data-table th.text-right {
            text-align: right;
        }
        .data-table td {
            padding: 3.5px 5px;
            border: 0.5px solid #e2e8f0;
            vertical-align: middle;
        }
        .data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .data-table tr.total-row {
            background-color: #e2e8f0;
            font-weight: bold;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .badge-ok { color: #047857; font-weight: bold; }
        .badge-ng { color: #b91c1c; font-weight: bold; }
        .badge-amber { color: #b45309; font-weight: bold; }

        /* Signatures */
        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            page-break-inside: avoid;
        }
        .signature-box {
            border: 0.5px solid #cbd5e1;
            padding: 6px;
            text-align: center;
            width: 32%;
        }
        .sign-title {
            font-size: 7.5px;
            font-weight: bold;
            color: #475569;
            text-transform: uppercase;
            margin-bottom: 38px;
        }
        .sign-name {
            font-size: 8px;
            font-weight: bold;
            color: #0f172a;
            border-top: 1px dotted #94a3b8;
            padding-top: 3px;
            display: inline-block;
            min-width: 110px;
        }
        .sign-role {
            font-size: 6.5px;
            color: #64748b;
        }
        .footer-note {
            font-size: 6.5px;
            color: #94a3b8;
            margin-top: 8px;
            text-align: center;
            border-top: 0.5px solid #e2e8f0;
            padding-top: 4px;
        }
    </style>
</head>
<body>
<script type="text/php">
    if (isset($pdf)) {
        $font = $fontMetrics->getFont("DejaVu Sans", "normal");
        $size = 7.5;
        $color = array(0.35, 0.42, 0.52);
        $y = $pdf->get_height() - 24;
        
        // Brand & standard identifier on the left
        $leftText = "PT. SEIWA INDONESIA  |  QC VANBELT TRACKING REPORT";
        $pdf->page_text(28, $y, $leftText, $font, $size, $color);
        
        // Pagination on the right: Halaman X dari Y
        $pageText = "Halaman {PAGE_NUM} dari {PAGE_COUNT}";
        $width = $fontMetrics->getTextWidth("Halaman 99 dari 99", $font, $size);
        $pdf->page_text($pdf->get_width() - $width - 28, $y, $pageText, $font, $size, $color);
        
        // Hairline rule above footer
        $pdf->line(28, $pdf->get_height() - 28, $pdf->get_width() - 28, $pdf->get_height() - 28, array(0.82, 0.85, 0.90), 0.5);

        @if(!empty($isPrint))
            $pdf->javascript('print(true);');
        @endif
    }
</script>

    <!-- Header Table -->
    <table class="header-table">
        <tr>
            <td style="width: 50%;">
                <div class="brand-seiwa">PT. SEIWA INDONESIA</div>
                <div class="brand-app" style="margin-left: 0; margin-top: 3px;">QC VANBELT SYSTEM</div>
                <div class="company-sub">
                    Kawasan Industri MM2100, Cikarang Barat, Bekasi, Jawa Barat - Indonesia<br>
                    Standard Mutu: JIS K 6323 & ISO 9001:2015 Quality Management
                </div>
            </td>
            <td style="width: 50%; text-align: right;">
                <div class="report-title-box">
                    QUALITY CONTROL PRODUCTION TRACKING REPORT
                </div>
                <div style="font-size: 7.5px; color: #475569; margin-top: 3px; font-weight: bold;">
                    Laporan Pelacakan Output Produksi & Verifikasi Mutu Harian
                </div>
            </td>
        </tr>
    </table>

    <!-- Meta Information -->
    <table class="meta-table">
        <tr>
            <td style="width: 14%;"><strong>Periode Data</strong></td>
            <td style="width: 36%;">: {{ $periodLabel }}</td>
            <td style="width: 14%;"><strong>Tanggal Cetak</strong></td>
            <td style="width: 36%;">: {{ now()->translatedFormat('d F Y H:i:s') }}</td>
        </tr>
        <tr>
            <td><strong>Line Produksi</strong></td>
            <td>: {{ $filterLine ?: 'Semua Line Produksi' }}</td>
            <td><strong>Dicetak Oleh</strong></td>
            <td>: {{ Auth::user()?->name ?? 'System' }} ({{ Auth::user()?->role === 'admin' ? 'Administrator' : 'Inspector QC' }})</td>
        </tr>
        <tr>
            <td><strong>Part Number</strong></td>
            <td>: {{ $filterPart ?: 'Semua Jenis V-Belt' }}</td>
            <td><strong>Batas Toleransi Reject</strong></td>
            <td>: {{ number_format($rejectThreshold, 2, ',', '.') }}% {{ $alertReject ? '(STATUS: MELEBIHI BATAS)' : '(STATUS: NORMAL / AMAN)' }}</td>
        </tr>
    </table>

    <!-- KPI Summary Section -->
    <table class="kpi-table">
        <tr>
            <td class="kpi-card primary" style="width: 16.6%;">
                <div class="kpi-title">Total Produksi</div>
                <div class="kpi-val">{{ number_format($kpi['total_production'], 0, ',', '.') }}</div>
                <div class="kpi-sub">pcs output</div>
            </td>
            <td class="kpi-card" style="width: 16.6%;">
                <div class="kpi-title">Sudah Diperiksa</div>
                <div class="kpi-val" style="color: #0284c7;">{{ number_format($kpi['total_inspected'], 0, ',', '.') }}</div>
                <div class="kpi-sub">{{ number_format($kpi['inspected_percentage'], 1, ',', '.') }}% dari total</div>
            </td>
            <td class="kpi-card success" style="width: 16.6%;">
                <div class="kpi-title">Lulus (OK)</div>
                <div class="kpi-val" style="color: #059669;">{{ number_format($kpi['total_ok'], 0, ',', '.') }}</div>
                <div class="kpi-sub">{{ number_format($kpi['pass_rate'], 1, ',', '.') }}% diperiksa</div>
            </td>
            <td class="kpi-card danger" style="width: 16.6%;">
                <div class="kpi-title">Reject (NG)</div>
                <div class="kpi-val" style="color: #dc2626;">{{ number_format($kpi['total_ng'], 0, ',', '.') }}</div>
                <div class="kpi-sub">{{ number_format($kpi['reject_rate'], 1, ',', '.') }}% diperiksa</div>
            </td>
            <td class="kpi-card warning" style="width: 16.6%;">
                <div class="kpi-title">Belum Diperiksa</div>
                <div class="kpi-val" style="color: #d97706;">{{ number_format($kpi['uninspected'], 0, ',', '.') }}</div>
                <div class="kpi-sub">{{ number_format($kpi['uninspected_percentage'], 1, ',', '.') }}% sisa antrean</div>
            </td>
            <td class="kpi-card primary" style="width: 17%;">
                <div class="kpi-title">Pass / Reject Rate</div>
                <div class="kpi-val" style="font-size: 10px;">
                    <span style="color: #059669;">{{ number_format($kpi['pass_rate'], 2, ',', '.') }}%</span> /
                    <span style="color: #dc2626;">{{ number_format($kpi['reject_rate'], 2, ',', '.') }}%</span>
                </div>
                <div class="kpi-sub">Target Reject &le; {{ number_format($rejectThreshold, 1, ',', '.') }}%</div>
            </td>
        </tr>
    </table>

    <!-- Ringkasan per Part Number (Section 16 Detail per Part) -->
    <div class="section-heading">Ringkasan Tracking per Part Number</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 25px;">No</th>
                <th>Part Number</th>
                <th>Nama Produk</th>
                <th class="text-right">Total Produksi</th>
                <th class="text-right">Diperiksa</th>
                <th class="text-right">Lulus (OK)</th>
                <th class="text-right">Reject (NG)</th>
                <th class="text-right">Belum Diperiksa</th>
                <th class="text-right">Pass Rate</th>
                <th class="text-right">Reject Rate</th>
            </tr>
        </thead>
        <tbody>
            @foreach($partBreakdown as $idx => $p)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td style="font-weight: bold; color: #1e40af;">{{ $p->part_number }}</td>
                    <td>{{ $p->product_name ?? '-' }}</td>
                    <td class="text-right">{{ number_format($p->total_prod, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($p->total_inspected, 0, ',', '.') }}</td>
                    <td class="text-right badge-ok">{{ number_format($p->total_ok, 0, ',', '.') }}</td>
                    <td class="text-right badge-ng">{{ number_format($p->total_ng, 0, ',', '.') }}</td>
                    <td class="text-right badge-amber">{{ number_format($p->uninspected, 0, ',', '.') }}</td>
                    <td class="text-right badge-ok">{{ number_format($p->pass_rate, 2, ',', '.') }}%</td>
                    <td class="text-right {{ $p->reject_rate > $rejectThreshold ? 'badge-ng' : '' }}">{{ number_format($p->reject_rate, 2, ',', '.') }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Tabel Rincian Detail Tracking Harian (Section 6 & 16) -->
    <div class="section-heading">Detail Tracking Harian & Lot Produksi</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 20px;">No</th>
                <th style="width: 55px;">Tanggal</th>
                <th>Part Number</th>
                <th>Line</th>
                <th>Shift</th>
                <th>Nomor Lot</th>
                <th class="text-right">Produksi</th>
                <th class="text-right">Diperiksa</th>
                <th class="text-right">Lulus (OK)</th>
                <th class="text-right">Reject (NG)</th>
                <th class="text-right">Belum</th>
                <th class="text-right">Pass Rate</th>
                <th class="text-right">Reject Rate</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $idx => $row)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($row->production_date)->format('d/m/Y') }}</td>
                    <td style="font-weight: bold;">{{ $row->part_number }}</td>
                    <td>{{ $row->production_line }}</td>
                    <td>{{ $row->shift ?? 'Shift 1' }}</td>
                    <td style="font-family: monospace;">{{ $row->lot_number }}</td>
                    <td class="text-right">{{ number_format($row->quantity, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($row->row_inspected, 0, ',', '.') }}</td>
                    <td class="text-right badge-ok">{{ number_format($row->row_ok, 0, ',', '.') }}</td>
                    <td class="text-right {{ $row->row_ng > 0 ? 'badge-ng' : '' }}">{{ number_format($row->row_ng, 0, ',', '.') }}</td>
                    <td class="text-right badge-amber">{{ number_format($row->row_uninspected, 0, ',', '.') }}</td>
                    <td class="text-right badge-ok">{{ number_format($row->row_pass_rate, 2, ',', '.') }}%</td>
                    <td class="text-right {{ $row->row_reject_rate > $rejectThreshold ? 'badge-ng' : '' }}">{{ number_format($row->row_reject_rate, 2, ',', '.') }}%</td>
                    <td class="text-center" style="font-size: 6.5px; font-weight: bold;">{{ $row->row_status ?? 'Selesai' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="14" class="text-center" style="padding: 15px; color: #94a3b8;">
                        Tidak ada data produksi atau inspeksi yang sesuai dengan kriteria filter.
                    </td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="6" class="text-center">TOTAL KESELURUHAN</td>
                <td class="text-right">{{ number_format($kpi['total_production'], 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($kpi['total_inspected'], 0, ',', '.') }}</td>
                <td class="text-right badge-ok">{{ number_format($kpi['total_ok'], 0, ',', '.') }}</td>
                <td class="text-right badge-ng">{{ number_format($kpi['total_ng'], 0, ',', '.') }}</td>
                <td class="text-right badge-amber">{{ number_format($kpi['uninspected'], 0, ',', '.') }}</td>
                <td class="text-right badge-ok">{{ number_format($kpi['pass_rate'], 2, ',', '.') }}%</td>
                <td class="text-right {{ $kpi['reject_rate'] > $rejectThreshold ? 'badge-ng' : '' }}">{{ number_format($kpi['reject_rate'], 2, ',', '.') }}%</td>
                <td class="text-center">-</td>
            </tr>
        </tbody>
    </table>

    <!-- Signature Block -->
    <table class="signature-table">
        <tr>
            <td class="signature-box">
                <div class="sign-title">Dibuat Oleh (Inspector QC)</div>
                <div class="sign-name">{{ Auth::user()?->name ?? 'Inspector Pelaksana' }}</div>
                <div class="sign-role">Quality Control Dept.</div>
            </td>
            <td style="width: 2%;"></td>
            <td class="signature-box">
                <div class="sign-title">Diperiksa Oleh (QC Supervisor)</div>
                <div class="sign-name">( .................................................. )</div>
                <div class="sign-role">Quality Assurance SPV</div>
            </td>
            <td style="width: 2%;"></td>
            <td class="signature-box">
                <div class="sign-title">Disetujui Oleh (QC Manager)</div>
                <div class="sign-name">( .................................................. )</div>
                <div class="sign-role">Plant Quality Manager</div>
            </td>
        </tr>
    </table>

    <!-- Footer Note -->
    <div class="footer-note">
        Dokumen ini diterbitkan secara otomatis oleh Sistem QC VANBELT PT. Seiwa Indonesia. Data terhubung langsung dengan basis data produksi dan hasil inspeksi mutu fisik.
    </div>

</body>
</html>
