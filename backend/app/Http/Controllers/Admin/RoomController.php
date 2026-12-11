<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Amenity;
use App\Models\Room;
use App\Models\RoomImage;
use App\Models\User;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $totalRooms = Room::count();
        $availableRooms = Room::where('status', 'available')->count();
        $rentedRooms = Room::where('status', 'rented')->count();
        $pendingRooms = Room::where('approval_status', 'pending')->count();

        $query = Room::with(['landlord:id,name,phone', 'images', 'amenities:id,name']);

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
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('approval_status') && $request->input('approval_status') !== 'all') {
            $query->where('approval_status', $request->input('approval_status'));
        }

        $rooms = $query->orderByDesc('id')->get();
        $landlords = User::whereIn('role', ['landlord', 'admin'])->orderBy('name')->get(['id', 'name', 'phone']);
        $amenities = Amenity::orderBy('name')->get(['id', 'name']);

        return view('admin.rooms.index', compact(
            'rooms',
            'landlords',
            'amenities',
            'totalRooms',
            'availableRooms',
            'rentedRooms',
            'pendingRooms'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'landlord_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'province' => 'nullable|string|max:100',
            'district' => 'nullable|string|max:100',
            'ward' => 'nullable|string|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'price' => 'required|numeric|min:1',
            'area' => 'required|numeric|min:1',
            'max_people' => 'required|integer|min:1',
            'status' => 'required|in:available,held,rented,hidden',
            'approval_status' => 'required|in:pending,approved,rejected',
            'description' => 'nullable|string',
            'image_url' => 'nullable|string|max:500',
            'amenity_ids' => 'nullable|array',
            'amenity_ids.*' => 'exists:amenities,id',
        ]);

        // Ràng buộc nghiệp vụ: Phòng chưa duyệt không được để trạng thái công khai
        $status = $validated['approval_status'] !== 'approved' ? 'hidden' : $validated['status'];

        $room = Room::create([
            'landlord_id' => $validated['landlord_id'],
            'title' => trim($validated['title']),
            'address' => trim($validated['address']),
            'province' => $validated['province'] ?? null,
            'district' => $validated['district'] ?? null,
            'ward' => $validated['ward'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'price' => $validated['price'],
            'area' => $validated['area'],
            'max_people' => $validated['max_people'],
            'status' => $status,
            'approval_status' => $validated['approval_status'],
            'description' => $validated['description'] ?? null,
        ]);

        if (!empty($validated['amenity_ids'])) {
            $room->amenities()->sync($validated['amenity_ids']);
        }

        if (!empty($validated['image_url'])) {
            RoomImage::create([
                'room_id' => $room->id,
                'image_url' => trim($validated['image_url']),
                'is_thumbnail' => true,
                'created_at' => now(),
            ]);
        }

        return redirect()->route('admin.rooms.index')
            ->with('success', "Thêm phòng trọ \"{$room->title}\" thành công.");
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'landlord_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'province' => 'nullable|string|max:100',
            'district' => 'nullable|string|max:100',
            'ward' => 'nullable|string|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'price' => 'required|numeric|min:1',
            'area' => 'required|numeric|min:1',
            'max_people' => 'required|integer|min:1',
            'status' => 'required|in:available,held,rented,hidden',
            'approval_status' => 'required|in:pending,approved,rejected',
            'description' => 'nullable|string',
            'image_url' => 'nullable|string|max:500',
            'amenity_ids' => 'nullable|array',
            'amenity_ids.*' => 'exists:amenities,id',
        ]);

        $status = $validated['approval_status'] !== 'approved' ? 'hidden' : $validated['status'];

        $room->update([
            'landlord_id' => $validated['landlord_id'],
            'title' => trim($validated['title']),
            'address' => trim($validated['address']),
            'province' => $validated['province'] ?? null,
            'district' => $validated['district'] ?? null,
            'ward' => $validated['ward'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'price' => $validated['price'],
            'area' => $validated['area'],
            'max_people' => $validated['max_people'],
            'status' => $status,
            'approval_status' => $validated['approval_status'],
            'description' => $validated['description'] ?? null,
        ]);

        $room->amenities()->sync($validated['amenity_ids'] ?? []);

        if (isset($validated['image_url']) && trim($validated['image_url']) !== '') {
            $room->images()->where('is_thumbnail', true)->delete();
            RoomImage::create([
                'room_id' => $room->id,
                'image_url' => trim($validated['image_url']),
                'is_thumbnail' => true,
                'created_at' => now(),
            ]);
        }

        return redirect()->route('admin.rooms.index')
            ->with('success', "Cập nhật phòng trọ \"{$room->title}\" thành công.");
    }

    public function destroy(Room $room)
    {
        $title = $room->title;
        $room->delete();

        return redirect()->route('admin.rooms.index')
            ->with('success', "Đã xóa phòng trọ \"{$title}\".");
    }
}
