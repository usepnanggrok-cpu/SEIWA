{{--
    File: resources/views/inspections/show.blade.php
    Fungsi: Halaman rincian data modul inspections
    Deskripsi: Menampilkan informasi mendetail dan status riwayat terkait entitas spesifik pada modul inspections.
--}}
@extends('layouts.app')

@section('title', 'Detail Inspeksi - ' . $inspection->inspection_code)
@section('page_title', 'Detail Inspeksi')
@section('page_subtitle', 'Informasi lengkap spesifikasi, verifikasi, dan hasil pemeriksaan QC V-Belt.')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

@php
    $vbeltLoopPhoto = asset('images/vbelts/vbelt_real_loop.jpg');
    $vbeltTemplates = [
        'V-BELT-A45' => [
            'photo' => $vbeltLoopPhoto,
            'color' => '#2563EB',
            'badge' => 'bg-blue-600',
            'series' => 'A-Series Standard (Royal Blue)',
            'top_width' => '13 mm',
            'thickness' => '8 mm',
        ],
        'V-BELT-A70' => [
            'photo' => $vbeltLoopPhoto,
            'color' => '#0D9488',
            'badge' => 'bg-teal-600',
            'series' => 'A-Series Heat/Oil (Emerald Teal)',
            'top_width' => '13 mm',
            'thickness' => '8 mm',
        ],
        'V-BELT-B80' => [
            'photo' => $vbeltLoopPhoto,
            'color' => '#DC2626',
            'badge' => 'bg-rose-600',
            'series' => 'B-Series Heavy Cogged (Crimson Red)',
            'top_width' => '17 mm',
            'thickness' => '11 mm',
        ],
        'V-BELT-C100' => [
            'photo' => $vbeltLoopPhoto,
            'color' => '#7C3AED',
            'badge' => 'bg-purple-600',
            'series' => 'C-Series Raw Edge (Purple Violet)',
            'top_width' => '22 mm',
            'thickness' => '14 mm',
        ],
        'V-BELT-D120' => [
            'photo' => $vbeltLoopPhoto,
            'color' => '#059669',
            'badge' => 'bg-emerald-600',
            'series' => 'D-Series Agricultural (Forest Green)',
            'top_width' => '32 mm',
            'thickness' => '19 mm',
        ],
    ];
    $tpl = $vbeltTemplates[$inspection->part_number] ?? [
        'photo' => $vbeltLoopPhoto,
        'color' => '#2563EB',
        'badge' => 'bg-blue-600',
        'series' => 'Standard Industrial V-Belt',
        'top_width' => '13 mm',
        'thickness' => '8 mm',
    ];
