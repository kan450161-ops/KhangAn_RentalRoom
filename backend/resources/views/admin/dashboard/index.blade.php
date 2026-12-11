@extends('layouts.admin')

@section('title', 'Tổng quan')
@section('page-title', 'Tổng quan')
@section('page-subtitle', 'Chào mừng bạn quay trở lại với KhangAn RentalRoom.')

@section('content')
    <div class="space-y-7">
        {{-- Welcome --}}
        <section>
            <h2 class="font-heading text-2xl font-bold text-[#1F1F1D]">
                Tổng quan hoạt động
            </h2>
            <p class="mt-1 text-sm text-[#8A8379]">
                Theo dõi tình hình hoạt động của nền tảng.
            </p>
        </section>

        {{-- Statistics --}}
        <section class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <x-admin.stat-card
                title="Tổng người dùng"
                :value="number_format($totalUsers, 0, ',', '.')"
                change="12"
                icon="users"
                color="terracotta"
            />

            <x-admin.stat-card
                title="Tổng phòng trọ"
                :value="number_format($totalRooms, 0, ',', '.')"
                change="8"
                icon="house"
                color="sage"
            />

            <x-admin.stat-card
                title="Lịch hẹn chờ duyệt"
                :value="number_format($newAppointments, 0, ',', '.')"
                change="15"
                icon="calendar-days"
                color="amber"
            />

            <x-admin.stat-card
                title="Yêu cầu thuê"
                :value="number_format($totalRentalRequests, 0, ',', '.')"
                change="5"
                icon="clipboard-list"
                color="charcoal"
            />
        </section>

        {{-- Activity & Approval status --}}
        <section class="grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="rounded-2xl border border-[#E6E1D6] bg-white p-6 xl:col-span-2">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-heading font-semibold text-[#1F1F1D]">
                            Hoạt động nền tảng
                        </h3>
                        <p class="mt-1 text-xs text-[#8A8379]">
                            Tổng quan vận hành theo dữ liệu thực tế từ MySQL
                        </p>
                    </div>

                    <i data-lucide="trending-up" class="h-[22px] w-[22px] text-[#C86D51]"></i>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-xl bg-[#FAF8F5] p-4">
                        <p class="text-xs text-[#8A8379]">Phòng đang trống</p>
                        <p class="mt-2 font-heading text-2xl font-bold text-[#1F1F1D]">
                            {{ $platformMetrics['availableRooms'] }} phòng
                        </p>
                        <p class="mt-1 text-xs text-[#71896E]">Sẵn sàng cho người thuê đặt lịch</p>
                    </div>

                    <div class="rounded-xl bg-[#FAF8F5] p-4">
                        <p class="text-xs text-[#8A8379]">Phòng đang giữ cọc</p>
                        <p class="mt-2 font-heading text-2xl font-bold text-[#1F1F1D]">
                            {{ $platformMetrics['heldRooms'] }} phòng
                        </p>
                        <p class="mt-1 text-xs text-[#A77D36]">Đang trong quá trình hoàn tất thuê</p>
                    </div>

                    <div class="rounded-xl bg-[#FAF8F5] p-4">
                        <p class="text-xs text-[#8A8379]">Tổng tiền cọc đã xác nhận</p>
                        <p class="mt-2 font-heading text-2xl font-bold text-[#C86D51]">
                            {{ number_format($platformMetrics['confirmedDepositsAmount'], 0, ',', '.') }}đ
                        </p>
                        <p class="mt-1 text-xs text-[#6E6A63]">Tính trên các giao dịch đã xác nhận</p>
                    </div>

                    <div class="rounded-xl bg-[#FAF8F5] p-4">
                        <p class="text-xs text-[#8A8379]">Đánh giá trung bình</p>
                        <p class="mt-2 font-heading text-2xl font-bold text-[#1F1F1D]">
                            {{ $platformMetrics['avgRating'] > 0 ? $platformMetrics['avgRating'] . ' / 5 ★' : 'Chưa có' }}
                        </p>
                        <p class="mt-1 text-xs text-[#6E6A63]">Mức độ hài lòng từ người thuê</p>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-[#E6E1D6] bg-white p-6">
                <h3 class="font-heading font-semibold text-[#1F1F1D]">
                    Trạng thái tin đăng
                </h3>

                <div class="mt-6 space-y-5">
                    @foreach ($approvalStats as $item)
                        <div>
                            <div class="mb-2 flex justify-between text-sm">
                                <span class="text-[#6E6A63]">{{ $item['label'] }}</span>
                                <span class="font-semibold text-[#1F1F1D]">
                                    {{ $item['value'] }} ({{ $item['percent'] }}%)
                                </span>
                            </div>

                            <div class="h-2 overflow-hidden rounded-full bg-[#F0ECE5]">
                                <div
                                    class="h-full rounded-full"
                                    style="width: {{ $item['percent'] }}%; background-color: {{ $item['color'] }};"
                                ></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Recent data --}}
        <section class="grid grid-cols-1 gap-5 xl:grid-cols-2">
            {{-- RecentRooms --}}
            <section class="rounded-2xl border border-[#E6E1D6] bg-white">
                <div class="flex items-center justify-between border-b border-[#E6E1D6] px-5 py-4">
                    <div>
                        <h3 class="font-heading font-semibold text-[#1F1F1D]">
                            Phòng trọ mới đăng
                        </h3>
                        <p class="mt-1 text-xs text-[#8A8379]">
                            Danh sách tin đăng gần đây
                        </p>
                    </div>

                    <a href="{{ route('admin.rooms.index') }}" aria-label="Tùy chọn" class="text-[#8A8379] hover:text-[#1F1F1D]">
                        <i data-lucide="more-horizontal" class="h-5 w-5"></i>
                    </a>
                </div>

                <div class="divide-y divide-[#F0ECE5]">
                    @forelse ($recentRooms as $room)
                        @php
                            $thumbnail = $room->images->firstWhere('is_thumbnail', true)?->image_url
                                ?? $room->images->first()?->image_url
                                ?? 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=400';

                            $statusMap = [
                                'pending' => ['label' => 'Chờ duyệt', 'class' => 'bg-[#F7F0DF] text-[#A77D36]'],
                                'approved' => ['label' => 'Đã duyệt', 'class' => 'bg-[#EAF0E8] text-[#71896E]'],
                                'rejected' => ['label' => 'Từ chối', 'class' => 'bg-[#F8EAE5] text-[#B75C43]'],
                            ];
                            $badge = $statusMap[$room->approval_status] ?? $statusMap['pending'];
                        @endphp
                        <div class="flex items-center gap-4 p-5">
                            <img
                                src="{{ $thumbnail }}"
                                alt="{{ $room->title }}"
                                class="h-16 w-20 shrink-0 rounded-xl object-cover bg-[#FAF8F5]"
                            />

                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-[#1F1F1D]">
                                    {{ $room->title }}
                                </p>

                                <p class="mt-1 flex items-center gap-1 truncate text-xs text-[#8A8379]">
                                    <i data-lucide="map-pin" class="h-[13px] w-[13px] shrink-0"></i>
                                    {{ $room->address }}
                                </p>

                                <p class="mt-1 text-xs text-[#6E6A63]">
                                    {{ $room->area }} m² · {{ number_format($room->price, 0, ',', '.') }}đ/tháng
                                </p>
                            </div>

                            <span class="shrink-0 rounded-full px-3 py-1 text-[11px] {{ $badge['class'] }}">
                                {{ $badge['label'] }}
                            </span>
                        </div>
                    @empty
                        <div class="p-8 text-center text-sm text-[#6E6A63]">
                            Chưa có phòng trọ nào trong hệ thống.
                        </div>
                    @endforelse
                </div>

                <div class="border-t border-[#E6E1D6] p-4 text-center">
                    <a href="{{ route('admin.rooms.index') }}" class="text-sm font-medium text-[#C86D51] hover:underline">
                        Xem tất cả phòng trọ
                    </a>
                </div>
            </section>

            {{-- RecentUsers --}}
            <section class="rounded-2xl border border-[#E6E1D6] bg-white">
                <div class="flex items-center justify-between border-b border-[#E6E1D6] px-5 py-4">
                    <div>
                        <h3 class="font-heading font-semibold text-[#1F1F1D]">
                            Người dùng mới
                        </h3>
                        <p class="mt-1 text-xs text-[#8A8379]">
                            Các tài khoản vừa đăng ký
                        </p>
                    </div>

                    <a href="{{ route('admin.users.index') }}" aria-label="Tùy chọn" class="text-[#8A8379] hover:text-[#1F1F1D]">
                        <i data-lucide="more-horizontal" class="h-5 w-5"></i>
                    </a>
                </div>

                <div class="divide-y divide-[#F0ECE5]">
                    @forelse ($recentUsers as $user)
                        @php
                            $words = preg_split('/\s+/', trim($user->name));
                            $lastTwo = array_slice($words, -2);
                            $initials = collect($lastTwo)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');

                            $roleMap = [
                                'landlord' => ['label' => 'Chủ trọ', 'class' => 'bg-[#EAF0E8] text-[#71896E]'],
                                'tenant' => ['label' => 'Người thuê', 'class' => 'bg-[#F7E9E2] text-[#B66A50]'],
                                'admin' => ['label' => 'Quản trị viên', 'class' => 'bg-[#EEECE8] text-[#514B43]'],
                            ];
                            $roleBadge = $roleMap[$user->role] ?? $roleMap['tenant'];
                        @endphp
                        <div class="flex items-center gap-3 px-5 py-4">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#F4E8DF] text-sm font-semibold text-[#A45E46]">
                                {{ $initials ?: 'U' }}
                            </div>

                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-[#1F1F1D]">
                                    {{ $user->name }}
                                </p>
                                <p class="truncate text-xs text-[#8A8379]">
                                    {{ $user->email }}
                                </p>
                            </div>

                            <div class="text-right">
                                <span class="rounded-full px-2.5 py-1 text-[11px] {{ $roleBadge['class'] }}">
                                    {{ $roleBadge['label'] }}
                                </span>

                                <p class="mt-2 text-[10px] text-[#A49D93]">
                                    {{ $user->created_at?->format('d/m/Y') }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-sm text-[#6E6A63]">
                            Chưa có người dùng nào trong hệ thống.
                        </div>
                    @endforelse
                </div>

                <div class="border-t border-[#E6E1D6] p-4 text-center">
                    <a href="{{ route('admin.users.index') }}" class="text-sm font-medium text-[#C86D51] hover:underline">
                        Xem tất cả người dùng
                    </a>
                </div>
            </section>
        </section>
    </div>
@endsection
