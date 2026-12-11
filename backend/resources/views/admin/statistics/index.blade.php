@extends('layouts.admin')

@section('title', 'Thống kê và báo cáo')
@section('page-title', 'Thống kê')
@section('page-subtitle', 'Theo dõi tình hình hoạt động của nền tảng đặt phòng trọ.')

@section('content')
    <div class="space-y-6">
        {{-- Tiêu đề --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-[#1F1F1D]">
                    Thống kê và báo cáo
                </h1>
                <p class="mt-1 text-sm text-[#6E6A63]">
                    Theo dõi tình hình hoạt động của nền tảng đặt phòng trọ.
                </p>
            </div>

            <form method="GET" action="{{ route('admin.statistics.index') }}" class="flex items-center gap-2">
                <i data-lucide="calendar-days" class="h-[18px] w-[18px] text-[#6E6A63]"></i>
                <select
                    name="period"
                    onchange="this.form.submit()"
                    class="rounded-lg border border-[#E6E1D6] bg-white px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                >
                    <option value="6" {{ $period === 6 ? 'selected' : '' }}>6 tháng gần nhất</option>
                    <option value="12" {{ $period === 12 ? 'selected' : '' }}>12 tháng gần nhất</option>
                </select>
            </form>
        </div>

        {{-- Các thẻ tổng quan --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Tổng người dùng</p>
                        <h3 class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $totalUsers }}</h3>
                        <p class="mt-1 text-xs text-[#8A857C]">{{ $tenantsCount }} người thuê · {{ $landlordsCount }} chủ trọ · {{ $adminsCount }} admin</p>
                    </div>
                    <div class="rounded-xl bg-[#F5F2EB] p-3 text-[#8A735B]">
                        <i data-lucide="users" class="h-[22px] w-[22px]"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Tổng phòng trọ</p>
                        <h3 class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $totalRooms }}</h3>
                        <p class="mt-1 text-xs text-[#8A857C]">Phòng trọ trên hệ thống</p>
                    </div>
                    <div class="rounded-xl bg-green-50 p-3 text-green-700">
                        <i data-lucide="house" class="h-[22px] w-[22px]"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Lịch xem phòng</p>
                        <h3 class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $totalAppointments }}</h3>
                        <p class="mt-1 text-xs text-[#8A857C]">Tổng lịch xem đã ghi nhận</p>
                    </div>
                    <div class="rounded-xl bg-amber-50 p-3 text-amber-700">
                        <i data-lucide="calendar-days" class="h-[22px] w-[22px]"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Yêu cầu thuê</p>
                        <h3 class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $totalRentals }}</h3>
                        <p class="mt-1 text-xs text-[#8A857C]">Tổng yêu cầu thuê đã ghi nhận</p>
                    </div>
                    <div class="rounded-xl bg-[#FAF0EC] p-3 text-[#C86D51]">
                        <i data-lucide="file-text" class="h-[22px] w-[22px]"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tổng quan đặt cọc --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Khoản đặt cọc đã xác nhận</p>
                        <h3 class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $confirmedDepositsCount }}</h3>
                        <p class="mt-1 text-xs text-[#8A857C]">Các khoản cọc được ghi nhận thành công</p>
                    </div>
                    <div class="rounded-xl bg-green-50 p-3 text-green-700">
                        <i data-lucide="check-circle-2" class="h-[22px] w-[22px]"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Tổng tiền đặt cọc</p>
                        <h3 class="mt-2 text-2xl font-semibold text-[#C86D51]">
                            {{ number_format($totalDepositInPeriod, 0, ',', '.') }} ₫
                        </h3>
                        <p class="mt-1 text-xs text-[#8A857C]">Tổng tiền đặt cọc trong {{ $period }} tháng được chọn</p>
                    </div>
                    <div class="rounded-xl bg-[#FAF0EC] p-3 text-[#C86D51]">
                        <i data-lucide="wallet" class="h-[22px] w-[22px]"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Biểu đồ đặt cọc --}}
        <section class="rounded-xl border border-[#E6E1D6] bg-white p-5">
            <div class="mb-5">
                <h2 class="font-semibold text-[#1F1F1D]">Thống kê tiền đặt cọc</h2>
                <p class="mt-1 text-xs text-[#8A857C]">Biểu đồ tổng số tiền đặt cọc đã xác nhận theo từng tháng từ MySQL.</p>
            </div>

            <div class="flex h-64 items-end gap-2 border-b border-[#E6E1D6] pb-2 sm:gap-3">
                @foreach ($monthlyDeposits as $item)
                    @php
                        $heightPercent = ($item['amount'] / $maxDepositAmount) * 100;
                        if ($item['amount'] > 0 && $heightPercent < 5) {
                            $heightPercent = 5;
                        }
                    @endphp
                    <div class="group flex h-full min-w-0 flex-1 flex-col items-center justify-end gap-2">
                        <div class="relative flex h-full w-full items-end justify-center">
                            <div
                                title="{{ $item['full_month'] }}: {{ number_format($item['amount'], 0, ',', '.') }} ₫"
                                style="height: {{ $heightPercent }}%;"
                                class="w-full max-w-10 rounded-t-md bg-[#C86D51] transition-colors group-hover:bg-[#A9553D]"
                            ></div>
                        </div>

                        <span class="text-[10px] text-[#8A857C] sm:text-xs">
                            {{ $item['month'] }}
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 flex items-center justify-between gap-3">
                <div>
                    <p class="text-xs text-[#8A857C]">Tổng tiền đặt cọc trong kỳ</p>
                    <p class="mt-1 text-lg font-semibold text-[#C86D51]">
                        {{ number_format($totalDepositInPeriod, 0, ',', '.') }} ₫
                    </p>
                </div>

                <div class="flex items-center gap-2 text-xs text-[#6E6A63]">
                    <span class="h-2.5 w-2.5 rounded-sm bg-[#C86D51]"></span>
                    Tiền cọc theo tháng
                </div>
            </div>
        </section>

        {{-- Thống kê người dùng và phòng trọ --}}
        <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
            @foreach ([
                ['title' => 'Thống kê người dùng', 'desc' => 'Phân loại tài khoản theo vai trò.', 'items' => $userStats],
                ['title' => 'Thống kê phòng trọ', 'desc' => 'Phân loại theo trạng thái phòng.', 'items' => $roomStats],
                ['title' => 'Thống kê lịch xem phòng', 'desc' => 'Số lượng lịch xem theo trạng thái.', 'items' => $appointmentStats],
                ['title' => 'Thống kê yêu cầu thuê', 'desc' => 'Số lượng yêu cầu thuê theo trạng thái.', 'items' => $rentalStats],
            ] as $section)
                @php
                    $secTotal = collect($section['items'])->sum('value');
                @endphp
                <section class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                    <div class="mb-5">
                        <h2 class="font-semibold text-[#1F1F1D]">{{ $section['title'] }}</h2>
                        <p class="mt-1 text-xs text-[#8A857C]">{{ $section['desc'] }}</p>
                    </div>

                    <div class="space-y-4">
                        <div class="flex h-3 overflow-hidden rounded-full bg-[#F1EEE8]">
                            @foreach ($section['items'] as $item)
                                <div
                                    title="{{ $item['label'] }}: {{ $item['value'] }}"
                                    style="width: {{ $secTotal > 0 ? ($item['value'] / $secTotal) * 100 : 0 }}%; background-color: {{ $item['color'] }};"
                                ></div>
                            @endforeach
                        </div>

                        <div class="space-y-3">
                            @foreach ($section['items'] as $item)
                                <div class="flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-2">
                                        <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $item['color'] }};"></span>
                                        <span class="text-sm text-[#6E6A63]">{{ $item['label'] }}</span>
                                    </div>
                                    <span class="text-sm font-semibold text-[#1F1F1D]">{{ $item['value'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endforeach
        </div>

        {{-- Tổng kết --}}
        <section class="rounded-xl border border-[#E6E1D6] bg-white p-5">
            <div class="mb-5">
                <h2 class="font-semibold text-[#1F1F1D]">Tổng kết hoạt động</h2>
                <p class="mt-1 text-xs text-[#8A857C]">Một số chỉ số tổng hợp trực tiếp từ cơ sở dữ liệu.</p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-lg bg-[#FAF8F5] p-4">
                    <div class="flex items-center gap-2 text-[#6E6A63]">
                        <i data-lucide="building-2" class="h-[18px] w-[18px]"></i>
                        <span class="text-sm">Phòng đang trống</span>
                    </div>
                    <p class="mt-2 text-xl font-semibold text-[#1F1F1D]">
                        {{ $availableRooms }} phòng
                    </p>
                </div>

                <div class="rounded-lg bg-[#FAF8F5] p-4">
                    <div class="flex items-center gap-2 text-[#6E6A63]">
                        <i data-lucide="clock-3" class="h-[18px] w-[18px]"></i>
                        <span class="text-sm">Lịch xem chờ xử lý</span>
                    </div>
                    <p class="mt-2 text-xl font-semibold text-[#1F1F1D]">
                        {{ $pendingAppts }} lịch
                    </p>
                </div>

                <div class="rounded-lg bg-[#FAF8F5] p-4">
                    <div class="flex items-center gap-2 text-[#6E6A63]">
                        <i data-lucide="trending-up" class="h-[18px] w-[18px]"></i>
                        <span class="text-sm">Yêu cầu thuê đã chấp nhận</span>
                    </div>
                    <p class="mt-2 text-xl font-semibold text-[#1F1F1D]">
                        {{ $acceptedRentals }} yêu cầu
                    </p>
                </div>
            </div>
        </section>
    </div>
@endsection
