<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\ViewingAppointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = ViewingAppointment::with([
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

        $appointments = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $appointments,
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $appointment = ViewingAppointment::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,rejected,cancelled,completed',
            'landlord_note' => 'nullable|string',
        ]);

        $appointment->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật trạng thái lịch hẹn thành công',
            'data' => $appointment->load(['room.landlord', 'tenant']),
        ]);
    }
}
