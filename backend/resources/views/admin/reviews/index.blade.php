@extends('layouts.admin')

@section('title', 'Quản lý đánh giá')
@section('page-title', 'Đánh giá')
@section('page-subtitle', 'Theo dõi, kiểm duyệt và quản lý đánh giá của người thuê phòng.')

@section('content')
    <div class="space-y-6">
        {{-- Tiêu đề --}}
        <div>
            <h1 class="text-2xl font-semibold text-[#1F1F1D]">
                Quản lý đánh giá
            </h1>
            <p class="mt-1 text-sm text-[#6E6A63]">
                Theo dõi, kiểm duyệt và quản lý đánh giá của người thuê phòng.
            </p>
        </div>

        {{-- Thống kê --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Tổng đánh giá</p>
                        <h3 class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $totalReviews }}</h3>
                    </div>
                    <div class="rounded-xl bg-[#F5F2EB] p-3 text-[#8A735B]">
                        <i data-lucide="message-square" class="h-[22px] w-[22px]"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Đánh giá tốt (4-5★)</p>
                        <h3 class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $positiveReviews }}</h3>
                    </div>
                    <div class="rounded-xl bg-green-50 p-3 text-green-600">
                        <i data-lucide="check-circle-2" class="h-[22px] w-[22px]"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Cần chú ý (1-3★)</p>
                        <h3 class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $lowRatingReviews }}</h3>
                    </div>
                    <div class="rounded-xl bg-red-50 p-3 text-red-600">
                        <i data-lucide="alert-circle" class="h-[22px] w-[22px]"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Điểm trung bình</p>
                        <h3 class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $averageRating }}/5</h3>
                        <p class="mt-1 text-xs text-[#8A857C]">Tính trên toàn bộ đánh giá</p>
                    </div>
                    <div class="rounded-xl bg-amber-50 p-3 text-amber-600">
                        <i data-lucide="star" class="h-[22px] w-[22px]"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tìm kiếm và bộ lọc --}}
        <form method="GET" action="{{ route('admin.reviews.index') }}" class="flex flex-col gap-3 rounded-xl border border-[#E6E1D6] bg-white p-4 lg:flex-row">
            <div class="relative flex-1">
                <i data-lucide="search" class="absolute left-3 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-[#9A958B]"></i>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Tìm phòng trọ, người thuê, chủ trọ hoặc nội dung nhận xét..."
                    class="w-full rounded-lg border border-[#E6E1D6] py-2.5 pl-10 pr-3 text-sm outline-none focus:border-[#C86D51]"
                />
            </div>

            <select
                name="rating"
                onchange="this.form.submit()"
                class="rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
            >
                <option value="all" {{ request('rating', 'all') === 'all' ? 'selected' : '' }}>Tất cả số sao</option>
                @for ($s = 5; $s >= 1; $s--)
                    <option value="{{ $s }}" {{ request('rating') == (string) $s ? 'selected' : '' }}>{{ $s }} sao</option>
                @endfor
            </select>

            <button
                type="submit"
                class="rounded-lg border border-[#E6E1D6] bg-[#FAF8F5] px-4 py-2.5 text-sm font-medium text-[#1F1F1D] hover:bg-[#F0ECE5]"
            >
                Tìm kiếm
            </button>
        </form>

        {{-- Danh sách đánh giá --}}
        <div class="overflow-hidden rounded-xl border border-[#E6E1D6] bg-white">
            <div class="flex items-center justify-between border-b border-[#E6E1D6] px-5 py-4">
                <h2 class="font-semibold text-[#1F1F1D]">
                    Danh sách đánh giá
                </h2>
                <span class="text-sm text-[#6E6A63]">
                    {{ $reviews->count() }} kết quả
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[1050px] text-left text-sm">
                    <thead class="bg-[#FAF8F5] text-xs uppercase text-[#6E6A63]">
                        <tr>
                            <th class="px-5 py-4 font-medium">Mã đánh giá</th>
                            <th class="px-5 py-4 font-medium">Phòng trọ</th>
                            <th class="px-5 py-4 font-medium">Người đánh giá</th>
                            <th class="px-5 py-4 font-medium">Số sao</th>
                            <th class="px-5 py-4 font-medium">Nội dung</th>
                            <th class="px-5 py-4 font-medium">Ngày đánh giá</th>
                            <th class="px-5 py-4 text-center font-medium">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#E6E1D6]">
                        @forelse ($reviews as $review)
                            @php
                                $code = 'DG-' . str_pad((string) $review->id, 4, '0', STR_PAD_LEFT);
                                $rentalCode = $review->rental_request_id
                                    ? 'YT-' . str_pad((string) $review->rental_request_id, 4, '0', STR_PAD_LEFT)
                                    : 'Không có';

                                $reviewPayload = [
                                    'code' => $code,
                                    'room_title' => $review->room?->title ?? 'Phòng đã xóa',
                                    'landlord' => $review->room?->landlord?->name ?? 'Chưa rõ',
                                    'tenant' => $review->user?->name ?? 'Ẩn danh',
                                    'rating' => $review->rating,
                                    'comment' => $review->comment ?: 'Không có nội dung nhận xét.',
                                    'review_date' => $review->created_at?->format('d/m/Y') ?? '—',
                                    'rental_code' => $rentalCode,
                                    'delete_url' => route('admin.reviews.destroy', $review),
                                ];
                            @endphp
                            <tr class="hover:bg-[#FAF8F5]">
                                <td class="px-5 py-4 font-medium text-[#C86D51]">
                                    {{ $code }}
                                </td>

                                <td class="px-5 py-4">
                                    <p class="max-w-[220px] font-medium text-[#1F1F1D]">
                                        {{ $review->room?->title ?? 'Phòng đã xóa' }}
                                    </p>
                                    <p class="mt-1 text-xs text-[#8A857C]">
                                        Chủ trọ: {{ $review->room?->landlord?->name ?? 'Chưa rõ' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 text-[#1F1F1D]">
                                    {{ $review->user?->name ?? 'Ẩn danh' }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-0.5">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i
                                                data-lucide="star"
                                                class="h-3.5 w-3.5 {{ $i <= $review->rating ? 'fill-amber-400 text-amber-400' : 'text-[#D6D0C4]' }}"
                                            ></i>
                                        @endfor
                                    </div>
                                </td>

                                <td class="max-w-xs truncate px-5 py-4 text-[#6E6A63]">
                                    {{ $review->comment ?: '—' }}
                                </td>

                                <td class="px-5 py-4 text-[#6E6A63]">
                                    {{ $review->created_at?->format('d/m/Y') ?? '—' }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <button
                                            type="button"
                                            onclick="openReviewDetailModal({{ \Illuminate\Support\Js::from($reviewPayload) }})"
                                            title="Xem chi tiết"
                                            class="rounded-lg p-2 text-[#6E6A63] hover:bg-[#F5F2EB] hover:text-[#1F1F1D]"
                                        >
                                            <i data-lucide="eye" class="h-[17px] w-[17px]"></i>
                                        </button>

                                        <form
                                            method="POST"
                                            action="{{ route('admin.reviews.destroy', $review) }}"
                                            onsubmit="return confirm('Bạn có chắc chắn muốn xóa đánh giá {{ $code }} không?')"
                                            class="inline"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                title="Xóa đánh giá vi phạm"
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
                                    Không tìm thấy đánh giá phù hợp.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Chi tiết đánh giá --}}
    <x-admin.modal id="review-detail-modal" title="Chi tiết đánh giá" maxWidth="max-w-2xl">
        <div class="space-y-5">
            <div class="rounded-xl bg-[#FAF8F5] p-5">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-xs text-[#6E6A63]">Điểm đánh giá</p>
                        <p id="detail-rev-stars" class="mt-2 text-lg font-semibold text-amber-500"></p>
                    </div>

                    <span id="detail-rev-code" class="w-fit rounded-full bg-[#F7E9E2] px-3 py-1 text-xs font-medium text-[#C86D51]"></span>
                </div>

                <div class="mt-4 rounded-lg border border-[#E6E1D6] bg-white p-4">
                    <div class="mb-2 flex items-center gap-2 text-sm font-medium text-[#1F1F1D]">
                        <i data-lucide="message-circle" class="h-[17px] w-[17px]"></i>
                        Nội dung nhận xét
                    </div>
                    <p id="detail-rev-comment" class="text-sm leading-6 text-[#6E6A63]"></p>
                </div>
            </div>

            <div>
                <h3 class="mb-3 flex items-center gap-2 font-semibold text-[#1F1F1D]">
                    <i data-lucide="house" class="h-[18px] w-[18px]"></i>
                    Thông tin phòng trọ
                </h3>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div class="rounded-lg bg-[#FAF8F5] p-3">
                        <p class="text-xs text-[#6E6A63]">Tên phòng</p>
                        <p id="detail-rev-room" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                    </div>
                    <div class="rounded-lg bg-[#FAF8F5] p-3">
                        <p class="text-xs text-[#6E6A63]">Chủ trọ</p>
                        <p id="detail-rev-landlord" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="mb-3 flex items-center gap-2 font-semibold text-[#1F1F1D]">
                    <i data-lucide="user-round" class="h-[18px] w-[18px]"></i>
                    Thông tin người đánh giá
                </h3>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div class="rounded-lg bg-[#FAF8F5] p-3">
                        <p class="text-xs text-[#6E6A63]">Người đánh giá</p>
                        <p id="detail-rev-tenant" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                    </div>
                    <div class="rounded-lg bg-[#FAF8F5] p-3">
                        <p class="text-xs text-[#6E6A63]">Ngày đánh giá</p>
                        <p id="detail-rev-date" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                    </div>
                    <div class="rounded-lg bg-[#FAF8F5] p-3 sm:col-span-2">
                        <p class="text-xs text-[#6E6A63]">Mã yêu cầu thuê</p>
                        <p id="detail-rev-rental" class="mt-1 text-sm font-medium text-[#1F1F1D]"></p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-2 border-t border-[#E6E1D6] pt-4 sm:flex-row sm:justify-end">
                <form
                    id="detail-rev-delete-form"
                    method="POST"
                    action=""
                    onsubmit="return confirm('Bạn có chắc chắn muốn xóa đánh giá này không?')"
                    class="inline"
                >
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-lg border border-red-200 px-4 py-2.5 text-sm font-medium text-red-600 hover:bg-red-50 sm:w-auto"
                    >
                        <i data-lucide="trash-2" class="h-4 w-4"></i>
                        Xóa đánh giá
                    </button>
                </form>

                <button
                    type="button"
                    onclick="closeModal('review-detail-modal')"
                    class="rounded-lg border border-[#E6E1D6] px-4 py-2.5 text-sm text-[#6E6A63] hover:bg-[#FAF8F5]"
                >
                    Đóng
                </button>
            </div>
        </div>
    </x-admin.modal>
@endsection

@push('scripts')
<script>
    function openReviewDetailModal(rev) {
        document.getElementById('review-detail-modal-title').textContent = `Chi tiết đánh giá ${rev.code}`;
        document.getElementById('detail-rev-code').textContent = rev.code;
        document.getElementById('detail-rev-stars').textContent = '★'.repeat(rev.rating) + '☆'.repeat(5 - rev.rating) + ` (${rev.rating}/5)`;
        document.getElementById('detail-rev-comment').textContent = rev.comment;
        document.getElementById('detail-rev-room').textContent = rev.room_title;
        document.getElementById('detail-rev-landlord').textContent = rev.landlord;
        document.getElementById('detail-rev-tenant').textContent = rev.tenant;
        document.getElementById('detail-rev-date').textContent = rev.review_date;
        document.getElementById('detail-rev-rental').textContent = rev.rental_code;
        document.getElementById('detail-rev-delete-form').action = rev.delete_url;
        openModal('review-detail-modal');
    }
</script>
@endpush
