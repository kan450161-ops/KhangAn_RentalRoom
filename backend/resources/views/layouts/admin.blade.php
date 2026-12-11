<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tổng quan') - KhangAn RentalRoom Admin</title>

    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="bg-[#FAF8F5] text-[#1F1F1D] antialiased">
    <div class="flex min-h-screen bg-[#FAF8F5]">
        {{-- Backdrop cho Sidebar trên màn hình nhỏ --}}
        <div
            id="sidebar-backdrop"
            onclick="toggleSidebar()"
            class="fixed inset-0 z-30 hidden bg-black/40 lg:hidden"
        ></div>

        {{-- Sidebar --}}
        @include('components.admin.sidebar')

        {{-- Main Content Area --}}
        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Header --}}
            @include('components.admin.header', [
                'title' => trim($__env->yieldContent('page-title', 'Tổng quan')),
                'subtitle' => trim($__env->yieldContent('page-subtitle', 'Chào mừng bạn quay trở lại với KhangAn RentalRoom.')),
            ])

            {{-- Nội dung chính --}}
            <main class="flex-1 overflow-y-auto p-4 sm:p-8">
                @if (session('success'))
                    <div class="mb-6 flex items-center justify-between rounded-xl border border-[#C6D6C3] bg-[#EAF0E8] px-4 py-3 text-sm text-[#4F684D]">
                        <span>{{ session('success') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" class="text-[#4F684D] hover:opacity-75">
                            <i data-lucide="x" class="h-4 w-4"></i>
                        </button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-[#E5BFB5] bg-[#F8EAE5] px-4 py-3 text-sm text-[#B75C43]">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
