<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomImage;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::with(['landlord:id,name,email,phone', 'images', 'amenities:id,name']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhereHas('landlord', function ($lq) use ($search) {
                      $lq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('approval_status') && $request->approval_status !== 'all') {
            $query->where('approval_status', $request->approval_status);
        }

        $rooms = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $rooms,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'landlord_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'area' => 'required|numeric|min:1',
            'address' => 'required|string|max:255',
            'province' => 'nullable|string',
            'district' => 'nullable|string',
            'ward' => 'nullable|string',
            'max_people' => 'nullable|integer|min:1',
            'status' => 'nullable|in:available,held,rented,hidden',
            'approval_status' => 'nullable|in:pending,approved,rejected',
            'rejection_reason' => 'nullable|string',
            'amenity_ids' => 'nullable|array',
            'amenity_ids.*' => 'exists:amenities,id',
            'image_url' => 'nullable|string',
        ]);

        $validated['status'] = $validated['status'] ?? 'available';
        $validated['approval_status'] = $validated['approval_status'] ?? 'approved';

        $room = Room::create($validated);

        if (!empty($validated['amenity_ids'])) {
            $room->amenities()->sync($validated['amenity_ids']);
        }

        if (!empty($validated['image_url'])) {
            RoomImage::create([
                'room_id' => $room->id,
                'image_url' => $validated['image_url'],
                'is_thumbnail' => true,
                'created_at' => now(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Thêm phòng trọ thành công',
            'data' => $room->load(['landlord', 'images', 'amenities']),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $room = Room::findOrFail($id);

        $validated = $request->validate([
            'landlord_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'area' => 'required|numeric|min:1',
            'address' => 'required|string|max:255',
            'province' => 'nullable|string',
            'district' => 'nullable|string',
            'ward' => 'nullable|string',
            'max_people' => 'nullable|integer|min:1',
            'status' => 'nullable|in:available,held,rented,hidden',
            'approval_status' => 'nullable|in:pending,approved,rejected',
            'rejection_reason' => 'nullable|string',
            'amenity_ids' => 'nullable|array',
            'amenity_ids.*' => 'exists:amenities,id',
            'image_url' => 'nullable|string',
        ]);

        $room->update($validated);

        if (isset($validated['amenity_ids'])) {
            $room->amenities()->sync($validated['amenity_ids']);
        }

        if (!empty($validated['image_url'])) {
            $room->images()->delete();
            RoomImage::create([
                'room_id' => $room->id,
                'image_url' => $validated['image_url'],
                'is_thumbnail' => true,
                'created_at' => now(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật phòng trọ thành công',
            'data' => $room->load(['landlord', 'images', 'amenities']),
        ]);
    }

    public function approve($id)
    {
        $room = Room::findOrFail($id);
        $room->approval_status = 'approved';
        $room->status = 'available';
        $room->save();

        return response()->json([
            'success' => true,
            'message' => 'Phê duyệt tin đăng thành công',
            'data' => $room->load(['landlord', 'images']),
        ]);
    }

    public function reject(Request $request, $id)
    {
        $room = Room::findOrFail($id);
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:2000',
        ]);

        $room->approval_status = 'rejected';
        $room->status = 'hidden';
        $room->rejection_reason = $validated['rejection_reason'];
        $room->save();

        return response()->json([
            'success' => true,
            'message' => 'Từ chối tin đăng thành công',
            'data' => $room->load(['landlord', 'images']),
        ]);
    }

    public function destroy($id)
    {
        $room = Room::findOrFail($id);
        $room->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa phòng trọ thành công',
        ]);
    }
}
