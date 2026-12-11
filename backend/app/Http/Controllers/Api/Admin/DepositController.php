<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Deposit;
use Illuminate\Http\Request;

class DepositController extends Controller
{
    public function index(Request $request)
    {
        $query = Deposit::with([
            'rentalRequest.room:id,title,address,landlord_id',
            'rentalRequest.room.landlord:id,name,phone',
            'rentalRequest.tenant:id,name,phone,email'
        ]);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('transaction_code', 'like', "%{$search}%")
                  ->orWhereHas('rentalRequest.room', function ($rq) use ($search) {
                      $rq->where('title', 'like', "%{$search}%");
                  })->orWhereHas('rentalRequest.tenant', function ($tq) use ($search) {
                      $tq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $deposits = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $deposits,
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $deposit = Deposit::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,refunded',
            'admin_note' => 'nullable|string|max:2000',
        ]);

        $updateData = [
            'status' => $validated['status'],
            'admin_note' => $validated['admin_note'] ?? null,
        ];
        if ($validated['status'] === 'confirmed') {
            $updateData['confirmed_at'] = now();
            // Optional: update room status to held
            if ($deposit->rentalRequest && $deposit->rentalRequest->room) {
                $deposit->rentalRequest->room->update(['status' => 'held']);
            }
        }

        $deposit->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật trạng thái đặt cọc thành công',
            'data' => $deposit->load(['rentalRequest.room', 'rentalRequest.tenant']),
        ]);
    }
}
