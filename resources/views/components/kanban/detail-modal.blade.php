{{--
    File: resources/views/components/kanban/detail-modal.blade.php
    Fungsi: Komponen UI reusable: detail-modal
    Deskripsi: Menyediakan modul visual reusable (detail-modal) yang disisipkan pada berbagai tampilan antarmuka.
--}}
<!-- Modal Quick Detail Component -->
<div id="kanbanDetailModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden animate-fade-in">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 max-w-xl w-full overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <span class="font-mono font-bold text-blue-600 text-sm" id="modal_code"></span>
            </div>
            <button onclick="closeDetailModal()" class="text-slate-400 hover:text-slate-700 p-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="p-6 space-y-4 text-xs">
            <div class="flex items-start gap-4">
                <div class="flex-1 grid grid-cols-2 gap-3 pb-3 border-b border-slate-100">
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Nomor Part:</span>
                        <span id="modal_part" class="font-extrabold text-sm text-slate-800"></span>
                        <span id="modal_product" class="text-slate-500 block text-[11px] truncate"></span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Nomor Lot:</span>
                        <span id="modal_lot" class="font-bold text-slate-800"></span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Line Produksi:</span>
                        <span id="modal_line" class="font-bold text-slate-800"></span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Jumlah Produksi:</span>
                        <span id="modal_qty" class="font-bold text-slate-800"></span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Inspector:</span>
                        <span id="modal_inspector" class="font-bold text-slate-800"></span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Batas Waktu:</span>
                        <span id="modal_deadline" class="font-bold text-slate-800"></span>
                    </div>
                </div>

                <!-- Foto V-Belt Looped di Modal -->
                <div class="w-32 p-2 bg-slate-50 border border-slate-200 rounded-xl flex flex-col items-center justify-center flex-shrink-0">
                    <img src="{{ asset('images/vbelts/vbelt_real_loop.jpg') }}" alt="V-Belt Loop" class="w-full h-auto object-contain">
                    <span class="text-[9px] font-bold text-slate-600 mt-1 uppercase">Sample Part</span>
                </div>
            </div>

            <!-- QC Status & Results -->
            <div class="grid grid-cols-2 gap-3 text-center">
                <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200">
                    <span class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider block">Qty OK (Lulus)</span>
                    <span id="modal_ok_qty" class="text-xl font-black text-emerald-700 block mt-0.5">0</span>
                </div>
                <div class="p-3 rounded-xl bg-rose-50 border border-rose-200">
                    <span class="text-[10px] font-bold text-rose-700 uppercase tracking-wider block">Qty Reject (NG)</span>
                    <span id="modal_ng_qty" class="text-xl font-black text-rose-700 block mt-0.5">0</span>
                </div>
            </div>

            <div>
                <span class="font-bold text-slate-600 block mb-1 text-[11px]">Jenis Defect:</span>
                <p id="modal_defect" class="text-slate-700 italic bg-slate-50 p-2.5 rounded-xl border border-slate-200"></p>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-slate-200 bg-slate-50 flex items-center justify-between gap-3">
            <button onclick="closeDetailModal()" class="btn-outline">
                Tutup
            </button>
            <div class="flex items-center gap-2">
                <a id="modal_pdf_link" href="#" target="_blank" class="btn-danger inline-flex items-center gap-1.5 shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    <span>Export PDF Detail</span>
                </a>
                <a id="modal_full_show_link" href="#" class="btn-secondary inline-flex items-center gap-1.5 shadow-sm">
                    <span>Halaman Detail Lengkap &rarr;</span>
                </a>
            </div>
        </div>
    </div>
</div>
