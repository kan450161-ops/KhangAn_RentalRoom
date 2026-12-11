@extends('layouts.admin')

@section('title', 'Kiểm duyệt phòng trọ')
@section('page-title', 'Kiểm duyệt phòng trọ')
@section('page-subtitle', 'Kiểm tra và phê duyệt các tin đăng phòng trọ từ chủ trọ.')

@section('content')
    <div class="space-y-6">
        {{-- Tiêu đề --}}
        <div>
            <h1 class="text-2xl font-semibold text-[#1F1F1D]">
                Quản lý duyệt tin đăng
            </h1>
            <p class="mt-1 text-sm text-[#6E6A63]">
                Kiểm tra và phê duyệt các tin đăng phòng trọ từ chủ trọ.
            </p>
        </div>

        {{-- Thống kê --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-[#6E6A63]">Tổng tin đăng</p>
                    <div class="rounded-lg bg-[#FAF0EC] p-2 text-[#C86D51]">
                        <i data-lucide="house" class="h-5 w-5"></i>
                    </div>
                </div>
                <p class="mt-3 text-2xl font-semibold text-[#1F1F1D]">{{ $totalListings }}</p>
            </div>

            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-[#6E6A63]">Chờ duyệt</p>
                    <div class="rounded-lg bg-[#FAF0EC] p-2 text-[#C86D51]">
                        <i data-lucide="clock" class="h-5 w-5"></i>
                    </div>
                </div>
                <p class="mt-3 text-2xl font-semibold text-[#1F1F1D]">{{ $pendingCount }}</p>
            </div>

            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-[#6E6A63]">Đã duyệt</p>
                    <div class="rounded-lg bg-[#FAF0EC] p-2 text-[#C86D51]">
                        <i data-lucide="check-circle" class="h-5 w-5"></i>
                    </div>
                </div>
                <p class="mt-3 text-2xl font-semibold text-[#1F1F1D]">{{ $approvedCount }}</p>
            </div>

            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-[#6E6A63]">Đã từ chối</p>
                    <div class="rounded-lg bg-[#FAF0EC] p-2 text-[#C86D51]">
                        <i data-lucide="x-circle" class="h-5 w-5"></i>
                    </div>
                </div>
                <p class="mt-3 text-2xl font-semibold text-[#1F1F1D]">{{ $rejectedCount }}</p>
            </div>
        </div>

        {{-- Tìm kiếm và lọc --}}
        <div class="rounded-xl border border-[#E6E1D6] bg-white p-4">
            <form method="GET" action="{{ route('admin.room-approvals.index') }}" class="flex flex-col gap-3 lg:flex-row">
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
                    <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>Tất cả tin đăng</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Chờ duyệt</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Đã duyệt</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Đã từ chối</option>
                </select>

                <button
                    type="submit"
                    class="rounded-lg border border-[#E6E1D6] bg-[#FAF8F5] px-4 py-2.5 text-sm font-medium text-[#1F1F1D] hover:bg-[#F0ECE5]"
                >
                    Tìm kiếm
                </button>
            </form>

            {{-- Lọc nhanh --}}
            <div class="mt-4 flex flex-wrap gap-2">
                @php
                    $currentStatus = request('status', 'all');
                    $tabs = [
                        'all' => 'Tất cả',
                        'pending' => 'Chờ duyệt',
                        'approved' => 'Đã duyệt',
                        'rejected' => 'Đã từ chối',
                    ];
                @endphp
                @foreach ($tabs as $value => $label)
                    <a
                        href="{{ route('admin.room-approvals.index', array_filter(['status' => $value, 'search' => request('search')])) }}"
                        class="rounded-lg px-3 py-2 text-sm transition {{ $currentStatus === $value ? 'bg-[#C86D51] text-white' : 'bg-[#FAF8F5] text-[#6E6A63] hover:bg-[#F1ECE5]' }}"
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Danh sách tin đăng --}}
        <div class="overflow-hidden rounded-xl border border-[#E6E1D6] bg-white">
            <div class="border-b border-[#E6E1D6] px-5 py-4">
                <h2 class="font-semibold text-[#1F1F1D]">
                    Danh sách tin đăng
                </h2>
                <p class="mt-1 text-xs text-[#6E6A63]">
                    Hiển thị {{ $listings->count() }} / {{ $totalListings }} tin đăng
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[1050px] text-left">
                    <thead class="bg-[#FAF8F5] text-xs uppercase text-[#6E6A63]">
                        <tr>
                            <th class="px-5 py-3 font-medium">Thông tin phòng</th>
                            <th class="px-5 py-3 font-medium">Chủ trọ</th>
                            <th class="px-5 py-3 font-medium">Giá thuê</th>
                            <th class="px-5 py-3 font-medium">Ngày đăng</th>
                            <th class="px-5 py-3 font-medium">Trạng thái</th>
                            <th class="px-5 py-3 text-center font-medium">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#F0ECE5]">
                        @forelse ($listings as $listing)
                            @php
                                $statusMap = [
                                    'pending' => ['label' => 'Chờ duyệt', 'class' => 'bg-amber-50 text-amber-700'],
                                    'approved' => ['label' => 'Đã duyệt', 'class' => 'bg-green-50 text-green-700'],
                                    'rejected' => ['label' => 'Từ chối', 'class' => 'bg-red-50 text-red-700'],
                                ];
                                $statusInfo = $statusMap[$listing->approval_status] ?? $statusMap['pending'];

                                $listingPayload = [
                                    'id' => $listing->id,
                                    'title' => $listing->title,
                                    'landlord_name' => $listing->landlord?->name ?? 'Chưa xác định',
                                    'phone' => $listing->landlord?->phone ?: 'Chưa cập nhật',
                                    'address' => $listing->address,
                                    'price_formatted' => number_format($listing->price, 0, ',', '.') . 'đ',
                                    'area' => $listing->area,
                                    'max_people' => $listing->max_people,
                                    'submitted_at' => $listing->created_at?->format('d/m/Y') ?? '—',
                                    'approval_status' => $listing->approval_status,
                                    'status_label' => $statusInfo['label'],
                                    'status_class' => $statusInfo['class'],
                                    'description' => $listing->description ?: 'Chưa có mô tả.',
                                    'approve_url' => route('admin.room-approvals.approve', $listing),
                                    'reject_url' => route('admin.room-approvals.reject', $listing),
                                ];
                            @endphp
                            <tr class="transition-colors hover:bg-[#FCFBF9]">
                                <td class="px-5 py-4">
                                    <p class="font-medium text-[#1F1F1D]">
                                        {{ $listing->title }}
                                    </p>
                                    <p class="mt-1 flex items-center gap-1 text-xs text-[#8A857D]">
                                        <i data-lucide="map-pin" class="h-[13px] w-[13px] shrink-0"></i>
                                        {{ $listing->address }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 text-sm text-[#4E4A44]">
                                    {{ $listing->landlord?->name ?? 'Chưa rõ' }}
                                </td>

                                <td class="px-5 py-4 text-sm font-semibold text-[#C86D51]">
                                    {{ number_format($listing->price, 0, ',', '.') }}đ<span class="font-normal text-[#8A857D]">/tháng</span>
                                </td>

                                <td class="px-5 py-4 text-sm text-[#6E6A63]">
                                    {{ $listing->created_at?->format('d/m/Y') ?? '—' }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $statusInfo['class'] }}">
                                        {{ $statusInfo['label'] }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-3">
                                        <button
                                            type="button"
                                            onclick="openApprovalDetailModal({{ \Illuminate\Support\Js::from($listingPayload) }})"
                                            title="Xem chi tiết"
                                            class="text-[#6E6A63] hover:text-[#C86D51]"
                                        >
                                            <i data-lucide="eye" class="h-[17px] w-[17px]"></i>
                                        </button>

                                        @if ($listing->approval_status === 'pending')
                                            <form
                                                method="POST"
                                                action="{{ route('admin.room-approvals.approve', $listing) }}"
                                                onsubmit="return confirm('Bạn có chắc chắn muốn phê duyệt tin &quot;{{ $listing->title }}&quot; không?')"
                                                class="inline"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    title="Phê duyệt"
                                                    class="text-green-700 hover:text-green-800"
                                                >
                                                    <i data-lucide="check" class="h-[18px] w-[18px]"></i>
                                                </button>
                                            </form>

                                            <button
                                                type="button"
                                                onclick="openRejectModal({{ \Illuminate\Support\Js::from($listingPayload) }})"
                                                title="Từ chối"
                                                class="text-red-600 hover:text-red-700"
                                            >
                                                <i data-lucide="ban" class="h-[17px] w-[17px]"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-sm text-[#8A857D]">
                                    Không tìm thấy tin đăng phù hợp.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Popup xem chi tiết --}}
    <x-admin.modal id="approval-detail-modal" title="Chi tiết tin đăng" maxWidth="max-w-2xl">
        <div class="space-y-4">
            <div>
                <p class="text-xs text-[#8A857D]">Tên phòng trọ</p>
                <p id="detail-approval-title" class="mt-1 text-lg font-semibold text-[#1F1F1D]"></p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <p class="text-xs text-[#8A857D]">Mã tin đăng</p>
                    <p id="detail-approval-id" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                </div>
                <div>
                    <p class="text-xs text-[#8A857D]">Chủ trọ</p>
                    <p id="detail-approval-landlord" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                </div>
                <div>
                    <p class="text-xs text-[#8A857D]">Số điện thoại</p>
                    <p id="detail-approval-phone" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                </div>
                <div>
                    <p class="text-xs text-[#8A857D]">Địa chỉ</p>
                    <p id="detail-approval-address" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                </div>
                <div>
                    <p class="text-xs text-[#8A857D]">Giá thuê</p>
                    <p id="detail-approval-price" class="mt-1 text-sm font-medium text-[#C86D51]"></p>
                </div>
                <div>
                    <p class="text-xs text-[#8A857D]">Diện tích</p>
                    <p id="detail-approval-area" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                </div>
                <div>
                    <p class="text-xs text-[#8A857D]">Số người tối đa</p>
                    <p id="detail-approval-max-people" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                </div>
                <div>
                    <p class="text-xs text-[#8A857D]">Ngày đăng</p>
                    <p id="detail-approval-date" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                </div>
            </div>

            <div>
                <p class="mb-2 text-xs text-[#8A857D]">Trạng thái duyệt</p>
                <span id="detail-approval-status" class="rounded-full px-2.5 py-1 text-xs font-medium"></span>
            </div>

            <div>
                <p class="text-xs text-[#8A857D]">Mô tả phòng</p>
                <p id="detail-approval-description" class="mt-1 text-sm leading-6 text-[#4E4A44]"></p>
            </div>

            <div id="detail-approval-actions" class="hidden flex-wrap justify-end gap-2 border-t border-[#E6E1D6] pt-4">
                <button
                    id="detail-approval-reject-btn"
                    type="button"
                    class="rounded-lg border border-red-200 px-4 py-2 text-sm text-red-600 hover:bg-red-50"
                >
                    Từ chối
                </button>

                <form id="detail-approval-approve-form" method="POST" action="" class="inline">
                    @csrf
                    @method('PATCH')
                    <button
                        type="submit"
                        class="rounded-lg bg-[#7A8B7A] px-4 py-2 text-sm font-medium text-white hover:bg-[#687A68]"
                    >
                        Phê duyệt
                    </button>
                </form>
            </div>
        </div>
    </x-admin.modal>

    {{-- Popup nhập lý do từ chối --}}
    <x-admin.modal id="approval-reject-modal" title="Từ chối tin đăng" maxWidth="max-w-lg">
        <form id="approval-reject-form" method="POST" action="" class="space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <p class="text-sm text-[#4E4A44]">Bạn đang từ chối tin:</p>
                <p id="reject-listing-title" class="mt-1 font-semibold text-[#1F1F1D]"></p>
            </div>

            <div>
                <label for="rejection_reason" class="mb-2 block text-sm font-medium text-[#4E4A44]">
                    Lý do từ chối
                </label>
                <textarea
                    id="rejection_reason"
                    name="rejection_reason"
                    required
                    minlength="5"
                    rows="4"
                    placeholder="Nhập lý do từ chối tin đăng..."
                    class="w-full rounded-lg border border-[#E6E1D6] p-3 text-sm outline-none focus:border-[#C86D51]"
                ></textarea>
                <p class="mt-1 text-xs text-[#8A857D]">
                    Vui lòng nhập ít nhất 5 ký tự để chủ trọ biết lý do (sẽ tự động gửi thông báo tới chủ trọ).
                </p>
            </div>

            <div class="flex justify-end gap-3 border-t border-[#E6E1D6] pt-4">
                <button
                    type="button"
                    onclick="closeModal('approval-reject-modal')"
                    class="rounded-lg border border-[#E6E1D6] px-4 py-2 text-sm text-[#4E4A44] hover:bg-[#FAF8F5]"
                >
                    Hủy
                </button>

                <button
                    type="submit"
                    class="rounded-lg bg-[#C86D51] px-4 py-2 text-sm font-medium text-white hover:bg-[#B85D43]"
                >
                    Xác nhận từ chối
                </button>
            </div>
        </form>
    </x-admin.modal>
@endsection

@push('scripts')
<script>
    function openApprovalDetailModal(listing) {
        document.getElementById('detail-approval-title').textContent = listing.title;
        document.getElementById('detail-approval-id').textContent = `#${listing.id}`;
        document.getElementById('detail-approval-landlord').textContent = listing.landlord_name;
        document.getElementById('detail-approval-phone').textContent = listing.phone;
        document.getElementById('detail-approval-address').textContent = listing.address;
        document.getElementById('detail-approval-price').textContent = `${listing.price_formatted} / tháng`;
        document.getElementById('detail-approval-area').textContent = `${listing.area} m²`;
        document.getElementById('detail-approval-max-people').textContent = `${listing.max_people} người`;
        document.getElementById('detail-approval-date').textContent = listing.submitted_at;

        const statusBadge = document.getElementById('detail-approval-status');
        statusBadge.textContent = listing.status_label;
        statusBadge.className = `rounded-full px-2.5 py-1 text-xs font-medium ${listing.status_class}`;

        document.getElementById('detail-approval-description').textContent = listing.description;

        const actionsWrap = document.getElementById('detail-approval-actions');
        if (listing.approval_status === 'pending') {
            actionsWrap.classList.remove('hidden');
            actionsWrap.classList.add('flex');
            document.getElementById('detail-approval-approve-form').action = listing.approve_url;
            document.getElementById('detail-approval-reject-btn').onclick = function () {
                closeModal('approval-detail-modal');
                openRejectModal(listing);
            };
        } else {
            actionsWrap.classList.add('hidden');
            actionsWrap.classList.remove('flex');
        }

        openModal('approval-detail-modal');
    }

    function openRejectModal(listing) {
        document.getElementById('approval-reject-form').action = listing.reject_url;
        document.getElementById('reject-listing-title').textContent = listing.title;
        document.getElementById('rejection_reason').value = '';
        openModal('approval-reject-modal');
    }
</script>
@endpush
