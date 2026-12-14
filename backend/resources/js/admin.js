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



// ========================================
// ADMIN PROFILE DROPDOWN
// ========================================

document.addEventListener('DOMContentLoaded', function () {
    const dropdown = document.getElementById('adminProfileDropdown');
    const button = document.getElementById('adminProfileButton');
    const menu = document.getElementById('adminProfileMenu');
    const chevron = document.getElementById('adminProfileChevron');

    if (!dropdown || !button || !menu) return;

    function closeDropdown() {
        menu.classList.add('hidden');
        button.setAttribute('aria-expanded', 'false');
        chevron?.classList.remove('rotate-180');
    }

    function toggleDropdown() {
        const isOpen = !menu.classList.contains('hidden');

        if (isOpen) {
            closeDropdown();
        } else {
            menu.classList.remove('hidden');
            button.setAttribute('aria-expanded', 'true');
            chevron?.classList.add('rotate-180');
        }
    }

    // Nhấn nút tài khoản để mở/đóng
    button.addEventListener('click', function (event) {
        event.stopPropagation();
        toggleDropdown();
    });

    // Nhấn bên ngoài để đóng
    document.addEventListener('click', function (event) {
        if (!dropdown.contains(event.target)) {
            closeDropdown();
        }
    });

    // Nhấn ESC để đóng
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeDropdown();
        }
    });
});

