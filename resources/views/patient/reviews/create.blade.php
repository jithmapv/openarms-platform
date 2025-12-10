@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Write a Review</h1>
        <p class="mt-2 text-gray-600">Share your experience with {{ $booking->resourcePerson->name }}</p>
    </div>

    <!-- Session Details -->
    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4">Session Details</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-600">Service</p>
                <p class="font-medium">{{ $booking->serviceProgram->name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Date</p>
                <p class="font-medium">{{ $booking->scheduled_at->format('F j, Y') }}</p>
            </div>
        </div>
    </div>

    <!-- Review Form -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <form action="{{ route('patient.bookings.review.store', $booking) }}" method="POST">
            @csrf

            <!-- Star Rating -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-3">
                    Your Rating *
                </label>
                <div class="flex gap-2" id="star-rating">
                    @for ($i = 1; $i <= 5; $i++)
                        <button
                            type="button"
                            class="star-btn text-4xl transition-colors hover:scale-110"
                            data-rating="{{ $i }}"
                            aria-label="{{ $i }} stars">
                            <span class="star-empty">☆</span>
                            <span class="star-filled hidden">★</span>
                        </button>
                    @endfor
                </div>
                <input type="hidden" name="rating" id="rating-input" value="{{ old('rating') }}">
                @error('rating')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Comment -->
            <div class="mb-6">
                <label for="comment" class="block text-sm font-medium text-gray-700 mb-2">
                    Your Review (Optional)
                </label>
                <textarea
                    name="comment"
                    id="comment"
                    rows="5"
                    maxlength="1000"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Tell us about your experience...">{{ old('comment') }}</textarea>
                <p class="mt-1 text-sm text-gray-500">Maximum 1000 characters</p>
            </div>

            <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
                <p class="text-sm text-blue-700">
                    Your review will be published after moderation to ensure quality and authenticity. Thank you for helping others make informed decisions!
                </p>
            </div>

            <div class="flex gap-4">
                <button
                    type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    Submit Review
                </button>
                <a
                    href="{{ route('patient.bookings.show', $booking) }}"
                    class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const stars = document.querySelectorAll('.star-btn');
    const ratingInput = document.getElementById('rating-input');
    let currentRating = parseInt(ratingInput.value) || 0;

    // Initialize with old value if exists
    if (currentRating > 0) {
        updateStars(currentRating);
    }

    stars.forEach(star => {
        star.addEventListener('click', function() {
            const rating = parseInt(this.dataset.rating);
            currentRating = rating;
            ratingInput.value = rating;
            updateStars(rating);
        });

        star.addEventListener('mouseenter', function() {
            const rating = parseInt(this.dataset.rating);
            highlightStars(rating);
        });
    });

    document.getElementById('star-rating').addEventListener('mouseleave', function() {
        updateStars(currentRating);
    });

    function updateStars(rating) {
        stars.forEach((star, index) => {
            const empty = star.querySelector('.star-empty');
            const filled = star.querySelector('.star-filled');
            if (index < rating) {
                empty.classList.add('hidden');
                filled.classList.remove('hidden');
                star.classList.add('text-yellow-400');
                star.classList.remove('text-gray-300');
            } else {
                empty.classList.remove('hidden');
                filled.classList.add('hidden');
                star.classList.add('text-gray-300');
                star.classList.remove('text-yellow-400');
            }
        });
    }

    function highlightStars(rating) {
        stars.forEach((star, index) => {
            const empty = star.querySelector('.star-empty');
            const filled = star.querySelector('.star-filled');
            if (index < rating) {
                empty.classList.add('hidden');
                filled.classList.remove('hidden');
                star.classList.add('text-yellow-400');
                star.classList.remove('text-gray-300');
            } else {
                empty.classList.remove('hidden');
                filled.classList.add('hidden');
                star.classList.add('text-gray-300');
                star.classList.remove('text-yellow-400');
            }
        });
    }
});
</script>
@endsection
