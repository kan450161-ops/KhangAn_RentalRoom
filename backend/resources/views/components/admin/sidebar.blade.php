@php
    $pendingRoomsCount = \App\Models\Room::where('approval_status', 'pending')->count();

    $menuItems = [
        ['label' => 'Tổng quan', 'icon' => 'layout-dashboard', 'route' => 'admin.dashboard'],
        ['label' => 'Người dùng', 'icon' => 'users', 'route' => 'admin.users.index'],
        ['label' => 'Phòng trọ', 'icon' => 'house', 'route' => 'admin.rooms.index'],
        ['label' => 'Kiểm duyệt phòng', 'icon' => 'shield-check', 'route' => 'admin.room-approvals.index', 'badge' => $pendingRoomsCount],
        ['label' => 'Tiện ích', 'icon' => 'clipboard-list', 'route' => 'admin.amenities.index'],
        ['label' => 'Lịch hẹn xem phòng', 'icon' => 'calendar-days', 'route' => 'admin.appointments.index'],
        ['label' => 'Yêu cầu thuê', 'icon' => 'clipboard-list', 'route' => 'admin.rental-requests.index'],
        ['label' => 'Đặt cọc', 'icon' => 'wallet', 'route' => 'admin.deposits.index'],
        ['label' => 'Đánh giá', 'icon' => 'star', 'route' => 'admin.reviews.index'],
        ['label' => 'Thông báo', 'icon' => 'bell', 'route' => 'admin.notifications.index'],
        ['label' => 'Thống kê', 'icon' => 'chart-no-axes-column', 'route' => 'admin.statistics.index'],
        ['label' => 'Cài đặt', 'icon' => 'settings', 'route' => 'admin.settings.index'],
    ];
@endphp

<aside
    id="admin-sidebar"
    class="fixed inset-y-0 left-0 z-40 flex min-h-screen w-64 shrink-0 -translate-x-full flex-col border-r border-[#E6E1D6] bg-white px-4 py-6 transition-transform duration-200 lg:static lg:translate-x-0"
>
    {{-- Brand --}}
    <div class="mb-9 flex items-center gap-3 px-2">
        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#C86D51] text-lg font-bold text-white">
            R
        </div>
        <div>
            <h1 class="font-heading text-lg font-bold text-[#1F1F1D]">
                RentalRoom
            </h1>
            <p class="text-xs text-[#6E6A63]">ADMINISTRATION</p>
        </div>
    </div>

    <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-wider text-[#A09A90]">
        Menu chính
    </p>

    {{-- Navigation --}}
    <nav class="flex-1 space-y-1">
        @foreach ($menuItems as $item)
            @php
                $active = request()->routeIs($item['route'] . '*');
            @endphp

            <a
                href="{{ route($item['route']) }}"
                class="flex w-full items-center gap-3 rounded-lg px-3 py-3 text-left text-sm transition {{ $active ? 'bg-[#F7E9E2] font-semibold text-[#C86D51]' : 'text-[#6E6A63] hover:bg-[#FAF8F5] hover:text-[#1F1F1D]' }}"
            >
                <i data-lucide="{{ $item['icon'] }}" class="h-[19px] w-[19px] shrink-0" stroke-width="1.7"></i>
                <span class="flex-1">{{ $item['label'] }}</span>

                @if (!empty($item['badge']) && $item['badge'] > 0)
                    <span class="rounded-full bg-[#C86D51] px-2 py-0.5 text-xs text-white">
                        {{ $item['badge'] }}
                    </span>
                @endif

                @if ($active)
                    <i data-lucide="chevron-right" class="h-4 w-4 shrink-0"></i>
                @endif
            </a>
        @endforeach
    </nav>

    {{-- Support card --}}
    <div class="mt-6 rounded-xl bg-[#FAF8F5] p-4">
        <i data-lucide="headset" class="mb-2 h-5 w-5 text-[#C86D51]"></i>
        <p class="text-sm font-semibold text-[#1F1F1D]">
            Cần hỗ trợ?
        </p>
        <p class="mt-1 text-xs text-[#6E6A63]">
            Liên hệ bộ phận kỹ thuật khi cần trợ giúp.
        </p>
    </div>
</aside>
