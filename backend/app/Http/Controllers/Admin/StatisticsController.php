<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Models\RentalRequest;
use App\Models\Room;
use App\Models\User;
use App\Models\ViewingAppointment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    public function index(Request $request)
    {
        $period = in_array((int) $request->input('period', 12), [6, 12])
            ? (int) $request->input('period', 12)
            : 12;

        // 1. Thống kê người dùng
        $tenantsCount = User::where('role', 'tenant')->count();
        $landlordsCount = User::where('role', 'landlord')->count();
        $adminsCount = User::where('role', 'admin')->count();
        $totalUsers = $tenantsCount + $landlordsCount + $adminsCount;

        $userStats = [
            ['label' => 'Người thuê', 'value' => $tenantsCount, 'color' => '#C86D51'],
            ['label' => 'Chủ trọ', 'value' => $landlordsCount, 'color' => '#7A8B7A'],
            ['label' => 'Quản trị viên', 'value' => $adminsCount, 'color' => '#8A735B'],
        ];

        // 2. Thống kê phòng trọ
        $availableRooms = Room::where('status', 'available')->count();
        $heldRooms = Room::where('status', 'held')->count();
        $rentedRooms = Room::where('status', 'rented')->count();
        $hiddenRooms = Room::where('status', 'hidden')->count();
        $totalRooms = $availableRooms + $heldRooms + $rentedRooms + $hiddenRooms;

        $roomStats = [
            ['label' => 'Đang trống', 'value' => $availableRooms, 'color' => '#7A8B7A'],
            ['label' => 'Đang giữ', 'value' => $heldRooms, 'color' => '#D5A45B'],
            ['label' => 'Đã thuê', 'value' => $rentedRooms, 'color' => '#C86D51'],
            ['label' => 'Đang ẩn', 'value' => $hiddenRooms, 'color' => '#9A958B'],
        ];

        // 3. Thống kê lịch hẹn xem phòng
        $pendingAppts = ViewingAppointment::where('status', 'pending')->count();
        $confirmedAppts = ViewingAppointment::where('status', 'confirmed')->count();
        $completedAppts = ViewingAppointment::where('status', 'completed')->count();
        $rejectedAppts = ViewingAppointment::whereIn('status', ['rejected', 'cancelled'])->count();
        $totalAppointments = $pendingAppts + $confirmedAppts + $completedAppts + $rejectedAppts;

        $appointmentStats = [
            ['label' => 'Chờ xác nhận', 'value' => $pendingAppts, 'color' => '#D5A45B'],
            ['label' => 'Đã xác nhận', 'value' => $confirmedAppts, 'color' => '#7A8B7A'],
            ['label' => 'Đã hoàn thành', 'value' => $completedAppts, 'color' => '#C86D51'],
            ['label' => 'Đã từ chối / hủy', 'value' => $rejectedAppts, 'color' => '#B96A62'],
        ];

        // 4. Thống kê yêu cầu thuê
        $pendingRentals = RentalRequest::where('status', 'pending')->count();
        $acceptedRentals = RentalRequest::where('status', 'accepted')->count();
        $rejectedRentals = RentalRequest::whereIn('status', ['rejected', 'cancelled'])->count();
        $completedRentals = RentalRequest::where('status', 'completed')->count();
        $totalRentals = $pendingRentals + $acceptedRentals + $rejectedRentals + $completedRentals;

        $rentalStats = [
            ['label' => 'Chờ xử lý', 'value' => $pendingRentals, 'color' => '#D5A45B'],
            ['label' => 'Đã chấp nhận', 'value' => $acceptedRentals, 'color' => '#7A8B7A'],
            ['label' => 'Đã từ chối / hủy', 'value' => $rejectedRentals, 'color' => '#B96A62'],
            ['label' => 'Đã hoàn thành', 'value' => $completedRentals, 'color' => '#C86D51'],
        ];

        // 5. Đặt cọc & Biểu đồ theo tháng
        $confirmedDepositsCount = Deposit::where('status', 'confirmed')->count();
        $monthlyDeposits = [];
        $totalDepositInPeriod = 0;

        for ($i = $period - 1; $i >= 0; $i--) {
            $monthDate = Carbon::now()->subMonths($i);
            $amount = (float) Deposit::where('status', 'confirmed')
                ->whereYear('created_at', $monthDate->year)
                ->whereMonth('created_at', $monthDate->month)
                ->sum('amount');

            $totalDepositInPeriod += $amount;
            $monthlyDeposits[] = [
                'month' => 'T' . $monthDate->format('m/y'),
                'full_month' => 'Tháng ' . $monthDate->format('m/Y'),
                'amount' => $amount,
            ];
        }

        $maxDepositAmount = max(array_column($monthlyDeposits, 'amount') ?: [1]);
        if ($maxDepositAmount <= 0) {
            $maxDepositAmount = 1;
        }

        return view('admin.statistics.index', compact(
            'period',
            'totalUsers',
            'tenantsCount',
            'landlordsCount',
            'adminsCount',
            'totalRooms',
            'availableRooms',
            'totalAppointments',
            'pendingAppts',
            'totalRentals',
            'acceptedRentals',
            'confirmedDepositsCount',
            'totalDepositInPeriod',
            'monthlyDeposits',
            'maxDepositAmount',
            'userStats',
            'roomStats',
            'appointmentStats',
            'rentalStats'
        ));
    }
}
