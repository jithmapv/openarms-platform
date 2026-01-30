@extends('layouts.app')

@php
    $fullBleed = true;

    $name = $profile->user->name ?? 'Professional';
    $initial = mb_substr($name, 0, 1);

    // Try to infer verification (support different schemas safely)
    $verified = false;
    if (isset($profile->is_verified)) {
        $verified = (bool) $profile->is_verified;
    } elseif (isset($profile->verified_at)) {
        $verified = !is_null($profile->verified_at);
    } elseif (isset($profile->verification_status)) {
        $verified = in_array((string) $profile->verification_status, ['verified', 'approved'], true);
    }

    $rating = (float) ($profile->average_rating ?? 0);
    $reviewCount = (int) ($profile->total_reviews ?? 0);
@endphp

@section('title', $name)

@section('content')
    <x-guest-navbar />

    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto w-full max-w-6xl px-4 py-8 lg:py-10">

            {{-- Header / back --}}
            <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div class="min-w-0">
                    <a href="{{ route('search.professionals') }}"
                        class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-700 hover:text-emerald-800">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Back to search
                    </a>

                    <h1 class="mt-3 truncate text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                        {{ $name }}
                    </h1>
                    @if (!empty($profile->professional_title))
                        <p class="mt-1 text-sm text-slate-600">{{ $profile->professional_title }}</p>
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-2 sm:justify-end">
                    @if ($verified)
                        <span
                            class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 text-sm font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Verified
                        </span>
                    @else
                        <span
                            class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-3 py-1 text-sm font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01" />
                            </svg>
                            Verification pending
                        </span>
                    @endif

                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                {{-- Left: main --}}
                <div class="lg:col-span-2 space-y-6">

                    {{-- Profile card --}}
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-start gap-5">
                            {{-- Avatar --}}
                            <div
                                class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-emerald-600 text-3xl font-bold text-white">
                                {{ $initial }}
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-3">
                                    @if ($rating > 0)
                                        <div class="flex items-center gap-2">
                                            <x-rating-stars :rating="$profile->average_rating" :size="5" :showRating="true"
                                                :count="$profile->total_reviews" />
                                        </div>
                                    @else
                                        <span class="text-sm font-semibold text-slate-600">No ratings yet</span>
                                    @endif

                                    @if (!empty($profile->years_experience))
                                        <span class="text-sm text-slate-600">• {{ $profile->years_experience }} years
                                            experience</span>
                                    @endif
                                </div>

                                @if (!empty($profile->bio))
                                    <div class="mt-4 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                        <p class="text-sm font-semibold text-slate-900">About</p>
                                        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-700">
                                            {{ $profile->bio }}</p>
                                    </div>
                                @endif

                                @if (!empty($profile->modalities))
                                    <div class="mt-4">
                                        <p class="text-sm font-semibold text-slate-900">Specializations</p>
                                        <div class="mt-2 flex flex-wrap gap-2">
                                            @foreach ($profile->modalities as $modality)
                                                <span
                                                    class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 ring-1 ring-inset ring-blue-200">
                                                    {{ $modality }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                @if (!empty($profile->languages_spoken))
                                    <div class="mt-4">
                                        <p class="text-sm font-semibold text-slate-900">Languages</p>
                                        <div class="mt-2 flex flex-wrap gap-2">
                                            @foreach ($profile->languages_spoken as $language)
                                                <span
                                                    class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 ring-1 ring-inset ring-slate-200">
                                                    {{ $language }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Services --}}
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="text-lg font-bold text-slate-900">Available services</h2>
                        </div>

                        @if ($profile->services->isEmpty())
                            <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-6 text-center">
                                <p class="text-sm font-semibold text-slate-700">No services available</p>
                                <p class="mt-1 text-sm text-slate-600">This professional hasn’t published any services yet.
                                </p>
                            </div>
                        @else
                            <div class="mt-4 grid gap-4">
                                @foreach ($profile->services as $service)
                                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                            <div class="min-w-0">
                                                <h3 class="text-base font-bold text-slate-900">{{ $service->title }}</h3>
                                                @if (!empty($service->description))
                                                    <p class="mt-1 text-sm leading-6 text-slate-600">
                                                        {{ $service->description }}</p>
                                                @endif

                                                <div class="mt-3 flex flex-wrap items-center gap-2 text-sm text-slate-600">
                                                    <span
                                                        class="inline-flex items-center gap-2 rounded-full bg-white px-3 py-1 text-xs font-semibold text-slate-700 ring-1 ring-inset ring-slate-200">
                                                        <span aria-hidden="true">🕒</span> {{ $service->duration_minutes }}
                                                        minutes
                                                    </span>
                                                    <span
                                                        class="inline-flex items-center gap-2 rounded-full bg-white px-3 py-1 text-xs font-semibold text-slate-700 ring-1 ring-inset ring-slate-200">
                                                        <span aria-hidden="true">📍</span>
                                                        {{ ucfirst(str_replace('_', ' ', $service->delivery_mode->value ?? $service->delivery_mode)) }}
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="shrink-0 sm:text-right">
                                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                                    Price</p>
                                                <p class="mt-1 text-lg font-bold text-emerald-700">
                                                    ${{ number_format($service->price, 2) }}</p>

                                                <a href="{{ route('booking.create', $service) }}"
                                                    class="mt-3 inline-flex items-center justify-center rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                                                    Book now
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Qualifications --}}
                    @if ($profile->qualifications->isNotEmpty())
                        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <h2 class="text-lg font-bold text-slate-900">Qualifications</h2>

                            <div class="mt-4 space-y-3">
                                @foreach ($profile->qualifications as $qualification)
                                    <div class="flex gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                        <div
                                            class="mt-0.5 flex h-10 w-10 items-center justify-center rounded-xl bg-white ring-1 ring-slate-200">
                                            <span class="text-lg" aria-hidden="true">🎓</span>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-sm font-bold text-slate-900">{{ $qualification->degree }}</p>
                                            <p class="mt-1 text-sm text-slate-600">{{ $qualification->institution }}</p>
                                            @if (!empty($qualification->year_obtained))
                                                <p class="mt-1 text-xs font-semibold text-slate-500">
                                                    {{ $qualification->year_obtained }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Reviews --}}
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h2 class="text-lg font-bold text-slate-900">Reviews</h2>

                        @if ($reviews->isEmpty())
                            <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-6 text-center">
                                <p class="text-sm font-semibold text-slate-700">No reviews yet</p>
                                <p class="mt-1 text-sm text-slate-600">Be the first to share feedback after a session.</p>
                            </div>
                        @else
                            <div class="mt-6 space-y-6">
                                @foreach ($reviews as $review)
                                    <div class="border-b border-slate-200 pb-6 last:border-b-0 last:pb-0">
                                        <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                                            <div>
                                                <p class="text-sm font-bold text-slate-900">{{ $review->patient->name }}
                                                </p>
                                                <div class="mt-1">
                                                    <x-rating-stars :rating="$review->rating" :size="4" />
                                                </div>
                                            </div>

                                            <div class="flex items-center gap-3 text-sm text-slate-500">
                                                <span
                                                    class="text-xs font-semibold">{{ $review->created_at->diffForHumans() }}</span>
                                                @auth
                                                    <x-report-button :targetType="'App\\Models\\Review'" :targetId="$review->id" :reportedUserId="$review->patient_id"
                                                        buttonText="Report"
                                                        buttonClass="inline-flex items-center justify-center rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 shadow-sm transition hover:bg-rose-100 focus:outline-none focus:ring-4 focus:ring-rose-200" />
                                                @endauth
                                            </div>
                                        </div>

                                        @if ($review->comment)
                                            <p class="mt-3 text-sm leading-6 text-slate-700">{{ $review->comment }}</p>
                                        @endif

                                        {{-- Replies --}}
                                        @if ($review->replies && $review->replies->isNotEmpty())
                                            <div class="mt-4 space-y-3 border-l-4 border-blue-200 pl-4">
                                                @foreach ($review->replies as $reply)
                                                    @php
                                                        $roleRaw = $reply->user->role ?? null;
                                                        $roleVal = is_object($roleRaw)
                                                            ? $roleRaw->value ?? (string) $roleRaw
                                                            : (string) $roleRaw;
                                                    @endphp

                                                    <div class="rounded-2xl border border-slate-200 bg-blue-50 p-4">
                                                        <div class="flex flex-wrap items-center gap-2">
                                                            <p class="text-sm font-bold text-slate-900">
                                                                {{ $reply->user->name }}</p>

                                                            @if ($roleVal === 'resource_person')
                                                                <span
                                                                    class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                                                    Provider
                                                                </span>
                                                            @elseif($roleVal === 'admin')
                                                                <span
                                                                    class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700 ring-1 ring-inset ring-slate-200">
                                                                    Admin
                                                                </span>
                                                            @endif

                                                            <span
                                                                class="ml-auto text-xs font-semibold text-slate-500">{{ $reply->created_at->diffForHumans() }}</span>
                                                        </div>

                                                        <p class="mt-2 text-sm leading-6 text-slate-700">
                                                            {{ $reply->reply }}</p>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                            @if ($reviews->hasPages())
                                <div class="mt-6">
                                    {{ $reviews->links() }}
                                </div>
                            @endif
                        @endif
                    </div>

                </div>

                {{-- Right: sticky info --}}
                <div class="lg:col-span-1 space-y-6">
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-bold text-slate-900">Before you book</h3>
                        <ul class="mt-4 space-y-2 text-sm text-slate-600">
                            <li>• Sessions are typically 1 hour.</li>
                            <li>• Avoid sharing sensitive data in chat outside the session.</li>
                            <li>• If you need help, use the report tools.</li>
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
                            <p class="text-sm leading-6">
                                <span class="font-bold">Tip:</span> Check reviews and specializations, then choose a
                                service that matches your needs.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
