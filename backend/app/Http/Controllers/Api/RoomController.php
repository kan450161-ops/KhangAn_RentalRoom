<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomImage;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::query()
            ->with([
                'landlord:id,name,phone,email',
                'images',
                'amenities:id,name',
            ])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            // Chỉ hiển thị phòng đã duyệt và đang còn trống
            ->where('approval_status', 'approved')
            ->where('status', 'available');

        // 1. Tìm kiếm theo từ khóa
        if ($request->filled('keyword')) {
            $keyword = trim($request->input('keyword'));
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%")
                    ->orWhere('address', 'like', "%{$keyword}%")
                    ->orWhere('province', 'like', "%{$keyword}%")
                    ->orWhere('district', 'like', "%{$keyword}%")
                    ->orWhere('ward', 'like', "%{$keyword}%");
            });
        }

        // 2. Lọc theo tỉnh / huyện / xã
        if ($request->filled('province')) {
            $query->where('province', 'like', '%' . trim($request->input('province')) . '%');
        }
        if ($request->filled('district')) {
            $query->where('district', 'like', '%' . trim($request->input('district')) . '%');
        }
        if ($request->filled('ward')) {
            $query->where('ward', 'like', '%' . trim($request->input('ward')) . '%');
        }

        // 3. Lọc theo giá & diện tích & số người
        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float) $request->input('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float) $request->input('max_price'));
        }
        if ($request->filled('min_area')) {
            $query->where('area', '>=', (float) $request->input('min_area'));
        }
        if ($request->filled('max_area')) {
            $query->where('area', '<=', (float) $request->input('max_area'));
        }
        if ($request->filled('max_people')) {
            $query->where('max_people', '>=', (int) $request->input('max_people'));
        }

        // 4. Lọc theo tiện ích (amenities[])
        if ($request->filled('amenities')) {
            $amenityIds = array_filter((array) $request->input('amenities'));
            foreach ($amenityIds as $amenityId) {
                $query->whereHas('amenities', function ($aq) use ($amenityId) {
                    $aq->where('amenities.id', (int) $amenityId);
                });
            }
        }

        // 5. Lọc theo điểm đánh giá tối thiểu (min_rating)
        if ($request->filled('min_rating')) {
            $minRating = (float) $request->input('min_rating');
            $query->having('reviews_avg_rating', '>=', $minRating);
        }

        // 6. Tìm theo vị trí & bán kính GPS (Haversine, đơn vị km)
        $hasGps = $request->filled('latitude') && $request->filled('longitude');
        if ($hasGps) {
            $lat = (float) $request->input('latitude');
            $lng = (float) $request->input('longitude');
            $radius = (float) $request->input('radius', 5);

            $haversine = "(6371 * acos(LEAST(1.0, GREATEST(-1.0, cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude))))))";

            $query->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->selectRaw("rooms.*, {$haversine} AS distance", [$lat, $lng, $lat])
                ->having('distance', '<=', $radius);
        }

        // 7. Sắp xếp kết quả
        $sortBy = $request->input('sort_by', $hasGps ? 'distance_asc' : 'newest');
        switch ($sortBy) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'rating_desc':
                $query->orderByDesc('reviews_avg_rating');
                break;
            case 'distance_asc':
                if ($hasGps) {
                    $query->orderBy('distance', 'asc');
                } else {
                    $query->orderByDesc('id');
                }
                break;
            default:
                $query->orderByDesc('id');
                break;
        }

        $perPage = min(max((int) $request->input('per_page', 10), 1), 50);
        $rooms = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Tìm kiếm phòng trọ thành công.',
            'data' => $rooms,
        ], 200);
    }

    public function show($id, Request $request)
    {
        $room = Room::with([
            'landlord:id,name,phone,email',
            'images',
            'amenities:id,name,description',
            'reviews.user:id,name,avatar',
        ])->find($id);

        if (!$room) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy phòng trọ.',
            ], 404);
        }

        $user = $request->user();
        if ($user->role !== 'admin' && (int) $room->landlord_id !== (int) $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền chỉnh sửa phòng trọ của người khác.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Lấy chi tiết phòng trọ thành công.',
            'data' => $room,
        ], 200);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'landlord_id' => $user->role === 'admin' ? 'required|exists:users,id' : 'nullable|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:1',
            'area' => 'required|numeric|min:1',
            'address' => 'required|string|max:255',
            'province' => 'nullable|string|max:100',
            'district' => 'nullable|string|max:100',
            'ward' => 'nullable|string|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'max_people' => 'nullable|integer|min:1',
            'amenity_ids' => 'nullable|array',
            'amenity_ids.*' => 'exists:amenities,id',
            'image_url' => 'nullable|string|max:500',
        ]);

        $room = Room::create([
            'landlord_id' => $user->role === 'admin' ? $validated['landlord_id'] : $user->id,
            'title' => trim($validated['title']),
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'area' => $validated['area'],
            'address' => trim($validated['address']),
            'province' => $validated['province'] ?? null,
            'district' => $validated['district'] ?? null,
            'ward' => $validated['ward'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'max_people' => $validated['max_people'] ?? 1,
            'status' => 'available',
            'approval_status' => 'pending',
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

        return response()->json([
            'success' => true,
            'message' => 'Thêm phòng trọ thành công.',
            'data' => $room->load(['landlord:id,name,phone', 'images', 'amenities:id,name']),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $room = Room::find($id);

        if (!$room) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy phòng trọ.',
            ], 404);
        }

        $user = $request->user();
        if ($user->role !== 'admin' && (int) $room->landlord_id !== (int) $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền chỉnh sửa phòng trọ của người khác.',
            ], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:1',
            'area' => 'sometimes|required|numeric|min:1',
            'address' => 'sometimes|required|string|max:255',
            'province' => 'nullable|string|max:100',
            'district' => 'nullable|string|max:100',
            'ward' => 'nullable|string|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'max_people' => 'nullable|integer|min:1',
            'status' => 'nullable|in:available,held,rented,hidden',
            'amenity_ids' => 'nullable|array',
            'amenity_ids.*' => 'exists:amenities,id',
            'image_url' => 'nullable|string|max:500',
        ]);

        $room->update($validated);

        if (isset($validated['amenity_ids'])) {
            $room->amenities()->sync($validated['amenity_ids']);
        }

        if (!empty($validated['image_url'])) {
            $room->images()->where('is_thumbnail', true)->delete();
            RoomImage::create([
                'room_id' => $room->id,
                'image_url' => trim($validated['image_url']),
                'is_thumbnail' => true,
                'created_at' => now(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật phòng trọ thành công.',
            'data' => $room->load(['landlord:id,name,phone', 'images', 'amenities:id,name']),
        ], 200);
    }

    public function destroy(Request $request, $id)
    {
        $room = Room::find($id);

        if (!$room) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy phòng trọ.',
            ], 404);
        }

        $user = $request->user();
        if ($user->role !== 'admin' && (int) $room->landlord_id !== (int) $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền xóa phòng trọ của người khác.',
            ], 403);
        }

        $user = $request->user();
        if ($user->role !== 'admin' && (int) $room->landlord_id !== (int) $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền chỉnh sửa phòng trọ của người khác.',
            ], 403);
        }

        $room->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa phòng trọ thành công.',
        ], 200);
    }
}
