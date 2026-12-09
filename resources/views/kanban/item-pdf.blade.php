{{--
    File: resources/views/kanban/item-pdf.blade.php
    Fungsi: Template cetak dokumen PDF: kanban
    Deskripsi: Menata tata letak (layout) cetak PDF untuk dokumen kanban agar rapi dan siap cetak/arsip.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu Kanban QC - {{ $inspection->inspection_code }}</title>
    <style>
        @page {
            margin: 22px 28px 36px 28px;
            size: a4 portrait;
        }
        body {
            font-family: DejaVu Sans, 'Helvetica Neue', Arial, sans-serif;
            font-size: 8.5px;
            color: #0f172a;
            line-height: 1.4;
            background-color: #ffffff;
        }

        /* Header Table */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2.5px solid #005B94;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .header-table td {
            vertical-align: middle;
        }
        .company-name {
            font-size: 14px;
            font-weight: bold;
            color: #005B94;
            letter-spacing: 0.5px;
        }
        .company-sub {
            font-size: 7.5px;
            color: #64748b;
            margin-top: 2px;
            line-height: 1.3;
        }
        .report-title-box {
            background-color: #005B94;
            color: #ffffff;
            padding: 6px 12px;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            text-align: center;
            border-radius: 4px;
            text-transform: uppercase;
        }
        .report-subtitle {
            font-size: 8px;
            color: #2563eb;
            font-weight: bold;
            text-align: center;
            margin-top: 3px;
        }

        /* Status & Priority Ribbon */
        .ribbon-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .ribbon-box {
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            padding: 6px 10px;
            border-radius: 4px;
        }

        /* Section Heading */
        .section-title {
            font-size: 9.5px;
            font-weight: bold;
            color: #005B94;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-left: 3px solid #2563eb;
            padding-left: 6px;
            margin: 10px 0 6px 0;
        }

        /* Data Tables */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .data-table th, .data-table td {
            border: 1px solid #e2e8f0;
            padding: 5px 7px;
            font-size: 8px;
        }
        .data-table th {
            background-color: #f1f5f9;
            color: #334155;
            font-weight: bold;
            text-align: left;
            width: 25%;
        }
        .data-table td {
            background-color: #ffffff;
            color: #0f172a;
        }

        /* Visual Kanban Card Showcase Box */
        .showcase-table {
            width: 100%;
            border-collapse: collapse;
            border: 1.5px solid #005B94;
            border-radius: 6px;
            background-color: #f8fafc;
            margin-bottom: 12px;
        }
        .showcase-table td {
            padding: 10px;
            vertical-align: middle;
        }

        .sample-img-box {
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 6px;
            text-align: center;
        }

        .badge-status {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .badge-masuk { background-color: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
        .badge-inspeksi { background-color: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }
        .badge-pengujian { background-color: #f3e8ff; color: #6b21a8; border: 1px solid #e9d5ff; }
        .badge-review { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .badge-lulus { background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .badge-ditolak { background-color: #ffe4e6; color: #9f1239; border: 1px solid #fecdd3; }

        /* KPI Blocks */
        .kpi-row {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .kpi-cell {
            border: 1px solid #cbd5e1;
            padding: 7px 5px;
            text-align: center;
            border-radius: 4px;
        }

        /* Signature Table */
        .sign-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .sign-table td {
            width: 33.33%;
            border: 1px solid #cbd5e1;
            padding: 6px;
            text-align: center;
            vertical-align: top;
        }

        .footer {
            margin-top: 15px;
            border-top: 1px dashed #cbd5e1;
            padding-top: 6px;
            font-size: 7px;
            color: #64748b;
        }
    </style>
</head>
<body>

    <!-- Header Section -->
    <table class="header-table">
        <tr>
            <td style="width: 55%;">
                @if(!empty($logoBase64))
                    <img src="{{ $logoBase64 }}" style="height: 28px; margin-bottom: 4px;" alt="Logo">
                @else
                    <div class="company-name">PT. SEIWA INDONESIA</div>
                @endif
                <div class="company-sub">
                    Kawasan Industri MM2100, Cikarang Barat, Bekasi, Jawa Barat<br>
                    Divisi Quality Control &bull; Sistem Kanban Monitoring Mutu V-Belt
                </div>
            </td>
            <td style="width: 45%; text-align: right;">
                <div class="report-title-box">KARTU INSPEKSI KANBAN QC</div>
                <div class="report-subtitle">DOKUMEN RESMI PELACAKAN PROSES PRODUK</div>
            </td>
        </tr>
    </table>

    <!-- Barcode, Data Inti & Sample Produk Showcase -->
    <table class="showcase-table">
        <tr>
            <!-- Kolom 1: QR Code & Kode Inspeksi -->
            <td style="width: 25%; text-align: center; border-right: 1px solid #cbd5e1;">
                <div style="background-color: #ffffff; padding: 6px; border: 1px solid #cbd5e1; border-radius: 4px; display: inline-block;">
                    {!! $qrCodeSvg !!}
                </div>
                <div style="font-family: monospace; font-size: 9px; font-weight: bold; color: #005B94; margin-top: 5px;">
                    {{ $inspection->inspection_code }}
                </div>
                <div style="font-size: 7px; color: #64748b; margin-top: 2px;">
                    Barcode Digital JIS
                </div>
            </td>

            <!-- Kolom 2: Identitas Part & Ringkasan -->
            <td style="width: 45%; padding: 0 12px; border-right: 1px solid #cbd5e1;">
                <div style="font-size: 7.5px; color: #64748b; text-transform: uppercase; font-weight: bold;">Nomor Part:</div>
                <div style="font-size: 15px; font-weight: bold; color: #005B94; font-family: monospace; margin-bottom: 3px;">
                    {{ $inspection->part_number }}
                </div>
                <div style="font-size: 10px; font-weight: bold; color: #1e293b; margin-bottom: 6px;">
                    {{ $inspection->product_name }}
                </div>

                <div style="font-size: 8px; color: #475569; line-height: 1.5;">
                    <strong>Nomor Lot:</strong> {{ $inspection->lot_number }}<br>
                    <strong>Line Produksi:</strong> {{ $inspection->production_line }}<br>
                    <strong>Jumlah Batch:</strong> {{ number_format($inspection->quantity) }} pcs<br>
                    <strong>Target Deadline:</strong> {{ $inspection->deadline ? \Carbon\Carbon::parse($inspection->deadline)->format('d F Y') : '-' }}
                </div>
            </td>

            <!-- Kolom 3: Sample Produk V-Belt -->
            <td style="width: 30%; text-align: center;">
                <div class="sample-img-box">
                    @if(!empty($samplePhotoBase64))
                        <img src="{{ $samplePhotoBase64 }}" style="max-width: 100%; max-height: 85px; object-fit: contain;" alt="Sample V-Belt">
                    @else
                        <div style="height: 70px; line-height: 70px; background-color: #f1f5f9; color: #94a3b8; font-size: 8px;">
                            Foto Sample Tidak Tersedia
                        </div>
                    @endif
                    <div style="font-size: 7.5px; font-weight: bold; color: #334155; margin-top: 4px; text-transform: uppercase;">
                        Sample Produk V-Belt
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <!-- Status & Kuantitas QC Summary -->
    <table class="kpi-row">
        <tr>
            <td class="kpi-cell" style="width: 25%; background-color: #f8fafc;">
                <span style="font-size: 7.5px; color: #64748b; text-transform: uppercase; font-weight: bold; display: block;">Status Kanban</span>
                @php
                    $statusClass = match($inspection->status) {
                        'Masuk' => 'badge-masuk',
                        'Inspeksi' => 'badge-inspeksi',
                        'Pengujian' => 'badge-pengujian',
                        'Review' => 'badge-review',
                        'Lulus' => 'badge-lulus',
                        'Ditolak' => 'badge-ditolak',
                        default => 'badge-masuk',
                    };
                @endphp
                <span class="badge-status {{ $statusClass }}" style="margin-top: 3px;">
                    {{ strtoupper($inspection->status) }}
                </span>
            </td>
            <td class="kpi-cell" style="width: 25%; background-color: #f8fafc;">
                <span style="font-size: 7.5px; color: #64748b; text-transform: uppercase; font-weight: bold; display: block;">Tingkat Prioritas</span>
                <span style="font-size: 10px; font-weight: bold; color: {{ $inspection->priority === 'Kritis' || $inspection->priority === 'Tinggi' ? '#dc2626' : '#2563eb' }};">
                    {{ strtoupper($inspection->priority) }}
                </span>
            </td>
            <td class="kpi-cell" style="width: 25%; background-color: #f0fdf4; border-color: #86efac;">
                <span style="font-size: 7.5px; color: #166534; text-transform: uppercase; font-weight: bold; display: block;">Jumlah OK (Lulus)</span>
                <span style="font-size: 13px; font-weight: bold; color: #15803d;">
                    {{ number_format($inspection->ok_quantity) }} <span style="font-size: 8px;">pcs</span>
                </span>
            </td>
            <td class="kpi-cell" style="width: 25%; background-color: #fff1f2; border-color: #fecdd3;">
                <span style="font-size: 7.5px; color: #9f1239; text-transform: uppercase; font-weight: bold; display: block;">Jumlah NG (Reject)</span>
                <span style="font-size: 13px; font-weight: bold; color: #be123c;">
                    {{ number_format($inspection->ng_quantity) }} <span style="font-size: 8px;">pcs</span>
                </span>
            </td>
        </tr>
    </table>

    <!-- Rincian Data Spesifikasi Inspeksi -->
    <div class="section-title">Informasi Detail Spesifikasi & Pengujian</div>
    <table class="data-table">
        <tr>
            <th>Model / Tipe:</th>
            <td>{{ $inspection->type_model ?? '-' }}</td>
            <th>Pelanggan / Customer:</th>
            <td>{{ $inspection->customer ?? '-' }}</td>
        </tr>
        <tr>
            <th>Inspector Bertugas:</th>
            <td>{{ $inspection->inspector->name ?? 'Belum Ditugaskan' }}</td>
            <th>Dibuat Oleh:</th>
            <td>{{ $inspection->creator->name ?? 'Sistem' }}</td>
        </tr>
        <tr>
            <th>Tanggal Inspeksi:</th>
            <td>{{ $inspection->inspection_date ? $inspection->inspection_date->format('d F Y') : '-' }}</td>
            <th>Progress Proses:</th>
            <td><strong>{{ $inspection->progress }}%</strong></td>
        </tr>
        <tr>
            <th>Status Verifikasi:</th>
            <td>
                @if($inspection->verification_status === 'approved')
                    <span style="color: #166534; font-weight: bold;">DISETUJUI</span>
                @elseif($inspection->verification_status === 'rejected')
                    <span style="color: #9f1239; font-weight: bold;">DITOLAK</span>
                    @if($inspection->verification_notes)
                        <br><span style="color: #b91c1c; font-size: 8px;">Alasan: {{ $inspection->verification_notes }}</span>
                    @endif
                @else
                    <span style="color: #854d0e; font-weight: bold;">MENUNGGU VERIFIKASI</span>
                @endif
            </td>
            <th>Tindakan Reject:</th>
            <td>{{ $inspection->reject_action ?? '-' }}</td>
        </tr>
        <tr>
            <th>Defect & Catatan:</th>
            <td colspan="3">
                {{ $inspection->defect ?: 'Nol Defect (Tidak ada cacat pemeriksaan).' }}
                @if($inspection->notes)
                    <br><span style="color: #64748b;">Catatan tambahan: {{ $inspection->notes }}</span>
                @endif
            </td>
        </tr>
    </table>

    <!-- Tanda Tangan & Otorisasi -->
    <div class="section-title">Otorisasi & Pengesahan Mutu</div>
    <table class="sign-table">
        <tr>
            <td style="background-color: #f8fafc;">
                <strong>DIPERIKSA OLEH (INSPECTOR)</strong><br><br><br><br>
                <strong><u>{{ $inspection->inspector->name ?? '...........................' }}</u></strong><br>
                <span>Quality Control Inspector</span>
            </td>
            <td style="background-color: #f8fafc;">
                <strong>DIVERIFIKASI OLEH (SUPERVISOR)</strong><br><br><br><br>
                <strong><u>{{ $inspection->verifier->name ?? '...........................' }}</u></strong><br>
                <span>QC Supervisor / Verifier</span>
            </td>
            <td style="background-color: #f8fafc;">
                <strong>DISETUJUI (FACTORY MANAGER)</strong><br><br><br><br>
                <strong><u>PT. Seiwa Indonesia</u></strong><br>
                <span>Management Representative</span>
            </td>
        </tr>
    </table>

    <!-- Footer -->
    <table class="footer" style="width: 100%;">
        <tr>
            <td>Dicetak otomatis pada: {{ now()->translatedFormat('d F Y, H:i:s') }} WIB &bull; Sistem QC Vanbelt PT. Seiwa Indonesia</td>
            <td style="text-align: right;">Dokumen Asli Mutu Pabrik</td>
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
