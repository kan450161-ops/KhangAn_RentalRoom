@extends('layouts.admin')

@section('title', 'Quản lý thông báo')
@section('page-title', 'Thông báo')
@section('page-subtitle', 'Tạo, theo dõi và quản lý thông báo gửi đến người dùng.')

@section('content')
    <div class="space-y-6">
        {{-- Tiêu đề và nút thêm --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-[#1F1F1D]">
                    Quản lý thông báo
                </h1>
                <p class="mt-1 text-sm text-[#6E6A63]">
                    Tạo, theo dõi và quản lý thông báo gửi đến người dùng.
                </p>
            </div>

            <button
                type="button"
                onclick="openModal('notification-add-modal')"
                class="flex items-center justify-center gap-2 rounded-lg bg-[#C86D51] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#B85D43]"
            >
                <i data-lucide="plus" class="h-[18px] w-[18px]"></i>
                Gửi thông báo mới
            </button>
        </div>

        {{-- Thống kê --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Tổng thông báo</p>
                        <h3 class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $totalNotifications }}</h3>
                    </div>
                    <div class="rounded-xl bg-[#F5F2EB] p-3 text-[#8A735B]">
                        <i data-lucide="bell" class="h-[22px] w-[22px]"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Chưa đọc</p>
                        <h3 class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $unreadCount }}</h3>
                    </div>
                    <div class="rounded-xl bg-amber-50 p-3 text-amber-600">
                        <i data-lucide="mail" class="h-[22px] w-[22px]"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Đã đọc</p>
                        <h3 class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $readCount }}</h3>
                    </div>
                    <div class="rounded-xl bg-green-50 p-3 text-green-600">
                        <i data-lucide="check-circle-2" class="h-[22px] w-[22px]"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tìm kiếm và bộ lọc --}}
        <form method="GET" action="{{ route('admin.notifications.index') }}" class="flex flex-col gap-3 rounded-xl border border-[#E6E1D6] bg-white p-4 lg:flex-row">
            <div class="relative flex-1">
                <i data-lucide="search" class="absolute left-3 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-[#9A958B]"></i>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Tìm tiêu đề, nội dung hoặc người nhận..."
                    class="w-full rounded-lg border border-[#E6E1D6] py-2.5 pl-10 pr-3 text-sm outline-none focus:border-[#C86D51]"
                />
            </div>

            <select
                name="type"
                onchange="this.form.submit()"
                class="rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
            >
                <option value="all" {{ request('type', 'all') === 'all' ? 'selected' : '' }}>Tất cả loại thông báo</option>
                <option value="system" {{ request('type') === 'system' ? 'selected' : '' }}>Hệ thống</option>
                <option value="room" {{ request('type') === 'room' ? 'selected' : '' }}>Phòng trọ</option>
                <option value="appointment" {{ request('type') === 'appointment' ? 'selected' : '' }}>Lịch xem phòng</option>
                <option value="rental" {{ request('type') === 'rental' ? 'selected' : '' }}>Yêu cầu thuê</option>
                <option value="deposit" {{ request('type') === 'deposit' ? 'selected' : '' }}>Đặt cọc</option>
            </select>

            <select
                name="read_status"
                onchange="this.form.submit()"
                class="rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
            >
                <option value="all" {{ request('read_status', 'all') === 'all' ? 'selected' : '' }}>Tất cả trạng thái</option>
                <option value="unread" {{ request('read_status') === 'unread' ? 'selected' : '' }}>Chưa đọc</option>
                <option value="read" {{ request('read_status') === 'read' ? 'selected' : '' }}>Đã đọc</option>
            </select>

            <button
                type="submit"
                class="rounded-lg border border-[#E6E1D6] bg-[#FAF8F5] px-4 py-2.5 text-sm font-medium text-[#1F1F1D] hover:bg-[#F0ECE5]"
            >
                Tìm kiếm
            </button>
        </form>

        {{-- Bảng thông báo --}}
        <div class="overflow-hidden rounded-xl border border-[#E6E1D6] bg-white">
            <div class="flex items-center justify-between border-b border-[#E6E1D6] px-5 py-4">
                <h2 class="font-semibold text-[#1F1F1D]">
                    Danh sách thông báo
                </h2>
                <span class="text-sm text-[#6E6A63]">
                    {{ $notifications->count() }} kết quả
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[1050px] text-left text-sm">
                    <thead class="bg-[#FAF8F5] text-xs uppercase text-[#6E6A63]">
                        <tr>
                            <th class="px-5 py-4 font-medium">Mã TB</th>
                            <th class="px-5 py-4 font-medium">Tiêu đề</th>
                            <th class="px-5 py-4 font-medium">Loại</th>
                            <th class="px-5 py-4 font-medium">Người nhận</th>
                            <th class="px-5 py-4 font-medium">Ngày gửi</th>
                            <th class="px-5 py-4 font-medium">Trạng thái</th>
                            <th class="px-5 py-4 text-center font-medium">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#E6E1D6]">
                        @forelse ($notifications as $notification)
                            @php
                                $typeMap = [
                                    'system' => ['label' => 'Hệ thống', 'icon' => 'settings'],
                                    'room' => ['label' => 'Phòng trọ', 'icon' => 'house'],
                                    'appointment' => ['label' => 'Lịch xem phòng', 'icon' => 'calendar-days'],
                                    'rental' => ['label' => 'Yêu cầu thuê', 'icon' => 'file-text'],
                                    'deposit' => ['label' => 'Đặt cọc', 'icon' => 'wallet'],
                                ];
                                $typeInfo = $typeMap[$notification->type] ?? $typeMap['system'];
                                $code = 'TB-' . str_pad((string) $notification->id, 4, '0', STR_PAD_LEFT);
                                $createdFormatted = $notification->created_at
                                    ? \Carbon\Carbon::parse($notification->created_at)->format('d/m/Y H:i')
                                    : '—';

                                $readClass = $notification->is_read
                                    ? 'bg-green-50 text-green-700'
                                    : 'bg-amber-50 text-amber-700';
                                $readLabel = $notification->is_read ? 'Đã đọc' : 'Chưa đọc';

                                $notifPayload = [
                                    'code' => $code,
                                    'title' => $notification->title,
                                    'message' => $notification->message,
                                    'type_label' => $typeInfo['label'],
                                    'recipient' => $notification->user?->name ?? 'Tất cả hệ thống',
                                    'recipient_email' => $notification->user?->email ?? '',
                                    'created_at' => $createdFormatted,
                                    'read_label' => $readLabel,
                                    'read_class' => $readClass,
                                ];
                            @endphp
                            <tr class="hover:bg-[#FAF8F5]">
                                <td class="px-5 py-4 font-medium text-[#C86D51]">
                                    {{ $code }}
                                </td>

                                <td class="px-5 py-4">
                                    <p class="max-w-[250px] font-medium text-[#1F1F1D]">
                                        {{ $notification->title }}
                                    </p>
                                    <p class="mt-1 max-w-[250px] truncate text-xs text-[#8A857C]">
                                        {{ $notification->message }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2 text-[#6E6A63]">
                                        <i data-lucide="{{ $typeInfo['icon'] }}" class="h-4 w-4"></i>
                                        {{ $typeInfo['label'] }}
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-[#1F1F1D]">
                                    {{ $notification->user?->name ?? 'Hệ thống' }}
                                </td>

                                <td class="px-5 py-4 text-[#6E6A63]">
                                    {{ $createdFormatted }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-medium {{ $readClass }}">
                                        {{ $readLabel }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-1">
                                        <button
                                            type="button"
                                            onclick="openNotificationDetailModal({{ \Illuminate\Support\Js::from($notifPayload) }})"
                                            title="Xem chi tiết"
                                            class="rounded-lg p-2 text-[#6E6A63] hover:bg-[#F5F2EB]"
                                        >
                                            <i data-lucide="eye" class="h-[17px] w-[17px]"></i>
                                        </button>

                                        <form
                                            method="POST"
                                            action="{{ route('admin.notifications.destroy', $notification) }}"
                                            onsubmit="return confirm('Bạn có chắc chắn muốn xóa thông báo {{ $code }} không?')"
                                            class="inline"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                title="Xóa thông báo"
                                                class="rounded-lg p-2 text-red-600 hover:bg-red-50"
                                            >
                                                <i data-lucide="trash-2" class="h-[17px] w-[17px]"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center text-[#8A857C]">
                                    Không tìm thấy thông báo phù hợp.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal gửi thông báo mới --}}
    <x-admin.modal id="notification-add-modal" title="Gửi thông báo mới" maxWidth="max-w-lg">
        <form method="POST" action="{{ route('admin.notifications.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="mb-2 block text-sm font-medium text-[#1F1F1D]">
                    Tiêu đề thông báo <span class="text-red-500">*</span>
                </label>
                <input
                    type="text"
                    name="title"
                    required
                    maxlength="150"
                    placeholder="Nhập tiêu đề thông báo"
                    class="form-input"
                />
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-[#1F1F1D]">
                    Loại thông báo <span class="text-red-500">*</span>
                </label>
                <select name="type" class="form-input">
                    <option value="system">Hệ thống</option>
                    <option value="room">Phòng trọ</option>
                    <option value="appointment">Lịch xem phòng</option>
                    <option value="rental">Yêu cầu thuê</option>
                    <option value="deposit">Đặt cọc</option>
                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-[#1F1F1D]">
                    Đối tượng nhận <span class="text-red-500">*</span>
                </label>
                <select name="audience" class="form-input">
                    <option value="all">Tất cả người dùng đang hoạt động</option>
                    <option value="tenants">Tất cả Người thuê</option>
                    <option value="landlords">Tất cả Chủ trọ</option>
                    <optgroup label="Gửi riêng cho 1 tài khoản">
                        @foreach ($users as $u)
                            <option value="user:{{ $u->id }}">{{ $u->name }} ({{ $u->role }})</option>
                        @endforeach
                    </optgroup>
                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-[#1F1F1D]">
                    Nội dung thông báo <span class="text-red-500">*</span>
                </label>
                <textarea
                    name="message"
                    required
                    maxlength="1000"
                    rows="4"
                    placeholder="Nhập nội dung thông báo..."
                    class="form-input resize-y"
                ></textarea>
            </div>

            <div class="flex flex-col gap-2 border-t border-[#E6E1D6] pt-4 sm:flex-row sm:justify-end">
                <button
                    type="button"
                    onclick="closeModal('notification-add-modal')"
                    class="rounded-lg border border-[#E6E1D6] px-4 py-2.5 text-sm font-medium text-[#6E6A63] hover:bg-[#FAF8F5]"
                >
                    Hủy
                </button>

                <button
                    type="submit"
                    class="flex items-center justify-center gap-2 rounded-lg bg-[#C86D51] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#B85D43]"
                >
                    <i data-lucide="send" class="h-4 w-4"></i>
                    Gửi thông báo
                </button>
            </div>
        </form>
    </x-admin.modal>

    {{-- Modal chi tiết thông báo --}}
    <x-admin.modal id="notification-detail-modal" title="Chi tiết thông báo" maxWidth="max-w-lg">
        <div class="space-y-5">
            <div class="rounded-xl bg-[#FAF8F5] p-4">
                <div class="flex items-center gap-2 text-[#C86D51]">
                    <i data-lucide="bell" class="h-[19px] w-[19px]"></i>
                    <span id="detail-notif-type" class="text-xs font-medium"></span>
                </div>

                <h3 id="detail-notif-title" class="mt-3 text-lg font-semibold text-[#1F1F1D]"></h3>

                <p id="detail-notif-message" class="mt-2 whitespace-pre-line text-sm leading-6 text-[#6E6A63]"></p>

                <span id="detail-notif-read" class="mt-4 inline-block rounded-full px-3 py-1 text-xs font-medium"></span>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div class="rounded-lg bg-[#FAF8F5] p-3">
                    <p class="text-xs text-[#6E6A63]">Mã thông báo</p>
                    <p id="detail-notif-code" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                </div>
                <div class="rounded-lg bg-[#FAF8F5] p-3">
                    <p class="text-xs text-[#6E6A63]">Người nhận</p>
                    <p id="detail-notif-recipient" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                </div>
                <div class="rounded-lg bg-[#FAF8F5] p-3 sm:col-span-2">
                    <p class="text-xs text-[#6E6A63]">Thời gian gửi</p>
                    <p id="detail-notif-date" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                </div>
            </div>

            <div class="flex justify-end border-t border-[#E6E1D6] pt-4">
                <button
                    type="button"
                    onclick="closeModal('notification-detail-modal')"
                    class="rounded-lg border border-[#E6E1D6] px-4 py-2 text-sm text-[#6E6A63] hover:bg-[#FAF8F5]"
                >
                    Đóng
                </button>
            </div>
        </div>
    </x-admin.modal>
@endsection

@push('scripts')
<script>
    function openNotificationDetailModal(notif) {
        document.getElementById('notification-detail-modal-title').textContent = `Chi tiết thông báo ${notif.code}`;
        document.getElementById('detail-notif-type').textContent = notif.type_label;
        document.getElementById('detail-notif-title').textContent = notif.title;
        document.getElementById('detail-notif-message').textContent = notif.message;
        document.getElementById('detail-notif-code').textContent = notif.code;
        document.getElementById('detail-notif-recipient').textContent = notif.recipient + (notif.recipient_email ? ` (${notif.recipient_email})` : '');
        document.getElementById('detail-notif-date').textContent = notif.created_at;

        const readEl = document.getElementById('detail-notif-read');
        readEl.textContent = notif.read_label;
        readEl.className = `mt-4 inline-block rounded-full px-3 py-1 text-xs font-medium ${notif.read_class}`;

        openModal('notification-detail-modal');
    }
</script>
@endpush
