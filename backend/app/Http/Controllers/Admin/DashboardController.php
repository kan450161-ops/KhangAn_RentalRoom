<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Models\RentalRequest;
use App\Models\Review;
use App\Models\Room;
use App\Models\User;
use App\Models\ViewingAppointment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalRooms = Room::count();
        $newAppointments = ViewingAppointment::where('status', 'pending')->count();
        $totalRentalRequests = RentalRequest::count();

        // Trạng thái tin đăng
        $approvedRooms = Room::where('approval_status', 'approved')->count();
        $pendingRooms = Room::where('approval_status', 'pending')->count();
        $rejectedRooms = Room::where('approval_status', 'rejected')->count();

        $approvalStats = [
            [
                'label' => 'Đã duyệt',
                'value' => $approvedRooms,
                'percent' => $totalRooms > 0 ? round(($approvedRooms / $totalRooms) * 100) : 0,
                'color' => '#7A8B7A',
            ],
            [
                'label' => 'Chờ duyệt',
                'value' => $pendingRooms,
                'percent' => $totalRooms > 0 ? round(($pendingRooms / $totalRooms) * 100) : 0,
                'color' => '#C69A54',
            ],
            [
                'label' => 'Bị từ chối',
                'value' => $rejectedRooms,
                'percent' => $totalRooms > 0 ? round(($rejectedRooms / $totalRooms) * 100) : 0,
                'color' => '#C86D51',
            ],
        ];

        // Chỉ số tổng hợp nhanh cho khối Hoạt động nền tảng
        $platformMetrics = [
            'availableRooms' => Room::where('status', 'available')->count(),
            'heldRooms' => Room::where('status', 'held')->count(),
            'confirmedDepositsAmount' => Deposit::where('status', 'confirmed')->sum('amount'),
            'avgRating' => round((float) Review::avg('rating'), 1),
        ];

        // Phòng trọ mới đăng & Người dùng mới
        $recentRooms = Room::with('images')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        $recentUsers = User::orderByDesc('id')
            ->take(5)
            ->get();

        return view('admin.dashboard.index', compact(
            'totalUsers',
            'totalRooms',
            'newAppointments',
            'totalRentalRequests',
            'approvalStats',
            'platformMetrics',
            'recentRooms',
            'recentUsers'
        ));
    }
}
