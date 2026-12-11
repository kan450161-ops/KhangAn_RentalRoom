<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomApprovalController extends Controller
{
    public function index(Request $request)
    {
        $totalListings = Room::count();
        $pendingCount = Room::where('approval_status', 'pending')->count();
        $approvedCount = Room::where('approval_status', 'approved')->count();
        $rejectedCount = Room::where('approval_status', 'rejected')->count();

        $query = Room::with(['landlord:id,name,phone', 'images']);

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhereHas('landlord', function ($lq) use ($search) {
                        $lq->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status') && $request->input('status') !== 'all') {
            $query->where('approval_status', $request->input('status'));
        }

        $listings = $query
            ->orderByRaw("FIELD(approval_status, 'pending', 'approved', 'rejected')")
            ->orderByDesc('id')
            ->get();

        return view('admin.room-approvals.index', compact(
            'listings',
            'totalListings',
            'pendingCount',
            'approvedCount',
            'rejectedCount'
        ));
    }

    public function approve(Room $room)
    {
        $room->update([
            'approval_status' => 'approved',
            'status' => 'available',
        ]);

        Notification::create([
            'user_id' => $room->landlord_id,
            'title' => 'Tin đăng phòng đã được phê duyệt',
            'message' => "Tin đăng \"{$room->title}\" đã được quản trị viên phê duyệt và hiển thị công khai.",
            'type' => 'room',
            'is_read' => false,
            'created_at' => now(),
        ]);

        return redirect()->back()
            ->with('success', "Đã phê duyệt tin đăng \"{$room->title}\" và gửi thông báo tới chủ trọ.");
    }

    public function reject(Request $request, Room $room)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|min:5',
        ], [
            'rejection_reason.required' => 'Vui lòng nhập lý do từ chối tin đăng.',
            'rejection_reason.min' => 'Lý do từ chối phải có ít nhất 5 ký tự.',
        ]);

        $room->update([
            'approval_status' => 'rejected',
            'status' => 'hidden',
        ]);

        Notification::create([
            'user_id' => $room->landlord_id,
            'title' => 'Tin đăng phòng bị từ chối',
            'message' => "Tin đăng \"{$room->title}\" chưa đạt yêu cầu kiểm duyệt. Lý do: " . trim($validated['rejection_reason']),
            'type' => 'room',
            'is_read' => false,
            'created_at' => now(),
        ]);

        return redirect()->back()
            ->with('success', "Đã từ chối tin đăng \"{$room->title}\" và gửi lý do tới chủ trọ.");
    }
}
