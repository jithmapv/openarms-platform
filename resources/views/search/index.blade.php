@extends('layouts.app')

@php
    $fullBleed = true;

    $professionals = $professionals ?? collect();

    $hasResults =
        $professionals instanceof \Illuminate\Pagination\LengthAwarePaginator
            ? $professionals->total() > 0
            : count($professionals) > 0;
@endphp

@section('title', 'Find Qualified Professionals')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

            {{-- Page Header --}}
            <div class="mb-6">
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900">
                    Find Qualified Professionals
                </h1>
                <p class="mt-1 text-sm text-slate-600">
                    Browse verified professionals and book a session that fits your needs.
                </p>
            </div>

            {{-- Filters --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form method="GET" action="{{ route('search.professionals') }}" class="grid gap-4 md:grid-cols-4">

                    <div class="md:col-span-2">
                        <label class="mb-1 block text-sm font-medium text-slate-700">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Name, specialization…"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm
                               focus:outline-none focus:ring-2 focus:ring-emerald-500" />
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Delivery Mode</label>
                        <select name="delivery_mode"
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm
                               focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <option value="">All</option>
                            <option value="online" {{ request('delivery_mode') === 'online' ? 'selected' : '' }}>Online
                            </option>
                            <option value="in_person" {{ request('delivery_mode') === 'in_person' ? 'selected' : '' }}>
                                In-person</option>
                            <option value="both" {{ request('delivery_mode') === 'both' ? 'selected' : '' }}>Both</option>
                        </select>
                    </div>

                    <div class="flex items-end">
                        <button type="submit"
                            class="w-full rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white
                               hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            Search
                        </button>
                    </div>
                </form>
            </div>

            {{-- Results --}}
            <div class="mt-6">
                @if ($hasResults)

                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($professionals as $profile)
                            @php
                                $user = $profile->user;
                                $services = $user?->servicePrograms ?? collect();
                                $minPrice = $services->min('price');
                                $modalities = is_array($profile->modalities)
                                    ? $profile->modalities
                                    : (json_decode($profile->modalities ?? '[]', true) ?:
                                    []);
                            @endphp

                            <div
                                class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm hover:shadow-md transition">
                                <div class="flex gap-4">

                                    {{-- Avatar --}}
                                    <div
                                        class="flex h-12 w-12 items-center justify-center rounded-full bg-emerald-600 text-white font-semibold">
                                        {{ mb_substr($user->name ?? 'P', 0, 1) }}
                                    </div>

                                    <div class="flex-1 min-w-0">
                                        <h3 class="truncate text-base font-semibold text-slate-900">
                                            {{ $user->name ?? 'Professional' }}
                                        </h3>

                                        <p class="mt-0.5 text-sm text-slate-600">
                                            {{ number_format($profile->average_rating ?? 0, 1) }} ⭐
                                            <span class="text-slate-400">
                                                ({{ $profile->total_reviews ?? 0 }} reviews)
                                            </span>
                                        </p>

                                        {{-- Modalities --}}
                                        @if (!empty($modalities))
                                            <div class="mt-2 flex flex-wrap gap-1">
                                                @foreach ($modalities as $m)
                                                    <span
                                                        class="rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-700">
                                                        {{ ucfirst($m) }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif

                                        <p class="mt-3 text-sm text-slate-600 leading-relaxed">
                                            {{ \Illuminate\Support\Str::limit($profile->bio ?? 'No bio provided.', 100) }}
                                        </p>

                                        <div class="mt-4 flex items-center justify-between">
                                            @if ($minPrice)
                                                <span
                                                    class="rounded-xl bg-emerald-50 px-3 py-1 text-sm font-medium text-emerald-700">
                                                    LKR {{ number_format($minPrice) }}/session
                                                </span>
                                            @endif

                                            <a href="{{ route('professional.show', $user->id) }}"
                                                class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white
                                                   hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                                View Profile
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    @if ($professionals instanceof \Illuminate\Pagination\LengthAwarePaginator)
                        <div class="mt-6">
                            {{ $professionals->withQueryString()->links() }}
                        </div>
                    @endif
                @else
                    <div class="rounded-2xl border border-slate-200 bg-white p-10 text-center shadow-sm">
                        <h3 class="text-base font-semibold text-slate-900">No professionals found</h3>
                        <p class="mt-2 text-sm text-slate-600">
                            Try adjusting your search filters.
                        </p>
                    </div>
                @endif
            </div>

        </div>
    </div>
@endsection
