{{--
    File: resources/views/warehouse/index.blade.php
    Fungsi: Halaman utama modul warehouse
    Deskripsi: Menampilkan antarmuka daftar data, filter pencarian, dan ringkasan informasi modul warehouse.
--}}
@extends('layouts.app')

@section('title', 'Data Gudang - PT. Seiwa Indonesia')
@section('page_title', 'Data Gudang')
@section('page_subtitle', 'Monitoring stok produk jadi (Finished Goods) yang lulus QC dan tersimpan di gudang.')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 pb-1">
        <div class="space-y-1">
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Manajemen Stok Gudang</h1>
            <p class="text-xs text-slate-500 max-w-2xl">Monitoring stok produk jadi (Finished Goods) yang lulus QC dan tersimpan di gudang.</p>
        </div>
        <div class="flex flex-wrap sm:flex-nowrap items-center gap-2.5 self-start xl:self-center flex-shrink-0">
            <a href="{{ route('warehouse.pdf', request()->query()) }}" target="_blank" class="btn-danger !h-9 !px-3.5 !text-xs whitespace-nowrap shadow-sm">
                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                <span>Export PDF</span>
            </a>
            <a href="{{ route('warehouse.export', request()->query()) }}" class="btn-outline !h-9 !px-3.5 !text-xs whitespace-nowrap shadow-sm">
                <svg class="w-3.5 h-3.5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Export CSV</span>
            </a>
            @if(Auth::user()->isAdmin())
            <a href="{{ route('warehouse.create') }}" class="btn-primary !h-9 !px-4 !text-xs whitespace-nowrap shadow-sm">
                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tambah Item Gudang</span>
            </a>
            @endif
        </div>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">&times;</button>
        </div>
    @endif

    <!-- KPI Cards (Fokus Data Gudang) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <!-- 1. Total Stok Masuk -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Semua Stok</p>
                <span class="p-2 bg-blue-50 text-blue-600 rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </span>
            </div>
            <h3 class="text-2xl font-bold text-slate-900 mt-3">{{ number_format($kpi['total_stock']) }} <span class="text-xs text-slate-500 font-normal">pcs</span></h3>
            <p class="text-xs text-slate-400 mt-1">Akumulasi kuantitas produk masuk gudang</p>
        </div>

        <!-- 2. Total Batch Item -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Batch Item</p>
                <span class="p-2 bg-sky-50 text-[#00A3E0] rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </span>
            </div>
            <h3 class="text-2xl font-bold text-slate-900 mt-3">{{ number_format($kpi['total_batches']) }} <span class="text-xs text-slate-500 font-normal">batch</span></h3>
            <p class="text-xs text-slate-400 mt-1">Total lot item tersimpan aktif</p>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('warehouse.index') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Cari Kode / Part / Lot</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari..." class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Status Barang</label>
                <select name="status" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="">Semua Status</option>
                    @foreach($statuses as $st)
                        <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Part Number</label>
                <select name="part_number" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="">Semua Part</option>
                    @foreach($parts as $part)
                        <option value="{{ $part->part_number }}" {{ request('part_number') == $part->part_number ? 'selected' : '' }}>{{ $part->part_number }} - {{ $part->part_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-xs font-semibold rounded-xl shadow-sm transition">Filter</button>
                <a href="{{ route('warehouse.index') }}" class="px-3 py-2 bg-slate-100 text-slate-600 hover:bg-slate-200 text-xs font-semibold rounded-xl transition">Reset</a>
            </div>
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-[11px] font-semibold text-slate-500 uppercase tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3.5 whitespace-nowrap">Kode Item</th>
                        <th class="px-4 py-3.5 whitespace-nowrap">Part Info</th>
                        <th class="px-4 py-3.5 whitespace-nowrap">Lot No</th>
                        <th class="px-4 py-3.5 text-right whitespace-nowrap">Qty Masuk</th>
                        <th class="px-4 py-3.5 text-right whitespace-nowrap">Stok Tersedia</th>
                        <th class="px-4 py-3.5 whitespace-nowrap">Lokasi</th>
                        <th class="px-4 py-3.5 whitespace-nowrap">Status</th>
                        <th class="px-4 py-3.5 whitespace-nowrap">Tgl Masuk</th>
                        <th class="px-4 py-3.5 text-center whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($items as $item)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-4 py-3 font-semibold text-slate-900 whitespace-nowrap">
                                <a href="{{ route('warehouse.show', $item->id) }}" class="text-blue-600 hover:underline">
                                    {{ $item->item_code }}
                                </a>
                                @if($item->inspection_id)
                                    <div class="text-[10px] text-slate-400 font-normal">QC: {{ $item->inspection->inspection_number ?? 'Auto-Sync' }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-800">{{ $item->part_number }}</div>
                                <div class="text-xs text-slate-400">{{ $item->product_name }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs font-mono whitespace-nowrap">{{ $item->lot_number }}</td>
                            <td class="px-4 py-3 text-right font-medium text-slate-800 whitespace-nowrap">{{ number_format($item->quantity) }}</td>
                            <td class="px-4 py-3 text-right font-bold whitespace-nowrap {{ $item->available_stock > 0 ? 'text-emerald-600' : 'text-slate-400' }}">
                                {{ number_format($item->available_stock) }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-700">
                                    {{ $item->location }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($item->status === 'Lulus')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Lulus</span>
                                @elseif($item->status === 'Reject')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">Reject</span>
                                @elseif($item->status === 'Karantina')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Karantina</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">{{ $item->status }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap">
                                {{ $item->entry_date ? \Carbon\Carbon::parse($item->entry_date)->format('d/m/Y') : '-' }}
                            </td>
                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('warehouse.show', $item->id) }}" class="p-1 text-slate-400 hover:text-blue-600 transition" title="Lihat Detail">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    @if(Auth::user()->isAdmin())
                                    <a href="{{ route('warehouse.edit', $item->id) }}" class="p-1 text-slate-400 hover:text-amber-600 transition" title="Edit Item">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <form action="{{ route('warehouse.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data stok gudang ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 text-slate-400 hover:text-rose-600 transition" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-10 text-slate-400">
                                Tidak ada data stok gudang yang sesuai dengan kriteria pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($items->hasPages())
            <div class="px-4 py-3 border-t border-slate-100">
                {{ $items->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
