<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Models\RentalRequest;
use App\Models\Room;
use App\Models\User;
use App\Models\ViewingAppointment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalTenants = User::where('role', 'tenant')->count();
        $totalLandlords = User::where('role', 'landlord')->count();

        $totalRooms = Room::count();
        $availableRooms = Room::where('status', 'available')->count();
        $heldRooms = Room::where('status', 'held')->count();
        $rentedRooms = Room::where('status', 'rented')->count();

        $pendingApprovals = Room::where('approval_status', 'pending')->count();
        $approvedApprovals = Room::where('approval_status', 'approved')->count();
        $rejectedApprovals = Room::where('approval_status', 'rejected')->count();

        $newAppointments = ViewingAppointment::where('status', 'pending')->count();
        $newRentalRequests = RentalRequest::where('status', 'pending')->count();
        $totalDepositAmount = Deposit::where('status', 'confirmed')->sum('amount');

        $recentRooms = Room::with('images')
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        $recentUsers = User::orderBy('id', 'desc')
            ->take(5)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'counts' => [
                    'users' => $totalUsers,
                    'tenants' => $totalTenants,
                    'landlords' => $totalLandlords,
                    'rooms' => $totalRooms,
                    'available_rooms' => $availableRooms,
                    'held_rooms' => $heldRooms,
                    'rented_rooms' => $rentedRooms,
                    'pending_approvals' => $pendingApprovals,
                    'approved_approvals' => $approvedApprovals,
                    'rejected_approvals' => $rejectedApprovals,
                    'new_appointments' => $newAppointments,
                    'new_rental_requests' => $newRentalRequests,
                    'total_deposit_amount' => $totalDepositAmount,
                ],
                'recent_rooms' => $recentRooms,
                'recent_users' => $recentUsers,
            ],
        ]);
    }
}
