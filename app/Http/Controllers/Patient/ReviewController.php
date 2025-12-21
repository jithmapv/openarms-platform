<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReviewRequest;
use App\Http\Requests\UpdateReviewRequest;
use App\Models\Booking;
use App\Models\Review;
use App\Services\ReviewService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    use AuthorizesRequests;
    public function __construct(
        private ReviewService $reviewService
    ) {}

    /**
     * Show the form for creating a new review
     */
    public function create(Booking $booking): View
    {
        abort_unless($booking->patient_id === Auth::id(), 403);

        $this->authorize('createForBooking', [Review::class, $booking]);

        $booking->load(['resourcePerson', 'serviceProgram']);

        return view('patient.reviews.create', compact('booking'));
    }

    /**
     * Store a newly created review
     */
    public function store(StoreReviewRequest $request, Booking $booking): RedirectResponse
    {
        $review = $this->reviewService->createReview(
            $booking,
            $request->user(),
            $request->validated()
        );

        return redirect()
            ->route('patient.bookings.show', $booking)
            ->with('success', 'Thank you for your review! It has been published.');
    }

    /**
     * Update the specified review
     */
    public function update(UpdateReviewRequest $request, Booking $booking): RedirectResponse
    {
        $review = $booking->review;

        $this->reviewService->updateReview($review, $request->validated());

        return redirect()
            ->route('patient.bookings.show', $booking)
            ->with('success', 'Your review has been updated.');
    }
}