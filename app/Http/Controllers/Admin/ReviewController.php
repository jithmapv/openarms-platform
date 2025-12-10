<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Services\ReviewService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    use AuthorizesRequests;
    public function __construct(
        private ReviewService $reviewService
    ) {}

    /**
     * Display a listing of reviews
     */
    public function index(Request $request): View
    {
        $query = Review::with(['patient', 'resourcePerson', 'booking', 'replies.user'])
            ->latest();

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Search by patient or provider name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('resourcePerson', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $reviews = $query->paginate(20);

        // Get counts for filters
        $pendingCount = Review::where('status', 'pending')->count();
        $publishedCount = Review::where('status', 'published')->count();
        $hiddenCount = Review::where('status', 'hidden')->count();

        return view('admin.reviews.index', compact('reviews', 'pendingCount', 'publishedCount', 'hiddenCount'));
    }

    /**
     * Publish a review
     */
    public function publish(Review $review): RedirectResponse
    {
        $this->authorize('publish', $review);

        $this->reviewService->publishReview($review);

        return back()->with('success', 'Review has been published.');
    }

    /**
     * Hide a review
     */
    public function hide(Review $review): RedirectResponse
    {
        $this->authorize('hide', $review);

        $this->reviewService->hideReview($review);

        return back()->with('success', 'Review has been hidden.');
    }

    /**
     * Delete a review
     */
    public function destroy(Review $review): RedirectResponse
    {
        $this->authorize('delete', $review);

        $resourcePersonId = $review->resource_person_id;
        $review->delete();

        // Recalculate ratings after deletion
        $this->reviewService->recalculateProviderRating($resourcePersonId);

        return back()->with('success', 'Review has been deleted.');
    }
}
