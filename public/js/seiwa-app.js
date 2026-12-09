/**
 * File: public/js/seiwa-app.js
 * Fungsi: Script fungsi utilitas front-end global dan sistem animasi transisi SEIWA
 * Deskripsi: Menyediakan animasi count-up KPI, transisi halaman, feedback submit form, Web Audio alert cacat, toast notifikasi, dan interaksi visual halus.
 */

/**
 * SEIWA QC VANBELT - Core Application & Animation System
 */

// 1. Sidebar Toggle (Mobile & Desktop)
function toggleSidebar() {
    const sidebar = document.getElementById('mainSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    if (!sidebar || !backdrop) return;

    if (sidebar.classList.contains('-translate-x-full')) {
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
    } else {
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
    }
}

// 2. Notification Dropdown Toggle
function toggleNotifications() {
    const menu = document.getElementById('notificationMenu');
    if (menu) {
        menu.classList.toggle('hidden');
    }
}

document.addEventListener('click', function (e) {
    const container = document.getElementById('notificationDropdownContainer');
    const menu = document.getElementById('notificationMenu');
    if (container && !container.contains(e.target) && menu && !menu.classList.contains('hidden')) {
        menu.classList.add('hidden');
    }
});

function markAllNotificationsRead(url) {
    const targetUrl = url || '/notifications/read-all';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    fetch(targetUrl, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        }
    }).then(() => location.reload());
}

// 3. Audio Alert for Critical Defect
window.playAlertSound = function() {
    try {
        const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        const osc = audioCtx.createOscillator();
        const gain = audioCtx.createGain();
        osc.type = 'sine';
        osc.frequency.setValueAtTime(880, audioCtx.currentTime);
        osc.frequency.exponentialRampToValueAtTime(440, audioCtx.currentTime + 0.25);
        gain.gain.setValueAtTime(0.2, audioCtx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.25);
        osc.connect(gain);
        gain.connect(audioCtx.destination);
        osc.start();
        osc.stop(audioCtx.currentTime + 0.25);
    } catch (e) {}
};

// 4. Toast Notification System with Spring Slide Animation
window.showToast = function (message, type = 'success', duration = 3500) {
    if (typeof window.TOAST_ALERT_ENABLED !== 'undefined' && !window.TOAST_ALERT_ENABLED) {
        return;
    }

    if (type === 'error' && typeof window.SOUND_ALERT_ENABLED !== 'undefined' && window.SOUND_ALERT_ENABLED) {
        window.playAlertSound();
    }

    const container = document.getElementById('globalToastContainer');
    if (!container) return;

    const toast = document.createElement('div');
    const colors = {
        success: 'bg-emerald-600 text-white border-emerald-500 shadow-emerald-500/25',
        error: 'bg-rose-600 text-white border-rose-500 shadow-rose-500/25',
        warning: 'bg-amber-500 text-white border-amber-400 shadow-amber-500/25',
        info: 'bg-[#005B94] text-white border-sky-400 shadow-sky-900/25'
    };

    toast.className = `p-3.5 px-4 rounded-xl text-xs font-semibold shadow-xl border flex items-center space-x-2.5 transition-all duration-300 pointer-events-auto transform translate-y-3 opacity-0 ${colors[type] || colors.success}`;
    toast.innerHTML = `<svg class="w-4 h-4 flex-shrink-0 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><span>${message}</span>`;
    container.appendChild(toast);

    requestAnimationFrame(() => {
        toast.classList.remove('translate-y-3', 'opacity-0');
    });

    setTimeout(() => {
        toast.classList.add('opacity-0', '-translate-y-2');
        setTimeout(() => toast.remove(), 320);
    }, duration);
};

