<?php

namespace App\Policies;

use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\Review;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ReviewPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === UserRole::ADMIN;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Review $review): bool
    {
        return $user->role === UserRole::ADMIN
            || $user->id === $review->patient_id
            || $user->id === $review->resource_person_id;
    }

    /**
     * Determine whether the user can create a review for a booking.
     */
    public function createForBooking(User $user, Booking $booking): Response
    {
        // Must be a patient
        if ($user->role !== UserRole::PATIENT) {
            return Response::deny('Only patients can create reviews.');
        }

        // Must own the booking
        if ($booking->patient_id !== $user->id) {
            return Response::deny('You can only review your own bookings.');
        }

        // Booking must be completed
        if ($booking->status !== BookingStatus::COMPLETED) {
            return Response::deny('You can only review completed sessions.');
        }

        // No existing review
        if ($booking->review()->exists()) {
            return Response::deny('You have already reviewed this session.');
        }

        return Response::allow();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Review $review): Response
    {
        // Must be the patient who created the review
        if ($user->id !== $review->patient_id) {
            return Response::deny('You can only edit your own reviews.');
        }

        // Check if within editable timeframe (7 days)
        if (!$review->isEditable()) {
            return Response::deny('Reviews can only be edited within 7 days of creation.');
        }

        return Response::allow();
    }

    /**
     * Determine whether the user can publish the review.
     */
    public function publish(User $user, Review $review): bool
    {
        return $user->role === UserRole::ADMIN;
    }

    /**
     * Determine whether the user can hide the review.
     */
    public function hide(User $user, Review $review): bool
    {
        return $user->role === UserRole::ADMIN;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Review $review): bool
    {
        return $user->role === UserRole::ADMIN;
    }
}
