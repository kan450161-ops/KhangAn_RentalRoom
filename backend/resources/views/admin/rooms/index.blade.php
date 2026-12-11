@extends('layouts.admin')

@section('title', 'Quản lý phòng trọ')
@section('page-title', 'Quản lý phòng trọ')
@section('page-subtitle', 'Theo dõi và quản lý các phòng trọ được đăng trên hệ thống.')

@section('content')
    <div class="space-y-6">
        {{-- Tiêu đề và nút thêm phòng --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-semibold text-[#1F1F1D]">
                    Quản lý phòng trọ
                </h1>
                <p class="mt-1 text-sm text-[#6E6A63]">
                    Theo dõi và quản lý các phòng trọ được đăng trên hệ thống.
                </p>
            </div>

            <button
                type="button"
                onclick="openAddRoomModal()"
                class="flex items-center justify-center gap-2 rounded-lg bg-[#C86D51] px-4 py-2.5 text-sm font-medium text-white transition hover:bg-[#B85D43]"
            >
                <i data-lucide="plus" class="h-[18px] w-[18px]"></i>
                Thêm phòng trọ
            </button>
        </div>

        {{-- Thẻ thống kê --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Tổng số phòng</p>
                        <p class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $totalRooms }}</p>
                    </div>
                    <div class="rounded-lg bg-[#FAF8F5] p-3 text-[#C86D51]">
                        <i data-lucide="house" class="h-5 w-5"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Đang trống</p>
                        <p class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $availableRooms }}</p>
                    </div>
                    <div class="rounded-lg bg-[#FAF8F5] p-3 text-[#C86D51]">
                        <i data-lucide="key-round" class="h-5 w-5"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Đã cho thuê</p>
                        <p class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $rentedRooms }}</p>
                    </div>
                    <div class="rounded-lg bg-[#FAF8F5] p-3 text-[#C86D51]">
                        <i data-lucide="check-circle" class="h-5 w-5"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Chờ duyệt</p>
                        <p class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $pendingRooms }}</p>
                    </div>
                    <div class="rounded-lg bg-[#FAF8F5] p-3 text-[#C86D51]">
                        <i data-lucide="clock" class="h-5 w-5"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tìm kiếm và bộ lọc --}}
        <div class="rounded-xl border border-[#E6E1D6] bg-white p-4">
            <form method="GET" action="{{ route('admin.rooms.index') }}" class="flex flex-col gap-3 lg:flex-row">
                <div class="relative flex-1">
                    <i data-lucide="search" class="absolute left-3 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-[#9A958C]"></i>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Tìm tên phòng, chủ trọ hoặc địa chỉ..."
                        class="w-full rounded-lg border border-[#E6E1D6] py-2.5 pl-10 pr-3 text-sm outline-none focus:border-[#C86D51]"
                    />
                </div>

                <select
                    name="status"
                    onchange="this.form.submit()"
                    class="rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                >
                    <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>Tất cả trạng thái phòng</option>
                    <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Đang trống</option>
                    <option value="held" {{ request('status') === 'held' ? 'selected' : '' }}>Đã đặt cọc</option>
                    <option value="rented" {{ request('status') === 'rented' ? 'selected' : '' }}>Đã cho thuê</option>
                    <option value="hidden" {{ request('status') === 'hidden' ? 'selected' : '' }}>Đã ẩn</option>
                </select>

                <select
                    name="approval_status"
                    onchange="this.form.submit()"
                    class="rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                >
                    <option value="all" {{ request('approval_status', 'all') === 'all' ? 'selected' : '' }}>Tất cả trạng thái duyệt</option>
                    <option value="pending" {{ request('approval_status') === 'pending' ? 'selected' : '' }}>Chờ duyệt</option>
                    <option value="approved" {{ request('approval_status') === 'approved' ? 'selected' : '' }}>Đã duyệt</option>
                    <option value="rejected" {{ request('approval_status') === 'rejected' ? 'selected' : '' }}>Từ chối</option>
                </select>

                <button
                    type="submit"
                    class="rounded-lg border border-[#E6E1D6] bg-[#FAF8F5] px-4 py-2.5 text-sm font-medium text-[#1F1F1D] hover:bg-[#F0ECE5]"
                >
                    Tìm kiếm
                </button>

                @if (request('search') || request('status', 'all') !== 'all' || request('approval_status', 'all') !== 'all')
                    <a
                        href="{{ route('admin.rooms.index') }}"
                        class="flex items-center justify-center rounded-lg border border-[#E6E1D6] px-4 py-2.5 text-sm text-[#6E6A63] hover:bg-[#FAF8F5]"
                    >
                        Xóa lọc
                    </a>
                @endif
            </form>
        </div>

        {{-- Bảng danh sách phòng --}}
        <div class="overflow-hidden rounded-xl border border-[#E6E1D6] bg-white">
            <div class="border-b border-[#E6E1D6] px-5 py-4">
                <h2 class="font-semibold text-[#1F1F1D]">
                    Danh sách phòng trọ
                </h2>
                <p class="mt-1 text-xs text-[#6E6A63]">
                    Hiển thị {{ $rooms->count() }} / {{ $totalRooms }} phòng
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[1150px] text-left">
                    <thead class="bg-[#FAF8F5] text-xs uppercase text-[#6E6A63]">
                        <tr>
                            <th class="px-5 py-3 font-medium">Thông tin phòng</th>
                            <th class="px-5 py-3 font-medium">Chủ trọ</th>
                            <th class="px-5 py-3 font-medium">Giá thuê</th>
                            <th class="px-5 py-3 font-medium">Diện tích</th>
                            <th class="px-5 py-3 font-medium">Trạng thái phòng</th>
                            <th class="px-5 py-3 font-medium">Trạng thái duyệt</th>
                            <th class="px-5 py-3 text-center font-medium">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#F0ECE5]">
                        @forelse ($rooms as $room)
                            @php
                                $roomStatusMap = [
                                    'available' => ['label' => 'Đang trống', 'class' => 'bg-green-50 text-green-700'],
                                    'rented' => ['label' => 'Đã cho thuê', 'class' => 'bg-orange-50 text-orange-700'],
                                    'held' => ['label' => 'Đã đặt cọc', 'class' => 'bg-amber-50 text-amber-700'],
                                    'hidden' => ['label' => 'Đã ẩn', 'class' => 'bg-gray-100 text-gray-600'],
                                ];
                                $approvalMap = [
                                    'approved' => ['label' => 'Đã duyệt', 'class' => 'bg-green-50 text-green-700'],
                                    'pending' => ['label' => 'Chờ duyệt', 'class' => 'bg-amber-50 text-amber-700'],
                                    'rejected' => ['label' => 'Từ chối', 'class' => 'bg-red-50 text-red-700'],
                                ];

                                $rStatus = $roomStatusMap[$room->status] ?? $roomStatusMap['available'];
                                $aStatus = $approvalMap[$room->approval_status] ?? $approvalMap['pending'];
                                $thumbnail = $room->images->firstWhere('is_thumbnail', true)?->image_url ?? $room->images->first()?->image_url ?? '';

                                $roomPayload = [
                                    'id' => $room->id,
                                    'title' => $room->title,
                                    'landlord_id' => $room->landlord_id,
                                    'landlord_name' => $room->landlord?->name ?? 'Chưa xác định',
                                    'address' => $room->address,
                                    'province' => $room->province ?? '',
                                    'district' => $room->district ?? '',
                                    'ward' => $room->ward ?? '',
                                    'latitude' => $room->latitude,
                                    'longitude' => $room->longitude,
                                    'price' => $room->price,
                                    'price_formatted' => number_format($room->price, 0, ',', '.') . 'đ',
                                    'area' => $room->area,
                                    'max_people' => $room->max_people,
                                    'status' => $room->status,
                                    'status_label' => $rStatus['label'],
                                    'status_class' => $rStatus['class'],
                                    'approval_status' => $room->approval_status,
                                    'approval_label' => $aStatus['label'],
                                    'approval_class' => $aStatus['class'],
                                    'description' => $room->description ?? '',
                                    'image_url' => $thumbnail,
                                    'amenity_ids' => $room->amenities->pluck('id')->values()->all(),
                                    'amenity_names' => $room->amenities->pluck('name')->values()->all(),
                                ];
                            @endphp
                            <tr class="transition-colors hover:bg-[#FCFBF9]">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        @if ($thumbnail)
                                            <img src="{{ $thumbnail }}" alt="{{ $room->title }}" class="h-12 w-16 shrink-0 rounded-lg object-cover bg-[#FAF8F5]">
                                        @endif
                                        <div>
                                            <div class="font-medium text-[#1F1F1D]">
                                                {{ $room->title }}
                                            </div>
                                            <div class="mt-1 flex items-center gap-1 text-xs text-[#8A857D]">
                                                <i data-lucide="map-pin" class="h-[13px] w-[13px] shrink-0"></i>
                                                {{ $room->address }}
                                            </div>
                                            <div class="mt-1 flex items-center gap-1 text-xs text-[#8A857D]">
                                                <i data-lucide="users" class="h-[13px] w-[13px] shrink-0"></i>
                                                Tối đa {{ $room->max_people }} người
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-sm text-[#4E4A44]">
                                    {{ $room->landlord?->name ?? 'Chưa rõ' }}
                                </td>

                                <td class="px-5 py-4 text-sm font-semibold text-[#C86D51]">
                                    {{ number_format($room->price, 0, ',', '.') }}đ<span class="font-normal text-[#8A857D]">/tháng</span>
                                </td>

                                <td class="px-5 py-4 text-sm text-[#4E4A44]">
                                    <div class="flex items-center gap-1">
                                        <i data-lucide="ruler" class="h-[14px] w-[14px]"></i>
                                        {{ $room->area }} m²
                                    </div>
                                </td>

                                <td class="px-5 py-4">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $rStatus['class'] }}">
                                        {{ $rStatus['label'] }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $aStatus['class'] }}">
                                        {{ $aStatus['label'] }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-3">
                                        <button
                                            type="button"
                                            onclick="openDetailRoomModal({{ \Illuminate\Support\Js::from($roomPayload) }})"
                                            title="Xem chi tiết"
                                            class="text-[#6E6A63] transition hover:text-[#C86D51]"
                                        >
                                            <i data-lucide="eye" class="h-[17px] w-[17px]"></i>
                                        </button>

                                        <button
                                            type="button"
                                            onclick="openEditRoomModal({{ \Illuminate\Support\Js::from($roomPayload) }})"
                                            title="Chỉnh sửa"
                                            class="text-[#6E6A63] transition hover:text-[#C86D51]"
                                        >
                                            <i data-lucide="pencil" class="h-[17px] w-[17px]"></i>
                                        </button>

                                        <form
                                            method="POST"
                                            action="{{ route('admin.rooms.destroy', $room) }}"
                                            onsubmit="return confirm('Bạn có chắc chắn muốn xóa phòng &quot;{{ $room->title }}&quot; không?')"
                                            class="inline"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                title="Xóa phòng"
                                                class="text-[#9B6256] transition hover:text-red-600"
                                            >
                                                <i data-lucide="trash-2" class="h-[17px] w-[17px]"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center text-sm text-[#8A857D]">
                                    Không tìm thấy phòng trọ phù hợp.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Popup xem chi tiết phòng --}}
    <x-admin.modal id="room-detail-modal" title="Chi tiết phòng trọ" maxWidth="max-w-2xl">
        <div class="space-y-4">
            <div id="detail-room-image-wrap" class="hidden overflow-hidden rounded-xl border border-[#E6E1D6]">
                <img id="detail-room-image" src="" alt="Ảnh phòng trọ" class="h-48 w-full object-cover">
            </div>

            <div>
                <p class="text-xs text-[#8A857D]">Tên phòng</p>
                <p id="detail-room-title" class="mt-1 font-semibold text-[#1F1F1D]"></p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-lg bg-[#FAF8F5] p-3">
                    <p class="text-xs text-[#8A857D]">Mã phòng</p>
                    <p id="detail-room-id" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                </div>
                <div class="rounded-lg bg-[#FAF8F5] p-3">
                    <p class="text-xs text-[#8A857D]">Chủ trọ</p>
                    <p id="detail-room-landlord" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                </div>
                <div class="rounded-lg bg-[#FAF8F5] p-3">
                    <p class="text-xs text-[#8A857D]">Địa chỉ</p>
                    <p id="detail-room-address" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                </div>
                <div class="rounded-lg bg-[#FAF8F5] p-3">
                    <p class="text-xs text-[#8A857D]">Giá thuê</p>
                    <p id="detail-room-price" class="mt-1 text-sm font-medium text-[#C86D51]"></p>
                </div>
                <div class="rounded-lg bg-[#FAF8F5] p-3">
                    <p class="text-xs text-[#8A857D]">Diện tích</p>
                    <p id="detail-room-area" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                </div>
                <div class="rounded-lg bg-[#FAF8F5] p-3">
                    <p class="text-xs text-[#8A857D]">Số người tối đa</p>
                    <p id="detail-room-max-people" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                </div>
                <div class="rounded-lg bg-[#FAF8F5] p-3 sm:col-span-2">
                    <p class="text-xs text-[#8A857D]">Tọa độ GPS (Vĩ độ / Kinh độ)</p>
                    <p id="detail-room-coords" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                </div>
            </div>

            <div class="flex flex-wrap gap-6">
                <div>
                    <p class="mb-2 text-xs text-[#8A857D]">Trạng thái phòng</p>
                    <span id="detail-room-status" class="rounded-full px-2.5 py-1 text-xs font-medium"></span>
                </div>
                <div>
                    <p class="mb-2 text-xs text-[#8A857D]">Trạng thái duyệt</p>
                    <span id="detail-room-approval" class="rounded-full px-2.5 py-1 text-xs font-medium"></span>
                </div>
            </div>

            <div>
                <p class="mb-2 text-xs text-[#8A857D]">Tiện ích đi kèm</p>
                <div id="detail-room-amenities" class="flex flex-wrap gap-2"></div>
            </div>

            <div>
                <p class="text-xs text-[#8A857D]">Mô tả</p>
                <p id="detail-room-description" class="mt-1 text-sm leading-6 text-[#4E4A44]"></p>
            </div>

            <div class="flex justify-end border-t border-[#E6E1D6] pt-4">
                <button
                    type="button"
                    onclick="closeModal('room-detail-modal')"
                    class="rounded-lg border border-[#E6E1D6] px-4 py-2 text-sm text-[#4E4A44] hover:bg-[#FAF8F5]"
                >
                    Đóng
                </button>
            </div>
        </div>
    </x-admin.modal>

    {{-- Popup thêm và chỉnh sửa phòng --}}
    <x-admin.modal id="room-form-modal" title="Thêm phòng trọ mới" maxWidth="max-w-2xl">
        <form id="room-form" method="POST" action="{{ route('admin.rooms.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="_method" id="room-form-method" value="POST">

            <div>
                <label class="mb-1.5 block text-sm font-medium text-[#1F1F1D]">Tên phòng trọ <span class="text-red-500">*</span></label>
                <input id="room-title" name="title" required placeholder="Nhập tên phòng trọ" class="form-input" />
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-[#1F1F1D]">Chủ trọ <span class="text-red-500">*</span></label>
                    <select id="room-landlord" name="landlord_id" required class="form-input">
                        <option value="">-- Chọn chủ trọ --</option>
                        @foreach ($landlords as $landlord)
                            <option value="{{ $landlord->id }}">{{ $landlord->name }} ({{ $landlord->phone ?: 'Chưa có SĐT' }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-[#1F1F1D]">Link ảnh đại diện (URL)</label>
                    <input id="room-image-url" name="image_url" placeholder="https://..." class="form-input" />
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-[#1F1F1D]">Địa chỉ chi tiết <span class="text-red-500">*</span></label>
                <input id="room-address" name="address" required placeholder="Số nhà, tên đường..." class="form-input" />
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-[#1F1F1D]">Tỉnh / Thành phố</label>
                    <input id="room-province" name="province" placeholder="Phú Yên" class="form-input" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-[#1F1F1D]">Quận / Huyện</label>
                    <input id="room-district" name="district" placeholder="TP. Tuy Hòa" class="form-input" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-[#1F1F1D]">Phường / Xã</label>
                    <input id="room-ward" name="ward" placeholder="Phường 7" class="form-input" />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-[#1F1F1D]">Vĩ độ GPS (Latitude)</label>
                    <input id="room-latitude" type="number" step="0.0000001" name="latitude" placeholder="VD: 13.0954500" class="form-input" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-[#1F1F1D]">Kinh độ GPS (Longitude)</label>
                    <input id="room-longitude" type="number" step="0.0000001" name="longitude" placeholder="VD: 109.3209400" class="form-input" />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-[#1F1F1D]">Giá thuê (VNĐ/tháng) <span class="text-red-500">*</span></label>
                    <input id="room-price" type="number" name="price" min="1" required placeholder="2500000" class="form-input" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-[#1F1F1D]">Diện tích (m²) <span class="text-red-500">*</span></label>
                    <input id="room-area" type="number" step="0.1" name="area" min="1" required placeholder="25" class="form-input" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-[#1F1F1D]">Số người tối đa <span class="text-red-500">*</span></label>
                    <input id="room-max-people" type="number" name="max_people" min="1" required placeholder="2" class="form-input" />
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-[#1F1F1D]">Trạng thái duyệt</label>
                    <select id="room-approval-status" name="approval_status" onchange="syncRoomStatusByApproval()" class="form-input">
                        <option value="pending">Chờ duyệt</option>
                        <option value="approved">Đã duyệt</option>
                        <option value="rejected">Từ chối</option>
                    </select>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-[#1F1F1D]">Trạng thái phòng</label>
                    <select id="room-status" name="status" class="form-input">
                        <option value="available">Đang trống</option>
                        <option value="held">Đã đặt cọc</option>
                        <option value="rented">Đã cho thuê</option>
                        <option value="hidden">Đã ẩn</option>
                    </select>
                    <p id="room-status-hint" class="mt-1 hidden text-xs text-[#C86D51]">
                        Phòng chưa được duyệt sẽ tự động đặt ở trạng thái "Đã ẩn".
                    </p>
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-[#1F1F1D]">Tiện ích đi kèm</label>
                <div class="grid grid-cols-2 gap-2 rounded-lg border border-[#E6E1D6] bg-[#FAF8F5] p-3 sm:grid-cols-3">
                    @foreach ($amenities as $amenity)
                        <label class="flex items-center gap-2 text-sm text-[#1F1F1D] cursor-pointer">
                            <input
                                type="checkbox"
                                name="amenity_ids[]"
                                value="{{ $amenity->id }}"
                                class="room-amenity-checkbox h-4 w-4 accent-[#C86D51]"
                            />
                            <span>{{ $amenity->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-[#1F1F1D]">Mô tả phòng trọ</label>
                <textarea id="room-description" name="description" rows="3" placeholder="Nhập mô tả phòng trọ..." class="form-input resize-none"></textarea>
            </div>

            <div class="flex justify-end gap-3 border-t border-[#E6E1D6] pt-4">
                <button
                    type="button"
                    onclick="closeModal('room-form-modal')"
                    class="rounded-lg border border-[#E6E1D6] px-4 py-2 text-sm text-[#4E4A44] hover:bg-[#FAF8F5]"
                >
                    Hủy
                </button>
                <button
                    id="room-submit-btn"
                    type="submit"
                    class="rounded-lg bg-[#C86D51] px-5 py-2 text-sm font-medium text-white hover:bg-[#B85D43]"
                >
                    Lưu phòng trọ
                </button>
            </div>
        </form>
    </x-admin.modal>
@endsection

@push('scripts')
<script>
    function syncRoomStatusByApproval() {
        const approval = document.getElementById('room-approval-status').value;
        const statusSelect = document.getElementById('room-status');
        const hint = document.getElementById('room-status-hint');

        if (approval !== 'approved') {
            statusSelect.value = 'hidden';
            hint.classList.remove('hidden');
        } else {
            hint.classList.add('hidden');
        }
    }

    function openAddRoomModal() {
        document.getElementById('room-form-modal-title').textContent = 'Thêm phòng trọ mới';
        document.getElementById('room-form').action = @json(route('admin.rooms.store'));
        document.getElementById('room-form-method').value = 'POST';
        document.getElementById('room-title').value = '';
        document.getElementById('room-landlord').value = '';
        document.getElementById('room-image-url').value = '';
        document.getElementById('room-address').value = '';
        document.getElementById('room-province').value = 'Phú Yên';
        document.getElementById('room-district').value = 'Thành phố Tuy Hòa';
        document.getElementById('room-ward').value = '';
        document.getElementById('room-latitude').value = '';
        document.getElementById('room-longitude').value = '';
        document.getElementById('room-price').value = '';
        document.getElementById('room-area').value = '';
        document.getElementById('room-max-people').value = '2';
        document.getElementById('room-approval-status').value = 'pending';
        document.getElementById('room-status').value = 'hidden';
        document.getElementById('room-description').value = '';
        document.querySelectorAll('.room-amenity-checkbox').forEach(cb => cb.checked = false);
        syncRoomStatusByApproval();
        openModal('room-form-modal');
    }

    function openEditRoomModal(room) {
        document.getElementById('room-form-modal-title').textContent = 'Chỉnh sửa phòng trọ';
        document.getElementById('room-form').action = `{{ url('/admin/rooms') }}/${room.id}`;
        document.getElementById('room-form-method').value = 'PUT';
        document.getElementById('room-title').value = room.title;
        document.getElementById('room-landlord').value = room.landlord_id;
        document.getElementById('room-image-url').value = room.image_url || '';
        document.getElementById('room-address').value = room.address;
        document.getElementById('room-province').value = room.province || '';
        document.getElementById('room-district').value = room.district || '';
        document.getElementById('room-ward').value = room.ward || '';
        document.getElementById('room-latitude').value = room.latitude ?? '';
        document.getElementById('room-longitude').value = room.longitude ?? '';
        document.getElementById('room-price').value = room.price;
        document.getElementById('room-area').value = room.area;
        document.getElementById('room-max-people').value = room.max_people;
        document.getElementById('room-approval-status').value = room.approval_status;
        document.getElementById('room-status').value = room.status;
        document.getElementById('room-description').value = room.description || '';

        const selectedIds = new Set(room.amenity_ids || []);
        document.querySelectorAll('.room-amenity-checkbox').forEach(cb => {
            cb.checked = selectedIds.has(Number(cb.value));
        });

        syncRoomStatusByApproval();
        openModal('room-form-modal');
    }

    function openDetailRoomModal(room) {
        const imageWrap = document.getElementById('detail-room-image-wrap');
        const imageEl = document.getElementById('detail-room-image');
        if (room.image_url) {
            imageEl.src = room.image_url;
            imageWrap.classList.remove('hidden');
        } else {
            imageWrap.classList.add('hidden');
        }

        document.getElementById('detail-room-title').textContent = room.title;
        document.getElementById('detail-room-id').textContent = `#${room.id}`;
        document.getElementById('detail-room-landlord').textContent = room.landlord_name;
        document.getElementById('detail-room-address').textContent = room.address;
        document.getElementById('detail-room-price').textContent = `${room.price_formatted} / tháng`;
        document.getElementById('detail-room-area').textContent = `${room.area} m²`;
        document.getElementById('detail-room-max-people').textContent = `${room.max_people} người`;
        document.getElementById('detail-room-coords').textContent = (room.latitude && room.longitude)
            ? `${room.latitude}, ${room.longitude}`
            : 'Chưa cập nhật tọa độ GPS';

        const statusBadge = document.getElementById('detail-room-status');
        statusBadge.textContent = room.status_label;
        statusBadge.className = `rounded-full px-2.5 py-1 text-xs font-medium ${room.status_class}`;

        const approvalBadge = document.getElementById('detail-room-approval');
        approvalBadge.textContent = room.approval_label;
        approvalBadge.className = `rounded-full px-2.5 py-1 text-xs font-medium ${room.approval_class}`;

        const amenitiesEl = document.getElementById('detail-room-amenities');
        amenitiesEl.innerHTML = '';
        if (room.amenity_names && room.amenity_names.length > 0) {
            room.amenity_names.forEach(name => {
                const span = document.createElement('span');
                span.className = 'rounded-full bg-[#FAF8F5] border border-[#E6E1D6] px-3 py-1 text-xs text-[#1F1F1D]';
                span.textContent = name;
                amenitiesEl.appendChild(span);
            });
        } else {
            amenitiesEl.innerHTML = '<span class="text-xs text-[#8A857D]">Chưa gắn tiện ích nào.</span>';
        }

        document.getElementById('detail-room-description').textContent = room.description || 'Chưa có mô tả.';
        openModal('room-detail-modal');
    }
</script>
@endpush
