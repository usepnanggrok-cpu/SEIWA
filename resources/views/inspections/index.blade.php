{{--
    File: resources/views/inspections/index.blade.php
    Fungsi: Halaman utama modul inspections
    Deskripsi: Menampilkan antarmuka daftar data, filter pencarian, dan ringkasan informasi modul inspections.
--}}
@extends('layouts.app')

@section('title', 'Data Inspeksi')
@section('page_title', 'Data Inspeksi')
@section('page_subtitle', 'Kelola dan pantau seluruh proses inspeksi QC Vanbelt.')

@section('content')
<div class="space-y-6">

    <!-- Top Filter & Search Bar -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('inspections.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
                <!-- Search -->
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-semibold text-slate-500 mb-1">Cari Inspeksi</label>
                    <div class="relative">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Kode, part, produk, lot..."
                            class="w-full pl-8 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition"
                        >
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-500 mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition">
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $st)
                            <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Inspector Filter -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-500 mb-1">Inspector</label>
                    <select name="inspector_id" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition">
                        <option value="">Semua Inspector</option>
                        @foreach ($inspectors as $ins)
                            <option value="{{ $ins->id }}" {{ request('inspector_id') == $ins->id ? 'selected' : '' }}>{{ $ins->name }}</option>
                        @endforeach
                    </select>
                </div>



                <!-- Line Produksi Filter -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-500 mb-1">Line Produksi</label>
                    <select name="production_line" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition">
                        <option value="">Semua Line</option>
                        @foreach ($lines as $l)
                            <option value="{{ $l }}" {{ request('production_line') == $l ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Buttons Row -->
            <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-slate-100">
                <div class="flex items-center gap-2">
                    <button type="submit" class="btn-primary">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                        </svg>
                        <span>Terapkan Filter</span>
                    </button>
                    @if (request()->hasAny(['search', 'status', 'inspector_id', 'priority', 'production_line', 'date']))
                        <a href="{{ route('inspections.index') }}" class="btn-outline">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            <span>Reset</span>
                        </a>
                    @endif
                </div>

                <div class="flex items-center gap-2">
                    <!-- Orientasi PDF Dropdown -->
                    <div class="flex items-center bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-1 text-xs">
                        <span class="text-slate-500 mr-1.5 font-medium">Orientasi:</span>
                        <select id="inspectionOrientationSelect" class="bg-transparent text-slate-800 font-semibold focus:outline-none cursor-pointer">
                            <option value="landscape" {{ request('orientation', 'landscape') === 'landscape' ? 'selected' : '' }}>Landscape</option>
                            <option value="portrait" {{ request('orientation') === 'portrait' ? 'selected' : '' }}>Portrait</option>
                        </select>
                    </div>

                    <!-- Tombol Print Langsung -->
                    <button type="button" onclick="printSelectedPdf()" class="px-3 py-1.5 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-semibold shadow-sm transition inline-flex items-center gap-1.5" title="Print Laporan Inspeksi Langsung">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        <span>Print</span>
                    </button>

                    <button type="button" onclick="exportSelectedPdf()" class="btn-danger" title="Export PDF Laporan">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        <span>Export PDF</span>
                    </button>

                    <a href="{{ route('inspections.create') }}" class="btn-secondary">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span>Tambah Inspeksi</span>
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Data Table Container -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase font-semibold text-[11px] tracking-wider">
                        @if(Auth::user()->isAdmin())
                            <th class="py-3.5 px-3 text-center w-10">
                                <input type="checkbox" id="selectAllCheckbox" onclick="toggleSelectAll(this)" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                            </th>
                        @endif
                        <th class="py-3.5 px-4">Kode Inspeksi</th>
                        <th class="py-3.5 px-4">Nomor Part</th>
                        <th class="py-3.5 px-4">Nama Produk</th>
                        <th class="py-3.5 px-4">Nomor Lot</th>
                        <th class="py-3.5 px-4">Line</th>
                        <th class="py-3.5 px-4 text-right">Jumlah</th>
                        <th class="py-3.5 px-4">Inspector</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Tanggal</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse ($inspections as $item)
                        <tr class="hover:bg-slate-50/80 transition">
                            @if(Auth::user()->isAdmin())
                                <td class="py-3.5 px-3 text-center">
                                    <input type="checkbox" class="inspection-checkbox rounded border-slate-300 text-blue-600 focus:ring-blue-500" value="{{ $item->id }}">
                                </td>
                            @endif
                            <td class="py-3.5 px-4 font-mono font-bold text-blue-600">
                                <a href="{{ route('inspections.show', $item->id) }}" class="hover:underline">
                                    {{ $item->inspection_code }}
                                </a>
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-slate-900">
                                {{ $item->part_number }}
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 truncate max-w-[160px]">
                                {{ $item->product_name }}
                            </td>
                            <td class="py-3.5 px-4 font-mono text-slate-600">
                                {{ $item->lot_number }}
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 font-medium">
                                {{ $item->production_line }}
                            </td>
                            <td class="py-3.5 px-4 text-right font-bold text-slate-900">
                                {{ number_format($item->quantity) }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center space-x-1.5">
                                    <div class="w-5 h-5 rounded-full bg-slate-200 text-slate-600 font-bold text-[10px] flex items-center justify-center">
                                        {{ strtoupper(substr($item->inspector->name ?? '?', 0, 1)) }}
                                    </div>
                                    <span class="truncate max-w-[110px]">{{ $item->inspector->name ?? '-' }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold border {{ $item->status_badge_class }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">
                                {{ format_app_date($item->inspection_date ?? $item->created_at) }}
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center space-x-1">
                                    <!-- Lihat -->
                                    <a href="{{ route('inspections.show', $item->id) }}" class="p-1.5 text-slate-500 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Lihat Detail">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>

                                    <!-- Edit -->
                                    @can('update', $item)
                                        <a href="{{ route('inspections.edit', $item->id) }}" class="p-1.5 text-slate-500 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition" title="Edit Data">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>
                                    @endcan

                                    <!-- Hapus (Admin only via Policy) -->
                                    @can('delete', $item)
                                        <form method="POST" action="{{ route('inspections.destroy', $item->id) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus inspeksi {{ $item->inspection_code }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Hapus Inspeksi">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="py-12 text-center text-slate-400">
                                <svg class="w-12 h-12 mx-auto mb-3 opacity-40 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Tidak ada data inspeksi yang sesuai dengan kriteria filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination & Summary Footer -->
        <div class="p-4 border-t border-slate-200 bg-slate-50 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
            <div>
                Menampilkan <span class="font-bold text-slate-800">{{ $inspections->firstItem() ?? 0 }}</span> - 
                <span class="font-bold text-slate-800">{{ $inspections->lastItem() ?? 0 }}</span> dari 
                <span class="font-bold text-slate-800">{{ $inspections->total() }}</span> data
            </div>
            <div>
                {{ $inspections->links() }}
            </div>
        </div>
    </div>

@push('scripts')
<script>
    function toggleSelectAll(masterCheckbox) {
        document.querySelectorAll('.inspection-checkbox').forEach(cb => {
            cb.checked = masterCheckbox.checked;
        });
    }

    function exportSelectedPdf() {
        const orientation = document.getElementById('inspectionOrientationSelect')?.value || 'landscape';
        const selected = Array.from(document.querySelectorAll('.inspection-checkbox:checked')).map(cb => cb.value);
        if (selected.length > 0) {
            showToast('Mengekspor ' + selected.length + ' data inspeksi terpilih ke PDF...', 'info');
            const ids = selected.join(',');
            window.open(`{{ route('reports.pdf') }}?ids=${ids}&orientation=${orientation}`, '_blank');
        } else {
            const params = new URLSearchParams(window.location.search);
            params.set('orientation', orientation);
            showToast('Mengekspor data laporan inspeksi ke PDF...', 'info');
            window.open(`{{ route('reports.pdf') }}?` + params.toString(), '_blank');
        }
    }

    function printSelectedPdf() {
        const orientation = document.getElementById('inspectionOrientationSelect')?.value || 'landscape';
        const selected = Array.from(document.querySelectorAll('.inspection-checkbox:checked')).map(cb => cb.value);
        if (selected.length > 0) {
            showToast('Mencetak ' + selected.length + ' data inspeksi terpilih...', 'info');
            const ids = selected.join(',');
            window.open(`{{ route('reports.pdf') }}?ids=${ids}&orientation=${orientation}&action=print`, '_blank');
        } else {
            const params = new URLSearchParams(window.location.search);
            params.set('orientation', orientation);
            params.set('action', 'print');
            showToast('Menyiapkan cetak laporan inspeksi...', 'info');
            window.open(`{{ route('reports.pdf') }}?` + params.toString(), '_blank');
        }
    }
</script>
@endpush
@endsection
