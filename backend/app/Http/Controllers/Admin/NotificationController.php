<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $totalNotifications = Notification::count();
        $unreadCount = Notification::where('is_read', false)->count();
        $readCount = Notification::where('is_read', true)->count();

        $query = Notification::with('user:id,name,email,role');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('type') && $request->input('type') !== 'all') {
            $query->where('type', $request->input('type'));
        }

        if ($request->filled('read_status') && $request->input('read_status') !== 'all') {
            $query->where('is_read', $request->input('read_status') === 'read');
        }

        $notifications = $query->orderByDesc('id')->get();
        $users = User::where('status', 'active')->orderBy('name')->get(['id', 'name', 'role']);

        return view('admin.notifications.index', compact(
            'notifications',
            'users',
            'totalNotifications',
            'unreadCount',
            'readCount'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'type' => 'required|in:system,room,appointment,rental,deposit',
            'audience' => 'required|string',
            'message' => 'required|string|max:1000',
        ], [
            'title.required' => 'Vui lòng nhập tiêu đề thông báo.',
            'message.required' => 'Vui lòng nhập nội dung thông báo.',
        ]);

        $audience = $validated['audience'];
        $now = now();
        $recipientIds = [];

        if ($audience === 'all') {
            $recipientIds = User::where('status', 'active')->pluck('id')->all();
        } elseif ($audience === 'tenants') {
            $recipientIds = User::where('role', 'tenant')->where('status', 'active')->pluck('id')->all();
        } elseif ($audience === 'landlords') {
            $recipientIds = User::where('role', 'landlord')->where('status', 'active')->pluck('id')->all();
        } elseif (str_starts_with($audience, 'user:')) {
            $userId = (int) str_replace('user:', '', $audience);
            if (User::where('id', $userId)->exists()) {
                $recipientIds = [$userId];
            }
        }

        if (empty($recipientIds)) {
            return redirect()->back()->withErrors(['audience' => 'Không tìm thấy người nhận phù hợp.']);
        }

        foreach ($recipientIds as $userId) {
            Notification::create([
                'user_id' => $userId,
                'title' => trim($validated['title']),
                'message' => trim($validated['message']),
                'type' => $validated['type'],
                'is_read' => false,
                'created_at' => $now,
            ]);
        }

        $count = count($recipientIds);

        return redirect()->route('admin.notifications.index')
            ->with('success', "Đã gửi thông báo thành công tới {$count} người dùng.");
    }

    public function destroy(Notification $notification)
    {
        $code = 'TB-' . str_pad((string) $notification->id, 4, '0', STR_PAD_LEFT);
        $notification->delete();

        return redirect()->route('admin.notifications.index')
            ->with('success', "Đã xóa thông báo {$code}.");
    }
}
