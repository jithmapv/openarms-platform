<?php

namespace App\Http\Controllers\ResourcePerson;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReviewController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('auth'),
        ];
    }

    /**
     * Display reviews for the resource person
     */
    public function index(): View
    {
        $resourcePersonId = Auth::id();

        $reviews = Review::query()
            ->where('resource_person_id', $resourcePersonId)
            ->with(['patient', 'booking.serviceProgram', 'replies.user'])
            ->published()
            ->latest()
            ->paginate(15);

        return view('resource-person.reviews.index', compact('reviews'));
    }

    /**
     * Store a reply to a review
     */
    public function reply(Request $request, Review $review): RedirectResponse
    {
        $resourcePersonId = Auth::id();

        // Ensure the review is for this resource person
        if ((int) $review->resource_person_id !== (int) $resourcePersonId) {
            abort(403, 'Unauthorized');
        }

        // Check if provider has already replied
        $existingReply = $review->replies()
            ->where('user_id', $resourcePersonId)
            ->exists();

        if ($existingReply) {
            return back()->with('error', 'You have already replied to this review.');
        }

        $validated = $request->validate([
            'reply' => ['required', 'string', 'max:1000'],
        ]);

        // Use relationship create method
        $review->replies()->create([
            'user_id' => $resourcePersonId,
            'reply' => $validated['reply'],
        ]);

        return back()->with('success', 'Reply posted successfully.');
    }
}
