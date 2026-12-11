@extends('layouts.admin')

@section('title', 'Quản lý tiện ích')
@section('page-title', 'Quản lý tiện ích')
@section('page-subtitle', 'Quản lý các tiện ích được cung cấp tại phòng trọ.')

@section('content')
    <div class="space-y-6">
        {{-- Tiêu đề trang & nút thêm --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-semibold text-[#1F1F1D]">
                    Quản lý tiện ích
                </h1>
                <p class="mt-1 text-sm text-[#6E6A63]">
                    Quản lý các tiện ích được cung cấp tại phòng trọ.
                </p>
            </div>

            <button
                type="button"
                onclick="openAddAmenityModal()"
                class="flex items-center justify-center gap-2 rounded-lg bg-[#C86D51] px-4 py-2.5 text-sm font-medium text-white transition hover:bg-[#B75C43]"
            >
                <i data-lucide="plus" class="h-[18px] w-[18px]"></i>
                Thêm tiện ích
            </button>
        </div>

        {{-- Thống kê --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Tổng tiện ích</p>
                        <p class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $totalAmenities }}</p>
                    </div>
                    <div class="rounded-lg p-3" style="background-color: #F5E9DF;">
                        <i data-lucide="building-2" class="h-[21px] w-[21px] text-[#1F1F1D]"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Đang được sử dụng</p>
                        <p class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $usedAmenitiesCount }}</p>
                    </div>
                    <div class="rounded-lg p-3" style="background-color: #E7EFE5;">
                        <i data-lucide="check-circle-2" class="h-[21px] w-[21px] text-[#1F1F1D]"></i>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-[#6E6A63]">Chưa có phòng dùng</p>
                        <p class="mt-2 text-2xl font-semibold text-[#1F1F1D]">{{ $unusedAmenitiesCount }}</p>
                    </div>
                    <div class="rounded-lg p-3" style="background-color: #F4E8E4;">
                        <i data-lucide="x-circle" class="h-[21px] w-[21px] text-[#1F1F1D]"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bộ lọc --}}
        <div class="rounded-xl border border-[#E6E1D6] bg-white p-4">
            <form method="GET" action="{{ route('admin.amenities.index') }}" class="flex flex-col gap-3 md:flex-row">
                <div class="relative flex-1">
                    <i data-lucide="search" class="absolute left-3 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-[#9A958B]"></i>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Tìm kiếm tên hoặc mô tả tiện ích..."
                        class="w-full rounded-lg border border-[#E6E1D6] py-2.5 pl-10 pr-3 text-sm outline-none focus:border-[#C86D51]"
                    />
                </div>

                <select
                    name="usage"
                    onchange="this.form.submit()"
                    class="rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                >
                    <option value="all" {{ request('usage', 'all') === 'all' ? 'selected' : '' }}>Tất cả tiện ích</option>
                    <option value="used" {{ request('usage') === 'used' ? 'selected' : '' }}>Đang có phòng dùng</option>
                    <option value="unused" {{ request('usage') === 'unused' ? 'selected' : '' }}>Chưa có phòng dùng</option>
                </select>

                <button
                    type="submit"
                    class="rounded-lg border border-[#E6E1D6] bg-[#FAF8F5] px-4 py-2.5 text-sm font-medium text-[#1F1F1D] hover:bg-[#F0ECE5]"
                >
                    Tìm kiếm
                </button>

                @if (request('search') || (request('usage', 'all') !== 'all'))
                    <a
                        href="{{ route('admin.amenities.index') }}"
                        class="flex items-center justify-center rounded-lg border border-[#E6E1D6] px-4 py-2.5 text-sm text-[#6E6A63] hover:bg-[#FAF8F5]"
                    >
                        Xóa lọc
                    </a>
                @endif
            </form>
        </div>

        {{-- Bảng tiện ích --}}
        <div class="overflow-hidden rounded-xl border border-[#E6E1D6] bg-white">
            <div class="border-b border-[#E6E1D6] px-5 py-4">
                <h2 class="font-semibold text-[#1F1F1D]">
                    Danh sách tiện ích
                </h2>
                <p class="mt-1 text-sm text-[#6E6A63]">
                    Hiển thị {{ $amenities->count() }} / {{ $totalAmenities }} tiện ích
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[750px] text-left text-sm">
                    <thead class="bg-[#FAF8F5] text-[#6E6A63]">
                        <tr>
                            <th class="px-5 py-3 font-medium">Tiện ích</th>
                            <th class="px-5 py-3 font-medium">Mô tả</th>
                            <th class="px-5 py-3 font-medium">Mức độ sử dụng</th>
                            <th class="px-5 py-3 text-right font-medium">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#E6E1D6]">
                        @forelse ($amenities as $amenity)
                            @php
                                $lowerName = mb_strtolower($amenity->name);
                                $iconName = match (true) {
                                    str_contains($lowerName, 'wi-fi') || str_contains($lowerName, 'wifi') => 'wifi',
                                    str_contains($lowerName, 'lạnh') || str_contains($lowerName, 'điều hòa') => 'wind',
                                    str_contains($lowerName, 'xe') => 'car',
                                    str_contains($lowerName, 'tủ lạnh') => 'refrigerator',
                                    str_contains($lowerName, 'giặt') => 'washing-machine',
                                    str_contains($lowerName, 'bếp') => 'cooking-pot',
                                    str_contains($lowerName, 'tivi') || str_contains($lowerName, 'tv') => 'tv',
                                    str_contains($lowerName, 'vệ sinh') || str_contains($lowerName, 'tắm') => 'bath',
                                    str_contains($lowerName, 'camera') || str_contains($lowerName, 'an ninh') => 'shield-check',
                                    default => 'sparkles',
                                };

                                $amenityPayload = [
                                    'id' => $amenity->id,
                                    'name' => $amenity->name,
                                    'description' => $amenity->description ?? '',
                                    'rooms_count' => $amenity->rooms_count,
                                ];
                            @endphp
                            <tr class="transition hover:bg-[#FAF8F5]">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="rounded-lg bg-[#F5F2EB] p-2.5">
                                            <i data-lucide="{{ $iconName }}" class="h-[19px] w-[19px] text-[#8A6657]"></i>
                                        </div>

                                        <span class="font-medium text-[#1F1F1D]">
                                            {{ $amenity->name }}
                                        </span>
                                    </div>
                                </td>

                                <td class="max-w-xs px-5 py-4 text-[#6E6A63]">
                                    {{ $amenity->description ?: 'Chưa có mô tả' }}
                                </td>

                                <td class="px-5 py-4">
                                    @if ($amenity->rooms_count > 0)
                                        <span class="rounded-full bg-[#E7EFE5] px-3 py-1 text-xs font-medium text-[#557253]">
                                            {{ $amenity->rooms_count }} phòng đang dùng
                                        </span>
                                    @else
                                        <span class="rounded-full bg-[#F1ECE7] px-3 py-1 text-xs font-medium text-[#81776D]">
                                            Chưa có phòng dùng
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex justify-end gap-1">
                                        <button
                                            type="button"
                                            onclick="openDetailAmenityModal({{ \Illuminate\Support\Js::from($amenityPayload) }})"
                                            title="Xem chi tiết"
                                            class="rounded-lg p-2 text-[#6E6A63] hover:bg-[#F5F2EB]"
                                        >
                                            <i data-lucide="eye" class="h-[17px] w-[17px]"></i>
                                        </button>

                                        <button
                                            type="button"
                                            onclick="openEditAmenityModal({{ \Illuminate\Support\Js::from($amenityPayload) }})"
                                            title="Chỉnh sửa"
                                            class="rounded-lg p-2 text-[#8A6657] hover:bg-[#F5F2EB]"
                                        >
                                            <i data-lucide="pencil" class="h-[17px] w-[17px]"></i>
                                        </button>

                                        <form
                                            method="POST"
                                            action="{{ route('admin.amenities.destroy', $amenity) }}"
                                            onsubmit="return confirm('Bạn có chắc chắn muốn xóa tiện ích &quot;{{ $amenity->name }}&quot; không?')"
                                            class="inline"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                title="Xóa"
                                                class="rounded-lg p-2 text-[#C86D51] hover:bg-[#F8EAE5]"
                                            >
                                                <i data-lucide="trash-2" class="h-[17px] w-[17px]"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-12 text-center text-[#9A958B]">
                                    Không tìm thấy tiện ích phù hợp.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Form thêm / chỉnh sửa --}}
    <x-admin.modal id="amenity-form-modal" title="Thêm tiện ích mới" maxWidth="max-w-lg">
        <form id="amenity-form" method="POST" action="{{ route('admin.amenities.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="_method" id="amenity-form-method" value="POST">

            <div>
                <label class="mb-2 block text-sm font-medium text-[#1F1F1D]">
                    Tên tiện ích <span class="text-red-500">*</span>
                </label>

                <input
                    id="amenity-name-input"
                    type="text"
                    name="name"
                    placeholder="Ví dụ: Máy lạnh, Wi-Fi..."
                    class="form-input"
                    required
                />
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-[#1F1F1D]">
                    Mô tả
                </label>

                <textarea
                    id="amenity-description-input"
                    name="description"
                    placeholder="Nhập mô tả tiện ích..."
                    rows="3"
                    class="form-input resize-none"
                ></textarea>
            </div>

            <div class="flex justify-end gap-3 border-t border-[#E6E1D6] pt-4">
                <button
                    type="button"
                    onclick="closeModal('amenity-form-modal')"
                    class="rounded-lg border border-[#E6E1D6] px-4 py-2 text-sm text-[#6E6A63] hover:bg-[#FAF8F5]"
                >
                    Hủy
                </button>

                <button
                    id="amenity-submit-btn"
                    type="submit"
                    class="rounded-lg bg-[#C86D51] px-5 py-2 text-sm font-medium text-white hover:bg-[#B75C43]"
                >
                    Thêm tiện ích
                </button>
            </div>
        </form>
    </x-admin.modal>

    {{-- Chi tiết tiện ích --}}
    <x-admin.modal id="amenity-detail-modal" title="Chi tiết tiện ích" maxWidth="max-w-lg">
        <div class="space-y-4">
            <div>
                <p class="text-sm text-[#6E6A63]">Tên tiện ích</p>
                <p id="detail-amenity-name" class="mt-1 font-medium text-[#1F1F1D]"></p>
            </div>

            <div>
                <p class="text-sm text-[#6E6A63]">Mô tả</p>
                <p id="detail-amenity-description" class="mt-1 text-[#1F1F1D]"></p>
            </div>

            <div>
                <p class="text-sm text-[#6E6A63]">Số phòng đang sử dụng</p>
                <p id="detail-amenity-usage" class="mt-1 font-medium text-[#1F1F1D]"></p>
            </div>

            <div class="flex justify-end border-t border-[#E6E1D6] pt-4">
                <button
                    type="button"
                    onclick="closeModal('amenity-detail-modal')"
                    class="rounded-lg bg-[#C86D51] px-5 py-2 text-sm font-medium text-white hover:bg-[#B75C43]"
                >
                    Đóng
                </button>
            </div>
        </div>
    </x-admin.modal>
@endsection

@push('scripts')
<script>
    function openAddAmenityModal() {
        document.getElementById('amenity-form-modal-title').textContent = 'Thêm tiện ích mới';
        document.getElementById('amenity-form').action = @json(route('admin.amenities.store'));
        document.getElementById('amenity-form-method').value = 'POST';
        document.getElementById('amenity-name-input').value = '';
        document.getElementById('amenity-description-input').value = '';
        document.getElementById('amenity-submit-btn').textContent = 'Thêm tiện ích';
        openModal('amenity-form-modal');
    }

    function openEditAmenityModal(amenity) {
        document.getElementById('amenity-form-modal-title').textContent = 'Chỉnh sửa tiện ích';
        document.getElementById('amenity-form').action = `{{ url('/admin/amenities') }}/${amenity.id}`;
        document.getElementById('amenity-form-method').value = 'PUT';
        document.getElementById('amenity-name-input').value = amenity.name;
        document.getElementById('amenity-description-input').value = amenity.description || '';
        document.getElementById('amenity-submit-btn').textContent = 'Lưu thay đổi';
        openModal('amenity-form-modal');
    }

    function openDetailAmenityModal(amenity) {
        document.getElementById('detail-amenity-name').textContent = amenity.name;
        document.getElementById('detail-amenity-description').textContent = amenity.description || 'Chưa có mô tả';
        document.getElementById('detail-amenity-usage').textContent = amenity.rooms_count > 0
            ? `${amenity.rooms_count} phòng đang sử dụng`
            : 'Chưa có phòng nào sử dụng';
        openModal('amenity-detail-modal');
    }
</script>
@endpush
