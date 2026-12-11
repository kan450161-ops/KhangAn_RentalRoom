@extends('layouts.admin')

@section('title', $title ?? 'Đang xây dựng')
@section('page-title', $title ?? 'Đang xây dựng')
@section('page-subtitle', 'Trang này sẽ được chuyển đổi từ React sang Laravel Blade ở Bước 2.')

@section('content')
    <div class="rounded-2xl border border-[#E6E1D6] bg-white p-8">
        <h2 class="font-heading text-xl font-semibold text-[#1F1F1D]">
            {{ $title ?? 'Trang đang phát triển' }}
        </h2>
        <p class="mt-2 text-sm text-[#6E6A63]">
            {{ $description ?? 'Hệ thống đang hoàn thiện Layout ở Bước 1 trước khi chuyển đổi chi tiết từng trang.' }}
        </p>

        <div class="mt-6 rounded-xl border border-dashed border-[#E6E1D6] bg-[#FAF8F5] p-10 text-center">
            <p class="text-sm text-[#6E6A63]">
                Sẵn sàng chuyển đổi ở Bước 2.
            </p>
        </div>
    </div>
@endsection
