{{--
    File: resources/views/components/kanban/filters.blade.php
    Fungsi: Komponen UI reusable: filters
    Deskripsi: Menyediakan modul visual filter dan pencarian untuk Papan Kanban QC tanpa tumpang tindih.
--}}
<!-- Kanban Dynamic Filters & Search Component -->
<div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-sm">
    <form method="GET" action="{{ route('kanban.index') }}" class="flex flex-col xl:flex-row xl:items-end justify-between gap-4">
        <!-- Filter Dropdowns & Search -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 flex-1 min-w-0">
            <!-- Line Produksi -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 mb-1">Line Produksi</label>
                <select name="line" class="w-full h-9 px-3 text-xs font-medium text-slate-700 bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00A3E0] focus:border-transparent transition">
                    <option value="">Semua Line</option>
                    @foreach ($lines as $l)
                        <option value="{{ $l }}" {{ request('line') == $l ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Inspector -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 mb-1">Inspector</label>
                <select name="inspector_id" class="w-full h-9 px-3 text-xs font-medium text-slate-700 bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00A3E0] focus:border-transparent transition">
                    <option value="">Semua Inspector</option>
                    @foreach ($inspectors as $ins)
                        <option value="{{ $ins->id }}" {{ request('inspector_id') == $ins->id ? 'selected' : '' }}>{{ $ins->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 mb-1">Status</label>
                <select name="status" class="w-full h-9 px-3 text-xs font-medium text-slate-700 bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00A3E0] focus:border-transparent transition">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $st)
                        <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Search input -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 mb-1">Pencarian</label>
                <div class="relative w-full">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari kode inspeksi, nomor part, lot..."
                        class="w-full h-9 pl-8 pr-3 text-xs font-medium text-slate-700 bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00A3E0] focus:border-transparent transition"
                    >
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons (Filter, Reset, Tambah) -->
        <div class="flex items-center gap-2 pt-2 xl:pt-0 self-start sm:self-end flex-shrink-0">
            <button type="submit" class="h-9 px-3.5 bg-[#00A3E0] hover:bg-[#008ec3] text-white rounded-xl text-xs font-semibold shadow-sm transition inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                </svg>
                <span>Filter</span>
            </button>

            @if (request()->hasAny(['line', 'inspector_id', 'status', 'priority', 'search']))
                <a href="{{ route('kanban.index') }}" class="h-9 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition inline-flex items-center justify-center gap-1.5 whitespace-nowrap" title="Reset Filter">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <span>Reset</span>
                </a>
            @endif

            <a href="{{ route('inspections.create') }}" class="h-9 px-3.5 bg-[#005B94] hover:bg-[#004b7a] text-white rounded-xl text-xs font-semibold shadow-sm transition inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tambah Inspeksi</span>
            </a>
        </div>
    </form>
</div>
