<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\RentalRequest;
use Illuminate\Http\Request;

class RentalRequestController extends Controller
{
    public function index(Request $request)
    {
        $totalRequests = RentalRequest::count();
        $pendingCount = RentalRequest::where('status', 'pending')->count();
        $acceptedCount = RentalRequest::where('status', 'accepted')->count();
        $completedCount = RentalRequest::where('status', 'completed')->count();

        $query = RentalRequest::with([
            'room:id,title,address,landlord_id,status',
            'room.landlord:id,name,phone',
            'tenant:id,name,phone',
            'appointment:id,appointment_date',
        ]);

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->whereHas('room', function ($rq) use ($search) {
                    $rq->where('title', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%")
                        ->orWhereHas('landlord', function ($lq) use ($search) {
                            $lq->where('name', 'like', "%{$search}%");
                        });
                })->orWhereHas('tenant', function ($tq) use ($search) {
                    $tq->where('name', 'like', "%{$search}%");
                });
            });
        }

        if ($request->filled('status') && $request->input('status') !== 'all') {
            $query->where('status', $request->input('status'));
        }

        $requests = $query->orderByDesc('id')->get();

        return view('admin.rental-requests.index', compact(
            'requests',
            'totalRequests',
            'pendingCount',
            'acceptedCount',
            'completedCount'
        ));
    }

    public function updateStatus(Request $request, RentalRequest $rentalRequest)
    {
        $validated = $request->validate([
            'status' => 'required|in:accepted,rejected,cancelled,completed',
        ]);

        $nextStatus = $validated['status'];
        $rentalRequest->update(['status' => $nextStatus]);

        // Đồng bộ trạng thái phòng khi hoàn tất thuê
        if ($nextStatus === 'completed' && $rentalRequest->room) {
            $rentalRequest->room->update(['status' => 'rented']);
        }

        $statusLabels = [
            'accepted' => 'chấp nhận',
            'rejected' => 'từ chối',
            'cancelled' => 'hủy',
            'completed' => 'hoàn thành',
        ];

        $notificationMessages = [
            'accepted' => 'Yêu cầu thuê phòng của bạn đã được chấp nhận. Bạn có thể tiến hành đặt cọc giữ phòng.',
            'rejected' => 'Yêu cầu thuê phòng của bạn đã bị từ chối.',
            'cancelled' => 'Yêu cầu thuê phòng của bạn đã bị hủy.',
            'completed' => 'Quá trình thuê phòng của bạn đã hoàn tất.',
        ];

        Notification::create([
            'user_id' => $rentalRequest->tenant_id,
            'title' => 'Cập nhật yêu cầu thuê phòng',
            'message' => $notificationMessages[$nextStatus],
            'type' => 'rental',
            'is_read' => false,
            'created_at' => now(),
        ]);

        $code = 'YT-' . str_pad((string) $rentalRequest->id, 4, '0', STR_PAD_LEFT);

        return redirect()->back()
            ->with('success', "Đã {$statusLabels[$nextStatus]} yêu cầu thuê {$code}.");
    }
}
