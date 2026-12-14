<header
    class="flex min-h-[88px] items-center justify-between gap-4 border-b border-[#E6E1D6] bg-white px-4 py-4 sm:px-8">
    {{-- Left: Mobile menu button + Page title --}}
    <div class="flex items-center gap-3">
        <button type="button" onclick="toggleSidebar()" aria-label="Mở menu"
            class="rounded-xl p-2 text-[#6E6A63] transition hover:bg-[#F5F2EB] lg:hidden">
            <i data-lucide="menu" class="h-6 w-6"></i>
        </button>

        <div>
            <h1 class="font-heading text-xl font-bold text-[#1F1F1D] sm:text-2xl">
                {{ $title ?? 'Tổng quan' }}
            </h1>

            <p class="mt-1 text-xs text-[#8A8379] sm:text-sm">
                {{ $subtitle ?: 'Chào mừng bạn quay trở lại với KhangAn RentalRoom.' }}
            </p>
        </div>
    </div>

    {{-- Right: Actions --}}
    <div class="flex items-center gap-3 sm:gap-5">
        {{-- Search --}}
        <div class="hidden items-center gap-2 rounded-xl border border-[#E6E1D6] bg-[#FAF8F5] px-4 py-2.5 md:flex">
            <i data-lucide="search" class="h-[18px] w-[18px] text-[#8A8379]"></i>

            <input type="text" placeholder="Tìm kiếm..."
                class="w-40 bg-transparent text-sm text-[#1F1F1D] outline-none placeholder:text-[#A49D93]" />

            <span class="rounded border border-[#E6E1D6] bg-white px-1.5 py-0.5 text-[10px] text-[#8A8379]">
                /
            </span>
        </div>

        {{-- Calendar --}}
        <a href="{{ route('admin.appointments.index') }}" aria-label="Lịch"
            class="hidden rounded-xl p-2.5 text-[#6E6A63] transition hover:bg-[#F5F2EB] sm:block">
            <i data-lucide="calendar-days" class="h-[21px] w-[21px]" stroke-width="1.7"></i>
        </a>

        {{-- Notification --}}
        <a href="{{ route('admin.notifications.index') }}" aria-label="Thông báo"
            class="relative rounded-xl p-2.5 text-[#6E6A63] transition hover:bg-[#F5F2EB]">
            <i data-lucide="bell" class="h-[21px] w-[21px]" stroke-width="1.7"></i>
            <span class="absolute right-2 top-2 h-2 w-2 rounded-full border border-white bg-[#C86D51]"></span>
        </a>

        {{-- Divider --}}
        <div class="hidden h-10 w-px bg-[#E6E1D6] sm:block"></div>

        {{-- Admin profile --}}
        {{-- <a
            href="{{ route('admin.settings.index') }}"
            class="flex items-center gap-3"
        >
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#EAD9CA] font-heading text-sm font-bold text-[#8D563F]">
                KA
            </div>

            <div class="hidden text-left sm:block">
                <p class="text-sm font-semibold text-[#1F1F1D]">
                    Khang An
                </p>
                <p class="text-xs text-[#8A8379]">
                    Quản trị viên
                </p>
            </div>

            <i data-lucide="chevron-down" class="hidden h-4 w-4 text-[#8A8379] sm:block"></i>
        </a> --}}

        {{-- Admin profile dropdown --}}
        <div class="relative" id="adminProfileDropdown">

            {{-- Profile button --}}
            <button type="button" id="adminProfileButton" aria-expanded="false" aria-haspopup="true"
                class="flex items-center gap-3 rounded-xl p-1.5 transition hover:bg-[#F5F2EB] focus:outline-none focus:ring-2 focus:ring-[#C86D51]/30">
                <div
                    class="flex h-10 w-10 items-center justify-center rounded-full bg-[#EAD9CA] font-heading text-sm font-bold text-[#8D563F]">
                    KA
                </div>

                <div class="hidden text-left sm:block">
                    <p class="text-sm font-semibold text-[#1F1F1D]">
                        Khang An
                    </p>
                    <p class="text-xs text-[#8A8379]">
                        Quản trị viên
                    </p>
                </div>

                <i data-lucide="chevron-down" id="adminProfileChevron"
                    class="hidden h-4 w-4 text-[#8A8379] transition-transform duration-200 sm:block"></i>
            </button>

            {{-- Dropdown menu --}}
            <div id="adminProfileMenu"
                class="absolute right-0 top-full z-50 mt-3 hidden w-56 overflow-hidden rounded-xl border border-[#E6E1D6] bg-white shadow-lg">
                {{-- Account information --}}
                <a href="{{ route('admin.settings.index') }}"
                    class="flex items-center gap-3 px-4 py-3 text-sm text-[#1F1F1D] transition hover:bg-[#FAF8F5]">
                    <i data-lucide="user-round" class="h-4 w-4 text-[#8A8379]"></i>
                    <span>Thông tin tài khoản</span>
                </a>

                <div class="border-t border-[#E6E1D6]"></div>

                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf

                    <button type="submit"
                        class="flex w-full items-center gap-3 px-4 py-3 text-left text-sm text-[#C86D51] transition hover:bg-[#FAF8F5]">
                        <i data-lucide="log-out" class="h-4 w-4"></i>
                        <span>Đăng xuất</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
