@extends('layouts.admin')

@section('title', 'Quản lý lịch hẹn xem phòng')
@section('page-title', 'Lịch hẹn xem phòng')
@section('page-subtitle', 'Theo dõi và xử lý các yêu cầu đặt lịch xem phòng trọ.')

@section('content')
    <div class="space-y-6">
        {{-- Tiêu đề --}}
        <div>
            <h1 class="text-2xl font-semibold text-[#1F1F1D]">
                Quản lý lịch hẹn xem phòng
            </h1>
            <p class="mt-1 text-sm text-[#6E6A63]">
                Theo dõi và xử lý các yêu cầu đặt lịch xem phòng trọ.
            </p>
        </div>

        {{-- Thống kê --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Tổng lịch hẹn</p>
                        <p class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $totalAppointments }}</p>
                    </div>
                    <div class="rounded-lg p-3" style="background-color: #F5E9DF;">
                        <i data-lucide="calendar-days" class="h-[21px] w-[21px] text-[#1F1F1D]"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Chờ xác nhận</p>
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
                        <p class="text-sm text-[#6E6A63]">Đã xác nhận</p>
                        <p class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $confirmedCount }}</p>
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
            <form method="GET" action="{{ route('admin.appointments.index') }}" class="flex flex-col gap-3 md:flex-row">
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
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Chờ xác nhận</option>
                    <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Đã xác nhận</option>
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

        {{-- Danh sách lịch hẹn --}}
        <div class="overflow-hidden rounded-xl border border-[#E6E1D6] bg-white">
            <div class="border-b border-[#E6E1D6] px-5 py-4">
                <h2 class="font-semibold text-[#1F1F1D]">
                    Danh sách lịch hẹn
                </h2>
                <p class="mt-1 text-sm text-[#6E6A63]">
                    Hiển thị {{ $appointments->count() }} / {{ $totalAppointments }} lịch hẹn
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[950px] text-left text-sm">
                    <thead class="bg-[#FAF8F5] text-[#6E6A63]">
                        <tr>
                            <th class="px-5 py-3 font-medium">Phòng trọ</th>
                            <th class="px-5 py-3 font-medium">Người thuê</th>
                            <th class="px-5 py-3 font-medium">Ngày và giờ</th>
                            <th class="px-5 py-3 font-medium">Trạng thái</th>
                            <th class="px-5 py-3 text-right font-medium">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#E6E1D6]">
                        @forelse ($appointments as $appointment)
                            @php
                                $statusMap = [
                                    'pending' => ['label' => 'Chờ xác nhận', 'class' => 'bg-[#FFF3DF] text-[#A66B20]'],
                                    'confirmed' => ['label' => 'Đã xác nhận', 'class' => 'bg-[#E7EFE5] text-[#557253]'],
                                    'rejected' => ['label' => 'Đã từ chối', 'class' => 'bg-[#F8EAE5] text-[#B75C43]'],
                                    'cancelled' => ['label' => 'Đã hủy', 'class' => 'bg-[#F1ECE7] text-[#81776D]'],
                                    'completed' => ['label' => 'Đã hoàn thành', 'class' => 'bg-[#E9EDF0] text-[#52616B]'],
                                ];
                                $statusInfo = $statusMap[$appointment->status] ?? $statusMap['pending'];

                                $appointmentCode = 'LH-' . str_pad((string) $appointment->id, 4, '0', STR_PAD_LEFT);
                                $dateFormatted = $appointment->appointment_date?->format('d/m/Y') ?? 'Chưa có';
                                $timeFormatted = $appointment->appointment_date?->format('H:i') ?? 'Chưa có';

                                $appointmentPayload = [
                                    'id' => $appointment->id,
                                    'code' => $appointmentCode,
                                    'room_title' => $appointment->room?->title ?? 'Phòng đã xóa',
                                    'address' => $appointment->room?->address ?? 'Chưa cập nhật',
                                    'tenant' => $appointment->tenant?->name ?? 'Chưa rõ',
                                    'tenant_phone' => $appointment->tenant?->phone ?: 'Chưa có',
                                    'landlord' => $appointment->room?->landlord?->name ?? 'Chưa rõ',
                                    'landlord_phone' => $appointment->room?->landlord?->phone ?: 'Chưa có',
                                    'date' => $dateFormatted,
                                    'time' => $timeFormatted,
                                    'message' => $appointment->message ?: 'Không có lời nhắn.',
                                    'note' => $appointment->landlord_note ?: 'Chưa có ghi chú.',
                                    'status' => $appointment->status,
                                    'status_label' => $statusInfo['label'],
                                    'status_class' => $statusInfo['class'],
                                    'update_url' => route('admin.appointments.update-status', $appointment),
                                ];
                            @endphp
                            <tr class="transition hover:bg-[#FAF8F5]">
                                <td class="max-w-xs px-5 py-4">
                                    <p class="font-medium text-[#1F1F1D]">
                                        {{ $appointment->room?->title ?? 'Phòng đã xóa' }}
                                    </p>
                                    <p class="mt-1 text-xs text-[#6E6A63]">
                                        {{ $appointment->room?->address ?? 'Chưa cập nhật' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-medium text-[#1F1F1D]">
                                        {{ $appointment->tenant?->name ?? 'Chưa rõ' }}
                                    </p>
                                    <p class="mt-1 text-xs text-[#6E6A63]">
                                        {{ $appointment->tenant?->phone ?: 'Chưa có SĐT' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-medium text-[#1F1F1D]">
                                        {{ $dateFormatted }}
                                    </p>
                                    <p class="mt-1 text-xs text-[#6E6A63]">
                                        {{ $timeFormatted }}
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
                                            onclick="openAppointmentDetailModal({{ \Illuminate\Support\Js::from($appointmentPayload) }})"
                                            class="rounded-lg p-2 text-[#6E6A63] hover:bg-[#F5F2EB]"
                                        >
                                            <i data-lucide="eye" class="h-[17px] w-[17px]"></i>
                                        </button>

                                        @if ($appointment->status === 'pending')
                                            <form
                                                method="POST"
                                                action="{{ route('admin.appointments.update-status', $appointment) }}"
                                                onsubmit="return confirm('Bạn có chắc chắn muốn xác nhận lịch hẹn này không?')"
                                                class="inline"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="confirmed">
                                                <button
                                                    type="submit"
                                                    title="Xác nhận"
                                                    class="rounded-lg p-2 text-[#557253] hover:bg-[#E7EFE5]"
                                                >
                                                    <i data-lucide="check-circle-2" class="h-[17px] w-[17px]"></i>
                                                </button>
                                            </form>

                                            <form
                                                method="POST"
                                                action="{{ route('admin.appointments.update-status', $appointment) }}"
                                                onsubmit="return confirm('Bạn có chắc chắn muốn từ chối lịch hẹn này không?')"
                                                class="inline"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="rejected">
                                                <button
                                                    type="submit"
                                                    title="Từ chối"
                                                    class="rounded-lg p-2 text-[#C86D51] hover:bg-[#F8EAE5]"
                                                >
                                                    <i data-lucide="x-circle" class="h-[17px] w-[17px]"></i>
                                                </button>
                                            </form>
                                        @endif

                                        @if ($appointment->status === 'confirmed')
                                            <form
                                                method="POST"
                                                action="{{ route('admin.appointments.update-status', $appointment) }}"
                                                onsubmit="return confirm('Bạn có chắc chắn muốn hoàn thành lịch hẹn này không?')"
                                                class="inline"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="completed">
                                                <button
                                                    type="submit"
                                                    title="Đánh dấu hoàn thành"
                                                    class="rounded-lg p-2 text-[#557253] hover:bg-[#E7EFE5]"
                                                >
                                                    <i data-lucide="check" class="h-[17px] w-[17px]"></i>
                                                </button>
                                            </form>

                                            <form
                                                method="POST"
                                                action="{{ route('admin.appointments.update-status', $appointment) }}"
                                                onsubmit="return confirm('Bạn có chắc chắn muốn hủy lịch hẹn này không?')"
                                                class="inline"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="cancelled">
                                                <button
                                                    type="submit"
                                                    title="Hủy lịch"
                                                    class="rounded-lg p-2 text-[#C86D51] hover:bg-[#F8EAE5]"
                                                >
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
                                    Không tìm thấy lịch hẹn phù hợp.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Popup chi tiết lịch hẹn --}}
    <x-admin.modal id="appointment-detail-modal" title="Chi tiết lịch hẹn" maxWidth="max-w-xl">
        <div class="space-y-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs text-[#6E6A63]">Mã lịch hẹn</p>
                    <p id="detail-appt-code" class="mt-1 font-semibold text-[#1F1F1D]"></p>
                </div>

                <span id="detail-appt-status" class="rounded-full px-3 py-1 text-xs font-medium"></span>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-lg bg-[#FAF8F5] p-3">
                    <div class="mb-1 flex items-center gap-2 text-xs text-[#6E6A63]">
                        <i data-lucide="house" class="h-3.5 w-3.5"></i> Phòng trọ
                    </div>
                    <p id="detail-appt-room" class="text-sm font-medium text-[#1F1F1D]"></p>
                </div>

                <div class="rounded-lg bg-[#FAF8F5] p-3">
                    <div class="mb-1 flex items-center gap-2 text-xs text-[#6E6A63]">
                        <i data-lucide="map-pin" class="h-3.5 w-3.5"></i> Địa chỉ
                    </div>
                    <p id="detail-appt-address" class="text-sm font-medium text-[#1F1F1D]"></p>
                </div>

                <div class="rounded-lg bg-[#FAF8F5] p-3">
                    <div class="mb-1 flex items-center gap-2 text-xs text-[#6E6A63]">
                        <i data-lucide="user-round" class="h-3.5 w-3.5"></i> Người thuê
                    </div>
                    <p id="detail-appt-tenant" class="text-sm font-medium text-[#1F1F1D]"></p>
                </div>

                <div class="rounded-lg bg-[#FAF8F5] p-3">
                    <div class="mb-1 flex items-center gap-2 text-xs text-[#6E6A63]">
                        <i data-lucide="phone" class="h-3.5 w-3.5"></i> Số điện thoại người thuê
                    </div>
                    <p id="detail-appt-tenant-phone" class="text-sm font-medium text-[#1F1F1D]"></p>
                </div>

                <div class="rounded-lg bg-[#FAF8F5] p-3">
                    <div class="mb-1 flex items-center gap-2 text-xs text-[#6E6A63]">
                        <i data-lucide="user-round" class="h-3.5 w-3.5"></i> Chủ trọ
                    </div>
                    <p id="detail-appt-landlord" class="text-sm font-medium text-[#1F1F1D]"></p>
                </div>

                <div class="rounded-lg bg-[#FAF8F5] p-3">
                    <div class="mb-1 flex items-center gap-2 text-xs text-[#6E6A63]">
                        <i data-lucide="phone" class="h-3.5 w-3.5"></i> Số điện thoại chủ trọ
                    </div>
                    <p id="detail-appt-landlord-phone" class="text-sm font-medium text-[#1F1F1D]"></p>
                </div>

                <div class="rounded-lg bg-[#FAF8F5] p-3">
                    <div class="mb-1 flex items-center gap-2 text-xs text-[#6E6A63]">
                        <i data-lucide="calendar-days" class="h-3.5 w-3.5"></i> Ngày xem phòng
                    </div>
                    <p id="detail-appt-date" class="text-sm font-medium text-[#1F1F1D]"></p>
                </div>

                <div class="rounded-lg bg-[#FAF8F5] p-3">
                    <div class="mb-1 flex items-center gap-2 text-xs text-[#6E6A63]">
                        <i data-lucide="clock" class="h-3.5 w-3.5"></i> Giờ xem phòng
                    </div>
                    <p id="detail-appt-time" class="text-sm font-medium text-[#1F1F1D]"></p>
                </div>
            </div>

            <div class="rounded-lg bg-[#FAF8F5] p-4">
                <p class="text-xs text-[#6E6A63]">Lời nhắn của người thuê</p>
                <p id="detail-appt-message" class="mt-2 text-sm text-[#1F1F1D]"></p>
            </div>

            <div>
                <p class="text-xs text-[#6E6A63]">Ghi chú xử lý</p>
                <p id="detail-appt-note" class="mt-1 text-sm text-[#1F1F1D]"></p>
            </div>

            <div class="flex flex-wrap justify-end gap-2 border-t border-[#E6E1D6] pt-4">
                <div id="detail-appt-pending-actions" class="hidden flex-wrap gap-2">
                    <form id="detail-appt-reject-form" method="POST" action="" class="inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="rejected">
                        <button type="submit" class="rounded-lg border border-[#E6E1D6] px-4 py-2 text-sm text-[#B75C43] hover:bg-[#F8EAE5]">
                            Từ chối
                        </button>
                    </form>

                    <form id="detail-appt-confirm-form" method="POST" action="" class="inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="confirmed">
                        <button type="submit" class="rounded-lg bg-[#C86D51] px-4 py-2 text-sm font-medium text-white hover:bg-[#B75C43]">
                            Xác nhận lịch
                        </button>
                    </form>
                </div>

                <div id="detail-appt-confirmed-actions" class="hidden flex-wrap gap-2">
                    <form id="detail-appt-cancel-form" method="POST" action="" class="inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="cancelled">
                        <button type="submit" class="rounded-lg border border-[#E6E1D6] px-4 py-2 text-sm text-[#B75C43] hover:bg-[#F8EAE5]">
                            Hủy lịch
                        </button>
                    </form>

                    <form id="detail-appt-complete-form" method="POST" action="" class="inline">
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
                    onclick="closeModal('appointment-detail-modal')"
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
    function openAppointmentDetailModal(appt) {
        document.getElementById('detail-appt-code').textContent = appt.code;
        document.getElementById('detail-appt-room').textContent = appt.room_title;
        document.getElementById('detail-appt-address').textContent = appt.address;
        document.getElementById('detail-appt-tenant').textContent = appt.tenant;
        document.getElementById('detail-appt-tenant-phone').textContent = appt.tenant_phone;
        document.getElementById('detail-appt-landlord').textContent = appt.landlord;
        document.getElementById('detail-appt-landlord-phone').textContent = appt.landlord_phone;
        document.getElementById('detail-appt-date').textContent = appt.date;
        document.getElementById('detail-appt-time').textContent = appt.time;
        document.getElementById('detail-appt-message').textContent = appt.message;
        document.getElementById('detail-appt-note').textContent = appt.note;

        const statusEl = document.getElementById('detail-appt-status');
        statusEl.textContent = appt.status_label;
        statusEl.className = `rounded-full px-3 py-1 text-xs font-medium ${appt.status_class}`;

        const pendingEl = document.getElementById('detail-appt-pending-actions');
        const confirmedEl = document.getElementById('detail-appt-confirmed-actions');
        pendingEl.classList.add('hidden');
        pendingEl.classList.remove('flex');
        confirmedEl.classList.add('hidden');
        confirmedEl.classList.remove('flex');

        if (appt.status === 'pending') {
            document.getElementById('detail-appt-reject-form').action = appt.update_url;
            document.getElementById('detail-appt-confirm-form').action = appt.update_url;
            pendingEl.classList.remove('hidden');
            pendingEl.classList.add('flex');
        } else if (appt.status === 'confirmed') {
            document.getElementById('detail-appt-cancel-form').action = appt.update_url;
            document.getElementById('detail-appt-complete-form').action = appt.update_url;
            confirmedEl.classList.remove('hidden');
            confirmedEl.classList.add('flex');
        }

        openModal('appointment-detail-modal');
    }
</script>
@endpush
