<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with([
            'room:id,title,address,landlord_id',
            'room.landlord:id,name',
            'user:id,name,email,avatar'
        ]);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('comment', 'like', "%{$search}%")
                  ->orWhereHas('room', function ($rq) use ($search) {
                      $rq->where('title', 'like', "%{$search}%");
                  })->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('rating') && $request->rating !== 'all') {
            $query->where('rating', $request->rating);
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $reviews = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $reviews,
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $review = Review::findOrFail($id);
        $validated = $request->validate([
            'status' => 'required|in:visible,hidden',
        ]);

        $review->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật trạng thái đánh giá thành công',
            'data' => $review,
        ]);
    }

    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $review->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa đánh giá thành công',
        ]);
    }
}
