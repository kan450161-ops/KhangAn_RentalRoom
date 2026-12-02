<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Models\RentalRequest;
use App\Models\Room;
use App\Models\User;
use App\Models\ViewingAppointment;
class StatisticsController extends Controller
{
    public function index()
    {
        $months = collect(range(11, 0))->map(function ($monthsAgo) {
            $month = now()->startOfMonth()->subMonths($monthsAgo);
            $amount = Deposit::where('status', 'confirmed')
                ->whereBetween('confirmed_at', [
                    $month->copy()->startOfMonth(),
                    $month->copy()->endOfMonth(),
                ])
                ->sum('amount');

            return [
                'month' => 'Tháng '.$month->format('m'),
                'amount' => (float) $amount,
            ];
        })->values();

        $userStats = [
            ['label' => 'Người thuê', 'value' => User::where('role', 'tenant')->count(), 'color' => '#C86D51'],
            ['label' => 'Chủ trọ', 'value' => User::where('role', 'landlord')->count(), 'color' => '#7A8B7A'],
            ['label' => 'Quản trị viên', 'value' => User::where('role', 'admin')->count(), 'color' => '#8A735B'],
        ];

        $roomStats = [
            ['label' => 'Đang trống', 'value' => Room::where('status', 'available')->count(), 'color' => '#7A8B7A'],
            ['label' => 'Đang giữ', 'value' => Room::where('status', 'held')->count(), 'color' => '#D5A45B'],
            ['label' => 'Đã thuê', 'value' => Room::where('status', 'rented')->count(), 'color' => '#C86D51'],
            ['label' => 'Đang ẩn', 'value' => Room::where('status', 'hidden')->count(), 'color' => '#9A958B'],
        ];

        $appointmentStats = [
            ['label' => 'Chờ xác nhận', 'value' => ViewingAppointment::where('status', 'pending')->count(), 'color' => '#D5A45B'],
            ['label' => 'Đã xác nhận', 'value' => ViewingAppointment::where('status', 'confirmed')->count(), 'color' => '#7A8B7A'],
            ['label' => 'Đã hoàn thành', 'value' => ViewingAppointment::where('status', 'completed')->count(), 'color' => '#C86D51'],
            ['label' => 'Đã từ chối / hủy', 'value' => ViewingAppointment::whereIn('status', ['rejected', 'cancelled'])->count(), 'color' => '#B96A62'],
        ];

        $rentalStats = [
            ['label' => 'Chờ xử lý', 'value' => RentalRequest::where('status', 'pending')->count(), 'color' => '#D5A45B'],
            ['label' => 'Đã chấp nhận', 'value' => RentalRequest::where('status', 'accepted')->count(), 'color' => '#7A8B7A'],
            ['label' => 'Đã từ chối', 'value' => RentalRequest::where('status', 'rejected')->count(), 'color' => '#B96A62'],
            ['label' => 'Đã hoàn thành', 'value' => RentalRequest::where('status', 'completed')->count(), 'color' => '#C86D51'],
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'counts' => [
                    'users' => User::count(),
                    'rooms' => Room::count(),
                    'appointments' => ViewingAppointment::count(),
                    'rental_requests' => RentalRequest::count(),
                    'confirmed_deposits' => Deposit::where('status', 'confirmed')->count(),
                ],
                'user_stats' => $userStats,
                'room_stats' => $roomStats,
                'appointment_stats' => $appointmentStats,
                'rental_stats' => $rentalStats,
                'monthly_deposits' => $months,
            ],
        ]);
    }
}
