{{--
    File: resources/views/kanban/pdf.blade.php
    Fungsi: Template cetak dokumen PDF: kanban
    Deskripsi: Menata tata letak (layout) cetak PDF untuk dokumen kanban agar rapi dan siap cetak/arsip.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>QC Kanban Board - PT. Seiwa Indonesia</title>
    <style>
        @page { margin: 22px 28px 36px 28px; }
        body {
            font-family: DejaVu Sans, 'Helvetica Neue', Arial, sans-serif;
            font-size: 8px;
            color: #0f172a;
            line-height: 1.35;
            background-color: #ffffff;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2.5px solid #005B94;
            padding-bottom: 6px;
            margin-bottom: 8px;
        }
        .header-table td { vertical-align: middle; }
        .company-sub { font-size: 7.5px; color: #64748b; margin-top: 2px; line-height: 1.2; }
        .report-title-box {
            background-color: #005B94;
            color: #ffffff;
            padding: 5px 12px;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1px;
            text-align: center;
            border-radius: 3px;
            text-transform: uppercase;
        }
        .report-subtitle {
            font-size: 8px;
            color: #2563eb;
            font-weight: bold;
            text-align: center;
            margin-top: 3px;
            letter-spacing: 0.5px;
        }
        .meta-table { width: 100%; border-collapse: collapse; font-size: 7.5px; color: #334155; margin-top: 3px; }
        .meta-table td { padding: 1.2px 0; vertical-align: top; }

        .filter-bar {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 3px solid #2563eb;
            border-radius: 3px;
            padding: 5px 8px;
            margin-bottom: 8px;
            font-size: 7.5px;
            color: #334155;
        }
        .filter-bar strong { color: #005B94; }

        .board { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .board > tbody > tr > td { vertical-align: top; padding: 0 3px; }

        .col-header {
            background-color: #005B94;
            color: #ffffff;
            font-weight: bold;
            font-size: 8px;
            text-align: center;
            padding: 4px 2px;
            border-radius: 3px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .col-count {
            font-size: 7px;
            color: #bfdbfe;
            font-weight: normal;
        }
        .col-header.masuk { background-color: #1d4ed8; }
        .col-header.inspeksi { background-color: #0284c7; }
        .col-header.pengujian { background-color: #7c3aed; }
        .col-header.review { background-color: #d97706; }
        .col-header.lulus { background-color: #16a34a; }
        .col-header.ditolak { background-color: #dc2626; }

        .kcard {
            border: 1px solid #cbd5e1;
            border-left: 3px solid #2563eb;
            background-color: #ffffff;
            border-radius: 3px;
            padding: 4px 5px;
            margin-top: 4px;
            page-break-inside: avoid;
        }
        .kcard.ditolak { border-left-color: #dc2626; background-color: #fef7f7; }
        .kcard.lulus { border-left-color: #16a34a; background-color: #f6fdf8; }
        .kcard.review { border-left-color: #d97706; }
        .kcard.pengujian { border-left-color: #7c3aed; }
        .kcard.inspeksi { border-left-color: #0284c7; }

        .kcard-code { font-family: monospace; font-weight: bold; font-size: 7.5px; color: #1d4ed8; }
        .kcard-part { font-weight: bold; font-size: 7.5px; color: #0f172a; margin-top: 1px; }
        .kcard-meta { font-size: 6.8px; color: #64748b; margin-top: 1px; }
        .kcard-grid { width: 100%; border-collapse: collapse; margin-top: 2px; }
        .kcard-grid td { font-size: 6.8px; color: #475569; padding: 0.5px 0; }

        .badge {
            display: inline-block;
            padding: 0.5px 3px;
            border-radius: 2px;
            font-weight: bold;
            font-size: 6.5px;
        }
        .badge-kritis { background-color: #dc2626; color: #ffffff; }
        .badge-tinggi { background-color: #f59e0b; color: #ffffff; }
        .badge-sedang { background-color: #3b82f6; color: #ffffff; }
        .badge-rendah { background-color: #94a3b8; color: #ffffff; }

        .thumb {
            width: 34px;
            height: 22px;
            object-fit: contain;
            float: right;
            border: 0.5px solid #e2e8f0;
            border-radius: 2px;
            background-color: #f8fafc;
        }

        .empty-col {
            text-align: center;
            color: #94a3b8;
            font-size: 7px;
            padding: 12px 2px;
            border: 1px dashed #e2e8f0;
            border-radius: 3px;
            margin-top: 4px;
        }

        .footer {
            margin-top: 8px;
            border-top: 1px solid #cbd5e1;
            padding-top: 4px;
            font-size: 7px;
            color: #64748b;
            width: 100%;
        }
        .pagenum:before { content: counter(page); }
        .pagecount:before { content: counter(pages); }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>

    <!-- Header -->
    <table class="header-table">
        <tr>
            <td style="width: 55%;">
                <img src="{{ public_path('images/seiwa-pdf-logo.png') }}" style="width: 175px; height: auto; display: block; margin-bottom: 6px;" alt="SEIWA Logo">
                <div class="company-sub">
                    <strong>PT. SEIWA INDONESIA</strong><br>
                    Kawasan Industri MM2100, Cikarang Barat, Bekasi 17520, Jawa Barat, Indonesia
                </div>
            </td>
            <td style="width: 45%; vertical-align: top;">
                <div class="report-title-box">QC VANBELT &bull; KANBAN BOARD</div>
                <div class="report-subtitle">QUALITY CONTROL KANBAN BOARD REPORT</div>
                <table class="meta-table" style="width: 100%; margin-top: 5px;">
                    <tr>
                        <td style="width: 42%; text-align: right; color: #64748b;">No. Dokumen:</td>
                        <td style="width: 58%; text-align: right; font-weight: bold; font-family: monospace;">KBN-RPT-{{ date('Ymd') }}-{{ str_pad(array_sum(array_map(fn($c) => $c['count'], $columns)), 3, '0', STR_PAD_LEFT) }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: right; color: #64748b;">Waktu Cetak:</td>
                        <td style="text-align: right; font-weight: bold;">{{ $generatedAt }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: right; color: #64748b;">Dicetak Oleh:</td>
                        <td style="text-align: right; font-weight: bold;">{{ $generatedBy }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Active Filter Summary -->
    <div class="filter-bar">
        <strong>FILTER AKTIF:</strong>
        @if (!empty($filterParams['line']) || !empty($filterParams['inspector_name']) || !empty($filterParams['status']) || !empty($filterParams['priority']) || !empty($filterParams['search']))
            Line: <strong>{{ $filterParams['line'] ?? 'Semua' }}</strong> &bull;
            Inspector: <strong>{{ $filterParams['inspector_name'] ?? 'Semua' }}</strong> &bull;
            Status: <strong>{{ $filterParams['status'] ?? 'Semua' }}</strong> &bull;
            Prioritas: <strong>{{ $filterParams['priority'] ?? 'Semua' }}</strong>
            @if (!empty($filterParams['search']))
                &bull; Pencarian: <strong>"{{ $filterParams['search'] }}"</strong>
            @endif
        @else
            Tidak ada filter aktif &mdash; menampilkan seluruh data Kanban (semua line, inspector, status, dan prioritas).
        @endif
        <span style="float: right;">Total Inspeksi: <strong>{{ array_sum(array_map(fn($c) => $c['count'], $columns)) }} data</strong></span>
    </div>

    <!-- Kanban Board: 6 Columns -->
    <table class="board">
        <tbody>
            <tr>
                @foreach ($columns as $colKey => $column)
                    <td style="width: 16.6%;">
                        <div class="col-header {{ strtolower($colKey) }}">
                            {{ $column['title'] }}<br>
                            <span class="col-count">{{ $column['count'] }} item</span>
                        </div>
                        @forelse ($column['items'] as $item)
                            @php
                                $partPhoto = $masterParts[$item->part_number]->photo ?? null;
                            @endphp
                            <div class="kcard {{ strtolower($colKey) }}">
                                @if ($partPhoto)
                                    <img class="thumb" src="{{ public_path($partPhoto) }}" alt="">
                                @endif
                                <div class="kcard-code">{{ $item->inspection_code }}</div>
                                <div class="kcard-part">{{ $item->part_number }}</div>
                                <div class="kcard-meta">Lot: {{ $item->lot_number }} &bull; Qty: {{ number_format($item->quantity) }} pcs</div>
                                <table class="kcard-grid">
                                    <tr>
                                        <td style="width: 55%;">Line: <strong>{{ $item->production_line }}</strong></td>
                                        <td style="width: 45%;">Prioritas: <span class="badge badge-{{ strtolower($item->priority) }}">{{ $item->priority }}</span></td>
                                    </tr>
                                    <tr>
                                        <td>Inspector: <strong>{{ $item->inspector->name ?? '-' }}</strong></td>
                                        <td class="text-right">Progress: <strong>{{ $item->progress ?? 0 }}%</strong></td>
                                    </tr>
                                    <tr>
                                        <td>Tgl: {{ $item->inspection_date ? \Carbon\Carbon::parse($item->inspection_date)->format('d/m/Y') : '-' }}</td>
                                        <td class="text-right">OK: <strong style="color:#16a34a;">{{ number_format($item->ok_quantity) }}</strong> / NG: <strong style="color:#dc2626;">{{ number_format($item->ng_quantity) }}</strong></td>
                                    </tr>
                                </table>
                            </div>
                        @empty
                            <div class="empty-col">Tidak ada item</div>
                        @endforelse
                    </td>
                @endforeach
            </tr>
        </tbody>
    </table>

    <!-- Footer -->
    <table class="footer">
        <tr>
            <td style="width: 60%;">
                <strong>QC VANBELT</strong> &bull; PT. SEIWA INDONESIA &bull; Standar Mutu JIS K 6323 / ISO 9001:2015
            </td>
            <td style="width: 40%; text-align: right;">
                Dicetak {{ date('d/m/Y H:i') }}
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
