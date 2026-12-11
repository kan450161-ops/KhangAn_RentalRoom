<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $totalReviews = Review::count();
        $positiveReviews = Review::where('rating', '>=', 4)->count();
        $lowRatingReviews = Review::where('rating', '<=', 3)->count();
        $averageRating = $totalReviews > 0 ? round((float) Review::avg('rating'), 1) : 0;

        $query = Review::with([
            'room:id,title,landlord_id',
            'room.landlord:id,name',
            'user:id,name',
        ]);

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('comment', 'like', "%{$search}%")
                    ->orWhereHas('room', function ($rq) use ($search) {
                        $rq->where('title', 'like', "%{$search}%")
                            ->orWhereHas('landlord', function ($lq) use ($search) {
                                $lq->where('name', 'like', "%{$search}%");
                            });
                    })->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('rating') && $request->input('rating') !== 'all') {
            $query->where('rating', (int) $request->input('rating'));
        }

        $reviews = $query->orderByDesc('id')->get();

        return view('admin.reviews.index', compact(
            'reviews',
            'totalReviews',
            'positiveReviews',
            'lowRatingReviews',
            'averageRating'
        ));
    }

    public function destroy(Review $review)
    {
        $code = 'DG-' . str_pad((string) $review->id, 4, '0', STR_PAD_LEFT);
        $review->delete();

        return redirect()->route('admin.reviews.index')
            ->with('success', "Đã xóa đánh giá {$code} khỏi hệ thống.");
    }
}
