{{--
    File: resources/views/discarded-stocks/show.blade.php
    Fungsi: Halaman rincian data modul discarded-stocks
    Deskripsi: Menampilkan informasi mendetail dan status riwayat terkait entitas spesifik pada modul discarded-stocks.
--}}
@extends('layouts.app')

@section('title', 'Detail Data Reject - ' . ($item->inspection->inspection_code ?? $item->part_number))
@section('page_title', 'Detail Data Reject')
@section('page_subtitle', 'Informasi riwayat barang reject dengan tindakan DIBUANG dari hasil QC.')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Breadcrumb & Back -->
    <div class="flex items-center justify-between">
        <a href="{{ route('discarded-stocks.index') }}" class="inline-flex items-center text-xs font-semibold text-slate-600 hover:text-blue-600 transition">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Kembali ke Data Reject</span>
        </a>

        @if($item->inspection_id)
            <a href="{{ route('inspections.show', $item->inspection_id) }}" class="px-3.5 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-xl text-xs font-bold transition flex items-center space-x-1">
                <span>Lihat Detail Inspeksi</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        @endif
    </div>

    <!-- Origin Notice Banner (Section 7) -->
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-center justify-between shadow-sm">
        <div class="flex items-center space-x-3">
            <div class="w-8 h-8 rounded-xl bg-rose-600 text-white flex items-center justify-center font-bold">
                QC
            </div>
            <div>
                <span class="font-black text-sm block">Barang ini berasal dari hasil QC Reject.</span>
                <p class="text-[11px] text-rose-700 mt-0.5">Tercatat secara otomatis dan tidak digunakan dalam proses produksi lanjutan.</p>
            </div>
        </div>
        <span class="px-3 py-1 rounded-xl text-xs font-black bg-rose-600 text-white uppercase shadow-sm">
            {{ $item->action }}
        </span>
    </div>

    <!-- Main Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden p-6 sm:p-8 space-y-6">
        <div class="pb-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <span class="text-xs font-mono font-bold text-blue-600">Kode Inspeksi: {{ $item->inspection->inspection_code ?? '-' }}</span>
                <h2 class="text-2xl font-black text-slate-900 mt-1">{{ $item->part_number }}</h2>
                <div class="text-xs text-slate-500">{{ $item->product_name }}</div>
            </div>
            <div class="text-right">
                <span class="text-[10px] font-bold text-slate-400 uppercase block">Jumlah Reject</span>
                <div class="text-xl sm:text-2xl font-black text-rose-600">{{ number_format($item->quantity) }} pcs</div>
            </div>
        </div>

        <!-- Details Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-5 text-xs">
            <div>
                <span class="text-slate-400 block mb-1">Nomor Lot:</span>
                <span class="font-mono font-bold text-slate-800 text-sm">{{ $item->lot_number }}</span>
            </div>
            <div>
                <span class="text-slate-400 block mb-1">Line Produksi:</span>
                <span class="font-semibold text-slate-800">{{ $item->production_line }}</span>
            </div>
            <div>
                <span class="text-slate-400 block mb-1">Jenis Defect:</span>
                <span class="font-bold text-rose-700 text-sm">{{ $item->defect_name ?? '-' }}</span>
            </div>
            <div>
                <span class="text-slate-400 block mb-1">Inspector:</span>
                <span class="font-semibold text-slate-800">{{ $item->inspector->name ?? '-' }}</span>
            </div>
            <div>
                <span class="text-slate-400 block mb-1">Tanggal Dibuang:</span>
                <span class="font-mono text-slate-800">{{ $item->discarded_date ? $item->discarded_date->format('d F Y') : '-' }}</span>
            </div>
            <div>
                <span class="text-slate-400 block mb-1">Tindakan:</span>
                <span class="px-2 py-0.5 rounded text-[10px] font-extrabold bg-rose-100 text-rose-800 border border-rose-200 uppercase">
                    {{ $item->action }}
                </span>
            </div>
        </div>

        <!-- Alasan Reject Box -->
        <div>
            <span class="text-xs font-bold text-slate-700 block mb-1">Alasan Reject:</span>
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 text-xs text-slate-800 italic leading-relaxed">
                {{ $item->reject_reason ?? 'Tidak ada alasan spesifik yang dicatat.' }}
            </div>
        </div>

        <!-- Defect Photos if available -->
        @if($item->inspection && $item->inspection->photos->count() > 0)
            <div class="pt-4 border-t border-slate-200">
                <span class="text-xs font-bold text-slate-800 block mb-3">Foto Bukti Defect / Inspeksi:</span>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    @foreach($item->inspection->photos as $photo)
                        <div class="rounded-xl overflow-hidden border border-slate-200">
                            <img src="{{ asset($photo->file_path) }}" alt="{{ $photo->caption ?? 'Foto Defect' }}" class="w-full h-28 object-cover">
                            <div class="p-1.5 bg-slate-50 text-[10px] font-bold text-slate-600 text-center uppercase">
                                {{ $photo->file_type }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Riwayat Perubahan / Audit Trail -->
        <div class="pt-4 border-t border-slate-200">
            <span class="text-xs font-bold text-slate-800 block mb-3">Riwayat Catatan Perubahan:</span>
            <div class="divide-y divide-slate-100 border border-slate-100 rounded-xl overflow-hidden">
                @forelse($activityLogs as $log)
                    <div class="p-3 bg-white flex items-center justify-between text-xs">
                        <div>
                            <div class="font-bold text-slate-800">{{ $log->user->name ?? 'Sistem' }}</div>
                            <div class="text-slate-600 text-[11px]">{{ $log->description }}</div>
                        </div>
                        <div class="text-right text-[10px] text-slate-400 font-mono">
                            {{ $log->created_at->format('d/m/Y H:i') }}
                        </div>
                    </div>
                @empty
                    <div class="p-4 text-center text-xs text-slate-400">Belum ada riwayat perubahan tambahan.</div>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection
