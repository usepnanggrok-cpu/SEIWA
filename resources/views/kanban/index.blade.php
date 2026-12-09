{{--
    File: resources/views/kanban/index.blade.php
    Fungsi: Halaman utama modul kanban
    Deskripsi: Menampilkan antarmuka daftar data, filter pencarian, dan ringkasan informasi modul kanban.
--}}
@extends('layouts.app')

@section('title', 'Kanban Board')
@section('page_title', 'Papan Kanban QC')
@section('page_subtitle', 'Monitoring alur proses Quality Control V-Belt secara visual, interaktif, dan real-time.')

@section('content')
<div class="space-y-6">

    <!-- Modular Dynamic Filters & Search -->
    @include('components.kanban.filters')

    <!-- Kanban Board Grid: 6 Horizontal Columns with fixed headers & 3-card auto scroll -->
    <div class="overflow-x-auto pb-6">
        <div class="flex space-x-4 min-w-[1720px] items-start">

            @foreach ($columns as $statusKey => $column)
                <!-- Kanban Column -->
                <div class="w-80 flex-shrink-0 flex flex-col bg-slate-100/90 rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <!-- Column Header -->
                    <div class="p-3.5 border-b border-slate-200 flex items-center justify-between bg-white sticky top-0 z-10 flex-shrink-0">
                        <div class="flex items-center space-x-2">
                            <!-- Indicator colored dot -->
                            <span class="w-2.5 h-2.5 rounded-full {{ 
                                $statusKey == 'Masuk' ? 'bg-sky-700' : 
                                ($statusKey == 'Inspeksi' ? 'bg-[#00A3E0]' : 
                                ($statusKey == 'Pengujian' ? 'bg-sky-600' : 
                                ($statusKey == 'Review' ? 'bg-amber-500' : 
                                ($statusKey == 'Lulus' ? 'bg-emerald-600' : 'bg-rose-600')))) 
                            }}"></span>
                            <span class="font-bold text-xs tracking-wider text-slate-800 uppercase">{{ $column['title'] }}</span>
                            <!-- Count Pill -->
                            <span id="count-{{ $statusKey }}" class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700">
                                {{ $column['count'] }}
                            </span>
                        </div>

                        <!-- Column Quick Action / Dots -->
                        <div class="flex items-center space-x-1">
                            @if($column['count'] > 3)
                                <span class="text-[9px] font-semibold text-blue-600 bg-blue-50 px-1.5 py-0.5 rounded" title="Menampilkan 3 kartu, scroll ke bawah untuk melihat sisanya">Scrollable</span>
                            @endif
                            <button type="button" class="p-1 text-slate-400 hover:text-slate-600 rounded" title="Menu Kolom">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Cards Dropzone Container with 3-Card Max Auto Scroll -->
                    <div
                        id="col-{{ $statusKey }}"
                        data-status="{{ $statusKey }}"
                        class="p-2.5 flex-1 flex flex-col space-y-3 transition-colors dropzone kanban-scroll-container"
                        ondragover="handleDragOver(event)"
                        ondragleave="handleDragLeave(event)"
                        ondrop="handleDrop(event, '{{ $statusKey }}', '{{ route('kanban.update-status') }}')"
                    >
                        @forelse ($column['items'] as $item)
                            @include('components.kanban.card', ['item' => $item])
                        @empty
                            <div class="p-6 text-center text-slate-400 text-xs empty-indicator">
                                <svg class="w-8 h-8 mx-auto mb-2 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                </svg>
                                Tidak ada inspeksi
                            </div>
                        @endforelse
                    </div>

                    <!-- Column Bottom: Add Inspection Button -->
                    <div class="p-2.5 border-t border-slate-200 bg-white/60">
                        <a href="{{ route('inspections.create') }}?status={{ $statusKey }}" class="w-full py-2 rounded-xl text-xs font-semibold text-slate-600 hover:text-blue-600 hover:bg-slate-50 transition flex items-center justify-center gap-1.5 border border-dashed border-slate-300">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>+ Add Inspection</span>
                        </a>
                    </div>
                </div>
            @endforeach

        </div>
    </div>

</div>

<!-- Modular Modal Quick Detail -->
@include('components.kanban.detail-modal')

@endsection

@push('scripts')
<script>
    const currentUserId = {{ Auth::id() }};
    const isAdmin = {{ Auth::user()->isAdmin() ? 'true' : 'false' }};
</script>
<script src="{{ asset('js/kanban-board.js') }}"></script>
@endpush
