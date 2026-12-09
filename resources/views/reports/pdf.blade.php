{{--
    File: resources/views/reports/pdf.blade.php
    Fungsi: Template cetak dokumen PDF: reports
    Deskripsi: Menata tata letak (layout) cetak PDF untuk dokumen reports agar rapi, elegan, bebas tumpang tindih, dan siap arsip.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kualitas QC Vanbelt - PT. Seiwa Indonesia</title>
    <style>
        @page {
            size: a4 {{ $orientation ?? 'landscape' }};
            margin: {{ ($orientation ?? 'landscape') === 'portrait' ? '18px 18px 30px 18px' : '22px 26px 36px 26px' }};
        }
        body {
            font-family: DejaVu Sans, 'Helvetica Neue', Arial, sans-serif;
            font-size: {{ ($orientation ?? 'landscape') === 'portrait' ? '7px' : '8px' }};
            color: #0f172a;
            line-height: 1.35;
            background-color: #ffffff;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2.5px solid #005B94;
            margin-bottom: 12px;
        }
        .header-table td {
            vertical-align: top;
            padding-bottom: 10px;
        }
        .company-sub {
            font-size: 7.5px;
            color: #475569;
            margin-top: 4px;
            line-height: 1.35;
        }
        .report-title-box {
            background-color: #003B64;
            border-bottom: 3px solid #00A3E0;
            color: #ffffff;
            padding: 7px 12px;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 0.8px;
            text-align: center;
            border-radius: 3px;
            text-transform: uppercase;
        }
        .meta-box {
            margin-top: 6px;
            background-color: #f8fafc;
            border: 1px solid #dce8f3;
            border-radius: 4px;
            padding: 5px 8px;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 7.5px;
            color: #334155;
        }
        .meta-table td {
            padding: 1.5px 0;
            vertical-align: middle;
        }
        .kpi-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 5px 0;
            margin: 0 -5px 12px -5px;
        }
        .kpi-card {
            border: 1px solid #cbd5e1;
            border-top: 2.5px solid #005B94;
            background-color: #f8fafc;
            padding: 7px 4px;
            text-align: center;
            border-radius: 3px;
        }
        .kpi-card.success {
            border-color: #bbf7d0;
            border-top-color: #16a34a;
            background-color: #f0fdf4;
        }
        .kpi-card.danger {
            border-color: #fecaca;
            border-top-color: #dc2626;
            background-color: #fef2f2;
        }
        .kpi-card.warning {
            border-color: #fde68a;
            border-top-color: #d97706;
            background-color: #fffbeb;
        }
        .kpi-card.primary {
            border-color: #bae6fd;
            border-top-color: #00a3e0;
            background-color: #f0f9ff;
        }
        .kpi-val {
            font-size: 12.5px;
            font-weight: bold;
            color: #003B64;
            line-height: 1.15;
        }
        .kpi-lbl {
            font-size: 6.5px;
            color: #64748b;
            text-transform: uppercase;
            font-weight: bold;
            letter-spacing: 0.3px;
            margin-top: 3px;
        }
        .section-header {
            font-size: 9px;
            font-weight: bold;
            color: #003B64;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            border-left: 3.5px solid #00A3E0;
            padding: 2px 0 2px 7px;
            margin-bottom: 6px;
            margin-top: 4px;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 12px;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #dbe4ee;
            padding: 4.5px 4px;
            text-align: left;
            font-size: 7.5px;
            vertical-align: middle;
            word-wrap: break-word;
        }
        table.data-table th {
            background-color: #003B64;
            border-bottom: 2px solid #00A3E0;
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 7px;
            letter-spacing: 0.3px;
        }
        table.data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .badge {
            display: inline-block;
            padding: 1.5px 4px;
            border-radius: 2px;
            font-weight: bold;
            font-size: 6.5px;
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
            display: inline-block;
            background-color: #dc2626;
            color: #ffffff;
            padding: 1px 4px;
            border-radius: 2px;
            font-weight: bold;
            font-size: 6px;
            letter-spacing: 0.3px;
            margin-top: 2px;
        }
        .badge-appr {
            background-color: #e0f2fe;
            color: #005B94;
            border: 1px solid #bae6fd;
            font-size: 6.5px;
            padding: 1.5px 4px;
            border-radius: 2px;
            font-weight: bold;
            text-transform: uppercase;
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
            border-collapse: separate;
            border-spacing: 14px 0;
            margin: 14px -14px 0 -14px;
            page-break-inside: avoid;
        }
        .signature-box {
            width: 33.33%;
            text-align: center;
            border: 1px solid #cbd5e1;
            border-top: 2.5px solid #005B94;
            border-radius: 3px;
            background-color: #ffffff;
            padding: 6px 8px;
        }
        .signature-role {
            font-weight: bold;
            font-size: 7.5px;
            color: #003B64;
            text-transform: uppercase;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 4px;
            margin-bottom: 34px;
        }
        .signature-name {
            font-weight: bold;
            font-size: 8px;
            color: #0f172a;
            border-bottom: 1px solid #94a3b8;
            padding-bottom: 2px;
            display: inline-block;
            width: 82%;
        }
        .signature-date {
            font-size: 6.8px;
            color: #64748b;
            margin-top: 3px;
        }
        .footer {
            margin-top: 12px;
            border-top: 1.5px solid #cbd5e1;
            padding-top: 5px;
            font-size: 7px;
            color: #64748b;
            width: 100%;
            border-collapse: collapse;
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

    <!-- Header Table with Official PT. Seiwa Indonesia Identity -->
    <table class="header-table">
        <tr>
            <td style="width: 50%; padding-right: 12px;">
                <img src="{{ public_path('images/seiwa-pdf-logo.png') }}" style="width: 170px; height: auto; display: block; margin-bottom: 4px;" alt="SEIWA Logo">
                <div class="company-sub">
                    <strong style="color: #003B64; font-size: 8.5px;">PT. SEIWA INDONESIA</strong><br>
                    Kawasan Industri MM2100, Cikarang Barat, Bekasi 17520, Jawa Barat, Indonesia
                </div>
            </td>
            <td style="width: 50%;">
                <div class="report-title-box">LAPORAN INSPEKSI MUTU QC VANBELT</div>
                <div class="meta-box">
                    <table class="meta-table">
                        <tr>
                            <td style="width: 34%; color: #64748b;">No. Dokumen</td>
                            <td style="width: 66%; text-align: right; font-weight: bold; font-family: monospace; color: #003B64;">QC-RPT-{{ date('Ymd') }}-{{ str_pad($inspections->count(), 3, '0', STR_PAD_LEFT) }}</td>
                        </tr>
                        <tr>
                            <td style="color: #64748b;">Periode Filter</td>
                            <td style="text-align: right; font-weight: bold; color: #0f172a;">
                                @if(!empty($filterParams['start_date']) || !empty($filterParams['end_date']))
                                    {{ $filterParams['start_date'] ? date('d/m/Y', strtotime($filterParams['start_date'])) : 'Awal' }} s/d {{ $filterParams['end_date'] ? date('d/m/Y', strtotime($filterParams['end_date'])) : 'Sekarang' }}
                                @else
                                    Semua Periode (Akumulatif)
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="color: #64748b;">Waktu Cetak</td>
                            <td style="text-align: right;">{{ $generatedAt ?? now()->translatedFormat('d F Y H:i:s') }}</td>
                        </tr>
                        <tr>
                            <td style="color: #64748b;">Dicetak Oleh</td>
                            <td style="text-align: right;"><strong>{{ $generatedBy ?? (auth()->user()->name ?? 'System') }}</strong></td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>

    <!-- Executive KPI Summary Cards -->
    <table class="kpi-table">
        <tr>
            <td class="kpi-card" style="width: 16.66%;">
                <div class="kpi-val">{{ number_format($summary['total']) }}</div>
                <div class="kpi-lbl">Total Batch Lot</div>
            </td>
            <td class="kpi-card success" style="width: 16.66%;">
                <div class="kpi-val" style="color: #166534;">{{ number_format($summary['total_ok']) }} <span style="font-size: 7.5px; font-weight: normal;">pcs</span></div>
                <div class="kpi-lbl" style="color: #166534;">Total Lulus (OK)</div>
            </td>
            <td class="kpi-card danger" style="width: 16.66%;">
                <div class="kpi-val" style="color: #991b1b;">{{ number_format($summary['total_ng']) }} <span style="font-size: 7.5px; font-weight: normal;">pcs</span></div>
                <div class="kpi-lbl" style="color: #991b1b;">Total Reject [DIBUANG]</div>
            </td>
            <td class="kpi-card primary" style="width: 16.66%;">
                <div class="kpi-val" style="color: #005B94;">{{ $summary['pass_rate'] ?? ($summary['pct_ok'] ?? 0) }}%</div>
                <div class="kpi-lbl" style="color: #005B94;">Pass Rate (Yield)</div>
            </td>
            <td class="kpi-card danger" style="width: 16.66%;">
                <div class="kpi-val" style="color: #b91c1c;">{{ $summary['reject_rate'] ?? ($summary['pct_ng'] ?? 0) }}%</div>
                <div class="kpi-lbl" style="color: #b91c1c;">Reject Rate</div>
            </td>
            <td class="kpi-card warning" style="width: 16.66%;">
                <div class="kpi-val" style="color: #b45309;">{{ number_format($summary['total_qty']) }} <span style="font-size: 7.5px; font-weight: normal;">pcs</span></div>
                <div class="kpi-lbl" style="color: #b45309;">Total Item Diuji</div>
            </td>
        </tr>
    </table>

    <!-- Main Data Table -->
    <div class="section-header">Data Rekapitulasi Inspeksi Quality Control</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 3%;" class="text-center">No</th>
                <th style="width: 9%;">No. Inspeksi</th>
                <th style="width: 8%;">Part No</th>
                <th style="width: 14%;">Nama Produk / Tipe Belt</th>
                <th style="width: 7.5%;">Lot No</th>
                <th style="width: 5.5%;">Line</th>
                <th style="width: 5.5%;" class="text-right">Qty</th>
                <th style="width: 5.5%;" class="text-right">OK</th>
                <th style="width: 5%;" class="text-right">NG</th>
                <th style="width: 12.5%;">Jenis Defect</th>
                <th style="width: 6.5%;" class="text-center">Status</th>
                <th style="width: 6.5%;" class="text-center">Verifikasi</th>
                <th style="width: 6.5%;">Inspector</th>
                <th style="width: 5%;" class="text-center">Tgl Uji</th>
            </tr>
        </thead>
        <tbody>
            @forelse($inspections as $index => $item)
                <tr>
                    <td class="text-center font-mono">{{ $index + 1 }}</td>
                    <td class="font-mono font-bold" style="color: #005B94;">{{ $item->inspection_number ?? $item->inspection_code }}</td>
                    <td class="font-bold">{{ $item->part_number }}</td>
                    <td>{{ $item->product_name }}</td>
                    <td class="font-mono">{{ $item->lot_number }}</td>
                    <td>{{ $item->production_line }}</td>
                    <td class="text-right font-bold">{{ number_format($item->quantity) }}</td>
                    <td class="text-right font-bold" style="color: #16a34a;">{{ number_format($item->ok_quantity) }}</td>
                    <td class="text-right font-bold" style="color: #dc2626;">{{ number_format($item->ng_quantity) }}</td>
                    <td>
                        @if($item->ng_quantity > 0)
                            <div style="font-weight: bold; color: #b91c1c; line-height: 1.25;">{{ ucfirst($item->defect ?? ($item->defect_type ?? 'Cacat Mutu')) }}</div>
                            <div><span class="badge-dibuang">DIBUANG</span></div>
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
                        @php
                            $isPdfApproved = $item->status === 'Lulus' || ($item->status !== 'Ditolak' && $item->verification_status === 'approved');
                        @endphp
                        @if($isPdfApproved)
                            <span class="badge-appr">Approved</span>
                        @else
                            <span class="badge badge-ditolak">Rejected</span>
                        @endif
                    </td>
                    <td>{{ $item->inspector->name ?? '-' }}</td>
                    <td class="text-center">{{ $item->inspection_date ? \Carbon\Carbon::parse($item->inspection_date)->format('d/m/y') : '-' }}</td>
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
            <td class="signature-box">
                <div class="signature-role">Dibuat Oleh (Inspector)</div>
                <div class="signature-name">{{ auth()->user()->name ?? 'QC Inspector' }}</div>
                <div class="signature-date">Tanggal: {{ date('d/m/Y') }}</div>
            </td>
            <td class="signature-box">
                <div class="signature-role">Diperiksa Oleh (Supervisor)</div>
                <div class="signature-name">Fauzi</div>
                <div class="signature-date">Tanggal: {{ date('d/m/Y') }}</div>
            </td>
            <td class="signature-box">
                <div class="signature-role">Disetujui Oleh (QC Manager)</div>
                <div class="signature-name">Fakhri yahwan</div>
                <div class="signature-date">Tanggal: {{ date('d/m/Y') }}</div>
            </td>
        </tr>
    </table>

    <!-- Footer with Quality Standard Notice -->
    <table class="footer">
        <tr>
            <td style="width: 65%;">
                Standar Kualitas Mutu: <strong style="color: #003B64;">JIS K 6323 / ISO 9001:2015</strong> &bull; Seluruh barang reject otomatis dimutasi ke sistem limbah dengan tindakan <strong>DIBUANG</strong>.
            </td>
            <td style="width: 35%; text-align: right; font-weight: bold; color: #005B94;">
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
            $x = $pdf->get_width() - 26 - $width;
            $y = $pdf->get_height() - 22;
            $pdf->page_text($x, $y, $text, $font, $size, array(0.39, 0.45, 0.55));
            @if(!empty($isPrint))
                $pdf->javascript('print(true);');
            @endif
        }
    </script>

</body>
</html>
