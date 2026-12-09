/**
 * File: public/js/kanban-board.js
 * Fungsi: Script logika visual papan Kanban
 * Deskripsi: Mengatur event drag-and-drop kartu Kanban dan AJAX sinkronisasi status antarkolom.
 */

/**
 * SEIWA QC VANBELT - Kanban Board Drag & Drop and Modals
 */

let draggedCardId = null;
let draggedInspectorId = null;

function openDetailModal(item) {
    if (!item) return;

    const setElText = (id, text) => {
        const el = document.getElementById(id);
        if (el) el.innerText = text;
    };

    setElText('modal_code', item.inspection_code || '');
    setElText('modal_priority', item.priority || '');

    const priorityEl = document.getElementById('modal_priority');
    if (priorityEl) {
        priorityEl.className = `px-2.5 py-0.5 rounded text-xs font-bold border ${item.priority_badge_class || ''}`;
    }

    setElText('modal_part', item.part_number || '');
    setElText('modal_product', item.product_name || '');
    setElText('modal_lot', item.lot_number || '');
    setElText('modal_line', item.production_line || '');
    setElText('modal_qty', Number(item.quantity || 0).toLocaleString() + ' pcs');
    setElText('modal_inspector', item.inspector ? item.inspector.name : 'Belum ditentukan');

    setElText('modal_ok_qty', Number(item.ok_quantity || 0).toLocaleString() + ' pcs');
    setElText('modal_ng_qty', Number(item.ng_quantity || 0).toLocaleString() + ' pcs');
    setElText('modal_deadline', item.deadline ? String(item.deadline).substring(0, 10) : '-');
    setElText('modal_defect', item.defect || 'Nol Defect (Tidak ada cacat).');

    const showLink = document.getElementById('modal_full_show_link');
    if (showLink) showLink.href = `/inspections/${item.id}`;

    const pdfLink = document.getElementById('modal_pdf_link');
    if (pdfLink) pdfLink.href = `/kanban/${item.id}/export-pdf`;

    const modal = document.getElementById('kanbanDetailModal');
    if (modal) modal.classList.remove('hidden');
}

function closeDetailModal() {
    const modal = document.getElementById('kanbanDetailModal');
    if (modal) modal.classList.add('hidden');
}

function handleDragStart(e, id, inspectorId) {
    draggedCardId = id;
    draggedInspectorId = inspectorId;
    e.dataTransfer.effectAllowed = 'move';
    e.dataTransfer.setData('text/plain', id);

    const card = document.getElementById(`card-${id}`);
    if (card) {
        card.classList.add('opacity-50');
    }
}

function handleDragEnd(e) {
    if (draggedCardId) {
        const card = document.getElementById(`card-${draggedCardId}`);
        if (card) {
            card.classList.remove('opacity-50');
        }
    }
    document.querySelectorAll('.dropzone').forEach(el => {
        el.classList.remove('bg-blue-50/50');
    });
}

function handleDragOver(e) {
    e.preventDefault();
    e.dataTransfer.dropEffect = 'move';
    const dropzone = e.currentTarget;
    dropzone.classList.add('bg-blue-50/50');

    const rect = dropzone.getBoundingClientRect();
    const y = e.clientY;
    const scrollThreshold = 70;
    const scrollSpeed = 10;

    if (y - rect.top < scrollThreshold) {
        dropzone.scrollTop -= scrollSpeed;
    } else if (rect.bottom - y < scrollThreshold) {
        dropzone.scrollTop += scrollSpeed;
    }
}

function handleDragLeave(e) {
    e.currentTarget.classList.remove('bg-blue-50/50');
}

function handleDrop(e, targetStatus, updateStatusUrl) {
    e.preventDefault();
    const dropzone = e.currentTarget;
    dropzone.classList.remove('bg-blue-50/50');

    const cardId = draggedCardId || e.dataTransfer.getData('text/plain');
    if (!cardId) return;

    if (typeof isAdmin !== 'undefined' && !isAdmin && typeof currentUserId !== 'undefined' && draggedInspectorId !== currentUserId) {
        if (typeof showToast === 'function') {
            showToast('Anda hanya dapat memindahkan inspeksi yang ditugaskan kepada Anda.', 'error');
        }
        return;
    }

    const card = document.getElementById(`card-${cardId}`);
    if (!card) return;

    if (targetStatus === 'Lulus') {
        const qty = parseInt(card.dataset.quantity || '0');
        const ok = parseInt(card.dataset.ok || '0');
        const ng = parseInt(card.dataset.ng || '0');
        const uninspected = parseInt(card.dataset.uninspected || '0');
        const remaining = uninspected > 0 ? uninspected : Math.max(0, qty - ok - ng);

        if (remaining > 0 || (ok + ng) < qty) {
            const msg = `Tidak dapat memindahkan ke status Lulus: belum semua stok diperiksa (${remaining.toLocaleString('id-ID')} pcs belum diperiksa).`;
            if (typeof showToast === 'function') {
                showToast(msg, 'error');
            } else {
                alert(msg);
            }
            return;
        }
    }

    dropzone.appendChild(card);
    card.style.transform = 'scale(0.96)';
    card.style.transition = 'transform 0.25s cubic-bezier(0.16, 1, 0.3, 1)';
    requestAnimationFrame(() => {
        card.style.transform = 'scale(1)';
    });

    const url = updateStatusUrl || '/kanban/update-status';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            inspection_id: cardId,
            status: targetStatus
        })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            if (typeof showToast === 'function') {
                showToast(`Status berhasil diubah ke ${targetStatus}`);
            }
            if (data.counts) {
                for (const [key, count] of Object.entries(data.counts)) {
                    const pill = document.getElementById(`count-${key}`);
                    if (pill) pill.innerText = count;
                }
            }
        } else {
            if (typeof showToast === 'function') {
                showToast(data.message || 'Gagal mengubah status', 'error');
            }
            location.reload();
        }
    })
    .catch(() => {
        if (typeof showToast === 'function') {
            showToast('Terjadi kesalahan koneksi', 'error');
        }
        location.reload();
    });
}
