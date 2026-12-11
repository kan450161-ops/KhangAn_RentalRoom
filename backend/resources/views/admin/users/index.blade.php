@extends('layouts.admin')

@section('title', 'Quản lý người dùng')
@section('page-title', 'Quản lý người dùng')
@section('page-subtitle', 'Theo dõi và quản lý tài khoản người dùng trên hệ thống.')

@section('content')
    <div class="space-y-6">
        {{-- Thống kê --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="flex items-center justify-between rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div>
                    <p class="text-sm text-[#6E6A63]">Tổng người dùng</p>
                    <p class="mt-2 font-heading text-2xl font-bold text-[#1F1F1D]">{{ $totalUsers }}</p>
                </div>
                <div class="rounded-xl bg-[#F7E9E2] p-3 text-[#C86D51]">
                    <i data-lucide="users" class="h-[22px] w-[22px]"></i>
                </div>
            </div>

            <div class="flex items-center justify-between rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div>
                    <p class="text-sm text-[#6E6A63]">Người thuê</p>
                    <p class="mt-2 font-heading text-2xl font-bold text-[#1F1F1D]">{{ $totalTenants }}</p>
                </div>
                <div class="rounded-xl bg-[#F7E9E2] p-3 text-[#C86D51]">
                    <i data-lucide="user-round" class="h-[22px] w-[22px]"></i>
                </div>
            </div>

            <div class="flex items-center justify-between rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div>
                    <p class="text-sm text-[#6E6A63]">Chủ trọ</p>
                    <p class="mt-2 font-heading text-2xl font-bold text-[#1F1F1D]">{{ $totalLandlords }}</p>
                </div>
                <div class="rounded-xl bg-[#F7E9E2] p-3 text-[#C86D51]">
                    <i data-lucide="house" class="h-[22px] w-[22px]"></i>
                </div>
            </div>

            <div class="flex items-center justify-between rounded-xl border border-[#E6E1D6] bg-white p-5">
                <div>
                    <p class="text-sm text-[#6E6A63]">Đang hoạt động</p>
                    <p class="mt-2 font-heading text-2xl font-bold text-[#1F1F1D]">{{ $activeUsers }}</p>
                </div>
                <div class="rounded-xl bg-[#F7E9E2] p-3 text-[#C86D51]">
                    <i data-lucide="users" class="h-[22px] w-[22px]"></i>
                </div>
            </div>
        </div>

        {{-- Danh sách --}}
        <div class="rounded-xl border border-[#E6E1D6] bg-white">
            <div class="flex flex-col justify-between gap-4 border-b border-[#E6E1D6] p-5 lg:flex-row lg:items-center">
                <div>
                    <h2 class="font-heading text-lg font-semibold">
                        Danh sách người dùng
                    </h2>
                    <p class="mt-1 text-sm text-[#6E6A63]">
                        Quản lý thông tin và trạng thái tài khoản.
                    </p>
                </div>

                <button
                    type="button"
                    onclick="openModal('user-add-modal')"
                    class="flex items-center justify-center gap-2 rounded-lg bg-[#C86D51] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#AD5941]"
                >
                    <i data-lucide="plus" class="h-[18px] w-[18px]"></i>
                    Thêm người dùng
                </button>
            </div>

            {{-- Tìm kiếm và bộ lọc --}}
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col gap-3 border-b border-[#E6E1D6] p-5 md:flex-row">
                <div class="relative flex-1">
                    <i data-lucide="search" class="absolute left-3 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-[#A09A90]"></i>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Tìm theo tên, email hoặc số điện thoại..."
                        class="w-full rounded-lg border border-[#E6E1D6] py-2.5 pl-10 pr-3 text-sm outline-none focus:border-[#C86D51]"
                    />
                </div>

                <select
                    name="role"
                    onchange="this.form.submit()"
                    class="rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                >
                    <option value="all" {{ request('role', 'all') === 'all' ? 'selected' : '' }}>Tất cả vai trò</option>
                    <option value="tenant" {{ request('role') === 'tenant' ? 'selected' : '' }}>Người thuê</option>
                    <option value="landlord" {{ request('role') === 'landlord' ? 'selected' : '' }}>Chủ trọ</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Quản trị viên</option>
                </select>

                <select
                    name="status"
                    onchange="this.form.submit()"
                    class="rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                >
                    <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>Tất cả trạng thái</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Hoạt động</option>
                    <option value="locked" {{ request('status') === 'locked' ? 'selected' : '' }}>Đã khóa</option>
                </select>

                <button
                    type="submit"
                    class="rounded-lg border border-[#E6E1D6] bg-[#FAF8F5] px-4 py-2.5 text-sm font-medium text-[#1F1F1D] hover:bg-[#F0ECE5]"
                >
                    Tìm kiếm
                </button>

                @if (request('search') || (request('role', 'all') !== 'all') || (request('status', 'all') !== 'all'))
                    <a
                        href="{{ route('admin.users.index') }}"
                        class="flex items-center justify-center rounded-lg border border-[#E6E1D6] px-4 py-2.5 text-sm text-[#6E6A63] hover:bg-[#FAF8F5]"
                    >
                        Xóa lọc
                    </a>
                @endif
            </form>

            {{-- Bảng người dùng --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] text-left text-sm">
                    <thead class="bg-[#FAF8F5] text-xs uppercase text-[#6E6A63]">
                        <tr>
                            <th class="px-5 py-4 font-semibold">Người dùng</th>
                            <th class="px-5 py-4 font-semibold">Số điện thoại</th>
                            <th class="px-5 py-4 font-semibold">Vai trò</th>
                            <th class="px-5 py-4 font-semibold">Ngày tham gia</th>
                            <th class="px-5 py-4 font-semibold">Trạng thái</th>
                            <th class="px-5 py-4 text-right font-semibold">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#E6E1D6]">
                        @forelse ($users as $user)
                            @php
                                $words = preg_split('/\s+/', trim($user->name));
                                $lastTwo = array_slice($words, -2);
                                $initials = collect($lastTwo)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');

                                $roleLabels = [
                                    'tenant' => ['label' => 'Người thuê', 'class' => 'bg-[#F7E9E2] text-[#C86D51]'],
                                    'landlord' => ['label' => 'Chủ trọ', 'class' => 'bg-[#EAF0E8] text-[#5E745E]'],
                                    'admin' => ['label' => 'Quản trị viên', 'class' => 'bg-[#EEECE8] text-[#514B43]'],
                                ];
                                $roleInfo = $roleLabels[$user->role] ?? $roleLabels['tenant'];

                                $statusInfo = $user->status === 'active'
                                    ? ['label' => 'Hoạt động', 'class' => 'bg-[#EAF0E8] text-[#5E745E]']
                                    : ['label' => 'Đã khóa', 'class' => 'bg-[#F8EAE5] text-[#B75C43]'];

                                $editPayload = [
                                    'id' => $user->id,
                                    'name' => $user->name,
                                    'email' => $user->email,
                                    'phone' => $user->phone ?? '',
                                    'role' => $user->role,
                                    'address' => $user->address ?? '',
                                ];

                                $detailPayload = [
                                    'name' => $user->name,
                                    'email' => $user->email,
                                    'phone' => $user->phone ?: 'Chưa cập nhật',
                                    'address' => $user->address ?: 'Chưa cập nhật',
                                    'role' => $roleInfo['label'],
                                    'date' => $user->created_at?->format('d/m/Y H:i') ?? '—',
                                    'status' => $statusInfo['label'],
                                ];
                            @endphp
                            <tr class="hover:bg-[#FAF8F5]/70">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#F7E9E2] font-semibold text-[#C86D51]">
                                            {{ $initials ?: 'U' }}
                                        </div>
                                        <div>
                                            <p class="font-semibold text-[#1F1F1D]">
                                                {{ $user->name }}
                                            </p>
                                            <p class="mt-1 text-xs text-[#6E6A63]">
                                                {{ $user->email }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-[#6E6A63]">
                                    {{ $user->phone ?: 'Chưa cập nhật' }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-medium {{ $roleInfo['class'] }}">
                                        {{ $roleInfo['label'] }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-[#6E6A63]">
                                    {{ $user->created_at?->format('d/m/Y') ?? '—' }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-medium {{ $statusInfo['class'] }}">
                                        {{ $statusInfo['label'] }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        {{-- Sửa --}}
                                        <button
                                            type="button"
                                            title="Chỉnh sửa thông tin"
                                            onclick="openEditUserModal({{ \Illuminate\Support\Js::from($editPayload) }})"
                                            class="rounded-lg p-2 text-[#6E6A63] hover:bg-[#EEECE8]"
                                        >
                                            <i data-lucide="pencil" class="h-[17px] w-[17px]"></i>
                                        </button>

                                        {{-- Xem chi tiết --}}
                                        <button
                                            type="button"
                                            title="Xem chi tiết"
                                            onclick="openDetailUserModal({{ \Illuminate\Support\Js::from($detailPayload) }})"
                                            class="rounded-lg p-2 text-[#6E6A63] hover:bg-[#EEECE8]"
                                        >
                                            <i data-lucide="eye" class="h-[17px] w-[17px]"></i>
                                        </button>

                                        {{-- Khóa / Mở khóa --}}
                                        <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="submit"
                                                title="{{ $user->status === 'active' ? 'Khóa tài khoản' : 'Mở khóa tài khoản' }}"
                                                class="rounded-lg p-2 text-[#6E6A63] hover:bg-[#EEECE8]"
                                            >
                                                @if ($user->status === 'active')
                                                    <i data-lucide="lock" class="h-[17px] w-[17px]"></i>
                                                @else
                                                    <i data-lucide="unlock" class="h-[17px] w-[17px]"></i>
                                                @endif
                                            </button>
                                        </form>

                                        {{-- Xóa --}}
                                        <form
                                            method="POST"
                                            action="{{ route('admin.users.destroy', $user) }}"
                                            onsubmit="return confirm('Bạn có chắc chắn muốn xóa người dùng &quot;{{ $user->name }}&quot; không?')"
                                            class="inline"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                title="Xóa người dùng"
                                                class="rounded-lg p-2 text-[#9B6256] transition-colors hover:bg-[#F8EAE5] hover:text-red-600"
                                            >
                                                <i data-lucide="trash-2" class="h-[17px] w-[17px]" stroke-width="1.7"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-[#6E6A63]">
                                    Không tìm thấy người dùng phù hợp.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-[#E6E1D6] px-5 py-4 text-sm text-[#6E6A63]">
                Đang hiển thị {{ $users->count() }} / {{ $totalUsers }} người dùng
            </div>
        </div>
    </div>

    {{-- Popup chi tiết --}}
    <x-admin.modal id="user-detail-modal" title="Thông tin người dùng" maxWidth="max-w-md">
        <div class="space-y-4 text-sm">
            <div class="flex justify-between gap-4 border-b border-[#E6E1D6] pb-3">
                <span class="text-[#6E6A63]">Họ và tên</span>
                <span id="detail-user-name" class="text-right font-medium text-[#1F1F1D]"></span>
            </div>
            <div class="flex justify-between gap-4 border-b border-[#E6E1D6] pb-3">
                <span class="text-[#6E6A63]">Email</span>
                <span id="detail-user-email" class="text-right font-medium text-[#1F1F1D]"></span>
            </div>
            <div class="flex justify-between gap-4 border-b border-[#E6E1D6] pb-3">
                <span class="text-[#6E6A63]">Số điện thoại</span>
                <span id="detail-user-phone" class="text-right font-medium text-[#1F1F1D]"></span>
            </div>
            <div class="flex justify-between gap-4 border-b border-[#E6E1D6] pb-3">
                <span class="text-[#6E6A63]">Địa chỉ</span>
                <span id="detail-user-address" class="text-right font-medium text-[#1F1F1D]"></span>
            </div>
            <div class="flex justify-between gap-4 border-b border-[#E6E1D6] pb-3">
                <span class="text-[#6E6A63]">Vai trò</span>
                <span id="detail-user-role" class="text-right font-medium text-[#1F1F1D]"></span>
            </div>
            <div class="flex justify-between gap-4 border-b border-[#E6E1D6] pb-3">
                <span class="text-[#6E6A63]">Ngày tham gia</span>
                <span id="detail-user-date" class="text-right font-medium text-[#1F1F1D]"></span>
            </div>
            <div class="flex justify-between gap-4 border-b border-[#E6E1D6] pb-3">
                <span class="text-[#6E6A63]">Trạng thái</span>
                <span id="detail-user-status" class="text-right font-medium text-[#1F1F1D]"></span>
            </div>
        </div>

        <button
            type="button"
            onclick="closeModal('user-detail-modal')"
            class="mt-6 w-full rounded-lg bg-[#C86D51] py-2.5 text-sm font-medium text-white hover:bg-[#AD5941]"
        >
            Đóng
        </button>
    </x-admin.modal>

    {{-- Popup chỉnh sửa người dùng --}}
    <x-admin.modal id="user-edit-modal" title="Chỉnh sửa người dùng" maxWidth="max-w-lg">
        <form id="user-edit-form" method="POST" action="">
            @csrf
            @method('PUT')

            <div class="space-y-4">
                <div>
                    <label class="mb-1.5 block text-sm font-medium">Họ và tên</label>
                    <input
                        id="edit-user-name"
                        name="name"
                        required
                        class="w-full rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                    />
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium">Email</label>
                    <input
                        id="edit-user-email"
                        name="email"
                        type="email"
                        required
                        class="w-full rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                    />
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium">Số điện thoại</label>
                    <input
                        id="edit-user-phone"
                        name="phone"
                        type="tel"
                        required
                        class="w-full rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                    />
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium">Địa chỉ</label>
                    <input
                        id="edit-user-address"
                        name="address"
                        placeholder="Nhập địa chỉ"
                        class="w-full rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                    />
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium">Vai trò</label>
                    <select
                        id="edit-user-role"
                        name="role"
                        class="w-full rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                    >
                        <option value="tenant">Người thuê</option>
                        <option value="landlord">Chủ trọ</option>
                        <option value="admin">Quản trị viên</option>
                    </select>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium">Mật khẩu mới (để trống nếu không đổi)</label>
                    <input
                        name="password"
                        type="password"
                        minlength="6"
                        placeholder="Nhập mật khẩu mới..."
                        class="w-full rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                    />
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button
                    type="button"
                    onclick="closeModal('user-edit-modal')"
                    class="rounded-lg border border-[#E6E1D6] px-4 py-2.5 text-sm"
                >
                    Hủy
                </button>

                <button
                    type="submit"
                    class="rounded-lg bg-[#C86D51] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#AD5941]"
                >
                    Lưu thay đổi
                </button>
            </div>
        </form>
    </x-admin.modal>

    {{-- Popup thêm người dùng --}}
    <x-admin.modal id="user-add-modal" title="Thêm người dùng mới" maxWidth="max-w-lg">
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            <div class="space-y-4">
                <div>
                    <label class="mb-1.5 block text-sm font-medium">Họ và tên</label>
                    <input
                        name="name"
                        required
                        value="{{ old('name') }}"
                        placeholder="Nhập họ và tên"
                        class="w-full rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                    />
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium">Email</label>
                    <input
                        name="email"
                        type="email"
                        required
                        value="{{ old('email') }}"
                        placeholder="example@gmail.com"
                        class="w-full rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                    />
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium">Số điện thoại</label>
                    <input
                        name="phone"
                        type="tel"
                        required
                        value="{{ old('phone') }}"
                        placeholder="Nhập số điện thoại"
                        class="w-full rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                    />
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium">Địa chỉ</label>
                    <input
                        name="address"
                        value="{{ old('address') }}"
                        placeholder="Nhập địa chỉ"
                        class="w-full rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                    />
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium">Vai trò</label>
                    <select
                        name="role"
                        required
                        class="w-full rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                    >
                        <option value="tenant" {{ old('role') === 'tenant' ? 'selected' : '' }}>Người thuê</option>
                        <option value="landlord" {{ old('role') === 'landlord' ? 'selected' : '' }}>Chủ trọ</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Quản trị viên</option>
                    </select>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium">Mật khẩu (mặc định 123456 nếu để trống)</label>
                    <input
                        name="password"
                        type="password"
                        minlength="6"
                        placeholder="Nhập mật khẩu khởi tạo..."
                        class="w-full rounded-lg border border-[#E6E1D6] px-3 py-2.5 text-sm outline-none focus:border-[#C86D51]"
                    />
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button
                    type="button"
                    onclick="closeModal('user-add-modal')"
                    class="rounded-lg border border-[#E6E1D6] px-4 py-2.5 text-sm"
                >
                    Hủy
                </button>

                <button
                    type="submit"
                    class="rounded-lg bg-[#C86D51] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#AD5941]"
                >
                    Lưu người dùng
                </button>
            </div>
        </form>
    </x-admin.modal>
@endsection

@push('scripts')
<script>
    function openDetailUserModal(user) {
        document.getElementById('detail-user-name').textContent = user.name;
        document.getElementById('detail-user-email').textContent = user.email;
        document.getElementById('detail-user-phone').textContent = user.phone;
        document.getElementById('detail-user-address').textContent = user.address;
        document.getElementById('detail-user-role').textContent = user.role;
        document.getElementById('detail-user-date').textContent = user.date;
        document.getElementById('detail-user-status').textContent = user.status;
        openModal('user-detail-modal');
    }

    function openEditUserModal(user) {
        const form = document.getElementById('user-edit-form');
        form.action = `{{ url('/admin/users') }}/${user.id}`;
        document.getElementById('edit-user-name').value = user.name;
        document.getElementById('edit-user-email').value = user.email;
        document.getElementById('edit-user-phone').value = user.phone;
        document.getElementById('edit-user-address').value = user.address;
        document.getElementById('edit-user-role').value = user.role;
        openModal('user-edit-modal');
    }
</script>
@endpush
