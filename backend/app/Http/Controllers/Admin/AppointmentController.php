<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ViewingAppointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $totalAppointments = ViewingAppointment::count();
        $pendingCount = ViewingAppointment::where('status', 'pending')->count();
        $confirmedCount = ViewingAppointment::where('status', 'confirmed')->count();
        $completedCount = ViewingAppointment::where('status', 'completed')->count();

        $query = ViewingAppointment::with([
            'room:id,title,address,landlord_id',
            'room.landlord:id,name,phone',
            'tenant:id,name,phone',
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

        $appointments = $query->orderByDesc('id')->get();

        return view('admin.appointments.index', compact(
            'appointments',
            'totalAppointments',
            'pendingCount',
            'confirmedCount',
            'completedCount'
        ));
    }

    public function updateStatus(Request $request, ViewingAppointment $appointment)
    {
        $validated = $request->validate([
            'status' => 'required|in:confirmed,rejected,cancelled,completed',
            'landlord_note' => 'nullable|string',
        ]);

        $nextStatus = $validated['status'];

        $defaultNotes = [
            'confirmed' => 'Lịch hẹn đã được xác nhận.',
            'rejected' => 'Lịch hẹn đã bị từ chối bởi quản trị viên.',
            'cancelled' => 'Lịch hẹn đã bị hủy bởi quản trị viên.',
            'completed' => 'Lịch hẹn đã được đánh dấu hoàn thành.',
        ];

        $statusLabels = [
            'confirmed' => 'xác nhận',
            'rejected' => 'từ chối',
            'cancelled' => 'hủy',
            'completed' => 'hoàn thành',
        ];

        $appointment->update([
            'status' => $nextStatus,
            'landlord_note' => $validated['landlord_note'] ?: ($defaultNotes[$nextStatus] ?? $appointment->landlord_note),
        ]);

        return redirect()->back()
            ->with('success', "Đã {$statusLabels[$nextStatus]} lịch hẹn LH-" . str_pad((string) $appointment->id, 4, '0', STR_PAD_LEFT) . '.');
    }
}
