<!-- Kanban Dynamic Filters & Search Component -->
<div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-sm">
    <form method="GET" action="{{ route('kanban.index') }}" class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <!-- Filter Dropdowns & Search -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 flex-1">
            <!-- Line Produksi -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 mb-1">Line Produksi</label>
                <select name="line" class="select-custom">
                    <option value="">Semua Line</option>
                    @foreach ($lines as $l)
                        <option value="{{ $l }}" {{ request('line') == $l ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Inspector -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 mb-1">Inspector</label>
                <select name="inspector_id" class="select-custom">
                    <option value="">Semua Inspector</option>
                    @foreach ($inspectors as $ins)
                        <option value="{{ $ins->id }}" {{ request('inspector_id') == $ins->id ? 'selected' : '' }}>{{ $ins->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 mb-1">Status</label>
                <select name="status" class="select-custom">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $st)
                        <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Search input -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 mb-1">Pencarian</label>
                <div class="relative">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari kode inspeksi, nomor part, lot..."
                        class="input-custom pl-8"
                    >
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center gap-2 pt-4 lg:pt-0 self-end flex-shrink-0">
            <button type="submit" class="btn-primary">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                </svg>
                <span>Filter</span>
            </button>

            @if (request()->hasAny(['line', 'inspector_id', 'status', 'priority', 'search']))
                <a href="{{ route('kanban.index') }}" class="btn-outline" title="Reset Filter">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <span>Reset</span>
                </a>
            @endif

            <a href="{{ route('inspections.create') }}" class="btn-secondary whitespace-nowrap">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tambah Inspeksi</span>
            </a>
        </div>
    </form>
</div>
