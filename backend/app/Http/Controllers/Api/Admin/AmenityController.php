<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Amenity;
use Illuminate\Http\Request;

class AmenityController extends Controller
{
    public function index(Request $request)
    {
        $query = Amenity::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $amenities = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $amenities,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:amenities,name',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $validated['created_at'] = now();
        $amenity = Amenity::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Thêm tiện ích thành công',
            'data' => $amenity,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $amenity = Amenity::findOrFail($id);

        $validated = $request->validate([
            'name' => "required|string|max:100|unique:amenities,name,{$id}",
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $amenity->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật tiện ích thành công',
            'data' => $amenity,
        ]);
    }

    public function destroy($id)
    {
        $amenity = Amenity::findOrFail($id);
        $amenity->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa tiện ích thành công',
        ]);
    }
}
