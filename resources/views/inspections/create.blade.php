{{--
    File: resources/views/inspections/create.blade.php
    Fungsi: Formulir tambah data modul inspections
    Deskripsi: Menyediakan form input terstruktur untuk menambahkan entitas baru pada modul inspections.
--}}
@extends('layouts.app')

@section('title', 'Tambah Inspeksi')
@section('page_title', 'Tambah Inspeksi QC')
@section('page_subtitle', 'Pendaftaran batch baru pemeriksaan Quality Control V-Belt PT. Seiwa Indonesia.')

@section('content')
<div class="max-w-7xl mx-auto">

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- KOLOM KIRI (Formulir Pendaftaran Inspeksi) -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <!-- Card Header -->
            <div class="px-5 py-4 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Formulir Pendaftaran Inspeksi Baru</h2>
                    <p class="text-[11px] text-slate-500 mt-0.5">Lengkapi parameter produk, data produksi, dan hasil uji mutu QC</p>
                </div>
                <a href="{{ route('kanban.index') }}" class="btn-outline">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>Kembali</span>
                </a>
            </div>

            <form method="POST" action="{{ route('inspections.store') }}" enctype="multipart/form-data" class="p-5 sm:p-6 space-y-6 text-xs" id="inspectionForm">
                @csrf

                <!-- SECTION 1: INFORMASI PRODUK -->
                <div>
                    <div class="flex items-center space-x-2 pb-2 mb-4 border-b border-slate-200">
                        <span class="w-6 h-6 rounded-full bg-sky-100 text-[#005B94] text-xs font-bold flex items-center justify-center">1</span>
                        <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Informasi Produk (Master Part)</h3>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Nomor Part -->
                        <div class="sm:col-span-2">
                            <label for="part_number" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Nomor Part / Jenis V-Belt <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input
                                    type="text"
                                    list="partList"
                                    id="part_number"
                                    name="part_number"
                                    value="{{ old('part_number') }}"
                                    required
                                    placeholder="Pilih atau ketik nomor part (V-BELT-A45, V-BELT-A70, V-BELT-B80, ...)"
                                    class="input-custom font-semibold pr-10 @error('part_number') border-rose-500 @enderror"
                                    onchange="autoFillPart(this.value)"
                                    oninput="autoFillPart(this.value)"
                                    autocomplete="off"
                                >
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>
                            <datalist id="partList">
                                @foreach ($masterParts as $mp)
                                    <option value="{{ $mp->part_number }}">{{ $mp->product_name }}{{ $mp->type ? ' (' . $mp->type . ')' : '' }}</option>
                                @endforeach
                            </datalist>
                            <p class="text-[11px] text-slate-400 mt-1">Pilih part untuk menampilkan foto template asli dari internet dan spesifikasi di panel kanan.</p>
                            @error('part_number')
                                <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nama Produk -->
                        <div>
                            <label for="product_name" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Nama Produk <span class="text-rose-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="product_name"
                                name="product_name"
                                value="{{ old('product_name') }}"
                                required
                                placeholder="Nama produk V-Belt"
                                class="input-custom @error('product_name') border-rose-500 @enderror"
                            >
                            @error('product_name')
                                <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tipe / Model -->
                        <div>
                            <label for="type_model" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Tipe / Model / Spesifikasi
                            </label>
                            <input
                                type="text"
                                id="type_model"
                                name="type_model"
                                value="{{ old('type_model') }}"
                                placeholder="Contoh: A45 High Power / Industrial"
                                class="input-custom"
                            >
                        </div>

                        <!-- Pelanggan -->
                        <div class="sm:col-span-2">
                            <label for="customer" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Pelanggan (Customer)
                            </label>
                            <input
                                type="text"
                                id="customer"
                                name="customer"
                                value="{{ old('customer') }}"
                                placeholder="Contoh: PT. Astra Daihatsu Motor"
                                class="input-custom"
                            >
                        </div>
                    </div>
                </div>

                <!-- SECTION 2: INFORMASI PRODUKSI -->
                <div>
                    <div class="flex items-center space-x-2 pb-2 mb-4 border-b border-slate-200">
                        <span class="w-6 h-6 rounded-full bg-sky-100 text-[#005B94] text-xs font-bold flex items-center justify-center">2</span>
                        <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Informasi Produksi & Batch</h3>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Nomor Lot -->
                        <div>
                            <label for="lot_number" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Nomor Lot Produksi <span class="text-rose-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="lot_number"
                                name="lot_number"
                                value="{{ old('lot_number', 'L'.date('ymd').'-01') }}"
                                required
                                placeholder="Contoh: L260921-01"
                                class="input-custom font-mono font-bold @error('lot_number') border-rose-500 @enderror"
                            >
                            @error('lot_number')
                                <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tanggal Produksi -->
                        <div>
                            <label for="production_date" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Tanggal Produksi
                            </label>
                            <input
                                type="date"
                                id="production_date"
                                name="production_date"
                                value="{{ old('production_date', date('Y-m-d')) }}"
                                class="input-custom"
                            >
                        </div>

                        <!-- Line Produksi -->
                        <div>
                            <label for="production_line" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Line Produksi <span class="text-rose-500">*</span>
                            </label>
                            <select
                                id="production_line"
                                name="production_line"
                                required
                                class="select-custom font-semibold @error('production_line') border-rose-500 @enderror"
                            >
                                <option value="">-- Pilih Line Produksi --</option>
                                @foreach ($lines as $ln)
                                    <option value="{{ $ln }}" {{ old('production_line') == $ln ? 'selected' : '' }}>{{ $ln }}</option>
                                @endforeach
                            </select>
                            @error('production_line')
                                <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Jumlah Produksi -->
                        <div>
                            <label for="quantity" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Jumlah Produksi (pcs) <span class="text-rose-500">*</span>
                            </label>
                            <input
                                type="number"
                                id="quantity"
                                name="quantity"
                                value="{{ old('quantity', 1000) }}"
                                min="1"
                                required
                                placeholder="Contoh: 1000"
                                class="input-custom font-bold @error('quantity') border-rose-500 @enderror"
                                oninput="calculateStats()"
                            >
                            @error('quantity')
                                <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- SECTION 3: INFORMASI QC & JADWAL -->
                <div>
                    <div class="flex items-center space-x-2 pb-2 mb-4 border-b border-slate-200">
                        <span class="w-6 h-6 rounded-full bg-sky-100 text-[#005B94] text-xs font-bold flex items-center justify-center">3</span>
                        <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Informasi QC & Penugasan</h3>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Inspector -->
                        <div>
                            <label for="inspector_id" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Inspector Penanggung Jawab <span class="text-rose-500">*</span>
                            </label>
                            <select
                                id="inspector_id"
                                name="inspector_id"
                                required
                                class="select-custom font-semibold @error('inspector_id') border-rose-500 @enderror"
                            >
                                <option value="">-- Pilih Inspector --</option>
                                @foreach ($inspectors as $ins)
                                    <option value="{{ $ins->id }}" {{ old('inspector_id', Auth::id()) == $ins->id ? 'selected' : '' }}>
                                        {{ $ins->name }} ({{ $ins->role }})
                                    </option>
                                @endforeach
                            </select>
                            @error('inspector_id')
                                <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <input type="hidden" name="priority" value="Sedang">

                        <!-- Tanggal Inspeksi -->
                        <div>
                            <label for="inspection_date" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Tanggal Inspeksi
                            </label>
                            <input
                                type="date"
                                id="inspection_date"
                                name="inspection_date"
                                value="{{ old('inspection_date', date('Y-m-d')) }}"
                                class="input-custom"
                            >
                        </div>

                        <!-- Batas Waktu (Deadline) -->
                        <div>
                            <label for="deadline" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Batas Waktu (Deadline)
                            </label>
                            <input
                                type="date"
                                id="deadline"
                                name="deadline"
                                value="{{ old('deadline', date('Y-m-d', strtotime('+2 days'))) }}"
                                class="input-custom"
                            >
                        </div>
                    </div>

                    <!-- Status Select -->
                    <div class="mt-4">
                        <label for="status" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Status Awal
                        </label>
                        <select
                            id="status"
                            name="status"
                            onchange="calculateStats()"
                            class="select-custom font-bold sm:w-64"
                        >
                            @foreach ($statuses as $st)
                                <option value="{{ $st }}" {{ old('status', request('status', 'Masuk')) == $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- SECTION 4: HASIL QUALITY CONTROL -->
                <div>
                    <div class="flex items-center space-x-2 pb-2 mb-4 border-b border-slate-200">
                        <span class="w-6 h-6 rounded-full bg-sky-100 text-[#005B94] text-xs font-bold flex items-center justify-center">4</span>
                        <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Hasil Quality Control</h3>
                    </div>

                    <!-- Validation Warning Banner -->
                    <div id="validationWarning" class="hidden mb-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold flex items-center space-x-2">
                        <svg class="w-4 h-4 flex-shrink-0 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span id="validationWarningText">Jumlah OK dan Reject tidak boleh melebihi total produksi.</span>
                    </div>

                    <!-- Progress Pemeriksaan (Otomatis) -->
                    <div class="mb-4">
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block text-xs font-semibold text-slate-700 flex items-center gap-1.5">
                                <span>Progress Pemeriksaan (%)</span>
                                <span class="text-[9px] font-semibold text-blue-700 bg-blue-50 border border-blue-200 px-1.5 py-0.5 rounded">Otomatis</span>
                            </label>
                            <span id="progress_badge" class="text-xs font-extrabold text-blue-600">0%</span>
                        </div>
                        <div class="w-full h-2.5 bg-slate-200 rounded-full overflow-hidden">
                            <div id="progress_fill" class="h-full bg-blue-600 rounded-full transition-all duration-300" style="width: 0%"></div>
                        </div>
                        <input type="hidden" id="progress" name="progress" value="{{ old('progress', 0) }}">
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
                                    <span id="display_total_prod" class="text-base sm:text-lg font-black text-slate-900">1.000</span>
                                    <span class="text-[10px] font-semibold text-slate-400">pcs</span>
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
                                        value="{{ old('ok_quantity', 0) }}"
                                        min="0"
                                        class="w-full h-9 px-2.5 bg-emerald-50/50 border border-emerald-300 rounded-lg text-xs text-emerald-950 font-black focus:ring-2 focus:ring-emerald-500 focus:outline-none"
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
                                        value="{{ old('ng_quantity', 0) }}"
                                        min="0"
                                        class="w-full h-9 px-2.5 bg-rose-50/50 border border-rose-300 rounded-lg text-xs text-rose-950 font-black focus:ring-2 focus:ring-rose-500 focus:outline-none"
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
                                    <span id="display_uninspected" class="text-base sm:text-lg font-black text-amber-600">1.000</span>
                                    <span class="text-[10px] font-semibold text-slate-400">pcs</span>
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
                                    <span id="stat_ok_pct" class="text-base font-black text-emerald-600">0%</span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden mt-1.5">
                                    <div id="stat_ok_bar" class="bg-emerald-600 h-full rounded-full transition-all duration-300" style="width: 0%"></div>
                                </div>
                                <div class="text-[10px] text-slate-400 mt-1 font-medium">(Jumlah OK / Total Produksi) × 100%</div>
                            </div>

                            <!-- Reject Rate -->
                            <div class="p-3 bg-white rounded-xl border border-slate-200 shadow-sm">
                                <div class="flex items-center justify-between text-xs font-bold text-slate-600 mb-1">
                                    <span class="text-[11px] uppercase tracking-wider font-extrabold text-rose-800">Reject Rate</span>
                                    <span id="stat_ng_pct" class="text-base font-black text-rose-600">0%</span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden mt-1.5">
                                    <div id="stat_ng_bar" class="bg-rose-600 h-full rounded-full transition-all duration-300" style="width: 0%"></div>
                                </div>
                                <div class="text-[10px] text-slate-400 mt-1 font-medium">(Jumlah Reject / Total Produksi) × 100%</div>
                            </div>

                            <!-- Belum Diperiksa Rate -->
                            <div class="p-3 bg-white rounded-xl border border-slate-200 shadow-sm">
                                <div class="flex items-center justify-between text-xs font-bold text-slate-600 mb-1">
                                    <span class="text-[11px] uppercase tracking-wider font-extrabold text-amber-800">Belum Diperiksa Rate</span>
                                    <span id="stat_uninspected_pct" class="text-base font-black text-amber-600">0%</span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden mt-1.5">
                                    <div id="stat_uninspected_bar" class="bg-amber-500 h-full rounded-full transition-all duration-300" style="width: 0%"></div>
                                </div>
                                <div class="text-[10px] text-slate-400 mt-1 font-medium">(Belum Diperiksa / Total Produksi) × 100%</div>
                            </div>
                        </div>

                    </div>

                    <!-- Conditional Reject Details Section -->
                    <div id="rejectDetailsSection" class="hidden p-5 bg-rose-50/50 rounded-2xl border border-rose-200 space-y-4 mb-4">
                        <div class="flex items-center justify-between pb-2 border-b border-rose-200/60">
                            <div class="flex items-center space-x-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-rose-600"></span>
                                <h4 class="text-xs font-extrabold text-rose-900 uppercase tracking-wider">Detail Barang Reject</h4>
                            </div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-extrabold bg-rose-600 text-white uppercase">DIBUANG</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Jenis Cacat (Defect) -->
                            <div>
                                <label for="defect" class="block text-xs font-semibold text-slate-800 mb-1">
                                    Jenis Cacat (Defect) <span class="text-rose-600">*</span>
                                </label>
                                <input
                                    type="text"
                                    list="defectList"
                                    id="defect"
                                    name="defect"
                                    value="{{ old('defect') }}"
                                    placeholder="Pilih atau ketik jenis defect..."
                                    class="w-full px-3.5 py-2.5 bg-white border border-rose-300 rounded-xl text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500 font-semibold"
                                >
                                <datalist id="defectList">
                                    @foreach($masterDefects as $md)
                                        <option value="{{ $md->defect_name }}">{{ $md->category }}</option>
                                    @endforeach
                                </datalist>
                            </div>

                            <!-- Tindakan Reject -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-800 mb-1">
                                    Tindakan Barang Reject
                                </label>
                                <div class="flex items-center space-x-2">
                                    <input
                                        type="text"
                                        name="reject_action"
                                        value="DIBUANG"
                                        readonly
                                        class="w-32 px-3 py-2 bg-rose-100 border border-rose-300 rounded-xl text-xs font-extrabold text-rose-800 text-center"
                                    >
                                    <span class="text-[11px] text-slate-500 italic">Standar Prosedur Perusahaan</span>
                                </div>
                            </div>
                        </div>

                        <!-- Alasan Reject -->
                        <div>
                            <label for="reject_reason" class="block text-xs font-semibold text-slate-800 mb-1">
                                Alasan Reject <span class="text-rose-600">*</span>
                            </label>
                            <textarea
                                id="reject_reason"
                                name="reject_reason"
                                rows="2"
                                placeholder="Jelaskan alasan barang dinyatakan reject dan tidak memenuhi standar..."
                                class="w-full px-3.5 py-2 bg-white border border-rose-300 rounded-xl text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500"
                            >{{ old('reject_reason', 'Tidak memenuhi standar kualitas.') }}</textarea>
                        </div>
                    </div>

                    <!-- Upload Bukti Foto Inspeksi -->
                    <div class="mt-4">
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Upload Bukti Foto Inspeksi / Defect
                        </label>
                        <input
                            type="file"
                            name="photos[]"
                            multiple
                            accept="image/*"
                            class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-600 file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer"
                        >
                        <span class="text-[10px] text-slate-400 mt-1 block">Dapat memilih lebih dari 1 file foto bukti pemeriksaan lapangan.</span>
                    </div>

                    <!-- Catatan Tambahan -->
                    <div class="mt-4">
                        <label for="notes" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Catatan Tambahan
                        </label>
                        <textarea
                            id="notes"
                            name="notes"
                            rows="2"
                            placeholder="Catatan inspektur mengenai proses pemeriksaan atau sampel..."
                            class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition"
                        >{{ old('notes') }}</textarea>
                    </div>
                </div>

                <!-- Action Button Bar: Modern, Presisi, Sejajar -->
                <div class="pt-5 border-t border-slate-200 flex items-center justify-end gap-3">
                    <a href="{{ route('kanban.index') }}" class="btn-outline">
                        Batal
                    </a>
                    <button
                        type="submit"
                        id="submitBtn"
                        class="btn-primary"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Simpan Inspeksi</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- KOLOM KANAN (Detail Template Produk V-Belt: Foto Asli Internet, Kode & Warna) -->
        <div class="lg:col-span-4 sticky top-20 space-y-4">
            
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <!-- Header Template -->
                <div class="px-5 py-4 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <span id="panelColorDot" class="w-2.5 h-2.5 rounded-full bg-blue-600 transition-colors"></span>
                        <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Detail Template Produk</h3>
                    </div>
                    <span id="panelBadgeType" class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-blue-800 uppercase tracking-wider">
                        V-BELT
                    </span>
                </div>

                <div class="p-5 space-y-4">
                    <!-- Frame Foto Asli V-Belt (Tanpa teks menutupi foto) -->
                    <div class="relative rounded-xl border border-slate-200 bg-white overflow-hidden group shadow-sm">
                        <!-- Indicator Strip Warna di atas foto -->
                        <div id="panelColorBar" class="h-1.5 w-full bg-[#00A3E0] transition-all duration-300"></div>

                        <!-- Foto V-Belt Bersih -->
                        <div class="relative aspect-video w-full flex items-center justify-center bg-white overflow-hidden p-4">
                            <img
                                id="templateRealPhoto"
                                src="{{ asset('images/vbelts/vbelt_real_loop.jpg') }}"
                                alt="Foto Asli V-Belt"
                                class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105"
                                onerror="this.src='{{ asset('images/vbelts/vbelt_real_loop.jpg') }}'"
                            >

                            <!-- Corner Badges Clean -->
                            <div class="absolute top-2.5 inset-x-2.5 flex items-center justify-between pointer-events-none">
                                <span class="px-2 py-0.5 rounded bg-slate-900/80 backdrop-blur-md text-[9px] font-bold text-white uppercase tracking-wider">
                                    TEMPLATE PART
                                </span>
                                <span id="panelColorPill" class="px-2 py-0.5 rounded text-[9px] font-black uppercase text-white bg-[#005B94] shadow">
                                    A-SERIES
                                </span>
                            </div>
                        </div>

                        <!-- Dedicated Part Identity Bar (Tersusun rapi di bawah foto) -->
                        <div class="px-3.5 py-2.5 bg-gradient-to-r from-[#003B64] to-[#005B94] text-white border-t border-slate-200">
                            <div class="flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="text-[9px] font-bold uppercase tracking-wider text-sky-200">Kode &amp; Seri Part</div>
                                    <div id="panelPartCode" class="text-sm font-black text-white font-mono tracking-tight truncate">
                                        V-BELT-A45
                                    </div>
                                </div>
                                <span class="text-[10px] font-bold text-sky-100 bg-white/15 px-2 py-0.5 rounded flex-shrink-0">JIS K 6323</span>
                            </div>
                            <div id="panelProductName" class="text-[11px] text-sky-100/90 font-medium truncate mt-0.5">
                                V-Belt A45 High Power
                            </div>
                        </div>

                        <!-- Tag Legend Bawah -->
                        <div class="px-3.5 py-2 bg-slate-900 text-slate-300 flex items-center justify-between text-[10px]">
                            <span class="flex items-center gap-1.5 font-mono">
                                <span id="panelColorSample" class="w-2 h-2 rounded-full bg-[#00A3E0]"></span>
                                <span id="panelColorLabel">Warna: Royal Blue (#2563EB)</span>
                            </span>
                            <span class="text-slate-400 font-semibold">PT. SEIWA</span>
                        </div>
                    </div>

                    <!-- Spesifikasi Master Part -->
                    <div class="space-y-2.5 text-xs">
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                            <div class="text-[10px] font-extrabold text-slate-500 uppercase tracking-wider">Spesifikasi Konstruksi:</div>
                            <div id="panelSpecification" class="text-slate-800 font-medium leading-relaxed text-xs">
                                JIS K 6323 Standard, Cord Polyester, High Tensile
                            </div>
                        </div>

                        <!-- Grid Dimensi & Toleransi V-Belt -->
                        <div class="grid grid-cols-3 gap-2 text-center">
                            <div class="p-2 rounded-xl bg-slate-50 border border-slate-200">
                                <span class="text-[9px] font-bold text-slate-400 uppercase block">Top Width</span>
                                <span id="panelTopWidth" class="text-xs font-black text-slate-800">13 mm</span>
                            </div>
                            <div class="p-2 rounded-xl bg-slate-50 border border-slate-200">
                                <span class="text-[9px] font-bold text-slate-400 uppercase block">Thickness</span>
                                <span id="panelThickness" class="text-xs font-black text-slate-800">8 mm</span>
                            </div>
                            <div class="p-2 rounded-xl bg-slate-50 border border-slate-200">
                                <span class="text-[9px] font-bold text-slate-400 uppercase block">Sudut (Angle)</span>
                                <span class="text-xs font-black text-slate-800">40°</span>
                            </div>
                        </div>

                        <!-- Target Customer -->
                        <div class="flex items-center justify-between p-2.5 rounded-xl bg-blue-50/60 border border-blue-100 text-xs">
                            <span class="text-[10px] font-bold text-blue-900 uppercase">Pelanggan:</span>
                            <span id="panelCustomer" class="font-bold text-blue-700">PT. Graha Teknik</span>
                        </div>
                    </div>

                    <!-- Petunjuk Toleransi QC -->
                    <div class="p-3 bg-amber-50/70 border border-amber-200 rounded-xl text-[11px] text-amber-900 leading-relaxed flex items-start gap-2">
                        <svg class="w-4 h-4 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <span class="font-bold">Standar Inspeksi Seiwa:</span> Periksa keseragaman pitch length, ketajaman sablon kode, serta pastikan tidak terdapat retak atau cord terurai.
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

<script>
    // Database Master Parts
    const masterPartsData = {!! json_encode($masterParts->keyBy('part_number')) !!};

    const vbeltLoopPhoto = "{{ asset('images/vbelts/vbelt_real_loop.jpg') }}";

    // Dataset Karakteristik Jenis (Kode & Warna Pembeda Sesuai Kanban)
    const vbeltTemplates = {
        'V-BELT-A45': {
            part_number: 'V-BELT-A45',
            product_name: 'V-Belt A45 High Power',
            type: 'A-45',
            color_hex: '#2563EB',
            color_name: 'Royal Blue (A-Series)',
            badge_bg: 'bg-blue-600',
            pill_text: 'text-blue-300',
            photo: vbeltLoopPhoto,
            spec: 'JIS K 6323 Standard, Cord Polyester, High Tensile',
            top_width: '13 mm',
            thickness: '8 mm',
            customer: 'PT. Graha Teknik'
        },
        'V-BELT-A70': {
            part_number: 'V-BELT-A70',
            product_name: 'V-Belt A70 Industrial',
            type: 'A-70',
            color_hex: '#0D9488',
            color_name: 'Emerald Teal (A-Series Heat/Oil)',
            badge_bg: 'bg-teal-600',
            pill_text: 'text-teal-300',
            photo: vbeltLoopPhoto,
            spec: 'Heat & Oil Resistant, Multi-Rib, Antistatic',
            top_width: '13 mm',
            thickness: '8 mm',
            customer: 'PT. Astra Daihatsu Motor'
        },
        'V-BELT-B80': {
            part_number: 'V-BELT-B80',
            product_name: 'V-Belt B80 Heavy Duty',
            type: 'B-80',
            color_hex: '#DC2626',
            color_name: 'Crimson Red (B-Series Cogged)',
            badge_bg: 'bg-rose-600',
            pill_text: 'text-rose-300',
            photo: vbeltLoopPhoto,
            spec: 'Double Cogged, Neoprene Rubber Compound',
            top_width: '17 mm',
            thickness: '11 mm',
            customer: 'PT. Toyota Motor Manufacturing'
        },
        'V-BELT-C100': {
            part_number: 'V-BELT-C100',
            product_name: 'V-Belt C100 Raw Edge Cogged',
            type: 'C-100',
            color_hex: '#D97706',
            color_name: 'Amber Gold (C-Series Raw Edge)',
            badge_bg: 'bg-amber-600',
            pill_text: 'text-amber-300',
            photo: vbeltLoopPhoto,
            spec: 'High Torque Transmission, Aramid Cord',
            top_width: '22 mm',
            thickness: '14 mm',
            customer: 'PT. Yamaha Indonesia Motor'
        },
        'V-BELT-D120': {
            part_number: 'V-BELT-D120',
            product_name: 'V-Belt D120 Agricultural Spec',
            type: 'D-120',
            color_hex: '#059669',
            color_name: 'Forest Green (D-Series Agricultural)',
            badge_bg: 'bg-emerald-600',
            pill_text: 'text-emerald-300',
            photo: vbeltLoopPhoto,
            spec: 'Reinforced Fabric Cover, Weather Resistant',
            top_width: '32 mm',
            thickness: '19 mm',
            customer: 'PT. Kubota Indonesia'
        }
    };

    function autoFillPart(partNum) {
        if (!partNum) return;
        partNum = partNum.trim();

        // 1. Update Nilai Form Kiri
        if (masterPartsData[partNum]) {
            const part = masterPartsData[partNum];
            document.getElementById('product_name').value = part.product_name || '';
            document.getElementById('type_model').value = part.type ? (part.type + (part.specification ? ' – ' + part.specification : '')) : (part.specification || '');
            document.getElementById('customer').value = part.customer || '';
        }

        // 2. Update Panel Template Produk di Sebelah Kanan (Foto Asli, Kode & Warna)
        const template = vbeltTemplates[partNum] || {
            part_number: partNum,
            product_name: (masterPartsData[partNum] ? masterPartsData[partNum].product_name : 'V-Belt ' + partNum),
            type: (masterPartsData[partNum] ? masterPartsData[partNum].type : 'Custom'),
            color_hex: '#2563EB',
            color_name: 'Standard QC Blue',
            badge_bg: 'bg-blue-600',
            pill_text: 'text-blue-300',
            photo: 'https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?auto=format&fit=crop&w=800&q=80',
            spec: (masterPartsData[partNum] ? masterPartsData[partNum].specification : 'Standar JIS K 6323'),
            top_width: 'Standard',
            thickness: 'Standard',
            customer: (masterPartsData[partNum] ? masterPartsData[partNum].customer : '-')
        };

        // Update elements di panel kanan
        const imgEl = document.getElementById('templateRealPhoto');
        if (imgEl) {
            imgEl.src = template.photo;
        }

        document.getElementById('panelPartCode').innerText = template.part_number;
        document.getElementById('panelProductName').innerText = template.product_name;
        document.getElementById('panelBadgeType').innerText = 'TIPE ' + template.type;
        document.getElementById('panelSpecification').innerText = template.spec;
        document.getElementById('panelTopWidth').innerText = template.top_width;
        document.getElementById('panelThickness').innerText = template.thickness;
        document.getElementById('panelCustomer').innerText = template.customer;

        // Update Warna Pembeda
        document.getElementById('panelColorBar').style.backgroundColor = template.color_hex;
        document.getElementById('panelColorDot').style.backgroundColor = template.color_hex;
        document.getElementById('panelColorSample').style.backgroundColor = template.color_hex;
        document.getElementById('panelColorLabel').innerText = 'Warna: ' + template.color_name;
        
        const pill = document.getElementById('panelColorPill');
        pill.className = 'px-2 py-0.5 rounded text-[9px] font-black uppercase text-white shadow ' + template.badge_bg;
        pill.innerText = template.type;
    }

    // Auto load pada initial page render
    document.addEventListener('DOMContentLoaded', function() {
        const partInput = document.getElementById('part_number');
        if (partInput && partInput.value) {
            autoFillPart(partInput.value);
        } else {
            // Default load part pertama (A45) agar panel kanan langsung hidup dan indah
            autoFillPart('V-BELT-A45');
        }
        calculateStats();
    });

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
</script>
@endsection
