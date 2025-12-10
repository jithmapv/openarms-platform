<div class="flex flex-col {{ $class ?? '' }}">
    @if (isset($label))
        <label class="block text-sm font-medium text-gray-700 mb-2">{{ $label }}</label>
    @endif

    <div class="flex items-center space-x-1">
        @for ($i = 1; $i <= 5; $i++)
            <button
                type="button"
                data-rating="{{ $i }}"
                class="rating-star focus:outline-none transition-colors"
                aria-label="Rate {{ $i }} stars"
            >
                <svg class="w-8 h-8 text-gray-300 hover:text-yellow-400 fill-current" viewBox="0 0 20 20">
                    <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                </svg>
            </button>
        @endfor
    </div>

    <input
        type="hidden"
        name="{{ $name ?? 'rating' }}"
        id="{{ $id ?? 'rating' }}"
        value="{{ old($name ?? 'rating', $value ?? '') }}"
    >

    @error($name ?? 'rating')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const stars = document.querySelectorAll('.rating-star');
        const ratingInput = document.getElementById('{{ $id ?? 'rating' }}');
        let currentRating = parseInt(ratingInput.value) || 0;

        // Initialize stars based on current value
        updateStars(currentRating);

        stars.forEach(star => {
            // Hover effect
            star.addEventListener('mouseenter', function() {
                const rating = parseInt(this.dataset.rating);
                updateStars(rating);
            });

            // Click to select
            star.addEventListener('click', function() {
                currentRating = parseInt(this.dataset.rating);
                ratingInput.value = currentRating;
                updateStars(currentRating);
            });
        });

        // Reset on mouse leave
        const container = stars[0].parentElement;
        container.addEventListener('mouseleave', function() {
            updateStars(currentRating);
        });

        function updateStars(rating) {
            stars.forEach((star, index) => {
                const svg = star.querySelector('svg');
                if (index < rating) {
                    svg.classList.remove('text-gray-300');
                    svg.classList.add('text-yellow-400');
                } else {
                    svg.classList.remove('text-yellow-400');
                    svg.classList.add('text-gray-300');
                }
            });
        }
    });
</script>
