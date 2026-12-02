<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $query = Notification::with('user:id,name,email');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $notifications = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $notifications,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'nullable|string',
            'audience' => 'required|in:all,tenants,landlords',
            'user_id' => 'nullable|exists:users,id',
        ]);

        $validated['type'] = $validated['type'] ?? 'system';
        $validated['status'] = 'draft';
        $validated['is_read'] = false;
        $validated['recipient_count'] = 0;
        $validated['created_at'] = now();

        $notification = Notification::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Tạo thông báo thành công',
            'data' => $notification,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $notification = Notification::findOrFail($id);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|string',
            'audience' => 'required|in:all,tenants,landlords',
        ]);

        $notification->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật thông báo thành công',
            'data' => $notification,
        ]);
    }

    public function send($id)
    {
        $notification = Notification::findOrFail($id);
        $users = User::query();

        if ($notification->audience !== 'all') {
            $users->where('role', $notification->audience === 'tenants' ? 'tenant' : 'landlord');
        }

        $notification->update([
            'status' => 'sent',
            'recipient_count' => $users->count(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Đã ghi nhận gửi thông báo',
            'data' => $notification,
        ]);
    }

    public function destroy($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa thông báo thành công',
        ]);
    }
}
