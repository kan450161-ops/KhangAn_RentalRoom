<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Models\Notification;
use Illuminate\Http\Request;

class DepositController extends Controller
{
    public function index(Request $request)
    {
        $totalDeposits = Deposit::count();
        $pendingCount = Deposit::where('status', 'pending')->count();
        $confirmedCount = Deposit::where('status', 'confirmed')->count();
        $cancelledCount = Deposit::whereIn('status', ['cancelled', 'refunded'])->count();
        $totalConfirmedAmount = Deposit::where('status', 'confirmed')->sum('amount');

        $query = Deposit::with([
            'rentalRequest.room:id,title,address,landlord_id,status',
            'rentalRequest.room.landlord:id,name,phone',
            'rentalRequest.tenant:id,name,phone',
        ]);

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('transaction_code', 'like', "%{$search}%")
                    ->orWhereHas('rentalRequest.room', function ($rq) use ($search) {
                        $rq->where('title', 'like', "%{$search}%")
                            ->orWhereHas('landlord', function ($lq) use ($search) {
                                $lq->where('name', 'like', "%{$search}%");
                            });
                    })->orWhereHas('rentalRequest.tenant', function ($tq) use ($search) {
                        $tq->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status') && $request->input('status') !== 'all') {
            $query->where('status', $request->input('status'));
        }

        $deposits = $query->orderByDesc('id')->get();

        return view('admin.deposits.index', compact(
            'deposits',
            'totalDeposits',
            'pendingCount',
            'confirmedCount',
            'cancelledCount',
            'totalConfirmedAmount'
        ));
    }

    public function updateStatus(Request $request, Deposit $deposit)
    {
        $validated = $request->validate([
            'status' => 'required|in:confirmed,cancelled,refunded',
        ]);

        $nextStatus = $validated['status'];

        $updateData = ['status' => $nextStatus];
        if ($nextStatus === 'confirmed') {
            $updateData['confirmed_at'] = now();
        }

        $deposit->update($updateData);

        $rentalRequest = $deposit->rentalRequest;
        if ($rentalRequest && $rentalRequest->room) {
            if ($nextStatus === 'confirmed') {
                $rentalRequest->room->update(['status' => 'held']);
            } elseif (in_array($nextStatus, ['cancelled', 'refunded']) && $rentalRequest->room->status === 'held') {
                $rentalRequest->room->update(['status' => 'available']);
            }
        }

        if ($rentalRequest && $rentalRequest->tenant_id) {
            $messages = [
                'confirmed' => 'Khoản đặt cọc của bạn đã được xác nhận. Phòng đã được giữ cho bạn.',
                'cancelled' => 'Khoản đặt cọc của bạn đã bị hủy.',
                'refunded' => 'Khoản đặt cọc của bạn đã được hoàn trả.',
            ];

            Notification::create([
                'user_id' => $rentalRequest->tenant_id,
                'title' => 'Cập nhật trạng thái đặt cọc',
                'message' => $messages[$nextStatus],
                'type' => 'deposit',
                'is_read' => false,
                'created_at' => now(),
            ]);
        }

        $statusLabels = [
            'confirmed' => 'xác nhận',
            'cancelled' => 'hủy',
            'refunded' => 'hoàn tiền',
        ];
        $code = 'DC-' . str_pad((string) $deposit->id, 4, '0', STR_PAD_LEFT);

        return redirect()->back()
            ->with('success', "Đã {$statusLabels[$nextStatus]} khoản đặt cọc {$code}.");
    }
}
