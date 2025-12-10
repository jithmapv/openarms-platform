<div class="flex items-center {{ $class ?? '' }}">
    @for ($i = 1; $i <= 5; $i++)
        @if ($i <= floor($rating))
            {{-- Full star --}}
            <svg class="w-{{ $size ?? '5' }} h-{{ $size ?? '5' }} text-yellow-400 fill-current" viewBox="0 0 20 20">
                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
            </svg>
        @elseif ($i - 0.5 == floor($rating) + 0.5)
            {{-- Half star --}}
            <svg class="w-{{ $size ?? '5' }} h-{{ $size ?? '5' }} text-yellow-400" viewBox="0 0 20 20">
                <defs>
                    <linearGradient id="half-{{ $rating }}">
                        <stop offset="50%" stop-color="currentColor"/>
                        <stop offset="50%" stop-color="#e5e7eb"/>
                    </linearGradient>
                </defs>
                <path fill="url(#half-{{ $rating }})" d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
            </svg>
        @else
            {{-- Empty star --}}
            <svg class="w-{{ $size ?? '5' }} h-{{ $size ?? '5' }} text-gray-300 fill-current" viewBox="0 0 20 20">
                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
            </svg>
        @endif
    @endfor

    @if ($showRating ?? false)
        <span class="ml-2 text-sm text-gray-600">{{ number_format($rating, 1) }}</span>
    @endif

    @if (isset($count) && $count > 0)
        <span class="ml-1 text-sm text-gray-500">({{ $count }})</span>
    @endif
</div>
