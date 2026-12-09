{{--
    File: resources/views/layouts/footer.blade.php
    Fungsi: Komponen layout: footer
    Deskripsi: Menyediakan elemen kerangka antarmuka (footer) untuk konsistensi struktur halaman sistem QC Kanban.
--}}
<!-- Global Footer -->
<footer class="mt-auto px-4 sm:px-8 py-4 border-t border-slate-200/80 bg-white/50 text-[11px] text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-2">
    <div>
        <span class="font-semibold text-slate-700">PT. Seiwa Indonesia</span> &copy; {{ date('Y') }} &bull; Quality Control Vanbelt Management System
    </div>
    <div class="flex items-center gap-3 text-slate-400">
        <span>Versi 1.0</span>
        <span>&bull;</span>
        <span>ISO 9001:2015 Compliant</span>
    </div>
</footer>
