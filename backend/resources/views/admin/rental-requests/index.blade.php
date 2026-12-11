@extends('layouts.admin')

@section('title', 'Quản lý yêu cầu thuê phòng')
@section('page-title', 'Yêu cầu thuê')
@section('page-subtitle', 'Theo dõi và quản lý các yêu cầu thuê phòng từ người thuê.')

@section('content')
    <div class="space-y-6">
        {{-- Tiêu đề --}}
        <div>
            <h1 class="text-2xl font-semibold text-[#1F1F1D]">
                Quản lý yêu cầu thuê phòng
            </h1>
            <p class="mt-1 text-sm text-[#6E6A63]">
                Theo dõi và quản lý các yêu cầu thuê phòng từ người thuê.
            </p>
        </div>

        {{-- Thống kê --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Tổng yêu cầu</p>
                        <p class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $totalRequests }}</p>
                    </div>
                    <div class="rounded-lg p-3" style="background-color: #F5E9DF;">
                        <i data-lucide="file-text" class="h-[21px] w-[21px] text-[#1F1F1D]"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Chờ xử lý</p>
                        <p class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $pendingCount }}</p>
                    </div>
                    <div class="rounded-lg p-3" style="background-color: #FFF3DF;">
                        <i data-lucide="clock" class="h-[21px] w-[21px] text-[#1F1F1D]"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Đã chấp nhận</p>
                        <p class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $acceptedCount }}</p>
                    </div>
                    <div class="rounded-lg p-3" style="background-color: #E7EFE5;">
                        <i data-lucide="check-circle-2" class="h-[21px] w-[21px] text-[#1F1F1D]"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Đã hoàn thành</p>
                        <p class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $completedCount }}</p>
                    </div>
                    <div class="rounded-lg p-3" style="background-color: #E9EDF0;">
                        <i data-lucide="check" class="h-[21px] w-[21px] text-[#1F1F1D]"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tìm kiếm và lọc --}}
        <div class="rounded-xl border border-[#E6E1D6] bg-white p-4">
            <form method="GET" action="{{ route('admin.rental-requests.index') }}" class="flex flex-col gap-3 md:flex-row">
                <div class="relative flex-1">
                    <i data-lucide="search" class="absolute left-3 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-[#9A958B]"></i>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Tìm theo phòng, người thuê, chủ trọ hoặc địa chỉ..."
                        class="w-full rounded-lg border border-[#E6E1D6] py-2.5 pl-10 pr-3 text-sm outline-none focus:border-[#C86D51]"
                    />
                </div>

                <select
                    name="status"
                    onchange="this.form.submit()"
                    class="rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                >
                    <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>Tất cả trạng thái</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                    <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}>Đã chấp nhận</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Đã từ chối</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Đã hoàn thành</option>
                </select>

                <button
                    type="submit"
                    class="rounded-lg border border-[#E6E1D6] bg-[#FAF8F5] px-4 py-2.5 text-sm font-medium text-[#1F1F1D] hover:bg-[#F0ECE5]"
                >
                    Tìm kiếm
                </button>
            </form>
        </div>

        {{-- Danh sách yêu cầu thuê --}}
        <div class="overflow-hidden rounded-xl border border-[#E6E1D6] bg-white">
            <div class="border-b border-[#E6E1D6] px-5 py-4">
                <h2 class="font-semibold text-[#1F1F1D]">
                    Danh sách yêu cầu thuê
                </h2>
                <p class="mt-1 text-sm text-[#6E6A63]">
                    Hiển thị {{ $requests->count() }} / {{ $totalRequests }} yêu cầu
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[950px] text-left text-sm">
                    <thead class="bg-[#FAF8F5] text-[#6E6A63]">
                        <tr>
                            <th class="px-5 py-3 font-medium">Phòng trọ</th>
                            <th class="px-5 py-3 font-medium">Người thuê</th>
                            <th class="px-5 py-3 font-medium">Ngày chuyển vào</th>
                            <th class="px-5 py-3 font-medium">Trạng thái</th>
                            <th class="px-5 py-3 text-right font-medium">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#E6E1D6]">
                        @forelse ($requests as $item)
                            @php
                                $statusMap = [
                                    'pending' => ['label' => 'Chờ xử lý', 'class' => 'bg-[#FFF3DF] text-[#A66B20]'],
                                    'accepted' => ['label' => 'Đã chấp nhận', 'class' => 'bg-[#E7EFE5] text-[#557253]'],
                                    'rejected' => ['label' => 'Đã từ chối', 'class' => 'bg-[#F8EAE5] text-[#B75C43]'],
                                    'cancelled' => ['label' => 'Đã hủy', 'class' => 'bg-[#F1ECE7] text-[#81776D]'],
                                    'completed' => ['label' => 'Đã hoàn thành', 'class' => 'bg-[#E9EDF0] text-[#52616B]'],
                                ];
                                $statusInfo = $statusMap[$item->status] ?? $statusMap['pending'];

                                $code = 'YT-' . str_pad((string) $item->id, 4, '0', STR_PAD_LEFT);
                                $appointmentCode = $item->appointment_id
                                    ? 'LH-' . str_pad((string) $item->appointment_id, 4, '0', STR_PAD_LEFT)
                                    : 'Đặt trực tiếp';

                                $moveInFormatted = $item->desired_move_in_date?->format('d/m/Y') ?? 'Chưa có';
                                $submittedFormatted = $item->created_at?->format('d/m/Y') ?? 'Chưa có';

                                $requestPayload = [
                                    'id' => $item->id,
                                    'code' => $code,
                                    'room_title' => $item->room?->title ?? 'Phòng đã xóa',
                                    'address' => $item->room?->address ?? 'Chưa cập nhật',
                                    'tenant' => $item->tenant?->name ?? 'Chưa rõ',
                                    'tenant_phone' => $item->tenant?->phone ?: 'Chưa có',
                                    'landlord' => $item->room?->landlord?->name ?? 'Chưa rõ',
                                    'landlord_phone' => $item->room?->landlord?->phone ?: 'Chưa có',
                                    'move_in_date' => $moveInFormatted,
                                    'submitted_date' => $submittedFormatted,
                                    'appointment_code' => $appointmentCode,
                                    'message' => $item->message ?: 'Không có lời nhắn.',
                                    'status' => $item->status,
                                    'status_label' => $statusInfo['label'],
                                    'status_class' => $statusInfo['class'],
                                    'update_url' => route('admin.rental-requests.update-status', $item),
                                ];
                            @endphp
                            <tr class="transition hover:bg-[#FAF8F5]">
                                <td class="max-w-xs px-5 py-4">
                                    <p class="font-medium text-[#1F1F1D]">
                                        {{ $item->room?->title ?? 'Phòng đã xóa' }}
                                    </p>
                                    <p class="mt-1 text-xs text-[#6E6A63]">
                                        {{ $item->room?->address ?? 'Chưa cập nhật' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-medium text-[#1F1F1D]">
                                        {{ $item->tenant?->name ?? 'Chưa rõ' }}
                                    </p>
                                    <p class="mt-1 text-xs text-[#6E6A63]">
                                        {{ $item->tenant?->phone ?: 'Chưa có SĐT' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-medium text-[#1F1F1D]">
                                        {{ $moveInFormatted }}
                                    </p>
                                    <p class="mt-1 text-xs text-[#6E6A63]">
                                        Gửi ngày {{ $submittedFormatted }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-medium {{ $statusInfo['class'] }}">
                                        {{ $statusInfo['label'] }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex justify-end gap-1">
                                        <button
                                            type="button"
                                            title="Xem chi tiết"
                                            onclick="openRentalDetailModal({{ \Illuminate\Support\Js::from($requestPayload) }})"
                                            class="rounded-lg p-2 text-[#6E6A63] hover:bg-[#F5F2EB]"
                                        >
                                            <i data-lucide="eye" class="h-[17px] w-[17px]"></i>
                                        </button>

                                        @if ($item->status === 'pending')
                                            <form
                                                method="POST"
                                                action="{{ route('admin.rental-requests.update-status', $item) }}"
                                                onsubmit="return confirm('Bạn có chắc chắn muốn chấp nhận yêu cầu thuê này không?')"
                                                class="inline"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="accepted">
                                                <button type="submit" title="Chấp nhận" class="rounded-lg p-2 text-[#557253] hover:bg-[#E7EFE5]">
                                                    <i data-lucide="check-circle-2" class="h-[17px] w-[17px]"></i>
                                                </button>
                                            </form>

                                            <form
                                                method="POST"
                                                action="{{ route('admin.rental-requests.update-status', $item) }}"
                                                onsubmit="return confirm('Bạn có chắc chắn muốn từ chối yêu cầu thuê này không?')"
                                                class="inline"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit" title="Từ chối" class="rounded-lg p-2 text-[#C86D51] hover:bg-[#F8EAE5]">
                                                    <i data-lucide="x-circle" class="h-[17px] w-[17px]"></i>
                                                </button>
                                            </form>
                                        @endif

                                        @if ($item->status === 'accepted')
                                            <form
                                                method="POST"
                                                action="{{ route('admin.rental-requests.update-status', $item) }}"
                                                onsubmit="return confirm('Bạn có chắc chắn muốn hoàn thành yêu cầu thuê này? Phòng sẽ chuyển sang trạng thái Đã cho thuê.')"
                                                class="inline"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="completed">
                                                <button type="submit" title="Đánh dấu hoàn thành" class="rounded-lg p-2 text-[#557253] hover:bg-[#E7EFE5]">
                                                    <i data-lucide="check" class="h-[17px] w-[17px]"></i>
                                                </button>
                                            </form>

                                            <form
                                                method="POST"
                                                action="{{ route('admin.rental-requests.update-status', $item) }}"
                                                onsubmit="return confirm('Bạn có chắc chắn muốn hủy yêu cầu thuê này không?')"
                                                class="inline"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="cancelled">
                                                <button type="submit" title="Hủy yêu cầu" class="rounded-lg p-2 text-[#C86D51] hover:bg-[#F8EAE5]">
                                                    <i data-lucide="ban" class="h-[17px] w-[17px]"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center text-[#9A958B]">
                                    Không tìm thấy yêu cầu thuê phù hợp.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Popup chi tiết --}}
    <x-admin.modal id="rental-detail-modal" title="Chi tiết yêu cầu thuê" maxWidth="max-w-xl">
        <div class="space-y-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs text-[#6E6A63]">Mã yêu cầu thuê</p>
                    <p id="detail-rental-code" class="mt-1 font-semibold text-[#1F1F1D]"></p>
                </div>

                <span id="detail-rental-status" class="rounded-full px-3 py-1 text-xs font-medium"></span>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-lg bg-[#FAF8F5] p-3">
                    <div class="mb-1 flex items-center gap-2 text-xs text-[#6E6A63]">
                        <i data-lucide="house" class="h-3.5 w-3.5"></i> Phòng trọ
                    </div>
                    <p id="detail-rental-room" class="text-sm font-medium text-[#1F1F1D]"></p>
                </div>

                <div class="rounded-lg bg-[#FAF8F5] p-3">
                    <div class="mb-1 flex items-center gap-2 text-xs text-[#6E6A63]">
                        <i data-lucide="map-pin" class="h-3.5 w-3.5"></i> Địa chỉ
                    </div>
                    <p id="detail-rental-address" class="text-sm font-medium text-[#1F1F1D]"></p>
                </div>

                <div class="rounded-lg bg-[#FAF8F5] p-3">
                    <div class="mb-1 flex items-center gap-2 text-xs text-[#6E6A63]">
                        <i data-lucide="user-round" class="h-3.5 w-3.5"></i> Người thuê
                    </div>
                    <p id="detail-rental-tenant" class="text-sm font-medium text-[#1F1F1D]"></p>
                </div>

                <div class="rounded-lg bg-[#FAF8F5] p-3">
                    <div class="mb-1 flex items-center gap-2 text-xs text-[#6E6A63]">
                        <i data-lucide="phone" class="h-3.5 w-3.5"></i> Số điện thoại người thuê
                    </div>
                    <p id="detail-rental-tenant-phone" class="text-sm font-medium text-[#1F1F1D]"></p>
                </div>

                <div class="rounded-lg bg-[#FAF8F5] p-3">
                    <div class="mb-1 flex items-center gap-2 text-xs text-[#6E6A63]">
                        <i data-lucide="user-round" class="h-3.5 w-3.5"></i> Chủ trọ
                    </div>
                    <p id="detail-rental-landlord" class="text-sm font-medium text-[#1F1F1D]"></p>
                </div>

                <div class="rounded-lg bg-[#FAF8F5] p-3">
                    <div class="mb-1 flex items-center gap-2 text-xs text-[#6E6A63]">
                        <i data-lucide="phone" class="h-3.5 w-3.5"></i> Số điện thoại chủ trọ
                    </div>
                    <p id="detail-rental-landlord-phone" class="text-sm font-medium text-[#1F1F1D]"></p>
                </div>

                <div class="rounded-lg bg-[#FAF8F5] p-3">
                    <div class="mb-1 flex items-center gap-2 text-xs text-[#6E6A63]">
                        <i data-lucide="calendar-days" class="h-3.5 w-3.5"></i> Ngày dự kiến chuyển vào
                    </div>
                    <p id="detail-rental-move-in" class="text-sm font-medium text-[#1F1F1D]"></p>
                </div>

                <div class="rounded-lg bg-[#FAF8F5] p-3">
                    <div class="mb-1 flex items-center gap-2 text-xs text-[#6E6A63]">
                        <i data-lucide="calendar-days" class="h-3.5 w-3.5"></i> Ngày gửi yêu cầu
                    </div>
                    <p id="detail-rental-submitted" class="text-sm font-medium text-[#1F1F1D]"></p>
                </div>

                <div class="rounded-lg bg-[#FAF8F5] p-3 sm:col-span-2">
                    <div class="mb-1 flex items-center gap-2 text-xs text-[#6E6A63]">
                        <i data-lucide="file-text" class="h-3.5 w-3.5"></i> Mã lịch hẹn xem phòng
                    </div>
                    <p id="detail-rental-appointment" class="text-sm font-medium text-[#1F1F1D]"></p>
                </div>
            </div>

            <div class="rounded-lg bg-[#FAF8F5] p-4">
                <p class="text-xs text-[#6E6A63]">Lời nhắn của người thuê</p>
                <p id="detail-rental-message" class="mt-2 text-sm text-[#1F1F1D]"></p>
            </div>

            <div class="flex flex-wrap justify-end gap-2 border-t border-[#E6E1D6] pt-4">
                <div id="detail-rental-pending-actions" class="hidden flex-wrap gap-2">
                    <form id="detail-rental-reject-form" method="POST" action="" class="inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="rejected">
                        <button type="submit" class="rounded-lg border border-[#E6E1D6] px-4 py-2 text-sm text-[#B75C43] hover:bg-[#F8EAE5]">
                            Từ chối
                        </button>
                    </form>

                    <form id="detail-rental-accept-form" method="POST" action="" class="inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="accepted">
                        <button type="submit" class="rounded-lg bg-[#C86D51] px-4 py-2 text-sm font-medium text-white hover:bg-[#B75C43]">
                            Chấp nhận yêu cầu
                        </button>
                    </form>
                </div>

                <div id="detail-rental-accepted-actions" class="hidden flex-wrap gap-2">
                    <form id="detail-rental-cancel-form" method="POST" action="" class="inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="cancelled">
                        <button type="submit" class="rounded-lg border border-[#E6E1D6] px-4 py-2 text-sm text-[#B75C43] hover:bg-[#F8EAE5]">
                            Hủy yêu cầu
                        </button>
                    </form>

                    <form id="detail-rental-complete-form" method="POST" action="" class="inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="completed">
                        <button type="submit" class="rounded-lg bg-[#C86D51] px-4 py-2 text-sm font-medium text-white hover:bg-[#B75C43]">
                            Hoàn thành
                        </button>
                    </form>
                </div>

                <button
                    type="button"
                    onclick="closeModal('rental-detail-modal')"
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
    function openRentalDetailModal(req) {
        document.getElementById('detail-rental-code').textContent = req.code;
        document.getElementById('detail-rental-room').textContent = req.room_title;
        document.getElementById('detail-rental-address').textContent = req.address;
        document.getElementById('detail-rental-tenant').textContent = req.tenant;
        document.getElementById('detail-rental-tenant-phone').textContent = req.tenant_phone;
        document.getElementById('detail-rental-landlord').textContent = req.landlord;
        document.getElementById('detail-rental-landlord-phone').textContent = req.landlord_phone;
        document.getElementById('detail-rental-move-in').textContent = req.move_in_date;
        document.getElementById('detail-rental-submitted').textContent = req.submitted_date;
        document.getElementById('detail-rental-appointment').textContent = req.appointment_code;
        document.getElementById('detail-rental-message').textContent = req.message;

        const statusEl = document.getElementById('detail-rental-status');
        statusEl.textContent = req.status_label;
        statusEl.className = `rounded-full px-3 py-1 text-xs font-medium ${req.status_class}`;

        const pendingEl = document.getElementById('detail-rental-pending-actions');
        const acceptedEl = document.getElementById('detail-rental-accepted-actions');
        pendingEl.classList.add('hidden');
        pendingEl.classList.remove('flex');
        acceptedEl.classList.add('hidden');
        acceptedEl.classList.remove('flex');

        if (req.status === 'pending') {
            document.getElementById('detail-rental-reject-form').action = req.update_url;
            document.getElementById('detail-rental-accept-form').action = req.update_url;
            pendingEl.classList.remove('hidden');
            pendingEl.classList.add('flex');
        } else if (req.status === 'accepted') {
            document.getElementById('detail-rental-cancel-form').action = req.update_url;
            document.getElementById('detail-rental-complete-form').action = req.update_url;
            acceptedEl.classList.remove('hidden');
            acceptedEl.classList.add('flex');
        }

        openModal('rental-detail-modal');
    }
</script>
@endpush
