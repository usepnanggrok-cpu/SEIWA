{{--
    File: resources/views/warehouse/edit.blade.php
    Fungsi: Formulir edit data modul warehouse
    Deskripsi: Menyediakan form pengubahan dan pembaruan informasi entitas yang sudah ada pada modul warehouse.
--}}
@extends('layouts.app')

@section('title', 'Edit Item Stok Gudang - PT. Seiwa Indonesia')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-navy">Edit Item Gudang: {{ $item->item_code }}</h1>
            <p class="text-sm text-slate-500 mt-1">Perbarui kuantitas stok tersedia, penempatan rak, atau status barang.</p>
        </div>
        <a href="{{ route('warehouse.index') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition">
            Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-6">
        <form action="{{ route('warehouse.update', $item->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-2">Kode Item (Sistem)</label>
                    <input type="text" value="{{ $item->item_code }}" disabled class="w-full px-3 py-2 text-sm bg-slate-100 border border-slate-200 rounded-lg text-slate-500 cursor-not-allowed">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-2">Part Number <span class="text-rose-500">*</span></label>
                    <input type="text" name="part_number" value="{{ old('part_number', $item->part_number) }}" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-2">Nama Produk / Tipe Belt <span class="text-rose-500">*</span></label>
                    <input type="text" name="product_name" value="{{ old('product_name', $item->product_name) }}" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-2">Nomor Lot / Batch <span class="text-rose-500">*</span></label>
                    <input type="text" name="lot_number" value="{{ old('lot_number', $item->lot_number) }}" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-2">Tanggal Masuk Gudang <span class="text-rose-500">*</span></label>
                    <input type="date" name="entry_date" value="{{ old('entry_date', \Carbon\Carbon::parse($item->entry_date)->format('Y-m-d')) }}" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-2">Total Kuantitas Masuk (pcs) <span class="text-rose-500">*</span></label>
                    <input type="number" name="quantity" value="{{ old('quantity', $item->quantity) }}" min="1" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-2">Stok Tersedia Saat Ini (pcs) <span class="text-rose-500">*</span></label>
                    <input type="number" name="available_stock" value="{{ old('available_stock', $item->available_stock) }}" min="0" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-2">Lokasi Rak / Penyimpanan <span class="text-rose-500">*</span></label>
                    <select name="location" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        @foreach($locations as $loc)
                            <option value="{{ $loc->location_code }}" {{ old('location', $item->location) == $loc->location_code ? 'selected' : '' }}>{{ $loc->location_code }} ({{ $loc->location_name }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-2">Status Produk <span class="text-rose-500">*</span></label>
                    <select name="status" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        @foreach($statuses as $st)
                            <option value="{{ $st }}" {{ old('status', $item->status) == $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-2">Catatan / Keterangan Perubahan</label>
                    <textarea name="notes" rows="3" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('notes', $item->notes) }}</textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                <a href="{{ route('warehouse.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 rounded-lg transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-sm transition">Perbarui Data Gudang</button>
            </div>
        </form>
    </div>
</div>
@endsection
