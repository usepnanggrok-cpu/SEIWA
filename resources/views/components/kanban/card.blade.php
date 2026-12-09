{{--
    File: resources/views/components/kanban/card.blade.php
    Fungsi: Komponen UI reusable: card
    Deskripsi: Menyediakan modul visual reusable (card) yang disisipkan pada berbagai tampilan antarmuka.
--}}
@props(['item'])

<!-- Inspection Card -->
<div
    id="card-{{ $item->id }}"
    data-id="{{ $item->id }}"
    data-inspector-id="{{ $item->inspector_id }}"
    data-quantity="{{ $item->quantity }}"
    data-ok="{{ $item->ok_quantity ?? 0 }}"
    data-ng="{{ $item->ng_quantity ?? 0 }}"
    data-uninspected="{{ $item->uninspected_quantity }}"
    draggable="true"
    ondragstart="handleDragStart(event, {{ $item->id }}, {{ $item->inspector_id ?? 0 }})"
    ondragend="handleDragEnd(event)"
    onclick="openDetailModal({{ json_encode($item->load('inspector')) }})"
    class="kanban-card bg-white p-3.5 rounded-2xl border {{ $item->isOverdue() ? 'border-rose-300 ring-1 ring-rose-300' : 'border-slate-200' }} shadow-sm hover:shadow-md transition-all duration-200 cursor-grab active:cursor-grabbing group hover:-translate-y-0.5 select-none flex items-center justify-between gap-3"
>
    <!-- Sisi Kiri: Informasi Detail -->
    <div class="flex-1 min-w-0 space-y-1">
        <div class="flex items-center justify-between">
            <span class="font-mono font-bold text-xs text-blue-600 truncate">
                {{ $item->inspection_code }}
            </span>
            <button type="button" class="text-slate-400 hover:text-slate-600 p-0.5" onclick="event.stopPropagation(); openDetailModal({{ json_encode($item->load('inspector')) }})">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/></svg>
            </button>
        </div>

        <div class="flex items-center justify-between">
            <div class="font-extrabold text-xs text-slate-900 truncate">
                {{ $item->part_number }}
            </div>
            @if(in_array($item->status, ['Inspeksi', 'Pengujian']))
                <span class="text-[10px] font-bold text-blue-600">{{ $item->progress }}%</span>
            @endif
        </div>

        <!-- Progress bar untuk Inspeksi & Pengujian -->
        @if(in_array($item->status, ['Inspeksi', 'Pengujian']))
            <div class="w-full bg-slate-100 rounded-full h-1 overflow-hidden my-0.5">
                <div class="bg-blue-600 h-1 rounded-full transition-all duration-300" style="width: {{ $item->progress }}%"></div>
            </div>
        @endif

        <!-- Status Khusus Review: Inspection Completed + OK / NG info -->
        @if($item->status === 'Review')
            <div class="text-[9px] text-slate-500 font-medium">Inspection Completed</div>
            <div class="flex items-center gap-2 text-[10px] font-bold">
                <span class="text-slate-700">OK <span class="text-emerald-600 font-extrabold">{{ $item->ok_quantity }}</span></span>
                <span class="text-slate-700">NG <span class="text-rose-600 font-extrabold">{{ $item->ng_quantity }}</span></span>
            </div>
        @endif

        <!-- Status Khusus Lulus: PASS badge -->
        @if($item->status === 'Lulus')
            <div>
                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    PASS ✓
                </span>
            </div>
        @endif

        <!-- Parameter Lot, Qty, Line, Inspector -->
        <div class="text-[10px] text-slate-500 leading-tight space-y-0.5 pt-0.5">
            <div>Lot: <span class="text-slate-700 font-semibold">{{ $item->lot_number }}</span></div>
            <div>Qty: <span class="text-slate-700 font-semibold">{{ number_format($item->quantity) }} pcs</span></div>
            <div>Line: <span class="text-slate-700 font-semibold">{{ $item->production_line }}</span></div>
            <div class="truncate">Inspector: <span class="text-slate-700 font-semibold">{{ $item->inspector->name ?? '-' }}</span></div>
        </div>

        <!-- Tanggal -->
        <div class="pt-1 flex items-center justify-end">
            <span class="text-[9px] text-slate-400 flex items-center gap-1">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>{{ format_app_date($item->inspection_date ?? $item->created_at) }}</span>
            </span>
        </div>
    </div>

    <!-- Sisi Kanan: Foto V-Belt Looped Asli -->
    <div class="w-24 sm:w-28 flex-shrink-0 flex items-center justify-center p-1 bg-white rounded-xl">
        <div class="relative w-full flex items-center justify-center">
            <img src="{{ asset('images/vbelts/vbelt_real_loop.jpg') }}" alt="V-Belt {{ $item->part_number }}" class="w-full h-auto max-h-24 object-contain">
            <!-- Indikator Sablon Warna Jenis -->
            <span class="absolute -bottom-1 -right-1 px-1 py-0.2 rounded text-[7px] font-black uppercase text-white shadow-sm" style="background-color: {{
                $item->part_number === 'V-BELT-A45' ? '#2563EB' :
                ($item->part_number === 'V-BELT-A70' ? '#0D9488' :
                ($item->part_number === 'V-BELT-B80' ? '#DC2626' :
                ($item->part_number === 'V-BELT-C100' ? '#EAB308' : '#EA580C')))
            }};">
                {{ $item->part_number }}
            </span>
        </div>
    </div>
</div>
