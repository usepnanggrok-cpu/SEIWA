{{--
    File: resources/views/warehouse/create.blade.php
    Fungsi: Formulir tambah data modul warehouse
    Deskripsi: Menyediakan form input terstruktur untuk menambahkan entitas baru pada modul warehouse.
--}}
@extends('layouts.app')

@section('title', 'Tambah Item Stok Gudang - PT. Seiwa Indonesia')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-navy">Tambah Item Gudang Manual</h1>
            <p class="text-sm text-slate-500 mt-1">Pencatatan stok fisik langsung ke sistem gudang.</p>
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
        <form action="{{ route('warehouse.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Part Selection -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-2">Pilih Part Number <span class="text-rose-500">*</span></label>
                    <select id="part_select" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="">-- Pilih dari Master Part --</option>
                        @foreach($parts as $part)
                            <option value="{{ $part->part_number }}" data-name="{{ $part->part_name }}">{{ $part->part_number }} - {{ $part->part_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-2">Part Number <span class="text-rose-500">*</span></label>
                    <input type="text" name="part_number" id="part_number" value="{{ old('part_number') }}" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="Contoh: VB-001">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-2">Nama Produk / Tipe Belt <span class="text-rose-500">*</span></label>
                    <input type="text" name="product_name" id="product_name" value="{{ old('product_name') }}" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="Contoh: Vanbelt Raw Edge Cogged B-35">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-2">Nomor Lot / Batch <span class="text-rose-500">*</span></label>
                    <input type="text" name="lot_number" value="{{ old('lot_number') }}" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="Contoh: LOT-202609-001">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-2">Tanggal Masuk Gudang <span class="text-rose-500">*</span></label>
                    <input type="date" name="entry_date" value="{{ old('entry_date', date('Y-m-d')) }}" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-2">Kuantitas Masuk (pcs) <span class="text-rose-500">*</span></label>
                    <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 1) }}" min="1" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-2">Stok Tersedia Saat Ini (pcs)</label>
                    <input type="number" name="available_stock" id="available_stock" value="{{ old('available_stock') }}" min="0" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="Opsional (default = jumlah masuk)">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-2">Lokasi Rak / Penyimpanan <span class="text-rose-500">*</span></label>
                    <select name="location" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="">-- Pilih Lokasi --</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->location_code }}" {{ old('location') == $loc->location_code ? 'selected' : '' }}>{{ $loc->location_code }} ({{ $loc->location_name }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-2">Status Produk <span class="text-rose-500">*</span></label>
                    <select name="status" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        @foreach($statuses as $st)
                            <option value="{{ $st }}" {{ old('status', 'Lulus') == $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-2">Catatan / Referensi Dokumen</label>
                    <textarea name="notes" rows="3" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="Catatan pergerakan, kondisi pallet, dsb.">{{ old('notes') }}</textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                <a href="{{ route('warehouse.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 rounded-lg transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-sm transition">Simpan Item Gudang</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('part_select').addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        if (selected.value) {
            document.getElementById('part_number').value = selected.value;
            document.getElementById('product_name').value = selected.getAttribute('data-name');
        }
    });

    document.getElementById('quantity').addEventListener('input', function() {
        const avail = document.getElementById('available_stock');
        if (!avail.value || avail.value === '') {
            avail.value = this.value;
        }
    });
</script>
@endsection
