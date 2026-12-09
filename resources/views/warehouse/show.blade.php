{{--
    File: resources/views/warehouse/show.blade.php
    Fungsi: Halaman rincian data modul warehouse
    Deskripsi: Menampilkan informasi mendetail dan status riwayat terkait entitas spesifik pada modul warehouse.
--}}
@extends('layouts.app')

@section('title', 'Detail Stok Gudang - PT. Seiwa Indonesia')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold text-navy">{{ $item->item_code }}</h1>
                @if($item->status === 'Lulus')
                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-800">Lulus QC</span>
                @elseif($item->status === 'Reject')
                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-rose-100 text-rose-800">Reject</span>
                @else
                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-slate-100 text-slate-700">{{ $item->status }}</span>
                @endif
            </div>
            <p class="text-sm text-slate-500 mt-1">{{ $item->product_name }} ({{ $item->part_number }})</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('warehouse.index') }}" class="px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition">
                Kembali
            </a>
            @if(Auth::user()->isAdmin())
            <a href="{{ route('warehouse.edit', $item->id) }}" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition">
                Edit Item
            </a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Main Details -->
        <div class="md:col-span-2 bg-white rounded-xl border border-slate-100 shadow-sm p-6 space-y-6">
            <h2 class="text-base font-semibold text-navy border-b border-slate-100 pb-3">Informasi Stok Gudang</h2>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-4 text-sm">
                <div>
                    <dt class="text-xs font-semibold text-slate-400 uppercase">Kode Item</dt>
                    <dd class="text-slate-900 font-mono font-medium mt-0.5">{{ $item->item_code }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-slate-400 uppercase">Part Number</dt>
                    <dd class="text-slate-900 font-medium mt-0.5">{{ $item->part_number }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold text-slate-400 uppercase">Nama Produk</dt>
                    <dd class="text-slate-900 font-medium mt-0.5">{{ $item->product_name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-slate-400 uppercase">Nomor Lot / Batch</dt>
                    <dd class="text-slate-900 font-mono font-medium mt-0.5">{{ $item->lot_number }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-slate-400 uppercase">Lokasi Rak Penyimpanan</dt>
                    <dd class="text-slate-900 font-medium mt-0.5 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        </svg>
                        {{ $item->location }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-slate-400 uppercase">Tanggal Masuk</dt>
                    <dd class="text-slate-900 font-medium mt-0.5">{{ $item->entry_date ? \Carbon\Carbon::parse($item->entry_date)->format('d F Y') : '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-slate-400 uppercase">Petugas Penerima / Input</dt>
                    <dd class="text-slate-900 font-medium mt-0.5">{{ $item->creator->name ?? 'Sistem QC Sync' }}</dd>
                </div>
                @if($item->notes)
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold text-slate-400 uppercase">Catatan</dt>
                    <dd class="text-slate-700 bg-slate-50 p-3 rounded-lg mt-1 text-xs">{{ $item->notes }}</dd>
                </div>
                @endif
            </dl>

            <!-- Linked Inspection -->
            @if($item->inspection)
                <div class="mt-6 pt-6 border-t border-slate-100">
                    <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">Tautan Inspeksi QC</h3>
                    <div class="bg-blue-50/50 border border-blue-100 rounded-xl p-4 flex items-center justify-between">
                        <div>
                            <div class="font-semibold text-navy">{{ $item->inspection->inspection_number }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">
                                Line: {{ $item->inspection->production_line }} | Tgl: {{ $item->inspection->inspection_date ? \Carbon\Carbon::parse($item->inspection->inspection_date)->format('d/m/Y') : '-' }}
                            </div>
                        </div>
                        <a href="{{ route('inspections.show', $item->inspection->id) }}" class="text-xs font-medium text-blue-600 hover:text-blue-800 underline">
                            Lihat Dokumen QC &rarr;
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <!-- Stock Status Card & Movement Logs -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-6 text-center">
                <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Kuantitas Tersedia</div>
                <div class="text-2xl sm:text-3xl font-extrabold text-navy mt-2">{{ number_format($item->available_stock) }}</div>
                <div class="text-xs text-slate-500 mt-1">dari total masuk {{ number_format($item->quantity) }} pcs</div>

                <div class="w-full bg-slate-100 rounded-full h-2.5 mt-4 overflow-hidden">
                    @php
                        $percent = $item->quantity > 0 ? ($item->available_stock / $item->quantity) * 100 : 0;
                    @endphp
                    <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ min(100, $percent) }}%"></div>
                </div>
                <div class="text-xs text-slate-400 mt-1.5 text-right">{{ round($percent, 1) }}% tersedia</div>
            </div>

            <!-- Audit Activity on Item -->
            <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-5">
                <h3 class="text-xs font-semibold text-navy uppercase tracking-wider mb-3">Riwayat Log Mutasi</h3>
                <div class="space-y-3">
                    @forelse($movementLogs as $log)
                        <div class="text-xs border-l-2 border-blue-500 pl-3 py-1">
                            <div class="font-medium text-slate-800">{{ $log->description }}</div>
                            <div class="text-[10px] text-slate-400 mt-0.5">
                                {{ $log->user->name ?? 'System' }} &bull; {{ $log->created_at->diffForHumans() }}
                            </div>
                        </div>
                    @empty
                        <div class="text-xs text-slate-400 italic">Belum ada riwayat aktivitas.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
