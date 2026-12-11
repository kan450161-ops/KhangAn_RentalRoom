<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\RentalRequest;
use Illuminate\Http\Request;

class RentalRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = RentalRequest::with([
            'room:id,title,address,landlord_id',
            'room.landlord:id,name,phone',
            'tenant:id,name,phone,email'
        ]);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->whereHas('room', function ($rq) use ($search) {
                    $rq->where('title', 'like', "%{$search}%")
                       ->orWhere('address', 'like', "%{$search}%");
                })->orWhereHas('tenant', function ($tq) use ($search) {
                    $tq->where('name', 'like', "%{$search}%");
                });
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $requests = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $requests,
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $rentalRequest = RentalRequest::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,accepted,rejected,cancelled,completed',
            'admin_note' => 'nullable|string|max:2000',
        ]);

        $rentalRequest->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật trạng thái yêu cầu thuê thành công',
            'data' => $rentalRequest->load(['room.landlord', 'tenant']),
        ]);
    }
}
