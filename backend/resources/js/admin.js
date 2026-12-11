import { createIcons, icons } from 'lucide';

// Khởi tạo toàn bộ icon Lucide có thuộc tính data-lucide="..."
document.addEventListener('DOMContentLoaded', () => {
    createIcons({ icons });
});

// Mở Modal theo ID
window.openModal = function (modalId) {
    const modal = document.getElementById(modalId);
    if (!modal) return;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.classList.add('overflow-hidden');
};

// Đóng Modal theo ID
window.closeModal = function (modalId) {
    const modal = document.getElementById(modalId);
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.classList.remove('overflow-hidden');
};

// Đóng Modal khi nhấn phím Escape
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        document.querySelectorAll('[data-modal]').forEach((modal) => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        });
        document.body.classList.remove('overflow-hidden');
    }
});

// Đóng mở Sidebar trên màn hình nhỏ (Mobile/Tablet)
window.toggleSidebar = function () {
    const sidebar = document.getElementById('admin-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    if (!sidebar || !backdrop) return;

    sidebar.classList.toggle('-translate-x-full');
    backdrop.classList.toggle('hidden');
};
