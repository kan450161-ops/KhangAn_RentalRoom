@extends('layouts.admin')

@section('title', 'Quản lý đặt cọc')
@section('page-title', 'Đặt cọc')
@section('page-subtitle', 'Theo dõi và quản lý các khoản đặt cọc phòng trọ trong hệ thống.')

@section('content')
    <div class="space-y-6">
        {{-- Tiêu đề --}}
        <div>
            <h1 class="text-2xl font-semibold text-[#1F1F1D]">
                Quản lý đặt cọc
            </h1>
            <p class="mt-1 text-sm text-[#6E6A63]">
                Theo dõi và quản lý các khoản đặt cọc phòng trọ trong hệ thống.
            </p>
        </div>

        {{-- Thống kê --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Tổng khoản đặt cọc</p>
                        <p class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $totalDeposits }}</p>
                    </div>
                    <div class="rounded-xl bg-[#F5F2EB] p-3 text-[#8A735B]">
                        <i data-lucide="wallet" class="h-[22px] w-[22px]"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Chờ xác nhận</p>
                        <p class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $pendingCount }}</p>
                    </div>
                    <div class="rounded-xl bg-amber-50 p-3 text-amber-600">
                        <i data-lucide="clock-3" class="h-[22px] w-[22px]"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Đã xác nhận</p>
                        <p class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $confirmedCount }}</p>
                    </div>
                    <div class="rounded-xl bg-green-50 p-3 text-green-600">
                        <i data-lucide="check-circle-2" class="h-[22px] w-[22px]"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Đã hủy / Hoàn tiền</p>
                        <p class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $cancelledCount }}</p>
                    </div>
                    <div class="rounded-xl bg-red-50 p-3 text-red-600">
                        <i data-lucide="x-circle" class="h-[22px] w-[22px]"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tổng tiền đặt cọc đã xác nhận --}}
        <div class="flex flex-col gap-3 rounded-xl border border-[#E6E1D6] bg-white p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-[#6E6A63]">
                    Tổng tiền đặt cọc đã xác nhận
                </p>
                <p class="mt-1 text-2xl font-semibold text-[#C86D51]">
                    {{ number_format($totalConfirmedAmount, 0, ',', '.') }} ₫
                </p>
            </div>

            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#FAF0EC] text-[#C86D51]">
                <i data-lucide="circle-dollar-sign" class="h-[25px] w-[25px]"></i>
            </div>
        </div>

        {{-- Tìm kiếm và bộ lọc --}}
        <form method="GET" action="{{ route('admin.deposits.index') }}" class="flex flex-col gap-3 rounded-xl border border-[#E6E1D6] bg-white p-4 md:flex-row">
            <div class="relative flex-1">
                <i data-lucide="search" class="absolute left-3 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-[#9A958B]"></i>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Tìm mã giao dịch, phòng, người thuê, chủ trọ..."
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
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                <option value="refunded" {{ request('status') === 'refunded' ? 'selected' : '' }}>Đã hoàn tiền</option>
            </select>

            <button
                type="submit"
                class="rounded-lg border border-[#E6E1D6] bg-[#FAF8F5] px-4 py-2.5 text-sm font-medium text-[#1F1F1D] hover:bg-[#F0ECE5]"
            >
                Tìm kiếm
            </button>
        </form>

        {{-- Bảng đặt cọc --}}
        <div class="overflow-hidden rounded-xl border border-[#E6E1D6] bg-white">
            <div class="flex items-center justify-between border-b border-[#E6E1D6] px-5 py-4">
                <h2 class="font-semibold text-[#1F1F1D]">
                    Danh sách đặt cọc
                </h2>
                <span class="text-sm text-[#6E6A63]">
                    {{ $deposits->count() }} kết quả
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[1050px] text-left text-sm">
                    <thead class="bg-[#FAF8F5] text-xs uppercase text-[#6E6A63]">
                        <tr>
                            <th class="px-5 py-4 font-medium">Mã đặt cọc</th>
                            <th class="px-5 py-4 font-medium">Phòng trọ</th>
                            <th class="px-5 py-4 font-medium">Người thuê</th>
                            <th class="px-5 py-4 font-medium">Số tiền cọc</th>
                            <th class="px-5 py-4 font-medium">Ngày đặt cọc</th>
                            <th class="px-5 py-4 font-medium">Trạng thái</th>
                            <th class="px-5 py-4 text-center font-medium">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#E6E1D6]">
                        @forelse ($deposits as $deposit)
                            @php
                                $statusMap = [
                                    'pending' => ['label' => 'Chờ xác nhận', 'class' => 'bg-amber-50 text-amber-700'],
                                    'confirmed' => ['label' => 'Đã xác nhận', 'class' => 'bg-green-50 text-green-700'],
                                    'cancelled' => ['label' => 'Đã hủy', 'class' => 'bg-red-50 text-red-700'],
                                    'refunded' => ['label' => 'Đã hoàn tiền', 'class' => 'bg-gray-100 text-gray-700'],
                                ];
                                $statusInfo = $statusMap[$deposit->status] ?? $statusMap['pending'];

                                $code = 'DC-' . str_pad((string) $deposit->id, 4, '0', STR_PAD_LEFT);
                                $rentalCode = $deposit->rental_request_id
                                    ? 'YT-' . str_pad((string) $deposit->rental_request_id, 4, '0', STR_PAD_LEFT)
                                    : '—';

                                $room = $deposit->rentalRequest?->room;
                                $tenant = $deposit->rentalRequest?->tenant;
                                $landlord = $room?->landlord;

                                $depositPayload = [
                                    'code' => $code,
                                    'rental_code' => $rentalCode,
                                    'room_title' => $room?->title ?? 'Phòng đã xóa',
                                    'address' => $room?->address ?? 'Chưa cập nhật',
                                    'tenant' => $tenant?->name ?? 'Chưa rõ',
                                    'tenant_phone' => $tenant?->phone ?: 'Chưa có',
                                    'landlord' => $landlord?->name ?? 'Chưa rõ',
                                    'landlord_phone' => $landlord?->phone ?: 'Chưa có',
                                    'amount_formatted' => number_format($deposit->amount, 0, ',', '.') . ' ₫',
                                    'transaction_code' => $deposit->transaction_code ?: 'Chưa có',
                                    'payment_method' => $deposit->payment_method ?: 'Chuyển khoản mô phỏng',
                                    'deposited_at' => $deposit->deposited_at?->format('d/m/Y') ?? 'Chưa có',
                                    'confirmed_at' => $deposit->confirmed_at?->format('d/m/Y') ?? 'Chưa xác nhận',
                                    'status' => $deposit->status,
                                    'status_label' => $statusInfo['label'],
                                    'status_class' => $statusInfo['class'],
                                    'update_url' => route('admin.deposits.update-status', $deposit),
                                ];
                            @endphp
                            <tr class="hover:bg-[#FAF8F5]">
                                <td class="px-5 py-4 font-medium text-[#C86D51]">
                                    {{ $code }}
                                </td>

                                <td class="px-5 py-4">
                                    <p class="max-w-[220px] font-medium text-[#1F1F1D]">
                                        {{ $room?->title ?? 'Phòng đã xóa' }}
                                    </p>
                                    <p class="mt-1 text-xs text-[#8A857C]">
                                        Yêu cầu thuê: {{ $rentalCode }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 text-[#1F1F1D]">
                                    {{ $tenant?->name ?? 'Chưa rõ' }}
                                </td>

                                <td class="px-5 py-4 font-medium text-[#1F1F1D]">
                                    {{ number_format($deposit->amount, 0, ',', '.') }} ₫
                                </td>

                                <td class="px-5 py-4 text-[#6E6A63]">
                                    {{ $deposit->deposited_at?->format('d/m/Y') ?? '—' }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-medium {{ $statusInfo['class'] }}">
                                        {{ $statusInfo['label'] }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <button
                                            type="button"
                                            onclick="openDepositDetailModal({{ \Illuminate\Support\Js::from($depositPayload) }})"
                                            title="Xem chi tiết"
                                            class="rounded-lg p-2 text-[#6E6A63] hover:bg-[#F5F2EB] hover:text-[#1F1F1D]"
                                        >
                                            <i data-lucide="eye" class="h-[17px] w-[17px]"></i>
                                        </button>

                                        @if ($deposit->status === 'pending')
                                            <form
                                                method="POST"
                                                action="{{ route('admin.deposits.update-status', $deposit) }}"
                                                onsubmit="return confirm('Xác nhận khoản đặt cọc {{ $code }}? Phòng sẽ chuyển sang trạng thái Đã đặt cọc.')"
                                                class="inline"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="confirmed">
                                                <button type="submit" title="Xác nhận đặt cọc" class="rounded-lg p-2 text-green-700 hover:bg-green-50">
                                                    <i data-lucide="check" class="h-[17px] w-[17px]"></i>
                                                </button>
                                            </form>

                                            <form
                                                method="POST"
                                                action="{{ route('admin.deposits.update-status', $deposit) }}"
                                                onsubmit="return confirm('Bạn có chắc chắn muốn hủy khoản đặt cọc {{ $code }}?')"
                                                class="inline"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="cancelled">
                                                <button type="submit" title="Hủy đặt cọc" class="rounded-lg p-2 text-red-600 hover:bg-red-50">
                                                    <i data-lucide="ban" class="h-[17px] w-[17px]"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center text-[#8A857C]">
                                    Không tìm thấy khoản đặt cọc phù hợp.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Chi tiết đặt cọc --}}
    <x-admin.modal id="deposit-detail-modal" title="Chi tiết đặt cọc" maxWidth="max-w-2xl">
        <div class="space-y-5">
            <div class="rounded-xl bg-[#FAF8F5] p-4 text-center">
                <p class="text-sm text-[#6E6A63]">Số tiền đặt cọc</p>
                <p id="detail-dep-amount" class="mt-2 text-2xl font-semibold text-[#C86D51]"></p>
                <span id="detail-dep-status" class="mt-3 inline-block rounded-full px-3 py-1 text-xs font-medium"></span>
            </div>

            <div>
                <h3 class="mb-3 flex items-center gap-2 font-semibold text-[#1F1F1D]">
                    <i data-lucide="house" class="h-[18px] w-[18px]"></i>
                    Thông tin phòng trọ
                </h3>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div class="rounded-lg bg-[#FAF8F5] p-3">
                        <p class="text-xs text-[#6E6A63]">Tên phòng</p>
                        <p id="detail-dep-room" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                    </div>
                    <div class="rounded-lg bg-[#FAF8F5] p-3">
                        <p class="text-xs text-[#6E6A63]">Mã yêu cầu thuê</p>
                        <p id="detail-dep-rental" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                    </div>
                    <div class="rounded-lg bg-[#FAF8F5] p-3 sm:col-span-2">
                        <p class="text-xs text-[#6E6A63]">Địa chỉ</p>
                        <p id="detail-dep-address" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="mb-3 flex items-center gap-2 font-semibold text-[#1F1F1D]">
                    <i data-lucide="user-round" class="h-[18px] w-[18px]"></i>
                    Thông tin người thuê và chủ trọ
                </h3>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div class="rounded-lg bg-[#FAF8F5] p-3">
                        <p class="text-xs text-[#6E6A63]">Người thuê</p>
                        <p id="detail-dep-tenant" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                    </div>
                    <div class="rounded-lg bg-[#FAF8F5] p-3">
                        <p class="text-xs text-[#6E6A63]">Số điện thoại người thuê</p>
                        <p id="detail-dep-tenant-phone" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                    </div>
                    <div class="rounded-lg bg-[#FAF8F5] p-3">
                        <p class="text-xs text-[#6E6A63]">Chủ trọ</p>
                        <p id="detail-dep-landlord" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                    </div>
                    <div class="rounded-lg bg-[#FAF8F5] p-3">
                        <p class="text-xs text-[#6E6A63]">Số điện thoại chủ trọ</p>
                        <p id="detail-dep-landlord-phone" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="mb-3 flex items-center gap-2 font-semibold text-[#1F1F1D]">
                    <i data-lucide="wallet" class="h-[18px] w-[18px]"></i>
                    Thông tin giao dịch mô phỏng
                </h3>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div class="rounded-lg bg-[#FAF8F5] p-3">
                        <p class="text-xs text-[#6E6A63]">Mã giao dịch</p>
                        <p id="detail-dep-txn" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                    </div>
                    <div class="rounded-lg bg-[#FAF8F5] p-3">
                        <p class="text-xs text-[#6E6A63]">Phương thức</p>
                        <p id="detail-dep-method" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                    </div>
                    <div class="rounded-lg bg-[#FAF8F5] p-3">
                        <p class="text-xs text-[#6E6A63]">Ngày đặt cọc</p>
                        <p id="detail-dep-deposited" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                    </div>
                    <div class="rounded-lg bg-[#FAF8F5] p-3">
                        <p class="text-xs text-[#6E6A63]">Ngày xác nhận</p>
                        <p id="detail-dep-confirmed" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                    </div>
                </div>
            </div>

            <div id="detail-dep-actions" class="hidden flex-col gap-2 border-t border-[#E6E1D6] pt-4 sm:flex-row sm:justify-end">
                <form id="detail-dep-cancel-form" method="POST" action="" class="inline">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="cancelled">
                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-lg border border-red-200 px-4 py-2.5 text-sm font-medium text-red-600 hover:bg-red-50 sm:w-auto">
                        <i data-lucide="ban" class="h-4 w-4"></i>
                        Hủy đặt cọc
                    </button>
                </form>

                <form id="detail-dep-confirm-form" method="POST" action="" class="inline">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="confirmed">
                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-lg bg-[#C86D51] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#B85D43] sm:w-auto">
                        <i data-lucide="check" class="h-4 w-4"></i>
                        Xác nhận đặt cọc
                    </button>
                </form>
            </div>
        </div>
    </x-admin.modal>
@endsection

@push('scripts')
<script>
    function openDepositDetailModal(dep) {
        document.getElementById('deposit-detail-modal-title').textContent = `Chi tiết đặt cọc ${dep.code}`;
        document.getElementById('detail-dep-amount').textContent = dep.amount_formatted;
        document.getElementById('detail-dep-room').textContent = dep.room_title;
        document.getElementById('detail-dep-rental').textContent = dep.rental_code;
        document.getElementById('detail-dep-address').textContent = dep.address;
        document.getElementById('detail-dep-tenant').textContent = dep.tenant;
        document.getElementById('detail-dep-tenant-phone').textContent = dep.tenant_phone;
        document.getElementById('detail-dep-landlord').textContent = dep.landlord;
        document.getElementById('detail-dep-landlord-phone').textContent = dep.landlord_phone;
        document.getElementById('detail-dep-txn').textContent = dep.transaction_code;
        document.getElementById('detail-dep-method').textContent = dep.payment_method;
        document.getElementById('detail-dep-deposited').textContent = dep.deposited_at;
        document.getElementById('detail-dep-confirmed').textContent = dep.confirmed_at;

        const statusEl = document.getElementById('detail-dep-status');
        statusEl.textContent = dep.status_label;
        statusEl.className = `mt-3 inline-block rounded-full px-3 py-1 text-xs font-medium ${dep.status_class}`;

        const actionsEl = document.getElementById('detail-dep-actions');
        if (dep.status === 'pending') {
            document.getElementById('detail-dep-cancel-form').action = dep.update_url;
            document.getElementById('detail-dep-confirm-form').action = dep.update_url;
            actionsEl.classList.remove('hidden');
            actionsEl.classList.add('flex');
        } else {
            actionsEl.classList.add('hidden');
            actionsEl.classList.remove('flex');
        }

        openModal('deposit-detail-modal');
    }
</script>
@endpush
