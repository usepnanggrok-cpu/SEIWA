{{--
    File: resources/views/master/index.blade.php
    Fungsi: Halaman utama modul master
    Deskripsi: Menampilkan antarmuka daftar data, filter pencarian, dan ringkasan informasi modul master.
--}}
@extends('layouts.app')

@section('title', 'Master Data Sistem QC - PT. Seiwa Indonesia')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-navy">Master Data Sistem</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola data referensi Part Vanbelt, Jalur Produksi, Defect, dan Lokasi Gudang.</p>
        </div>
    </div>

    <!-- Alert Notifications -->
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

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Navigation Tabs -->
    <div class="border-b border-slate-200">
        <nav class="flex space-x-8" aria-label="Tabs">
            <a href="{{ route('master.index', ['tab' => 'parts']) }}" class="py-4 px-1 inline-flex items-center gap-2 border-b-2 font-medium text-sm {{ $activeTab === 'parts' ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                Master Part Vanbelt
            </a>

            <a href="{{ route('master.index', ['tab' => 'lines']) }}" class="py-4 px-1 inline-flex items-center gap-2 border-b-2 font-medium text-sm {{ $activeTab === 'lines' ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
                Line Produksi
            </a>

            <a href="{{ route('master.index', ['tab' => 'defects']) }}" class="py-4 px-1 inline-flex items-center gap-2 border-b-2 font-medium text-sm {{ $activeTab === 'defects' ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                Jenis Defect QC
            </a>

            <a href="{{ route('master.index', ['tab' => 'locations']) }}" class="py-4 px-1 inline-flex items-center gap-2 border-b-2 font-medium text-sm {{ $activeTab === 'locations' ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Lokasi Gudang
            </a>
        </nav>
    </div>

    <!-- ==================== TAB 1: MASTER PARTS ==================== -->
    @if($activeTab === 'parts')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Add Part -->
        <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-5 h-fit">
            <h2 class="text-base font-bold text-navy mb-4 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                Tambah Master Part
            </h2>
            <form action="{{ route('master.parts.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Part Number <span class="text-rose-500">*</span></label>
                    <input type="text" name="part_number" required placeholder="Contoh: VB-4PK850" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Nama Produk / Tipe Belt <span class="text-rose-500">*</span></label>
                    <input type="text" name="product_name" required placeholder="Contoh: Vanbelt Ribbed 4PK 850" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Spesifikasi Teknis</label>
                    <input type="text" name="specification" placeholder="Contoh: Raw Edge Cogged, Heat Resistant" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Customer / OEM</label>
                    <input type="text" name="customer" placeholder="Contoh: Honda / Toyota / Aftermarket" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Status Part</label>
                    <select name="status" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="active">Active (Aktif)</option>
                        <option value="inactive">Inactive (Nonaktif)</option>
                    </select>
                </div>
                <button type="submit" class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                    Simpan Master Part
                </button>
            </form>
        </div>

        <!-- Table Master Parts -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-navy text-sm">Daftar Part Vanbelt Aktif</h3>
                <span class="text-xs text-slate-400">Total: {{ $parts->total() }} part</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs font-semibold text-slate-500 uppercase border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Part Number</th>
                            <th class="px-4 py-3">Nama Produk</th>
                            <th class="px-4 py-3">Customer</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($parts as $item)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-4 py-3 font-mono font-semibold text-navy">{{ $item->part_number }}</td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-800">{{ $item->product_name }}</div>
                                <div class="text-xs text-slate-400">{{ $item->specification ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-600">{{ $item->customer ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $item->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $item->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button type="button" onclick='openEditPartModal(@json($item))' class="p-1 text-slate-400 hover:text-blue-600 transition" title="Edit Master Part">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>
                                    <form action="{{ route('master.parts.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus master part ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 text-slate-400 hover:text-rose-600 transition" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-slate-400 text-xs">Belum ada data master part.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($parts->hasPages())
                <div class="px-4 py-3 border-t border-slate-100">
                    {{ $parts->links() }}
                </div>
            @endif
        </div>
    </div>
    @endif

    <!-- ==================== TAB 2: PRODUCTION LINES ==================== -->
    @if($activeTab === 'lines')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Add Line -->
        <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-5 h-fit">
            <h2 class="text-base font-bold text-navy mb-4 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                Tambah Line Produksi
            </h2>
            <form action="{{ route('master.lines.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Kode Line <span class="text-rose-500">*</span></label>
                    <input type="text" name="line_code" required placeholder="Contoh: LINE-1" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Nama Line / Area <span class="text-rose-500">*</span></label>
                    <input type="text" name="line_name" required placeholder="Contoh: Line 1 - Curing & Cutting" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Status Line</label>
                    <select name="status" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="active">Active (Beroperasi)</option>
                        <option value="inactive">Inactive (Maintenance / Off)</option>
                    </select>
                </div>
                <button type="submit" class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                    Simpan Line Produksi
                </button>
            </form>
        </div>

        <!-- Table Master Lines -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-navy text-sm">Daftar Jalur Produksi</h3>
                <span class="text-xs text-slate-400">Total: {{ $lines->total() }} line</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs font-semibold text-slate-500 uppercase border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Kode Line</th>
                            <th class="px-4 py-3">Nama Area Line</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($lines as $item)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-4 py-3 font-mono font-semibold text-navy">{{ $item->line_code }}</td>
                            <td class="px-4 py-3 font-medium text-slate-800">{{ $item->line_name }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $item->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $item->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button type="button" onclick='openEditLineModal(@json($item))' class="p-1 text-slate-400 hover:text-blue-600 transition" title="Edit Line Produksi">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>
                                    <form action="{{ route('master.lines.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus line produksi ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 text-slate-400 hover:text-rose-600 transition" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-8 text-slate-400 text-xs">Belum ada data master line.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($lines->hasPages())
                <div class="px-4 py-3 border-t border-slate-100">
                    {{ $lines->links() }}
                </div>
            @endif
        </div>
    </div>
    @endif

    <!-- ==================== TAB 3: MASTER DEFECTS ==================== -->
    @if($activeTab === 'defects')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Add Defect -->
        <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-5 h-fit">
            <h2 class="text-base font-bold text-navy mb-4 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-rose-600"></span>
                Tambah Jenis Defect
            </h2>
            <form action="{{ route('master.defects.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Kode Defect <span class="text-rose-500">*</span></label>
                    <input type="text" name="defect_code" required placeholder="Contoh: DEF-01" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Nama Defect / Kerusakan <span class="text-rose-500">*</span></label>
                    <input type="text" name="defect_name" required placeholder="Contoh: Crack / Retak" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Kategori Defect</label>
                    <input type="text" name="category" placeholder="Contoh: Visual / Dimensi / Material" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Status Defect</label>
                    <select name="status" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="active">Active (Digunakan)</option>
                        <option value="inactive">Inactive (Nonaktif)</option>
                    </select>
                </div>
                <button type="submit" class="w-full py-2.5 px-4 bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                    Simpan Master Defect
                </button>
            </form>
        </div>

        <!-- Table Master Defects -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-navy text-sm">Daftar Defect Standar QC</h3>
                <span class="text-xs text-slate-400">Total: {{ $defects->total() }} defect</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs font-semibold text-slate-500 uppercase border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Nama Defect</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($defects as $item)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-4 py-3 font-mono font-semibold text-navy">{{ $item->defect_code }}</td>
                            <td class="px-4 py-3 font-medium text-slate-800">{{ $item->defect_name }}</td>
                            <td class="px-4 py-3 text-xs text-slate-500">{{ $item->category ?? 'Umum' }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $item->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $item->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button type="button" onclick='openEditDefectModal(@json($item))' class="p-1 text-slate-400 hover:text-blue-600 transition" title="Edit Jenis Defect">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>
                                    <form action="{{ route('master.defects.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus master defect ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 text-slate-400 hover:text-rose-600 transition" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-slate-400 text-xs">Belum ada data master defect.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($defects->hasPages())
                <div class="px-4 py-3 border-t border-slate-100">
                    {{ $defects->links() }}
                </div>
            @endif
        </div>
    </div>
    @endif

    <!-- ==================== TAB 4: MASTER LOCATIONS ==================== -->
    @if($activeTab === 'locations')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Add Location -->
        <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-5 h-fit">
            <h2 class="text-base font-bold text-navy mb-4 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                Tambah Lokasi Gudang
            </h2>
            <form action="{{ route('master.locations.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Kode Lokasi / Rak <span class="text-rose-500">*</span></label>
                    <input type="text" name="location_code" required placeholder="Contoh: RAK-A1" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Nama Area / Keterangan <span class="text-rose-500">*</span></label>
                    <input type="text" name="location_name" required placeholder="Contoh: Gudang Finished Goods Barat" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Status Lokasi</label>
                    <select name="status" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="active">Active (Dapat Digunakan)</option>
                        <option value="inactive">Inactive (Penuh / Perbaikan)</option>
                    </select>
                </div>
                <button type="submit" class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                    Simpan Lokasi
                </button>
            </form>
        </div>

        <!-- Table Master Locations -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-navy text-sm">Daftar Lokasi & Rak Gudang</h3>
                <span class="text-xs text-slate-400">Total: {{ $locations->total() }} lokasi</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs font-semibold text-slate-500 uppercase border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Kode Rak</th>
                            <th class="px-4 py-3">Deskripsi Area</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($locations as $item)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-4 py-3 font-mono font-semibold text-navy">{{ $item->location_code }}</td>
                            <td class="px-4 py-3 font-medium text-slate-800">{{ $item->location_name }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $item->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $item->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button type="button" onclick='openEditLocationModal(@json($item))' class="p-1 text-slate-400 hover:text-blue-600 transition" title="Edit Lokasi Gudang">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>
                                    <form action="{{ route('master.locations.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus master lokasi ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 text-slate-400 hover:text-rose-600 transition" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-8 text-slate-400 text-xs">Belum ada data master lokasi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($locations->hasPages())
                <div class="px-4 py-3 border-t border-slate-100">
                    {{ $locations->links() }}
                </div>
            @endif
        </div>
    </div>
    @endif
</div>

<!-- ==================== MODAL EDIT MASTER PART ==================== -->
<div id="editPartModal" class="fixed inset-0 z-50 bg-slate-900/60 flex items-center justify-center hidden p-4 animate-fade-in" onclick="closeEditModal('editPartModal')">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-100 max-w-lg w-full p-6 text-left" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
            <h3 class="text-base font-bold text-navy flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                Edit Master Part
            </h3>
            <button type="button" onclick="closeEditModal('editPartModal')" class="text-slate-400 hover:text-slate-600 text-lg font-bold leading-none">&times;</button>
        </div>
        <form id="editPartForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Part Number <span class="text-rose-500">*</span></label>
                <input type="text" id="edit_part_number" name="part_number" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Nama Produk / Tipe Belt <span class="text-rose-500">*</span></label>
                <input type="text" id="edit_product_name" name="product_name" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Spesifikasi Teknis</label>
                <input type="text" id="edit_specification" name="specification" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Customer / OEM</label>
                <input type="text" id="edit_customer" name="customer" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Status Part</label>
                <select id="edit_part_status" name="status" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="active">Active (Aktif)</option>
                    <option value="inactive">Inactive (Nonaktif)</option>
                </select>
            </div>
            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeEditModal('editPartModal')" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-800 bg-slate-100 rounded-lg transition">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== MODAL EDIT MASTER LINE ==================== -->
<div id="editLineModal" class="fixed inset-0 z-50 bg-slate-900/60 flex items-center justify-center hidden p-4 animate-fade-in" onclick="closeEditModal('editLineModal')">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-100 max-w-lg w-full p-6 text-left" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
            <h3 class="text-base font-bold text-navy flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                Edit Line Produksi
            </h3>
            <button type="button" onclick="closeEditModal('editLineModal')" class="text-slate-400 hover:text-slate-600 text-lg font-bold leading-none">&times;</button>
        </div>
        <form id="editLineForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Kode Line <span class="text-rose-500">*</span></label>
                <input type="text" id="edit_line_code" name="line_code" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Nama Line / Area <span class="text-rose-500">*</span></label>
                <input type="text" id="edit_line_name" name="line_name" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Status Line</label>
                <select id="edit_line_status" name="status" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="active">Active (Beroperasi)</option>
                    <option value="inactive">Inactive (Maintenance / Off)</option>
                </select>
            </div>
            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeEditModal('editLineModal')" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-800 bg-slate-100 rounded-lg transition">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== MODAL EDIT MASTER DEFECT ==================== -->
<div id="editDefectModal" class="fixed inset-0 z-50 bg-slate-900/60 flex items-center justify-center hidden p-4 animate-fade-in" onclick="closeEditModal('editDefectModal')">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-100 max-w-lg w-full p-6 text-left" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
            <h3 class="text-base font-bold text-navy flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-rose-600"></span>
                Edit Jenis Defect
            </h3>
            <button type="button" onclick="closeEditModal('editDefectModal')" class="text-slate-400 hover:text-slate-600 text-lg font-bold leading-none">&times;</button>
        </div>
        <form id="editDefectForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Kode Defect <span class="text-rose-500">*</span></label>
                <input type="text" id="edit_defect_code" name="defect_code" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Nama Defect / Kerusakan <span class="text-rose-500">*</span></label>
                <input type="text" id="edit_defect_name" name="defect_name" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Kategori Defect</label>
                <input type="text" id="edit_defect_category" name="category" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Status Defect</label>
                <select id="edit_defect_status" name="status" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="active">Active (Digunakan)</option>
                    <option value="inactive">Inactive (Nonaktif)</option>
                </select>
            </div>
            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeEditModal('editDefectModal')" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-800 bg-slate-100 rounded-lg transition">Batal</button>
                <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== MODAL EDIT MASTER LOCATION ==================== -->
<div id="editLocationModal" class="fixed inset-0 z-50 bg-slate-900/60 flex items-center justify-center hidden p-4 animate-fade-in" onclick="closeEditModal('editLocationModal')">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-100 max-w-lg w-full p-6 text-left" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
            <h3 class="text-base font-bold text-navy flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                Edit Lokasi Gudang
            </h3>
            <button type="button" onclick="closeEditModal('editLocationModal')" class="text-slate-400 hover:text-slate-600 text-lg font-bold leading-none">&times;</button>
        </div>
        <form id="editLocationForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Kode Lokasi / Rak <span class="text-rose-500">*</span></label>
                <input type="text" id="edit_location_code" name="location_code" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Nama Area / Keterangan <span class="text-rose-500">*</span></label>
                <input type="text" id="edit_location_name" name="location_name" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Status Lokasi</label>
                <select id="edit_location_status" name="status" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="active">Active (Dapat Digunakan)</option>
                    <option value="inactive">Inactive (Penuh / Perbaikan)</option>
                </select>
            </div>
            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeEditModal('editLocationModal')" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:text-slate-800 bg-slate-100 rounded-lg transition">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openEditPartModal(part) {
        document.getElementById('editPartForm').action = '/master-data/parts/' + part.id;
        document.getElementById('edit_part_number').value = part.part_number || '';
        document.getElementById('edit_product_name').value = part.product_name || '';
        document.getElementById('edit_specification').value = part.specification || '';
        document.getElementById('edit_customer').value = part.customer || '';
        document.getElementById('edit_part_status').value = part.status || 'active';
        document.getElementById('editPartModal').classList.remove('hidden');
    }

    function openEditLineModal(line) {
        document.getElementById('editLineForm').action = '/master-data/lines/' + line.id;
        document.getElementById('edit_line_code').value = line.line_code || '';
        document.getElementById('edit_line_name').value = line.line_name || '';
        document.getElementById('edit_line_status').value = line.status || 'active';
        document.getElementById('editLineModal').classList.remove('hidden');
    }

    function openEditDefectModal(defect) {
        document.getElementById('editDefectForm').action = '/master-data/defects/' + defect.id;
        document.getElementById('edit_defect_code').value = defect.defect_code || '';
        document.getElementById('edit_defect_name').value = defect.defect_name || '';
        document.getElementById('edit_defect_category').value = defect.category || '';
        document.getElementById('edit_defect_status').value = defect.status || 'active';
        document.getElementById('editDefectModal').classList.remove('hidden');
    }

    function openEditLocationModal(location) {
        document.getElementById('editLocationForm').action = '/master-data/locations/' + location.id;
        document.getElementById('edit_location_code').value = location.location_code || '';
        document.getElementById('edit_location_name').value = location.location_name || '';
        document.getElementById('edit_location_status').value = location.status || 'active';
        document.getElementById('editLocationModal').classList.remove('hidden');
    }

    function closeEditModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) modal.classList.add('hidden');
    }

    // Close on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            ['editPartModal', 'editLineModal', 'editDefectModal', 'editLocationModal'].forEach(id => closeEditModal(id));
        }
    });
</script>
@endpush
@endsection
