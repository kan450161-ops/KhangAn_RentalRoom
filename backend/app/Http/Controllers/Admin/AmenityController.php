<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Amenity;
use Illuminate\Http\Request;

class AmenityController extends Controller
{
    public function index(Request $request)
    {
        $totalAmenities = Amenity::count();
        $usedAmenitiesCount = Amenity::has('rooms')->count();
        $unusedAmenitiesCount = Amenity::doesntHave('rooms')->count();

        $query = Amenity::withCount('rooms');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('usage') && $request->input('usage') !== 'all') {
            if ($request->input('usage') === 'used') {
                $query->has('rooms');
            } elseif ($request->input('usage') === 'unused') {
                $query->doesntHave('rooms');
            }
        }

        $amenities = $query->orderByDesc('id')->get();

        return view('admin.amenities.index', compact(
            'amenities',
            'totalAmenities',
            'usedAmenitiesCount',
            'unusedAmenitiesCount'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:amenities,name',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'Vui lòng nhập tên tiện ích.',
            'name.unique' => 'Tiện ích này đã tồn tại trên hệ thống.',
        ]);

        Amenity::create([
            'name' => trim($validated['name']),
            'description' => isset($validated['description']) ? trim($validated['description']) : null,
            'created_at' => now(),
        ]);

        return redirect()->route('admin.amenities.index')
            ->with('success', 'Thêm tiện ích thành công.');
    }

    public function update(Request $request, Amenity $amenity)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:amenities,name,' . $amenity->id,
            'description' => 'nullable|string',
        ], [
            'name.required' => 'Vui lòng nhập tên tiện ích.',
            'name.unique' => 'Tiện ích này đã tồn tại trên hệ thống.',
        ]);

        $amenity->update([
            'name' => trim($validated['name']),
            'description' => isset($validated['description']) ? trim($validated['description']) : null,
        ]);

        return redirect()->route('admin.amenities.index')
            ->with('success', "Cập nhật tiện ích \"{$amenity->name}\" thành công.");
    }

    public function destroy(Amenity $amenity)
    {
        $name = $amenity->name;
        $amenity->delete();

        return redirect()->route('admin.amenities.index')
            ->with('success', "Đã xóa tiện ích \"{$name}\".");
    }
}
