@extends('layouts.app')

@php
    $fullBleed = true;
    $hideTopNav = true;

    $professionals = $professionals ?? collect();

    $isPaginated =
        $professionals instanceof \Illuminate\Pagination\LengthAwarePaginator ||
        $professionals instanceof \Illuminate\Pagination\Paginator;

    $hasResults = $isPaginated
        ? $professionals->total() > 0
        : (is_iterable($professionals) && count($professionals) > 0);

    $normalizeModalities = function ($modalities) {
        if (is_array($modalities)) return $modalities;
        if ($modalities instanceof \Illuminate\Support\Collection) return $modalities->all();
        if (is_string($modalities)) {
            $decoded = json_decode($modalities, true);
            return is_array($decoded) ? $decoded : [$modalities];
        }
        return [];
    };
@endphp

@section('title', 'Find Qualified Professionals')

@section('content')
<div class="min-h-screen bg-slate-50">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        <div class="mb-6">
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Find Qualified Professionals</h1>
            <p class="mt-1 text-sm text-slate-600">
                Search verified professionals and book a session based on your needs.
            </p>
        </div>

        {{-- Filters --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <form method="GET" action="{{ route('search.professionals') }}" class="space-y-4">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Search</label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="h-5 w-5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M21 21l-4.35-4.35m1.6-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Name, specialization..."
                                class="block w-full rounded-xl border border-slate-200 bg-white py-3 pl-11 pr-3 text-sm text-slate-900
                                       placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                            />
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Delivery Mode</label>
                        <select
                            name="delivery_mode"
                            class="block w-full rounded-xl border border-slate-200 bg-white py-3 px-3 text-sm text-slate-900
                                   focus:outline-none focus:ring-2 focus:ring-emerald-500"
                        >
                            <option value="">All Modes</option>
                            <option value="online" {{ request('delivery_mode') === 'online' ? 'selected' : '' }}>Online</option>
                            <option value="in_person" {{ request('delivery_mode') === 'in_person' ? 'selected' : '' }}>In Person</option>
                            <option value="both" {{ request('delivery_mode') === 'both' ? 'selected' : '' }}>Both</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Min Rating</label>
                        <select
                            name="min_rating"
                            class="block w-full rounded-xl border border-slate-200 bg-white py-3 px-3 text-sm text-slate-900
                                   focus:outline-none focus:ring-2 focus:ring-emerald-500"
                        >
                            <option value="">Any Rating</option>
                            <option value="4.5" {{ request('min_rating') == '4.5' ? 'selected' : '' }}>4.5+ ⭐</option>
                            <option value="4.0" {{ request('min_rating') == '4.0' ? 'selected' : '' }}>4.0+ ⭐</option>
                            <option value="3.5" {{ request('min_rating') == '3.5' ? 'selected' : '' }}>3.5+ ⭐</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Sort By</label>
                        <select
                            name="sort_by"
                            class="block w-full rounded-xl border border-slate-200 bg-white py-3 px-3 text-sm text-slate-900
                                   focus:outline-none focus:ring-2 focus:ring-emerald-500"
                        >
                            <option value="rating" {{ request('sort_by', 'rating') === 'rating' ? 'selected' : '' }}>Highest Rated</option>
                            <option value="reviews" {{ request('sort_by') === 'reviews' ? 'selected' : '' }}>Most Reviews</option>
                            <option value="experience" {{ request('sort_by') === 'experience' ? 'selected' : '' }}>Most Experience</option>
                        </select>
                    </div>

                    <div class="flex items-end">
                        <button
                            type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white
                                   shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                        >
                            Search
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Results --}}
        <div class="mt-6">
            @if ($hasResults)

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($professionals as $profile)
                        @php
                            $u = $profile->user ?? null;
                            $name = $u->name ?? 'Professional';
                            $initial = mb_substr($name, 0, 1);

                            $services = $profile->user?->servicePrograms ?? collect();
                            $minPrice = $services->min('price');

                            $modalities = $normalizeModalities($profile->modalities ?? null);

                            $rating = $profile->average_rating ?? null;
                            $reviews = $profile->total_reviews ?? null;

                            $profileUserId = $u->id ?? $profile->user_id ?? null;
                        @endphp

                        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">
                            <div class="flex items-start gap-4">
                                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-emerald-600 text-white font-semibold">
                                    {{ $initial }}
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <h3 class="truncate text-base font-semibold text-slate-900">{{ $name }}</h3>
                                            <p class="mt-1 text-sm text-slate-600">
                                                @if($rating !== null)
                                                    {{ number_format((float)$rating, 1) }} ⭐
                                                @else
                                                    <span class="text-slate-400">No rating yet</span>
                                                @endif

                                                @if($reviews !== null)
                                                    <span class="text-slate-400">·</span>
                                                    ({{ (int)$reviews }} reviews)
                                                @endif
                                            </p>
                                        </div>

                                        @if($minPrice !== null)
                                            <div class="shrink-0 rounded-xl bg-emerald-50 px-3 py-1 text-sm font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                                LKR {{ number_format((float)$minPrice, 0) }}
                                                <span class="text-xs font-medium text-emerald-700/80">/session</span>
                                            </div>
                                        @endif
                                    </div>

                                    @if(!empty($modalities))
                                        <div class="mt-3 flex flex-wrap gap-2">
                                            @foreach($modalities as $m)
                                                <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">
                                                    {{ $m }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif

                                    <p class="mt-3 text-sm text-slate-600 leading-relaxed">
                                        {{ \Illuminate\Support\Str::limit((string)($profile->bio ?? ''), 120) ?: 'No bio available yet.' }}
                                    </p>

                                    <div class="mt-4 flex items-center justify-between">
                                        <div class="text-xs text-slate-500">Verified professional</div>

                                        @if($profileUserId)
                                            <a href="{{ route('professional.show', $profileUserId) }}"
                                               class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white
                                                      transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                                View Profile
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                                </svg>
                                            </a>
                                        @else
                                            <span class="text-xs text-rose-600">Profile link unavailable</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($isPaginated)
                    <div class="mt-6">
                        {{ $professionals->withQueryString()->links() }}
                    </div>
                @endif

            @else
                <div class="rounded-2xl border border-slate-200 bg-white p-10 text-center shadow-sm">
                    <h3 class="text-base font-semibold text-slate-900">No professionals found</h3>
                    <p class="mt-2 text-sm text-slate-600">Try adjusting your search filters.</p>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
