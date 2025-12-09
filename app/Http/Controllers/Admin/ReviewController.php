<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with(['booking', 'patient', 'resourcePerson']);

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        } else {
            // Default to pending reviews
            $query->where('status', 'pending');
        }

        $reviews = $query->orderBy('created_at', 'desc')->paginate(20);

        $pendingCount = Review::where('status', 'pending')->count();
        $publishedCount = Review::where('status', 'published')->count();
        $hiddenCount = Review::where('status', 'hidden')->count();

        return view('admin.reviews.index', compact('reviews', 'pendingCount', 'publishedCount', 'hiddenCount'));
    }

    public function publish(Review $review)
    {
        $review->update([
            'status' => 'published',
            'published_at' => now(),
            'moderated_by' => Auth::id(),
        ]);

        return back()->with('success', 'Review published successfully.');
    }

    public function hide(Review $review)
    {
        $review->update([
            'status' => 'hidden',
            'moderated_by' => Auth::id(),
        ]);

        return back()->with('success', 'Review hidden successfully.');
    }
}
