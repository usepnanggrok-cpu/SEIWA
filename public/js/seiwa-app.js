/**
 * SEIWA QC VANBELT - Core Application Scripts
 */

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

window.showToast = function (message, type = 'success', duration = 3500) {
    const container = document.getElementById('globalToastContainer');
    if (!container) return;

    const toast = document.createElement('div');
    const colors = {
        success: 'bg-emerald-600 text-white border-emerald-500 shadow-emerald-500/20',
        error: 'bg-rose-600 text-white border-rose-500 shadow-rose-500/20',
        warning: 'bg-amber-500 text-white border-amber-400 shadow-amber-500/20',
        info: 'bg-blue-600 text-white border-blue-500 shadow-blue-500/20'
    };

    toast.className = `p-3.5 px-4 rounded-xl text-xs font-semibold shadow-lg border flex items-center space-x-2.5 transition-all duration-300 pointer-events-auto transform translate-y-2 opacity-0 ${colors[type] || colors.success}`;
    toast.innerHTML = `<span>${message}</span>`;
    container.appendChild(toast);

    requestAnimationFrame(() => {
        toast.classList.remove('translate-y-2', 'opacity-0');
    });

    setTimeout(() => {
        toast.classList.add('opacity-0', '-translate-y-2');
        setTimeout(() => toast.remove(), 300);
    }, duration);
};
