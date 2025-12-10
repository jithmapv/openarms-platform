<?php

namespace App\Services;

use App\Enums\ReviewStatus;
use App\Models\Booking;
use App\Models\Review;
use App\Models\ResourcePersonProfile;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ReviewService
{
    /**
     * Create a new review for a booking
     */
    public function createReview(Booking $booking, User $patient, array $data): Review
    {
        return DB::transaction(function () use ($booking, $patient, $data) {
            // Create the review
            $review = Review::create([
                'booking_id' => $booking->id,
                'patient_id' => $patient->id,
                'resource_person_id' => $booking->resource_person_id,
                'rating' => $data['rating'],
                'comment' => $data['comment'] ?? null,
                'status' => ReviewStatus::PUBLISHED, // Auto-publish by default
            ]);

            // Recalculate provider rating
            $this->recalculateProviderRating($booking->resource_person_id);

            return $review;
        });
    }

    /**
     * Update an existing review
     */
    public function updateReview(Review $review, array $data): Review
    {
        return DB::transaction(function () use ($review, $data) {
            $review->update([
                'rating' => $data['rating'],
                'comment' => $data['comment'] ?? null,
            ]);

            // Recalculate provider rating
            $this->recalculateProviderRating($review->resource_person_id);

            return $review->fresh();
        });
    }

    /**
     * Recalculate and update provider's average rating and review count
     */
    public function recalculateProviderRating(int $resourcePersonId): void
    {
        // Get all published reviews for this provider
        $stats = Review::where('resource_person_id', $resourcePersonId)
            ->where('status', ReviewStatus::PUBLISHED)
            ->selectRaw('AVG(rating) as avg_rating, COUNT(*) as total_reviews')
            ->first();

        // Update the resource person profile
        $profile = ResourcePersonProfile::where('user_id', $resourcePersonId)->first();

        if ($profile) {
            $profile->update([
                'average_rating' => round($stats->avg_rating ?? 0, 2),
                'total_reviews' => $stats->total_reviews ?? 0,
            ]);
        }
    }

    /**
     * Publish a review
     */
    public function publishReview(Review $review): void
    {
        DB::transaction(function () use ($review) {
            $review->publish();
            $this->recalculateProviderRating($review->resource_person_id);
        });
    }

    /**
     * Hide a review
     */
    public function hideReview(Review $review): void
    {
        DB::transaction(function () use ($review) {
            $review->hide();
            $this->recalculateProviderRating($review->resource_person_id);
        });
    }

    /**
     * Get reviews for a resource person (published only, by default)
     */
    public function getProviderReviews(int $resourcePersonId, bool $publishedOnly = true)
    {
        $query = Review::where('resource_person_id', $resourcePersonId)
            ->with('patient')
            ->orderBy('created_at', 'desc');

        if ($publishedOnly) {
            $query->published();
        }

        return $query->get();
    }
}
