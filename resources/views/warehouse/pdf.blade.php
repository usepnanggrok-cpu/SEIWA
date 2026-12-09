{{--
    File: resources/views/warehouse/pdf.blade.php
    Fungsi: Template cetak dokumen PDF: warehouse
    Deskripsi: Menata tata letak (layout) cetak PDF untuk dokumen warehouse agar rapi dan siap cetak/arsip.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok Gudang - PT. Seiwa Indonesia</title>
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
            background-color: #005B94;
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
        .section-header {
            font-size: 9px;
            font-weight: bold;
            color: #005B94;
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
            padding: 4px 6px;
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
        thead {
            display: table-header-group;
        }
        tfoot {
            display: table-footer-group;
        }
        tr {
            page-break-inside: avoid;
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
        .badge-reject {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        .badge-karantina {
            background-color: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }
        .badge-neutral {
            background-color: #f1f5f9;
            color: #475569;
            border: 1px solid #cbd5e1;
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

    <!-- Header Table with Official PT. Seiwa Indonesia Identity -->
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
                <div class="report-title-box">LAPORAN DATA STOK GUDANG FINISHED GOODS</div>
                <table class="meta-table" style="width: 100%; margin-top: 6px;">
                    <tr>
                        <td style="width: 40%; text-align: right; color: #64748b;">No. Dokumen:</td>
                        <td style="width: 60%; text-align: right; font-weight: bold; font-family: monospace;">GDG-RPT-{{ date('Ymd') }}-{{ str_pad($items->count(), 3, '0', STR_PAD_LEFT) }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: right; color: #64748b;">Kriteria Filter:</td>
                        <td style="text-align: right; font-weight: bold;">
                            @if(!empty($filterParams['status']) || !empty($filterParams['location']) || !empty($filterParams['part_number']))
                                {{ $filterParams['status'] ?? 'Semua Status' }} / {{ $filterParams['location'] ?? 'Semua Lokasi' }}
                            @else
                                Seluruh Stok Gudang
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
            <td class="kpi-card primary" style="width: 20%;">
                <div class="kpi-val">{{ number_format($kpi['total_items']) }}</div>
                <div class="kpi-lbl">Total Batch Item</div>
            </td>
            <td class="kpi-card" style="width: 20%;">
                <div class="kpi-val">{{ number_format($kpi['total_stock']) }} <span style="font-size: 8px; font-weight: normal;">pcs</span></div>
                <div class="kpi-lbl">Total Kuantitas Masuk</div>
            </td>
            <td class="kpi-card success" style="width: 20%;">
                <div class="kpi-val" style="color: #166534;">{{ number_format($kpi['available_stock']) }} <span style="font-size: 8px; font-weight: normal;">pcs</span></div>
                <div class="kpi-lbl" style="color: #166534;">Stok Tersedia (Siap Kirim)</div>
            </td>
            <td class="kpi-card danger" style="width: 20%;">
                <div class="kpi-val" style="color: #991b1b;">{{ number_format($kpi['reject_karantina']) }} <span style="font-size: 8px; font-weight: normal;">pcs</span></div>
                <div class="kpi-lbl" style="color: #991b1b;">Reject / Karantina</div>
            </td>
            <td class="kpi-card warning" style="width: 20%;">
                <div class="kpi-val" style="color: #b45309;">{{ $kpi['total_locations'] }} <span style="font-size: 8px; font-weight: normal;">lokasi</span></div>
                <div class="kpi-lbl" style="color: #b45309;">Lokasi / Rak Aktif</div>
            </td>
        </tr>
    </table>

    <!-- Main Data Table -->
    <div class="section-header">Data Inventaris & Posisi Rak Gudang Finished Goods</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 25px;" class="text-center">No</th>
                <th style="width: 95px;">Kode Item</th>
                <th style="width: 85px;">Part Number</th>
                <th>Nama Produk / Tipe Belt</th>
                <th style="width: 75px;">Nomor Lot</th>
                <th style="width: 55px;" class="text-right">Qty Masuk</th>
                <th style="width: 60px;" class="text-right">Tersedia</th>
                <th style="width: 70px;">Lokasi / Rak</th>
                <th style="width: 65px;" class="text-center">Status</th>
                <th style="width: 65px;">Tgl Masuk</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $index => $item)
                <tr>
                    <td class="text-center font-mono">{{ $index + 1 }}</td>
                    <td class="font-mono font-bold" style="color: #005B94;">{{ $item->item_code }}</td>
                    <td class="font-bold">{{ $item->part_number }}</td>
                    <td>{{ $item->product_name }}</td>
                    <td class="font-mono">{{ $item->lot_number }}</td>
                    <td class="text-right font-medium">{{ number_format($item->quantity) }}</td>
                    <td class="text-right font-bold" style="color: {{ $item->available_stock > 0 ? '#166534' : '#64748b' }};">
                        {{ number_format($item->available_stock) }}
                    </td>
                    <td class="font-medium">{{ $item->location }}</td>
                    <td class="text-center">
                        @if($item->status === 'Lulus')
                            <span class="badge badge-lulus">Lulus</span>
                        @elseif($item->status === 'Reject')
                            <span class="badge badge-reject">Reject</span>
                        @elseif($item->status === 'Karantina')
                            <span class="badge badge-karantina">Karantina</span>
                        @else
                            <span class="badge badge-neutral">{{ $item->status }}</span>
                        @endif
                    </td>
                    <td>{{ $item->entry_date ? \Carbon\Carbon::parse($item->entry_date)->format('d/m/Y') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center" style="padding: 15px; color: #94a3b8;">Tidak ada data stok gudang yang memenuhi kriteria filter.</td>
                </tr>
            @endforelse
        </tbody>
        @if($items->isNotEmpty())
        <tfoot>
            <tr style="background-color: #f1f5f9; font-weight: bold;">
                <td colspan="5" class="text-right" style="padding: 5px;">TOTAL KUANTITAS:</td>
                <td class="text-right" style="padding: 5px;">{{ number_format($items->sum('quantity')) }}</td>
                <td class="text-right" style="padding: 5px; color: #166534;">{{ number_format($items->sum('available_stock')) }}</td>
                <td colspan="3"></td>
            </tr>
        </tfoot>
        @endif
    </table>

    <!-- Formal 3-Signatures Block -->
    <table class="signature-table">
        <tr>
            <td style="width: 5%;"></td>
            <td class="signature-box">
                <div class="signature-role">Dibuat Oleh (Admin Gudang)</div>
                <div class="signature-name">{{ auth()->user()->name ?? 'Petugas Gudang' }}</div>
                <div class="signature-date">Tanggal: {{ date('d/m/Y') }}</div>
            </td>
            <td style="width: 5%;"></td>
            <td class="signature-box">
                <div class="signature-role">Diperiksa Oleh (Supervisor Gudang)</div>
                <div class="signature-name">Fauzi</div>
                <div class="signature-date">Tanggal: {{ date('d/m/Y') }}</div>
            </td>
            <td style="width: 5%;"></td>
            <td class="signature-box">
                <div class="signature-role">Disetujui Oleh (Factory / QC Manager)</div>
                <div class="signature-name">Fakhri yahwan</div>
                <div class="signature-date">Tanggal: {{ date('d/m/Y') }}</div>
            </td>
            <td style="width: 5%;"></td>
        </tr>
    </table>

    <!-- Footer with Quality Standard Notice -->
    <table class="footer">
        <tr>
            <td style="width: 60%;">
                Standar Penyimpanan & Manajemen Gudang: <strong>JIS K 6323 / ISO 9001:2015</strong> &bull; Finished Goods lolos uji QC PT. Seiwa Indonesia.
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