// 5. Smooth KPI Count-Up Animation
function initKpiCountUp() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const targets = document.querySelectorAll('.card-animate .font-black, [data-count-up]');
    targets.forEach(el => {
        if (el.dataset.counted) return;

        const text = el.innerText.trim();
        // Match numbers with possible dots, commas, decimals
        const match = text.match(/([0-9]+(?:[.,][0-9]+)*)/);
        if (!match) return;

        const fullNumStr = match[0];
        // Determine whether dot or comma is thousands separator
        const rawNumStr = fullNumStr.replace(/[^0-9.]/g, '');
        const targetVal = parseFloat(rawNumStr);
        if (isNaN(targetVal) || targetVal === 0) return;

        const prefix = text.substring(0, text.indexOf(fullNumStr));
        const suffix = text.substring(text.indexOf(fullNumStr) + fullNumStr.length);
        const hasDecimals = fullNumStr.includes(',') || (fullNumStr.includes('.') && fullNumStr.split('.')[1]?.length <= 2 && !fullNumStr.includes(','));
        const decimalPlaces = hasDecimals ? 1 : 0;

        el.dataset.counted = 'true';
        const duration = 650; // ms
        const startTime = performance.now();

        function update(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            // Ease out cubic
            const easeProgress = 1 - Math.pow(1 - progress, 3);
            const currentVal = targetVal * easeProgress;

            const formatted = decimalPlaces > 0
                ? currentVal.toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 })
                : Math.round(currentVal).toLocaleString('id-ID');

            el.innerText = `${prefix}${formatted}${suffix}`;

            if (progress < 1) {
                requestAnimationFrame(update);
            } else {
                el.innerText = text; // Ensure exact final text
            }
        }

        requestAnimationFrame(update);
    });
}

// 6. Navigation, Form Submission, & PDF Action Feedback
document.addEventListener('DOMContentLoaded', function () {
    // A. Trigger KPI Count-Up
    initKpiCountUp();

    // B. Smooth Page Navigation on Internal Links
    const pageContent = document.getElementById('pageContent');
    document.querySelectorAll('a[href]').forEach(link => {
        link.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            const target = this.getAttribute('target');

            // Skip anchor jumps, new tabs, javascript calls, external sites
            if (!href || href.startsWith('#') || href.startsWith('javascript:') || target === '_blank' || e.ctrlKey || e.metaKey) {
                return;
            }

            // PDF Export Handling: show sleek loading feedback instead of blank wait
            if (href.includes('export-pdf') || href.includes('.pdf') || href.includes('reports/pdf')) {
                if (typeof showToast === 'function') {
                    showToast('Menyiapkan dokumen PDF SEIWA... Dokumen sedang diproses untuk diunduh.', 'info', 4500);
                }
                return;
            }

            // Normal Internal Page Transition
            if (href.startsWith('/') || href.startsWith(window.location.origin)) {
                if (pageContent) {
                    pageContent.classList.add('page-exit');
                }
                const activeNav = document.querySelector('.nav-link.active-item');
                if (activeNav) {
                    activeNav.style.transition = 'transform 0.25s cubic-bezier(0.16, 1, 0.3, 1)';
                    activeNav.style.transform = 'scale(0.97)';
                }
            }
        });
    });

    // C. Form Submit Loading Feedback
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function (e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn && !submitBtn.disabled) {
                // Disable button and add spinner
                submitBtn.classList.add('opacity-80', 'cursor-not-allowed');
                const origHtml = submitBtn.innerHTML;
                const spinner = '<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
                
                // Only replace if button has plain text or short structure
                if (!submitBtn.dataset.loading) {
                    submitBtn.dataset.loading = "true";
                    submitBtn.innerHTML = spinner + 'Memproses...';
                }
            }
        });
    });

    // D. Smooth Photo Preview Handler
    document.querySelectorAll('input[type="file"]').forEach(input => {
        input.addEventListener('change', function() {
            const previewId = this.dataset.preview || 'photoPreview';
            const previewEl = document.getElementById(previewId);
            if (previewEl && this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewEl.src = e.target.result;
                    previewEl.classList.remove('hidden');
                    previewEl.style.opacity = '0';
                    requestAnimationFrame(() => {
                        previewEl.style.transition = 'opacity 0.35s cubic-bezier(0.16, 1, 0.3, 1)';
                        previewEl.style.opacity = '1';
                    });
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    });
});
