{{--
    File: resources/views/inspections/edit.blade.php
    Fungsi: Formulir edit data modul inspections
    Deskripsi: Menyediakan form pengubahan dan pembaruan informasi entitas yang sudah ada pada modul inspections.
--}}
@extends('layouts.app')

@section('title', 'Edit Inspeksi - ' . $inspection->inspection_code)
@section('page_title', 'Edit Inspeksi')
@section('page_subtitle', 'Perbarui data spesifikasi dan hasil pengujian ' . $inspection->inspection_code)

@section('content')
<div class="max-w-4xl mx-auto">

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <!-- Card Header -->
        <div class="px-6 py-5 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Formulir Edit Inspeksi: <span class="font-mono text-blue-600">{{ $inspection->inspection_code }}</span></h2>
                <p class="text-xs text-slate-500 mt-0.5">Perbarui parameter produk, data produksi, dan hasil uji mutu QC</p>
            </div>
            <a href="{{ route('inspections.show', $inspection->id) }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800 flex items-center space-x-1">
                <span>Batal</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </a>
        </div>

        <form method="POST" action="{{ route('inspections.update', $inspection->id) }}" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-8" id="inspectionEditForm">
            @csrf
            @method('PUT')

            <!-- SECTION 1: INFORMASI PRODUK -->
            <div>
                <div class="flex items-center space-x-2 pb-2 mb-4 border-b border-slate-200">
                    <span class="w-6 h-6 rounded-full bg-blue-100 text-blue-700 text-xs font-bold flex items-center justify-center">1</span>
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Informasi Produk</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Nomor Part -->
                    <div>
                        <label for="part_number" class="block text-xs font-semibold text-slate-700 mb-1">
                            Nomor Part <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            list="partList"
                            id="part_number"
                            name="part_number"
                            value="{{ old('part_number', $inspection->part_number) }}"
                            required
                            class="w-full px-3.5 py-2.5 bg-slate-50 border @error('part_number') border-rose-500 @else border-slate-300 @enderror rounded-xl text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition font-semibold"
                            onchange="autoFillPart(this.value)"
                        >
                        <datalist id="partList">
                            @foreach ($masterParts as $mp)
                                <option value="{{ $mp->part_number }}">{{ $mp->product_name }}</option>
                            @endforeach
                        </datalist>
                    </div>

                    <!-- Nama Produk -->
                    <div>
                        <label for="product_name" class="block text-xs font-semibold text-slate-700 mb-1">
                            Nama Produk <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="product_name"
                            name="product_name"
                            value="{{ old('product_name', $inspection->product_name) }}"
                            required
                            class="w-full px-3.5 py-2.5 bg-slate-50 border @error('product_name') border-rose-500 @else border-slate-300 @enderror rounded-xl text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition"
                        >
                    </div>

                    <!-- Tipe / Model -->
                    <div>
                        <label for="type_model" class="block text-xs font-semibold text-slate-700 mb-1">
                            Tipe / Model / Spesifikasi
                        </label>
                        <input
                            type="text"
                            id="type_model"
                            name="type_model"
                            value="{{ old('type_model', $inspection->type_model) }}"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition"
                        >
                    </div>

                    <!-- Pelanggan -->
                    <div>
                        <label for="customer" class="block text-xs font-semibold text-slate-700 mb-1">
                            Pelanggan (Customer)
                        </label>
                        <input
                            type="text"
                            id="customer"
                            name="customer"
                            value="{{ old('customer', $inspection->customer) }}"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition"
                        >
                    </div>
                </div>
            </div>

            <!-- SECTION 2: INFORMASI PRODUKSI -->
            <div>
                <div class="flex items-center space-x-2 pb-2 mb-4 border-b border-slate-200">
                    <span class="w-6 h-6 rounded-full bg-blue-100 text-blue-700 text-xs font-bold flex items-center justify-center">2</span>
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Informasi Produksi</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Nomor Lot -->
                    <div>
                        <label for="lot_number" class="block text-xs font-semibold text-slate-700 mb-1">
                            Nomor Lot <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="lot_number"
                            name="lot_number"
                            value="{{ old('lot_number', $inspection->lot_number) }}"
                            required
                            class="w-full px-3.5 py-2.5 bg-slate-50 border @error('lot_number') border-rose-500 @else border-slate-300 @enderror rounded-xl text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition font-mono font-bold"
                        >
                    </div>

                    <!-- Tanggal Produksi -->
                    <div>
                        <label for="production_date" class="block text-xs font-semibold text-slate-700 mb-1">
                            Tanggal Produksi
                        </label>
                        <input
                            type="date"
                            id="production_date"
                            name="production_date"
                            value="{{ old('production_date', $inspection->production_date ? $inspection->production_date->format('Y-m-d') : '') }}"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition"
                        >
                    </div>

                    <!-- Line Produksi -->
                    <div>
                        <label for="production_line" class="block text-xs font-semibold text-slate-700 mb-1">
                            Line Produksi <span class="text-rose-500">*</span>
                        </label>
                        <select
                            id="production_line"
                            name="production_line"
                            required
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition font-semibold"
                        >
                            @foreach ($lines as $ln)
                                <option value="{{ $ln }}" {{ old('production_line', $inspection->production_line) == $ln ? 'selected' : '' }}>{{ $ln }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Jumlah Produksi -->
                    <div>
                        <label for="quantity" class="block text-xs font-semibold text-slate-700 mb-1">
                            Jumlah Produksi (pcs) <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="number"
                            id="quantity"
                            name="quantity"
                            value="{{ old('quantity', $inspection->quantity) }}"
                            min="1"
                            required
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition font-bold"
                            oninput="calculateStats()"
                        >
                    </div>
                </div>
            </div>

            <!-- SECTION 3: INFORMASI QC & STATUS -->
            <div>
                <div class="flex items-center space-x-2 pb-2 mb-4 border-b border-slate-200">
                    <span class="w-6 h-6 rounded-full bg-blue-100 text-blue-700 text-xs font-bold flex items-center justify-center">3</span>
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Informasi QC & Status</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Inspector -->
                    <div>
                        <label for="inspector_id" class="block text-xs font-semibold text-slate-700 mb-1">
                            Inspector <span class="text-rose-500">*</span>
                        </label>
                        <select
                            id="inspector_id"
                            name="inspector_id"
                            required
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition font-semibold"
                        >
                            @foreach ($inspectors as $ins)
                                <option value="{{ $ins->id }}" {{ old('inspector_id', $inspection->inspector_id) == $ins->id ? 'selected' : '' }}>
                                    {{ $ins->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <input type="hidden" name="priority" value="{{ $inspection->priority ?? 'Sedang' }}">

                    <!-- Tanggal Inspeksi -->
                    <div>
                        <label for="inspection_date" class="block text-xs font-semibold text-slate-700 mb-1">
                            Tanggal Inspeksi
                        </label>
                        <input
                            type="date"
                            id="inspection_date"
                            name="inspection_date"
                            value="{{ old('inspection_date', $inspection->inspection_date ? $inspection->inspection_date->format('Y-m-d') : '') }}"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition"
                        >
                    </div>

                    <!-- Deadline -->
                    <div>
                        <label for="deadline" class="block text-xs font-semibold text-slate-700 mb-1">
                            Batas Waktu (Deadline)
                        </label>
                        <input
                            type="date"
                            id="deadline"
                            name="deadline"
                            value="{{ old('deadline', $inspection->deadline ? $inspection->deadline->format('Y-m-d') : '') }}"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition"
                        >
                    </div>
                </div>

                <!-- Status Select -->
                <div class="mt-4">
                    <label for="status" class="block text-xs font-semibold text-slate-700 mb-1">
                        Status Saat Ini <span class="text-rose-500">*</span>
                    </label>
                    <select
                        id="status"
                        name="status"
                        required
                        onchange="calculateStats()"
                        class="w-full sm:w-64 px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition font-bold"
                    >
                        @foreach ($statuses as $st)
                            <option value="{{ $st }}" {{ old('status', $inspection->status) == $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- SECTION 4: HASIL QC & PROGRESS -->
            <div>
                <div class="flex items-center space-x-2 pb-2 mb-4 border-b border-slate-200">
                    <span class="w-6 h-6 rounded-full bg-blue-100 text-blue-700 text-xs font-bold flex items-center justify-center">4</span>
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Hasil Quality Control</h3>
                </div>

                <!-- Live Validation Banner -->
                <div id="validationWarning" class="hidden mb-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold flex items-center space-x-2">
                    <svg class="w-4 h-4 flex-shrink-0 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span id="validationWarningText">Jumlah OK dan Reject tidak boleh melebihi jumlah produksi.</span>
                </div>

                <div class="space-y-4">
                    <!-- Progress Pemeriksaan (Otomatis) -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block text-xs font-semibold text-slate-700 flex items-center gap-1.5">
                                <span>Progress Pemeriksaan (%)</span>
                                <span class="text-[9px] font-semibold text-blue-700 bg-blue-50 border border-blue-200 px-1.5 py-0.5 rounded">Otomatis</span>
                            </label>
                            <span id="progress_badge" class="text-xs font-extrabold text-blue-600">{{ old('progress', $inspection->progress) }}%</span>
                        </div>
                        <div class="w-full h-2.5 bg-slate-200 rounded-full overflow-hidden">
                            <div id="progress_fill" class="h-full bg-blue-600 rounded-full transition-all duration-300" style="width: {{ old('progress', $inspection->progress) }}%"></div>
                        </div>
                        <input type="hidden" id="progress" name="progress" value="{{ old('progress', $inspection->progress) }}">
                        <p class="text-[10px] text-slate-400 mt-1">Otomatis dihitung dari jumlah yang telah diperiksa: (OK + Reject) / Total Produksi × 100%</p>
                    </div>

                    <!-- Panel Ringkasan & Input Hasil QC -->
                    <div class="p-4 sm:p-5 bg-slate-50 rounded-2xl border border-slate-200 mb-4 space-y-4">
                        
                        <!-- A. Jumlah Produksi & B. Hasil Pemeriksaan (4 Kolom) -->
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3.5">
                            <!-- A. Total Produksi -->
                            <div class="p-3 bg-white rounded-xl border border-slate-200 shadow-sm flex flex-col justify-between">
                                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Total Produksi</span>
                                <div class="mt-1 flex items-baseline gap-1">
                                    <span id="display_total_prod" class="text-xl font-black text-slate-900">{{ number_format($inspection->quantity) }}</span>
                                    <span class="text-[11px] font-semibold text-slate-400">pcs</span>
                                </div>
                                <span class="text-[10px] text-slate-400 mt-1 block">Volume produksi lot</span>
                            </div>

                            <!-- B1. Jumlah OK (Input) -->
                            <div class="p-3 bg-white rounded-xl border border-emerald-300 shadow-sm">
                                <label for="ok_quantity" class="block text-[10px] font-bold text-emerald-800 uppercase tracking-wider mb-1">
                                    Jumlah OK (Lulus)
                                </label>
                                <div class="relative">
                                    <input
                                        type="number"
                                        id="ok_quantity"
                                        name="ok_quantity"
                                        value="{{ old('ok_quantity', $inspection->ok_quantity) }}"
                                        min="0"
                                        class="w-full px-2.5 py-1.5 bg-emerald-50/50 border border-emerald-300 rounded-lg text-sm text-emerald-950 font-black focus:ring-2 focus:ring-emerald-500 focus:outline-none"
                                        oninput="calculateStats()"
                                    >
                                </div>
                                <span class="text-[10px] text-emerald-600 font-semibold mt-1 block">Memenuhi standar mutu</span>
                            </div>

                            <!-- B2. Jumlah Reject (Input) -->
                            <div class="p-3 bg-white rounded-xl border border-rose-300 shadow-sm">
                                <label for="ng_quantity" class="block text-[10px] font-bold text-rose-800 uppercase tracking-wider mb-1">
                                    Jumlah Reject (NG)
                                </label>
                                <div class="relative">
                                    <input
                                        type="number"
                                        id="ng_quantity"
                                        name="ng_quantity"
                                        value="{{ old('ng_quantity', $inspection->ng_quantity) }}"
                                        min="0"
                                        class="w-full px-2.5 py-1.5 bg-rose-50/50 border border-rose-300 rounded-lg text-sm text-rose-950 font-black focus:ring-2 focus:ring-rose-500 focus:outline-none"
                                        oninput="calculateStats()"
                                    >
                                </div>
                                <span class="text-[10px] text-rose-600 font-semibold mt-1 block">Barang cacat (dibuang)</span>
                            </div>

                            <!-- B3. Belum Diperiksa (Otomatis) -->
                            <div class="p-3 bg-white rounded-xl border border-amber-300 shadow-sm flex flex-col justify-between">
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] font-bold text-amber-800 uppercase tracking-wider">Belum Diperiksa</span>
                                    <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                </div>
                                <div class="mt-1 flex items-baseline gap-1">
                                    <span id="display_uninspected" class="text-xl font-black text-amber-600">{{ number_format($inspection->uninspected_quantity) }}</span>
                                    <span class="text-[11px] font-semibold text-slate-400">pcs</span>
                                </div>
                                <span class="text-[10px] text-amber-700/80 font-medium mt-1 block">Otomatis dihitung sistem</span>
                            </div>
                        </div>

                        <!-- C. Persentase Hasil QC (3 Kolom Card) -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-3 border-t border-slate-200/80">
                            <!-- Pass Rate (Yield) -->
                            <div class="p-3 bg-white rounded-xl border border-slate-200 shadow-sm">
                                <div class="flex items-center justify-between text-xs font-bold text-slate-600 mb-1">
                                    <span class="text-[11px] uppercase tracking-wider font-extrabold text-emerald-800">Pass Rate (Yield)</span>
                                    <span id="stat_ok_pct" class="text-base font-black text-emerald-600">{{ $inspection->pass_rate }}%</span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden mt-1.5">
                                    <div id="stat_ok_bar" class="bg-emerald-600 h-full rounded-full transition-all duration-300" style="width: {{ min(100, $inspection->pass_rate) }}%"></div>
                                </div>
                                <div class="text-[10px] text-slate-400 mt-1 font-medium">(Jumlah OK / Total Produksi) × 100%</div>
                            </div>

                            <!-- Reject Rate -->
                            <div class="p-3 bg-white rounded-xl border border-slate-200 shadow-sm">
                                <div class="flex items-center justify-between text-xs font-bold text-slate-600 mb-1">
                                    <span class="text-[11px] uppercase tracking-wider font-extrabold text-rose-800">Reject Rate</span>
                                    <span id="stat_ng_pct" class="text-base font-black text-rose-600">{{ $inspection->reject_rate }}%</span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden mt-1.5">
                                    <div id="stat_ng_bar" class="bg-rose-600 h-full rounded-full transition-all duration-300" style="width: {{ min(100, $inspection->reject_rate) }}%"></div>
                                </div>
                                <div class="text-[10px] text-slate-400 mt-1 font-medium">(Jumlah Reject / Total Produksi) × 100%</div>
                            </div>

                            <!-- Belum Diperiksa Rate -->
                            <div class="p-3 bg-white rounded-xl border border-slate-200 shadow-sm">
                                <div class="flex items-center justify-between text-xs font-bold text-slate-600 mb-1">
                                    <span class="text-[11px] uppercase tracking-wider font-extrabold text-amber-800">Belum Diperiksa Rate</span>
                                    <span id="stat_uninspected_pct" class="text-base font-black text-amber-600">{{ $inspection->uninspected_rate }}%</span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden mt-1.5">
                                    <div id="stat_uninspected_bar" class="bg-amber-500 h-full rounded-full transition-all duration-300" style="width: {{ min(100, $inspection->uninspected_rate) }}%"></div>
                                </div>
                                <div class="text-[10px] text-slate-400 mt-1 font-medium">(Belum Diperiksa / Total Produksi) × 100%</div>
                            </div>
                        </div>

                    </div>

                    <!-- Conditional Reject Details Section (Shown when ng_quantity > 0) -->
                    <div id="rejectDetailsSection" class="{{ $inspection->ng_quantity > 0 ? '' : 'hidden' }} p-5 bg-rose-50/50 rounded-2xl border border-rose-200 space-y-4">
                        <div class="flex items-center justify-between pb-2 border-b border-rose-200/60">
                            <div class="flex items-center space-x-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-rose-600"></span>
                                <h4 class="text-xs font-extrabold text-rose-900 uppercase tracking-wider">Detail Barang Reject</h4>
                            </div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-extrabold bg-rose-600 text-white uppercase">DIBUANG</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="defect" class="block text-xs font-semibold text-slate-800 mb-1">
                                    Jenis Cacat (Defect) <span class="text-rose-600">*</span>
                                </label>
                                <input
                                    type="text"
                                    list="defectList"
                                    id="defect"
                                    name="defect"
                                    value="{{ old('defect', $inspection->defect) }}"
                                    placeholder="Pilih atau ketik defect..."
                                    class="w-full px-3.5 py-2.5 bg-white border border-rose-300 rounded-xl text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500 font-semibold"
                                >
                                <datalist id="defectList">
                                    @foreach($masterDefects as $md)
                                        <option value="{{ $md->defect_name }}">{{ $md->category }}</option>
                                    @endforeach
                                </datalist>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-1">
                                    Tindakan Barang Reject
                                </label>
                                <div class="flex items-center space-x-2">
                                    <input
                                        type="text"
                                        name="reject_action"
                                        value="{{ $inspection->reject_action ?? 'DIBUANG' }}"
                                        readonly
                                        class="w-32 px-3 py-2 bg-rose-100 border border-rose-300 rounded-xl text-xs font-extrabold text-rose-800 text-center"
                                    >
                                    <span class="text-[11px] text-slate-500 italic">Standar Prosedur Perusahaan</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="reject_reason" class="block text-xs font-semibold text-slate-800 mb-1">
                                Alasan Reject <span class="text-rose-600">*</span>
                            </label>
                            <textarea
                                id="reject_reason"
                                name="reject_reason"
                                rows="2"
                                placeholder="Jelaskan alasan barang tidak lulus toleransi mutu..."
                                class="w-full px-3.5 py-2 bg-white border border-rose-300 rounded-xl text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500"
                            >{{ old('reject_reason', $inspection->reject_reason ?? 'Tidak memenuhi standar kualitas.') }}</textarea>
                        </div>

                        <div class="p-3 bg-white/80 rounded-xl border border-rose-200 text-[11px] text-slate-600">
                            <span class="font-bold text-rose-700">Keterangan:</span> Barang Reject tidak digunakan dalam proses produksi dan dibuang sesuai prosedur perusahaan. Modul <strong>Data Reject</strong> akan otomatis diperbarui.
                        </div>
                    </div>

                    <!-- Upload Foto Tambahan -->
                    <div class="mt-4">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            Upload Foto Bukti Tambahan
                        </label>
                        <input
                            type="file"
                            name="photos[]"
                            multiple
                            accept="image/*"
                            class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-600 file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700"
                        >
                    </div>

                    <!-- Catatan Inspector -->
                    <div>
                        <label for="notes" class="block text-xs font-semibold text-slate-700 mb-1">Catatan Inspector</label>
                        <textarea
                            id="notes"
                            name="notes"
                            rows="2"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition"
                        >{{ old('notes', $inspection->notes) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-slate-200 flex items-center justify-end space-x-3">
                <a href="{{ route('inspections.show', $inspection->id) }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition">
                    Batal
                </a>
                <button
                    type="submit"
                    id="submitBtn"
                    class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white rounded-xl text-xs font-semibold shadow-lg shadow-blue-500/25 transition flex items-center space-x-2"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Perbarui Inspeksi</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const masterPartsData = {!! json_encode($masterParts->keyBy('part_number')) !!};

    function autoFillPart(partNum) {
        if (masterPartsData[partNum]) {
            const part = masterPartsData[partNum];
            document.getElementById('product_name').value = part.product_name || '';
            document.getElementById('type_model').value = part.specification || '';
            document.getElementById('customer').value = part.customer || '';
        }
    }

    function calculateStats() {
        const qtyInput = document.getElementById('quantity');
        const okInput = document.getElementById('ok_quantity');
        const ngInput = document.getElementById('ng_quantity');

        // Prevent negative values
        if (qtyInput && parseInt(qtyInput.value) < 0) qtyInput.value = 0;
        if (okInput && parseInt(okInput.value) < 0) okInput.value = 0;
        if (ngInput && parseInt(ngInput.value) < 0) ngInput.value = 0;

        const qty = parseInt(qtyInput ? qtyInput.value : 0) || 0;
        const ok = parseInt(okInput ? okInput.value : 0) || 0;
        const ng = parseInt(ngInput ? ngInput.value : 0) || 0;

        const warningBanner = document.getElementById('validationWarning');
        const warningText = document.getElementById('validationWarningText');
        const submitBtn = document.getElementById('submitBtn');
        const rejectSection = document.getElementById('rejectDetailsSection');

        // Update display total produksi
        const displayProdEl = document.getElementById('display_total_prod');
        if (displayProdEl) {
            displayProdEl.innerText = new Intl.NumberFormat('id-ID').format(qty);
        }

        // Hitung Belum Diperiksa = Total Produksi - Jumlah OK - Jumlah Reject
        const uninspected = Math.max(0, qty - ok - ng);
        const displayUninspectedEl = document.getElementById('display_uninspected');
        if (displayUninspectedEl) {
            displayUninspectedEl.innerText = new Intl.NumberFormat('id-ID').format(uninspected);
        }

        // Hitung Progress Pemeriksaan Otomatis = (OK + Reject) / Total Produksi * 100
        const inspectedTotal = ok + ng;
        const autoProgress = qty > 0 ? Math.min(100, Math.round((inspectedTotal / qty) * 100)) : 0;
        const progressBadge = document.getElementById('progress_badge');
        const progressFill = document.getElementById('progress_fill');
        const progressInput = document.getElementById('progress');
        if (progressBadge) progressBadge.innerText = autoProgress + '%';
        if (progressFill) progressFill.style.width = autoProgress + '%';
        if (progressInput) progressInput.value = autoProgress;

        const statusSelect = document.getElementById('status');
        const isLulus = statusSelect && statusSelect.value === 'Lulus';

        // Validasi: OK + NG tidak boleh melebihi total produksi & status Lulus wajib 100% diperiksa
        if ((ok + ng) > qty) {
            if (warningBanner) {
                warningBanner.classList.remove('hidden');
                if (warningText) {
                    warningText.innerText = 'Jumlah OK (' + ok.toLocaleString('id-ID') + ') + Reject (' + ng.toLocaleString('id-ID') + ') = ' + (ok + ng).toLocaleString('id-ID') + ' pcs, melebihi total produksi (' + qty.toLocaleString('id-ID') + ' pcs).';
                }
            }
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            }
        } else if (isLulus && inspectedTotal < qty) {
            const remaining = qty - inspectedTotal;
            if (warningBanner) {
                warningBanner.classList.remove('hidden');
                if (warningText) {
                    warningText.innerText = 'Status tidak dapat diubah menjadi Lulus karena belum semua stok diperiksa (masih tersisa ' + remaining.toLocaleString('id-ID') + ' pcs belum diperiksa).';
                }
            }
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            }
        } else {
            if (warningBanner) warningBanner.classList.add('hidden');
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        }

        if (ng > 0) {
            if (rejectSection) rejectSection.classList.remove('hidden');
            const defectInput = document.getElementById('defect');
            const rejectReasonInput = document.getElementById('reject_reason');
            if (defectInput) defectInput.required = true;
            if (rejectReasonInput) rejectReasonInput.required = true;
        } else {
            if (rejectSection) rejectSection.classList.add('hidden');
            const defectInput = document.getElementById('defect');
            const rejectReasonInput = document.getElementById('reject_reason');
            if (defectInput) defectInput.required = false;
            if (rejectReasonInput) rejectReasonInput.required = false;
        }

        // Persentase Hasil QC menggunakan Denominator Total Produksi
        // Pass Rate = (Jumlah OK / Total Produksi) × 100%
        // Reject Rate = (Jumlah Reject / Total Produksi) × 100%
        // Belum Diperiksa Rate = (Belum Diperiksa / Total Produksi) × 100%
        if (qty > 0) {
            const okPct = ((ok / qty) * 100).toFixed(1);
            const ngPct = ((ng / qty) * 100).toFixed(1);
            const uninspectedPct = ((uninspected / qty) * 100).toFixed(1);

            document.getElementById('stat_ok_pct').innerText = okPct.replace('.', ',') + '%';
            document.getElementById('stat_ng_pct').innerText = ngPct.replace('.', ',') + '%';
            const uninspRateEl = document.getElementById('stat_uninspected_pct');
            if (uninspRateEl) uninspRateEl.innerText = uninspectedPct.replace('.', ',') + '%';

            const okBar = document.getElementById('stat_ok_bar');
            const ngBar = document.getElementById('stat_ng_bar');
            const uninspBar = document.getElementById('stat_uninspected_bar');
            if (okBar) okBar.style.width = Math.min(100, parseFloat(okPct)) + '%';
            if (ngBar) ngBar.style.width = Math.min(100, parseFloat(ngPct)) + '%';
            if (uninspBar) uninspBar.style.width = Math.min(100, parseFloat(uninspectedPct)) + '%';
        } else {
            document.getElementById('stat_ok_pct').innerText = '0%';
            document.getElementById('stat_ng_pct').innerText = '0%';
            const uninspRateEl = document.getElementById('stat_uninspected_pct');
            if (uninspRateEl) uninspRateEl.innerText = '0%';

            const okBar = document.getElementById('stat_ok_bar');
            const ngBar = document.getElementById('stat_ng_bar');
            const uninspBar = document.getElementById('stat_uninspected_bar');
            if (okBar) okBar.style.width = '0%';
            if (ngBar) ngBar.style.width = '0%';
            if (uninspBar) uninspBar.style.width = '0%';
        }
    }

    document.addEventListener('DOMContentLoaded', calculateStats);
</script>
@endsection