@endphp

    <!-- Top Navigation & Action Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <a href="{{ route('kanban.index') }}" class="btn-outline">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Kembali ke Kanban</span>
        </a>

        <div class="flex flex-wrap items-center gap-2">
            <!-- Cetak Label Button (Section 27) -->
            <a href="{{ route('inspections.label', $inspection->id) }}" target="_blank" class="btn-primary">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Cetak Label QC</span>
            </a>

            @can('update', $inspection)
                <a href="{{ route('inspections.edit', $inspection->id) }}" class="btn-outline">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    <span>Edit Inspeksi</span>
                </a>
            @endcan

            @if(Auth::user()->isAdmin())
                <form method="POST" action="{{ route('inspections.destroy', $inspection->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus inspeksi ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        <span>Hapus</span>
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Main Detail Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <!-- Header Banner with QR Code (Section 26) -->
        <div class="px-6 sm:px-8 py-6 border-b border-slate-200 bg-slate-50/70 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-start space-x-4">
                <!-- QR Code Box -->
                <div class="p-2 bg-white rounded-xl border border-slate-200 shadow-sm flex flex-col items-center justify-center flex-shrink-0" title="QR Code Inspeksi {{ $inspection->inspection_code }}">
                    {!! $qrCodeSvg !!}
                    <span class="font-mono text-[9px] font-bold text-slate-500 mt-1">{{ $inspection->inspection_code }}</span>
                </div>

                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-2xl font-black text-slate-900 font-mono tracking-tight">{{ $inspection->inspection_code }}</h2>
                        @if($inspection->isOverdue())
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-extrabold bg-rose-600 text-white uppercase tracking-wider animate-pulse">
                                TERLAMBAT
                            </span>
                        @endif
                    </div>
                    <div class="text-xs font-bold text-slate-800 mt-1">{{ $inspection->part_number }} &bull; <span class="text-slate-500 font-normal">{{ $inspection->product_name }}</span></div>
                    <p class="text-[11px] text-slate-400 mt-1">Dibuat pada {{ format_app_datetime($inspection->created_at) }} &bull; Oleh {{ $inspection->creator->name ?? 'Sistem' }}</p>
                </div>
            </div>

            <!-- Current Status & Verification Status -->
            <div class="flex flex-col items-end space-y-2">
                <div class="flex items-center space-x-2">
                    <span class="text-xs text-slate-500">Status:</span>
                    <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-extrabold uppercase tracking-wider border {{ $inspection->status_badge_class }}">
                        {{ $inspection->status }}
                    </span>
                </div>

                <!-- Verification Status (Section 15) -->
                <div class="flex items-center space-x-2">
                    <span class="text-xs text-slate-500">Verifikasi:</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-bold border {{ $inspection->verification_badge_class }}">
                        @if($inspection->verification_status === 'approved')
                            DISETUJUI
                        @elseif($inspection->verification_status === 'rejected')
                            DITOLAK
                        @else
                            MENUNGGU VERIFIKASI
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <!-- Specifications & Right-side Product Template Photo -->
        <div class="p-6 sm:p-8 space-y-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                
                <!-- Parameter Kiri (8 cols) -->
                <div class="lg:col-span-8 grid grid-cols-2 sm:grid-cols-3 gap-5 text-xs">
                    <div>
                        <span class="text-slate-400 block mb-1">Nomor Part:</span>
                        <span class="font-extrabold text-sm text-slate-900">{{ $inspection->part_number }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block mb-1">Nama Produk:</span>
                        <span class="font-semibold text-slate-800">{{ $inspection->product_name }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block mb-1">Tipe / Model:</span>
                        <span class="font-medium text-slate-700">{{ $inspection->type_model ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block mb-1">Pelanggan:</span>
                        <span class="font-medium text-slate-700">{{ $inspection->customer ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block mb-1">Nomor Lot:</span>
                        <span class="font-mono font-bold text-slate-800">{{ $inspection->lot_number }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block mb-1">Line Produksi:</span>
                        <span class="font-semibold text-slate-800">{{ $inspection->production_line }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block mb-1">Jumlah Produksi:</span>
                        <span class="font-black text-slate-900 text-sm">{{ number_format($inspection->quantity) }} pcs</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block mb-1">Inspector:</span>
                        <span class="font-semibold text-blue-600">{{ $inspection->inspector->name ?? 'Belum ditentukan' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block mb-1">Tanggal Produksi:</span>
                        <span class="text-slate-700">{{ format_app_date($inspection->production_date) }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block mb-1">Tanggal Inspeksi:</span>
                        <span class="text-slate-700">{{ format_app_date($inspection->inspection_date) }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block mb-1">Batas Waktu:</span>
                        <span class="font-bold {{ $inspection->isOverdue() ? 'text-rose-600' : 'text-slate-700' }}">
                            {{ format_app_date($inspection->deadline) }}
                        </span>
                    </div>
                    <div>
                        <span class="text-slate-400 block mb-1">Verifikator:</span>
                        <span class="text-slate-700 font-semibold">{{ $inspection->verifier->name ?? '-' }}</span>
                        @if($inspection->verified_at)
                            <span class="text-[10px] text-slate-400 block">{{ format_app_datetime($inspection->verified_at) }}</span>
                        @endif
                    </div>
                </div>

                <!-- Foto Template Produk di Bagian Detail Kanan (4 cols) -->
                <div class="lg:col-span-4 rounded-xl border border-slate-200 bg-slate-50 p-3 space-y-2.5">
                    <div class="flex items-center justify-between text-[11px] font-bold text-slate-700">
                        <span class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full" style="background-color: {{ $tpl['color'] }};"></span>
                            <span>Template Produk V-Belt</span>
                        </span>
                        <span class="px-2 py-0.5 rounded text-[9px] font-extrabold uppercase text-white {{ $tpl['badge'] }}">
                            {{ $inspection->part_number }}
                        </span>
                    </div>

                    <div class="relative rounded-lg overflow-hidden border border-slate-200 bg-white aspect-video shadow-inner group p-2 flex items-center justify-center">
                        <div class="absolute top-0 left-0 right-0 h-1" style="background-color: {{ $tpl['color'] }};"></div>
                        <img
                            src="{{ $tpl['photo'] }}"
                            alt="Template {{ $inspection->part_number }}"
                            class="w-full h-full object-contain transition-transform duration-300 group-hover:scale-105"
                            onerror="this.src='{{ asset('images/vbelts/vbelt_real_loop.jpg') }}'"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent flex items-end p-2.5 pointer-events-none">
                            <div class="text-white">
                                <div class="text-[9px] uppercase tracking-wider text-slate-300">Warna Pembeda:</div>
                                <div class="text-xs font-bold text-white flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full inline-block" style="background-color: {{ $tpl['color'] }};"></span>
                                    <span>{{ $tpl['series'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 text-[10px] text-center pt-1">
                        <div class="p-1.5 rounded-lg bg-white border border-slate-200">
                            <span class="text-slate-400 block text-[9px] font-bold uppercase">Top Width</span>
                            <span class="font-extrabold text-slate-800">{{ $tpl['top_width'] }}</span>
                        </div>
                        <div class="p-1.5 rounded-lg bg-white border border-slate-200">
                            <span class="text-slate-400 block text-[9px] font-bold uppercase">Thickness</span>
                            <span class="font-extrabold text-slate-800">{{ $tpl['thickness'] }}</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- SECTION: HASIL QC (Section 3, 4, 10) -->
            <div class="pt-6 border-t border-slate-200">
                <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-4">Hasil Quality Control (QC)</h3>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-4">
                    <!-- Total Produksi -->
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 text-center">
                        <span class="text-[10px] uppercase font-bold text-slate-600 tracking-wider block">Total Produksi</span>
                        <div class="text-2xl font-black text-slate-900 mt-1">{{ number_format($inspection->quantity) }}</div>
                        <span class="text-[10px] text-slate-500 font-semibold">pcs diproduksi</span>
                    </div>

                    <!-- Jumlah OK -->
                    <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-3.5 text-center">
                        <span class="text-[10px] uppercase font-bold text-emerald-700 tracking-wider block">Jumlah OK</span>
                        <div class="text-2xl font-black text-emerald-700 mt-1">{{ number_format($inspection->ok_quantity) }}</div>
                        <span class="text-[10px] text-emerald-600 font-semibold">pcs Lulus Mutu</span>
                    </div>

                    <!-- Jumlah Reject -->
                    <div class="bg-rose-50 border border-rose-200 rounded-xl p-3.5 text-center">
                        <span class="text-[10px] uppercase font-bold text-rose-700 tracking-wider block">Jumlah Reject</span>
                        <div class="text-2xl font-black text-rose-700 mt-1">{{ number_format($inspection->ng_quantity) }}</div>
                        <span class="text-[10px] text-rose-600 font-semibold">pcs Cacat / Dibuang</span>
                    </div>

                    <!-- Belum Diperiksa -->
                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-3.5 text-center">
                        <span class="text-[10px] uppercase font-bold text-amber-700 tracking-wider block">Belum Diperiksa</span>
                        <div class="text-2xl font-black text-amber-600 mt-1">{{ number_format($inspection->uninspected_quantity) }}</div>
                        <span class="text-[10px] text-amber-600 font-semibold">pcs Dalam Antrean</span>
                    </div>
                </div>

                <!-- Rate Percentages: Pass Rate, Reject Rate, Belum Diperiksa Rate -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-6">
                    <!-- Pass Rate -->
                    <div class="bg-white border border-emerald-200 rounded-xl p-3.5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] uppercase font-bold text-emerald-800 tracking-wider">Pass Rate (Yield)</span>
                            <span class="text-xl font-black text-emerald-600">{{ $inspection->pass_rate }}%</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden mt-2">
                            <div class="bg-emerald-600 h-full rounded-full" style="width: {{ min(100, $inspection->pass_rate) }}%"></div>
                        </div>
                        <span class="text-[9px] text-slate-400 mt-1 block">(Total OK / Total Produksi) × 100%</span>
                    </div>

                    <!-- Reject Rate -->
                    <div class="bg-white border border-rose-200 rounded-xl p-3.5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] uppercase font-bold text-rose-800 tracking-wider">Reject Rate</span>
                            <span class="text-xl font-black text-rose-600">{{ $inspection->reject_rate }}%</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden mt-2">
                            <div class="bg-rose-600 h-full rounded-full" style="width: {{ min(100, $inspection->reject_rate) }}%"></div>
                        </div>
                        <span class="text-[9px] text-slate-400 mt-1 block">(Total Reject / Total Produksi) × 100%</span>
                    </div>

                    <!-- Belum Diperiksa Rate -->
                    <div class="bg-white border border-amber-200 rounded-xl p-3.5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] uppercase font-bold text-amber-800 tracking-wider">Belum Diperiksa Rate</span>
                            <span class="text-xl font-black text-amber-600">{{ $inspection->uninspected_rate }}%</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden mt-2">
                            <div class="bg-amber-500 h-full rounded-full" style="width: {{ min(100, $inspection->uninspected_rate) }}%"></div>
                        </div>
                        <span class="text-[9px] text-slate-400 mt-1 block">(Belum Diperiksa / Total Produksi) × 100%</span>
                    </div>
                </div>

                <!-- DETAIL BARANG REJECT (Section 10 & 11) -->
                @if($inspection->ng_quantity > 0)
                    <div class="p-5 rounded-2xl bg-rose-50 border border-rose-200 mb-6 space-y-3">
                        <div class="flex items-center justify-between pb-2 border-b border-rose-200">
                            <div class="flex items-center space-x-2">
                                <span class="w-3 h-3 rounded-full bg-rose-600"></span>
                                <h4 class="text-xs font-extrabold text-rose-900 uppercase tracking-wider">Detail Barang Reject</h4>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="px-2.5 py-0.5 rounded text-[11px] font-extrabold bg-rose-600 text-white shadow-sm">
                                    [DIBUANG]
                                </span>
                                <a href="{{ route('discarded-stocks.index') }}" class="text-[11px] text-rose-700 font-bold hover:underline">
                                    Buka Data Reject &rarr;
                                </a>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 text-xs">
                            <div>
                                <span class="text-slate-500 block text-[10px] uppercase font-bold">Jumlah Reject:</span>
                                <span class="font-black text-rose-700 text-base">{{ number_format($inspection->ng_quantity) }} pcs</span>
                            </div>
                            <div>
                                <span class="text-slate-500 block text-[10px] uppercase font-bold">Persentase Reject:</span>
                                <span class="font-bold text-rose-700 text-base">{{ $inspection->ng_percentage }}%</span>
                            </div>
                            <div>
                                <span class="text-slate-500 block text-[10px] uppercase font-bold">Jenis Cacat (Defect):</span>
                                <span class="font-bold text-slate-900">{{ $inspection->defect ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-500 block text-[10px] uppercase font-bold">Tindakan:</span>
                                <span class="font-bold text-rose-700">DIBUANG</span>
                            </div>
                        </div>

                        <div>
                            <span class="text-slate-500 block text-[10px] uppercase font-bold">Alasan Reject:</span>
                            <p class="text-xs text-slate-800 mt-0.5 italic bg-white/70 p-2.5 rounded-xl border border-rose-200">
                                {{ $inspection->reject_reason ?? 'Tidak memenuhi standar kualitas.' }}
                            </p>
                        </div>

                        <!-- Keterangan Wajib Perusahaan (Section 11) -->
                        <div class="p-3 bg-white rounded-xl border border-rose-200 text-xs text-slate-700 leading-relaxed">
                            <span class="font-bold text-rose-700">Keterangan:</span> Barang Reject tidak digunakan dalam proses produksi dan dibuang sesuai prosedur perusahaan.
                        </div>
                    </div>
                @endif

                <!-- Catatan Inspector -->
                @if($inspection->notes)
                    <div class="bg-slate-50 rounded-xl p-4 border border-slate-200">
                        <span class="text-[11px] font-bold text-slate-600 uppercase tracking-wider block mb-1">Catatan Inspector:</span>
                        <p class="text-xs text-slate-700 leading-relaxed">{{ $inspection->notes }}</p>
                    </div>
                @endif
            </div>

            <!-- SECTION: VERIFIKASI / APPROVAL QC (Section 15) -->
            <div class="pt-6 border-t border-slate-200">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Verifikasi Mutu & Approval QC</h3>
                        <p class="text-[11px] text-slate-500">Alur: INSPEKSI &rarr; PENGUJIAN &rarr; HASIL QC &rarr; MENUNGGU VERIFIKASI &rarr; DISETUJUI / DITOLAK</p>
                    </div>

                    <span class="px-3 py-1 rounded-xl text-xs font-extrabold uppercase border {{ $inspection->verification_badge_class }}">
                        {{ strtoupper($inspection->verification_status ?? 'pending') }}
                    </span>
                </div>

                @if($inspection->verification_status === 'rejected')
                    <div class="mb-4 p-4 bg-rose-50 border border-rose-200 rounded-xl">
                        <div class="flex items-center gap-2 text-rose-800 font-bold text-xs mb-1">
                            <svg class="w-4 h-4 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <span>Alasan Verifikasi Ditolak:</span>
                        </div>
                        <p class="text-xs text-rose-900 pl-6 leading-relaxed whitespace-pre-line font-medium">{{ $inspection->verification_notes ?? 'Tidak ada alasan penolakan yang dicatat.' }}</p>
                        @if($inspection->verifier)
                            <span class="block text-[11px] text-rose-600 pl-6 mt-1.5 font-medium">Diverifikasi oleh: {{ $inspection->verifier->name }} &bull; {{ $inspection->verified_at?->translatedFormat('d M Y, H:i') ?? '-' }}</span>
                        @endif
                    </div>
                @elseif($inspection->verification_status === 'approved' && $inspection->verifier)
                    <div class="mb-4 p-3.5 bg-emerald-50 border border-emerald-200 rounded-xl text-xs text-emerald-800 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Diverifikasi & Disetujui oleh: <strong>{{ $inspection->verifier->name }}</strong></span>
                        </div>
                        <span class="text-[11px] text-emerald-600">{{ $inspection->verified_at?->translatedFormat('d M Y, H:i') ?? '-' }}</span>
                    </div>
                @endif

                @if(Auth::user()->isAdmin())
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <div class="text-xs font-bold text-slate-800 mb-2">Panel Tindakan Verifikasi (Administrator)</div>
                        <div class="flex flex-wrap items-center gap-2">
                            <form method="POST" action="{{ route('inspections.verify', $inspection->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menyetujui (Approve) verifikasi inspeksi ini?');">
                                @csrf
                                <input type="hidden" name="verification_status" value="approved">
                                <input type="hidden" name="notes" value="Verifikasi disetujui oleh {{ Auth::user()->name }}">

                                <button type="submit" class="btn-success">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span>Setujui (Approve)</span>
                                </button>
                            </form>

                            <button type="button" onclick="openRejectVerificationModal()" class="btn-danger">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                <span>Tolak (Reject)</span>
                            </button>
                        </div>
                    </div>
                @endif
            </div>

            <!-- SECTION: BUKTI INSPEKSI / FOTO (Section 17) -->
            <div class="pt-6 border-t border-slate-200">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Bukti Inspeksi (Dokumentasi Foto)</h3>
                        <p class="text-[11px] text-slate-500">Foto fisik barang, label lot, pengujian, dan bukti visual cacat</p>
                    </div>

                    @can('update', $inspection)
                        <button onclick="document.getElementById('uploadPhotoBox').classList.toggle('hidden')" class="btn-secondary">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span>Unggah Foto</span>
                        </button>
                    @endcan
                </div>

                <!-- Form Upload Foto -->
                <div id="uploadPhotoBox" class="hidden mb-4 p-4 bg-slate-50 rounded-2xl border border-slate-200 animate-fade-in">
                    <form method="POST" action="{{ route('inspections.upload-photo', $inspection->id) }}" enctype="multipart/form-data" class="flex flex-col sm:flex-row items-center gap-3">
                        @csrf
                        <input type="file" name="photo" accept="image/*" required class="text-xs file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white cursor-pointer">
                        <select name="file_type" required class="select-custom sm:w-48">
                            <option value="hasil">Hasil Pemeriksaan</option>
                            <option value="defect">Foto Defect</option>
                            <option value="barang">Foto Barang</option>
                            <option value="label">Label / Lot</option>
                        </select>
                        <input type="text" name="caption" placeholder="Keterangan foto (opsional)" class="input-custom flex-1">
                        <button type="submit" class="btn-primary">
                            <span>Simpan Foto</span>
                        </button>
                    </form>
                </div>

                <!-- Photo Gallery Grid -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    @forelse($inspection->photos as $photo)
                        <div class="group relative rounded-xl overflow-hidden border border-slate-200 bg-slate-100 shadow-sm">
                            <img src="{{ asset($photo->file_path) }}" alt="{{ $photo->caption ?? 'Bukti Inspeksi' }}" class="w-full h-32 object-cover cursor-pointer hover:opacity-95 transition" onclick="previewImage('{{ asset($photo->file_path) }}', '{{ $photo->caption ?? $photo->file_type }}')">
                            
                            <div class="p-2 bg-white flex items-center justify-between text-[10px]">
                                <span class="font-bold text-slate-700 uppercase tracking-wider truncate">{{ $photo->file_type }}</span>
                                @if(Auth::user()->isAdmin())
                                    <form method="POST" action="{{ route('inspections.destroy-photo', [$inspection->id, $photo->id]) }}" onsubmit="return confirm('Hapus foto ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-500 hover:text-rose-700 p-0.5" title="Hapus foto">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-8 text-center text-xs text-slate-400 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                            Belum ada bukti foto yang diunggah untuk inspeksi ini.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Modal Image Preview -->
<div id="imagePreviewModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-sm hidden animate-fade-in" onclick="closeImagePreview()">
    <div class="max-w-3xl w-full bg-white rounded-2xl overflow-hidden shadow-2xl" onclick="event.stopPropagation()">
        <div class="p-3 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
            <span id="previewCaption" class="text-xs font-bold text-slate-800">Preview Foto</span>
            <button onclick="closeImagePreview()" class="text-slate-400 hover:text-slate-700 p-1 font-bold text-lg">&times;</button>
        </div>
        <div class="p-2 flex items-center justify-center bg-slate-950">
            <img id="previewImg" src="" alt="Bukti Foto" class="max-h-[75vh] w-auto object-contain">
        </div>
    </div>
</div>

@if(Auth::user()->isAdmin())
<!-- Modal Tolak Verifikasi -->
<div id="rejectVerificationModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden animate-fade-in" onclick="closeRejectVerificationModal()">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-2xl overflow-hidden border border-slate-100" onclick="event.stopPropagation()">
        <form method="POST" action="{{ route('inspections.verify', $inspection->id) }}">
            @csrf
            <input type="hidden" name="verification_status" value="rejected">

            <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-rose-50/60">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-900">Tolak Verifikasi Inspeksi</h4>
                        <p class="text-[11px] text-slate-500 font-mono">{{ $inspection->inspection_code }}</p>
                    </div>
                </div>
                <button type="button" onclick="closeRejectVerificationModal()" class="text-slate-400 hover:text-slate-600 p-1 text-lg font-bold leading-none">&times;</button>
            </div>

            <div class="p-5 space-y-3">
                <label for="verification_notes" class="block text-xs font-semibold text-slate-700">
                    Alasan Penolakan <span class="text-rose-500">*</span>
                </label>
                <textarea 
                    id="verification_notes" 
                    name="verification_notes" 
                    rows="4" 
                    required 
                    placeholder="Tuliskan alasan penolakan secara spesifik (misal: defect belum terdata lengkap, pengujian visual belum dilampirkan, toleransi fisik melebihi batas)..."
                    class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl focus:ring-2 focus:ring-rose-500 focus:outline-none transition-all placeholder:text-slate-400 leading-relaxed"
                >{{ old('verification_notes') }}</textarea>
                @error('verification_notes')
                    <p class="text-[11px] text-rose-600 font-medium">{{ $message }}</p>
                @enderror
                <p class="text-[11px] text-slate-400">Catatan ini akan dikirim ke inspector via notifikasi dan tercatat di riwayat audit.</p>
            </div>

            <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeRejectVerificationModal()" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-800 bg-white border border-slate-200 rounded-xl transition-colors">
                    Batal
                </button>
                <button type="submit" class="btn-danger">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    <span>Konfirmasi Penolakan</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endif

<script>
    function previewImage(src, caption) {
        document.getElementById('previewImg').src = src;
        document.getElementById('previewCaption').innerText = caption || 'Bukti Inspeksi QC';
        document.getElementById('imagePreviewModal').classList.remove('hidden');
    }

    function closeImagePreview() {
        document.getElementById('imagePreviewModal').classList.add('hidden');
    }

    function openRejectVerificationModal() {
        const modal = document.getElementById('rejectVerificationModal');
        if (modal) {
            modal.classList.remove('hidden');
            const textarea = document.getElementById('verification_notes');
            if (textarea) setTimeout(() => textarea.focus(), 50);
        }
    }

    function closeRejectVerificationModal() {
        const modal = document.getElementById('rejectVerificationModal');
        if (modal) modal.classList.add('hidden');
    }
</script>

@if($errors->has('verification_notes'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        openRejectVerificationModal();
    });
</script>
@endif
@endsection
