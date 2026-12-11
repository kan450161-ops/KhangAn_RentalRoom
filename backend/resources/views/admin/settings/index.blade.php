@extends('layouts.admin')

@section('title', 'Cài đặt hệ thống')
@section('page-title', 'Cài đặt')
@section('page-subtitle', 'Quản lý thông tin tài khoản và tùy chỉnh hoạt động của hệ thống.')

@section('content')
    <div class="space-y-6">
        {{-- Page heading --}}
        <div>
            <p class="mb-1 text-sm text-[#8A847B]">
                Hệ thống / Cài đặt
            </p>
            <h1 class="text-2xl font-bold text-[#1F1F1D]">
                Cài đặt hệ thống
            </h1>
            <p class="mt-1 text-sm text-[#6E6A63]">
                Quản lý thông tin tài khoản và tùy chỉnh hoạt động của hệ thống.
            </p>
        </div>

        {{-- Profile --}}
        <section class="rounded-xl border border-[#E6E1D6] bg-white p-5 md:p-6">
            <div class="mb-5 flex items-start gap-3">
                <div class="rounded-lg bg-[#F7F1EB] p-2.5 text-[#C86D51]">
                    <i data-lucide="user-round" class="h-5 w-5"></i>
                </div>
                <div>
                    <h2 class="font-semibold text-[#1F1F1D]">Thông tin quản trị viên</h2>
                    <p class="mt-1 text-sm text-[#6E6A63]">Cập nhật thông tin cá nhân của tài khoản quản trị.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.settings.update-profile') }}">
                @csrf
                @method('PUT')

                <div class="mb-6 flex items-center gap-4 rounded-lg bg-[#FAF8F5] p-4">
                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-[#F1DFD5] text-[#C86D51]">
                        <i data-lucide="user-round" class="h-[30px] w-[30px]"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-[#1F1F1D]">
                            {{ $admin?->name ?? 'Quản trị viên' }}
                        </p>
                        <p class="mt-1 text-sm text-[#6E6A63]">
                            Quản trị viên hệ thống
                        </p>
                        <p class="mt-1 text-xs text-[#8A847B]">
                            Tài khoản quản trị hệ thống (MySQL)
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label class="text-sm font-medium text-[#1F1F1D]">Họ và tên</label>
                        <input
                            class="form-input mt-2"
                            name="name"
                            required
                            value="{{ old('name', $admin?->name) }}"
                            placeholder="Nhập họ và tên"
                        />
                    </div>

                    <div>
                        <label class="text-sm font-medium text-[#1F1F1D]">Email</label>
                        <input
                            class="form-input mt-2"
                            type="email"
                            name="email"
                            required
                            value="{{ old('email', $admin?->email) }}"
                            placeholder="Nhập email"
                        />
                    </div>

                    <div>
                        <label class="text-sm font-medium text-[#1F1F1D]">Số điện thoại</label>
                        <input
                            class="form-input mt-2"
                            name="phone"
                            required
                            value="{{ old('phone', $admin?->phone) }}"
                            placeholder="Nhập số điện thoại"
                        />
                    </div>

                    <div>
                        <label class="text-sm font-medium text-[#1F1F1D]">Vai trò</label>
                        <input
                            class="form-input mt-2 bg-[#F7F5F1]"
                            value="Quản trị viên hệ thống"
                            readonly
                        />
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-lg bg-[#C86D51] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#B65D43]"
                    >
                        <i data-lucide="save" class="h-[17px] w-[17px]"></i>
                        Lưu thông tin
                    </button>
                </div>
            </form>
        </section>

        {{-- Password --}}
        <section class="rounded-xl border border-[#E6E1D6] bg-white p-5 md:p-6">
            <div class="mb-5 flex items-start gap-3">
                <div class="rounded-lg bg-[#F7F1EB] p-2.5 text-[#C86D51]">
                    <i data-lucide="lock-keyhole" class="h-5 w-5"></i>
                </div>
                <div>
                    <h2 class="font-semibold text-[#1F1F1D]">Đổi mật khẩu</h2>
                    <p class="mt-1 text-sm text-[#6E6A63]">Thay đổi mật khẩu đăng nhập của tài khoản quản trị.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.settings.update-password') }}">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label class="text-sm font-medium text-[#1F1F1D]">Mật khẩu hiện tại</label>
                        <div class="relative">
                            <input
                                id="pwd-current"
                                class="form-input mt-2 pr-11"
                                type="password"
                                name="current_password"
                                required
                                placeholder="Nhập mật khẩu hiện tại"
                            />
                            <button
                                type="button"
                                onclick="togglePasswordVisibility('pwd-current', this)"
                                class="absolute right-3 top-[21px] text-[#8A847B] hover:text-[#1F1F1D]"
                            >
                                <i data-lucide="eye" class="h-[18px] w-[18px]"></i>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-[#1F1F1D]">Mật khẩu mới</label>
                        <div class="relative">
                            <input
                                id="pwd-new"
                                class="form-input mt-2 pr-11"
                                type="password"
                                name="new_password"
                                required
                                minlength="6"
                                placeholder="Nhập mật khẩu mới"
                            />
                            <button
                                type="button"
                                onclick="togglePasswordVisibility('pwd-new', this)"
                                class="absolute right-3 top-[21px] text-[#8A847B] hover:text-[#1F1F1D]"
                            >
                                <i data-lucide="eye" class="h-[18px] w-[18px]"></i>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-[#1F1F1D]">Xác nhận mật khẩu mới</label>
                        <div class="relative">
                            <input
                                id="pwd-confirm"
                                class="form-input mt-2 pr-11"
                                type="password"
                                name="new_password_confirmation"
                                required
                                minlength="6"
                                placeholder="Nhập lại mật khẩu mới"
                            />
                            <button
                                type="button"
                                onclick="togglePasswordVisibility('pwd-confirm', this)"
                                class="absolute right-3 top-[21px] text-[#8A847B] hover:text-[#1F1F1D]"
                            >
                                <i data-lucide="eye" class="h-[18px] w-[18px]"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <p class="mt-3 text-xs text-[#8A847B]">
                    Mật khẩu mới cần có ít nhất 6 ký tự (mật khẩu mặc định của tài khoản seed ban đầu là <code>password123</code>).
                </p>

                <div class="mt-6 flex justify-end">
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-lg border border-[#C86D51] px-5 py-2.5 text-sm font-medium text-[#C86D51] transition hover:bg-[#FBF3EF]"
                    >
                        <i data-lucide="lock-keyhole" class="h-[17px] w-[17px]"></i>
                        Cập nhật mật khẩu
                    </button>
                </div>
            </form>
        </section>

        {{-- Notifications preference --}}
        <section class="rounded-xl border border-[#E6E1D6] bg-white p-5 md:p-6">
            <div class="mb-5 flex items-start gap-3">
                <div class="rounded-lg bg-[#F7F1EB] p-2.5 text-[#C86D51]">
                    <i data-lucide="bell" class="h-5 w-5"></i>
                </div>
                <div>
                    <h2 class="font-semibold text-[#1F1F1D]">Cài đặt thông báo</h2>
                    <p class="mt-1 text-sm text-[#6E6A63]">Tùy chỉnh các loại thông báo mà quản trị viên muốn nhận.</p>
                </div>
            </div>

            <div class="divide-y divide-[#F0ECE5]">
                @foreach ([
                    ['title' => 'Thông báo phòng trọ', 'desc' => 'Khi có phòng trọ mới cần xét duyệt.', 'checked' => true],
                    ['title' => 'Thông báo lịch hẹn', 'desc' => 'Khi có yêu cầu đặt lịch xem phòng mới.', 'checked' => true],
                    ['title' => 'Thông báo yêu cầu thuê', 'desc' => 'Khi có yêu cầu thuê phòng mới.', 'checked' => true],
                    ['title' => 'Thông báo đặt cọc', 'desc' => 'Khi có giao dịch đặt cọc cần theo dõi.', 'checked' => false],
                ] as $item)
                    <div class="flex items-center justify-between gap-4 py-4 first:pt-0 last:pb-0">
                        <div>
                            <p class="text-sm font-medium text-[#1F1F1D]">{{ $item['title'] }}</p>
                            <p class="mt-1 text-xs text-[#8A847B]">{{ $item['desc'] }}</p>
                        </div>

                        <button
                            type="button"
                            onclick="toggleSwitchBtn(this)"
                            aria-checked="{{ $item['checked'] ? 'true' : 'false' }}"
                            class="relative h-6 w-11 shrink-0 rounded-full transition {{ $item['checked'] ? 'bg-[#7A8B7A]' : 'bg-[#D6D1C9]' }}"
                        >
                            <span class="absolute top-1 h-4 w-4 rounded-full bg-white transition {{ $item['checked'] ? 'left-6' : 'left-1' }}"></span>
                        </button>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- System information --}}
        <section class="rounded-xl border border-[#E6E1D6] bg-white p-5 md:p-6">
            <div class="mb-5 flex items-start gap-3">
                <div class="rounded-lg bg-[#F7F1EB] p-2.5 text-[#C86D51]">
                    <i data-lucide="settings" class="h-5 w-5"></i>
                </div>
                <div>
                    <h2 class="font-semibold text-[#1F1F1D]">Thông tin hệ thống</h2>
                    <p class="mt-1 text-sm text-[#6E6A63]">Thông tin cơ bản về website quản trị.</p>
                </div>
            </div>

            <div class="space-y-4">
                <div class="flex items-center justify-between gap-4 border-b border-[#F0ECE5] pb-4">
                    <span class="text-sm text-[#6E6A63]">Tên hệ thống</span>
                    <span class="text-right text-sm font-medium text-[#1F1F1D]">KhangAn RentalRoom</span>
                </div>

                <div class="flex items-center justify-between gap-4 border-b border-[#F0ECE5] pb-4">
                    <span class="text-sm text-[#6E6A63]">Phiên bản</span>
                    <span class="text-sm font-medium text-[#1F1F1D]">1.0.0</span>
                </div>

                <div class="flex items-center justify-between gap-4">
                    <span class="text-sm text-[#6E6A63]">Nền tảng quản trị</span>
                    <span class="text-sm font-medium text-[#1F1F1D]">Laravel Blade + Tailwind CSS + MySQL</span>
                </div>
            </div>

            <div class="mt-5 flex gap-3 rounded-lg bg-[#F7F5F1] p-4">
                <i data-lucide="info" class="mt-0.5 h-[19px] w-[19px] shrink-0 text-[#8A847B]"></i>
                <p class="text-xs leading-5 text-[#6E6A63]">
                    Hệ thống quản trị CMS đã được kết nối trực tiếp với Laravel Backend và cơ sở dữ liệu MySQL.
                </p>
            </div>
        </section>

        {{-- Security note --}}
        <div class="flex items-start gap-3 rounded-xl border border-[#E6E1D6] bg-[#F7F5F1] p-4">
            <i data-lucide="shield-check" class="mt-0.5 h-5 w-5 shrink-0 text-[#7A8B7A]"></i>
            <div>
                <p class="text-sm font-medium text-[#1F1F1D]">Lưu ý bảo mật</p>
                <p class="mt-1 text-xs leading-5 text-[#6E6A63]">
                    Mật khẩu được kiểm tra và mã hóa bằng Bcrypt (Hash::make) ở phía Laravel. Không lưu mật khẩu dạng văn bản trực tiếp trong cơ sở dữ liệu.
                </p>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;
        input.type = input.type === 'password' ? 'text' : 'password';
    }

    function toggleSwitchBtn(btn) {
        const isChecked = btn.getAttribute('aria-checked') === 'true';
        const nextChecked = !isChecked;
        btn.setAttribute('aria-checked', String(nextChecked));

        const knob = btn.querySelector('span');
        if (nextChecked) {
            btn.classList.remove('bg-[#D6D1C9]');
            btn.classList.add('bg-[#7A8B7A]');
            knob.classList.remove('left-1');
            knob.classList.add('left-6');
        } else {
            btn.classList.remove('bg-[#7A8B7A]');
            btn.classList.add('bg-[#D6D1C9]');
            knob.classList.remove('left-6');
            knob.classList.add('left-1');
        }
    }
</script>
@endpush
