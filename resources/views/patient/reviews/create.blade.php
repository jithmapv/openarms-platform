{{-- resources/views/patient/reviews/create.blade.php --}}
@extends('layouts.app')

@php
    $fullBleed = true;
    $resourcePersonId = $booking->resource_person_id; // professional.show expects {id}

    // status can be enum or string
    $statusValue = is_object($booking->status)
        ? $booking->status->value ?? (string) $booking->status
        : (string) $booking->status;
    $statusLabel = ucfirst(str_replace('_', ' ', $statusValue));
@endphp

@section('title', 'Write a Review')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto w-full max-w-6xl px-4 py-8 lg:py-10">

            {{-- Header --}}
            <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div class="min-w-0">
                    <a href="{{ route('professional.show', $resourcePersonId) }}"
                        class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-700 hover:text-emerald-800">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Back to profile
                    </a>

                    <h1 class="mt-3 truncate text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                        Write a review
                    </h1>
                    <p class="mt-1 text-sm text-slate-600">
                        Share your experience for this session. Your feedback helps others.
                    </p>
                </div>

                <div class="flex gap-2">
                    <a href="{{ route('patient.bookings.show', $booking) }}"
                        class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-900 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-200">
                        Back to booking
                    </a>
                </div>
            </div>

            {{-- Flash / Validation --}}
            @if (session('success'))
                <div
                    class="mb-4 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900">
                    <div class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-emerald-100">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div class="text-sm leading-6">{{ session('success') }}</div>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-900">
                    <div class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-rose-100">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="text-sm leading-6">{{ session('error') }}</div>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-900">
                    <div class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-rose-100">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="text-sm leading-6">
                        <p class="font-semibold">Please fix the highlighted fields.</p>
                    </div>
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-3">
                {{-- Left: review form --}}
                <div class="lg:col-span-2">
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                        {{-- Session summary card --}}
                        <div class="mb-6 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <div class="flex items-start justify-between gap-4">
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Program</p>
                                    <h2 class="mt-1 truncate text-sm font-bold text-slate-900">
                                        {{ $booking->serviceProgram->title }}
                                    </h2>

                                    <p class="mt-1 text-sm text-slate-600">
                                        {{ $booking->serviceProgram->duration_minutes }} minutes •
                                        {{ str_replace('_', ' ', $booking->serviceProgram->delivery_mode->value ?? $booking->serviceProgram->delivery_mode) }}
                                    </p>

                                    <p class="mt-2 text-sm text-slate-600">
                                        <span class="font-semibold text-slate-900">Professional:</span>
                                        {{ $booking->resourcePerson->user->name ?? ($booking->resourcePerson->name ?? 'Professional') }}
                                    </p>
                                </div>

                                <div class="shrink-0 text-right">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Price</p>
                                    <p class="mt-1 text-lg font-bold text-emerald-700">
                                        ${{ number_format($booking->serviceProgram->price, 2) }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div class="rounded-xl border border-slate-200 bg-white p-3">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Booking status
                                    </p>
                                    <p class="mt-1 text-sm font-semibold text-slate-900">
                                        {{ $statusLabel }}
                                    </p>
                                </div>
                                <div class="rounded-xl border border-slate-200 bg-white p-3">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Scheduled at</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-900">
                                        {{ optional($booking->scheduled_at)->format('Y-m-d H:i') }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Review form --}}
                        <form action="{{ route('patient.bookings.review.store', $booking) }}" method="POST"
                            class="space-y-6">
                            @csrf

                            {{-- Rating (Stars) --}}
                            <div>
                                <label class="mb-1 block text-sm font-semibold text-slate-900">
                                    Rating <span class="text-rose-600">*</span>
                                </label>

                                <input type="hidden" name="rating" id="rating" value="{{ old('rating') }}" required>

                                <div class="mt-2 flex flex-wrap items-center gap-3">
                                    <div id="starRating"
                                        class="inline-flex items-center gap-1 rounded-xl border bg-white px-3 py-2 shadow-sm
                            {{ $errors->has('rating') ? 'border-rose-300' : 'border-slate-200' }}">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <button type="button"
                                                class="star rounded-md p-1 transition hover:scale-110 focus:outline-none focus:ring-4 focus:ring-emerald-200"
                                                data-value="{{ $i }}"
                                                aria-label="Rate {{ $i }} star{{ $i > 1 ? 's' : '' }}">
                                                <svg class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor">
                                                    <path
                                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.955a1 1 0 00.95.69h4.157c.969 0 1.371 1.24.588 1.81l-3.363 2.444a1 1 0 00-.364 1.118l1.286 3.955c.3.921-.755 1.688-1.54 1.118l-3.363-2.444a1 1 0 00-1.175 0l-3.363 2.444c-.784.57-1.838-.197-1.54-1.118l1.286-3.955a1 1 0 00-.364-1.118L2.319 9.382c-.783-.57-.38-1.81.588-1.81h4.157a1 1 0 00.95-.69l1.286-3.955z" />
                                                </svg>
                                            </button>
                                        @endfor
                                    </div>

                                    <span id="ratingText" class="text-sm font-semibold text-slate-700">
                                        {{ old('rating') ? old('rating') . '/5' : 'Not selected' }}
                                    </span>
                                </div>

                                @error('rating')
                                    <p class="mt-1 text-sm text-rose-700">{{ $message }}</p>
                                @enderror

                                <p class="mt-2 text-xs text-slate-500">5 = excellent, 1 = poor.</p>
                            </div>

                            {{-- Comment --}}
                            <div>
                                <label for="comment" class="mb-1 block text-sm font-semibold text-slate-900">
                                    Comment (optional)
                                </label>

                                <textarea id="comment" name="comment" rows="5" placeholder="What went well? What could be improved?"
                                    @class([
                                        'block w-full rounded-lg border bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:outline-none focus:ring-4',
                                        'border-slate-200 focus:border-emerald-500 focus:ring-emerald-200' => !$errors->has(
                                            'comment'),
                                        'border-rose-300 focus:border-rose-500 focus:ring-rose-200' => $errors->has(
                                            'comment'),
                                    ])>{{ old('comment') }}</textarea>

                                @error('comment')
                                    <p class="mt-1 text-sm text-rose-700">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Actions --}}
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <a href="{{ route('patient.bookings.show', $booking) }}"
                                    class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-900 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-200">
                                    Cancel
                                </a>

                                <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                                    Submit review
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Right: info --}}
                <div class="lg:col-span-1 space-y-6">
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-bold text-slate-900">Guidelines</h3>
                        <ul class="mt-4 space-y-2 text-sm text-slate-600">
                            <li>• Keep it respectful and factual.</li>
                            <li>• Avoid sharing personal contact details.</li>
                            <li>• Your review may be moderated if reported.</li>
                        </ul>
                    </div>

                    <div class="rounded-2xl border border-blue-200 bg-blue-50 p-6 text-blue-900">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-blue-100">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z" />
                                </svg>
                            </div>
                            <div class="text-sm leading-6">
                                <p class="font-bold">Tip</p>
                                <p class="mt-1">
                                    If you had issues (no-show, safety concerns), use the Reports section as well.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Star rating behavior --}}
    <script>
        (function() {
            const input = document.getElementById('rating');
            const wrap = document.getElementById('starRating');
            const text = document.getElementById('ratingText');
            if (!input || !wrap) return;

            const stars = Array.from(wrap.querySelectorAll('.star'));

            function paint(value) {
                const v = parseInt(value || 0, 10);

                stars.forEach((btn, idx) => {
                    const star = btn.querySelector('svg');
                    const active = (idx + 1) <= v;

                    // Amber for selected, slate for unselected
                    star.classList.toggle('text-amber-400', active);
                    star.classList.toggle('text-slate-300', !active);
                });

                if (text) text.textContent = v ? `${v}/5` : 'Not selected';
            }

            // init from old()
            paint(input.value);

            stars.forEach((btn) => {
                btn.addEventListener('click', () => {
                    input.value = btn.dataset.value;
                    paint(input.value);
                });

                // hover preview
                btn.addEventListener('mouseenter', () => paint(btn.dataset.value));
                btn.addEventListener('mouseleave', () => paint(input.value));
            });
        })();
    </script>
@endsection
