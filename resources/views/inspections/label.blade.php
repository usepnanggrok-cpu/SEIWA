{{--
    File: resources/views/inspections/label.blade.php
    Fungsi: Tampilan Blade: inspections/label
    Deskripsi: Menyajikan antarmuka visual pengguna untuk fitur inspections - label.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Label QC - {{ $inspection->inspection_code }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { background: white; margin: 0; padding: 0; }
            .no-print { display: none !important; }
            .label-card { box-shadow: none !important; border: 2px solid #000 !important; }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen flex flex-col items-center justify-center p-6">

    <!-- Action Bar -->
    <div class="no-print mb-6 flex items-center space-x-3">
        <button onclick="window.print()" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-lg shadow-blue-500/30 flex items-center space-x-2 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            <span>Cetak Label Sekarang</span>
        </button>
        <button onclick="window.close()" class="px-4 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-800 rounded-xl text-xs font-semibold transition">
            Tutup
        </button>
    </div>

    <!-- Industrial QC Label (Standard JIS) -->
    <div class="label-card bg-white p-6 rounded-2xl border-2 border-slate-900 shadow-2xl max-w-md w-full text-slate-900">
        <!-- Header Brand -->
        <div class="flex items-center justify-between pb-3 border-b-2 border-slate-900">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset('images/seiwa-print-logo.svg') }}" class="h-9" alt="SEIWA Logo">
            </div>
            <div class="text-right">
                <span class="text-xs font-black tracking-wider uppercase px-2.5 py-1 rounded bg-[#005B94] text-white">QC VANBELT</span>
            </div>
        </div>

        <!-- Body Grid -->
        <div class="grid grid-cols-3 gap-3 py-4 border-b-2 border-slate-900 text-xs">
            <!-- Left 2 Cols: Details -->
            <div class="col-span-2 space-y-2">
                <div>
                    <span class="text-[10px] font-bold text-slate-500 uppercase block">Part Number:</span>
                    <span class="text-base font-black text-slate-900 font-mono tracking-tight">{{ $inspection->part_number }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-slate-500 uppercase block">Nama Produk:</span>
                    <span class="font-bold text-slate-800 text-xs truncate block">{{ $inspection->product_name }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-slate-500 uppercase block">Nomor Lot:</span>
                    <span class="text-sm font-black text-slate-900 font-mono">{{ $inspection->lot_number }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-slate-500 uppercase block">Line Produksi / Qty:</span>
                    <span class="font-bold text-slate-800 text-xs">{{ $inspection->production_line }} &bull; {{ number_format($inspection->quantity) }} pcs</span>
                </div>
            </div>

            <!-- Right Col: QR Code -->
            <div class="flex flex-col items-center justify-center p-1 bg-slate-50 rounded-xl border border-slate-200">
                {!! $qrCodeSvg !!}
                <span class="font-mono text-[9px] font-bold text-slate-700 mt-1">{{ $inspection->inspection_code }}</span>
            </div>
        </div>

        <!-- Footer Status & Sign -->
        <div class="pt-3 grid grid-cols-3 gap-2 text-xs items-center">
            <div>
                <span class="text-[9px] font-bold text-slate-500 uppercase block">Status Mutu:</span>
                <span class="inline-block font-black text-xs px-2 py-0.5 rounded border {{ $inspection->status_badge_class }}">
                    {{ strtoupper($inspection->status) }}
                </span>
            </div>
            <div>
                <span class="text-[9px] font-bold text-slate-500 uppercase block">Inspector:</span>
                <span class="font-bold text-slate-800 text-[11px] truncate block">{{ $inspection->inspector->name ?? '-' }}</span>
            </div>
            <div class="text-right">
                <span class="text-[9px] font-bold text-slate-500 uppercase block">Tanggal:</span>
                <span class="font-mono font-bold text-slate-800 text-[11px]">{{ $inspection->inspection_date ? $inspection->inspection_date->format('d/m/Y') : date('d/m/Y') }}</span>
            </div>
        </div>
    </div>

</body>
</html>
