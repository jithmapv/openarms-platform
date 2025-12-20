@php
    $vm = view_contract(
        $vm ?? get_defined_vars(),
        required: ['user', 'profile', 'pendingReviews'],
        defaults: ['title' => 'Patient Dashboard'],
    );

    $oaPrimary = '#3FC787';

    $user = $vm['user'];
    $profile = $vm['profile'];
    $pendingReviews = $vm['pendingReviews'] ?? collect();

    $stats = $vm['stats'] ?? [];
    $upcomingSessions = (int) ($stats['upcoming_sessions'] ?? 0);
    $totalBookings = (int) ($stats['total_bookings'] ?? 0);

    $profilePct = $profile->profile_completed ? 100 : (int) ($stats['profile_pct'] ?? 60);
    $profileComplete = (bool) ($profile->profile_completed ?? false);

    $statCards = [
        [
            'labelTop' => 'Upcoming',
            'label' => 'Sessions',
            'value' => $upcomingSessions,
            'href' => route('patient.bookings.index'),
            'link' => 'View schedule',
            'tone' => 'emerald',
            'icon' => 'calendar',
        ],
        [
            'labelTop' => 'Total',
            'label' => 'Bookings',
            'value' => $totalBookings,
            'href' => route('patient.bookings.index'),
            'link' => 'View history',
            'tone' => 'slate',
            'icon' => 'list',
        ],
        [
            'labelTop' => 'Pending',
            'label' => 'Reviews',
            'value' => (int) ($pendingReviews?->count() ?? 0),
            'href' => route('patient.bookings.index'),
            'link' => 'Write reviews',
            'tone' => 'cyan',
            'icon' => 'star',
        ],
        [
            'labelTop' => 'Profile',
            'label' => 'Completion',
            'value' => $profilePct . '%',
            'href' => route('patient.profile.edit'),
            'link' => 'Update profile',
            'tone' => 'rose',
            'icon' => 'user',
        ],
    ];

    $toneMap = [
        'emerald' => ['bg' => 'rgba(63, 199, 135, 0.14)', 'fg' => $oaPrimary, 'ring' => 'ring-emerald-100'],
        'slate' => ['bg' => 'rgba(15, 23, 42, 0.04)', 'fg' => '#0f172a', 'ring' => 'ring-slate-200'],
        'cyan' => ['bg' => 'rgba(61, 199, 174, 0.14)', 'fg' => '#0b3f36', 'ring' => 'ring-emerald-100'],
        'rose' => ['bg' => 'rgba(244, 63, 94, 0.10)', 'fg' => '#9f1239', 'ring' => 'ring-rose-100'],
    ];

    $quickCards = [
        [
            'title' => 'Find Professionals',
            'desc' => 'Browse verified professionals and book a session that fits your schedule.',
            'href' => route('search.professionals'),
            'cta' => 'Browse directory',
            'hint' => null,
        ],
        [
            'title' => 'My Bookings',
            'desc' => 'View upcoming sessions, meeting links, and your session history.',
            'href' => route('patient.bookings.index'),
            'cta' => 'View bookings',
            'hint' => null,
        ],
        [
            'title' => 'Profile & Preferences',
            'desc' => 'Keep your details up to date so professionals can support you better.',
            'href' => route('patient.profile.edit'),
            'cta' => 'Edit profile',
            'hint' => $profileComplete ? 'Complete' : 'Action needed',
        ],
    ];

    $recentReviewItems = $pendingReviews->take(5);
@endphp

@extends('layouts.app')
@section('title', $vm['title'])

@section('content')
    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto w-full max-w-[1600px] px-4 sm:px-6 lg:px-8 py-6 lg:py-8">
            {{-- Header --}}
            <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em]" style="color: {{ $oaPrimary }};">Patient</p>
                    <h1 class="mt-1 text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">Dashboard</h1>
                    <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-600">
                        Welcome back, <span class="font-semibold text-slate-900">{{ $user->name }}</span>.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1 text-xs text-slate-600 shadow-sm">
                        <span class="h-2 w-2 rounded-full" style="background-color: {{ $oaPrimary }};"></span>
                        System active
                    </span>

                    <a href="{{ route('search.professionals') }}"
                       class="inline-flex items-center gap-2 rounded-full bg-white px-3 py-1 text-xs font-semibold text-slate-700 shadow-sm ring-1 ring-slate-200 hover:bg-slate-50">
                        Find professionals <span class="text-slate-400">→</span>
                    </a>
                </div>
            </div>

            {{-- Profile completion (Flowbite-style alert + progress) --}}
            @if (!$profileComplete)
                <div class="mb-6 rounded-2xl border border-amber-200 bg-white p-5 shadow-sm">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0">
                            <h3 class="text-sm font-semibold text-slate-900">Complete your profile for better matches</h3>
                            <p class="mt-1 text-sm text-slate-600">
                                Add a few details so professionals can understand your needs before the first session.
                            </p>

                            <div class="mt-4">
                                <div class="mb-1 flex items-center justify-between text-xs font-semibold text-slate-700">
                                    <span>Profile completion</span>
                                    <span>{{ $profilePct }}%</span>
                                </div>
                                <div class="h-2 w-full overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-2 rounded-full" style="width: {{ $profilePct }}%; background-color: {{ $oaPrimary }};"></div>
                                </div>
                                <p class="mt-2 text-xs text-slate-500">Tip: a complete profile helps professionals prepare for your session.</p>
                            </div>
                        </div>

                        <div class="shrink-0">
                            <a href="{{ route('patient.profile.edit') }}"
                               class="inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold text-white shadow-sm hover:opacity-95"
                               style="background-color: {{ $oaPrimary }};">
                                Complete profile
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Stats --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($statCards as $card)
                    @php $tone = $toneMap[$card['tone']] ?? $toneMap['slate']; @endphp

                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">{{ $card['labelTop'] }}</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">{{ $card['label'] }}</p>
                                <p class="mt-4 text-3xl font-semibold tracking-tight text-slate-900">{{ $card['value'] }}</p>

                                <a href="{{ $card['href'] }}"
                                   class="mt-3 inline-flex items-center text-xs font-semibold hover:underline"
                                   style="color: {{ $oaPrimary }};">
                                    {{ $card['link'] }} <span class="ml-1">→</span>
                                </a>
                            </div>

                            <div class="flex h-10 w-10 items-center justify-center rounded-xl ring-1 {{ $tone['ring'] }}"
                                 style="background-color: {{ $tone['bg'] }}; color: {{ $tone['fg'] }};">
                                @switch($card['icon'])
                                    @case('calendar')
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        @break
                                    @case('list')
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M4 6h16M4 12h16M4 18h16"/>
                                        </svg>
                                        @break
                                    @case('star')
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l2.03 6.246a1 1 0 00.95.69h6.568c.969 0 1.371 1.24.588 1.81l-5.313 3.86a1 1 0 00-.364 1.118l2.03 6.246c.3.921-.755 1.688-1.54 1.118l-5.313-3.86a1 1 0 00-1.176 0l-5.313 3.86c-.784.57-1.838-.197-1.539-1.118l2.03-6.246a1 1 0 00-.364-1.118L.8 11.673c-.783-.57-.38-1.81.588-1.81h6.568a1 1 0 00.95-.69l2.03-6.246z"/>
                                        </svg>
                                        @break
                                    @default
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M16 14a4 4 0 10-8 0m8 0a4 4 0 01-8 0m8 0v1a7 7 0 01-14 0v-1"/>
                                        </svg>
                                @endswitch
                            </div>
                        </div>
                    </div>
                @endforeach
            </section>

            {{-- Quick actions --}}
            <section class="mt-10">
                <div class="mb-4">
                    <h2 class="text-lg font-semibold text-slate-900">Quick actions</h2>
                    <p class="mt-1 text-sm text-slate-600">The next useful step, without digging through menus.</p>
                </div>

                <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
                    @foreach ($quickCards as $qc)
                        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-base font-semibold text-slate-900">{{ $qc['title'] }}</h3>
                                    <p class="mt-2 text-sm leading-6 text-slate-600">{{ $qc['desc'] }}</p>
                                </div>

                                @if ($qc['hint'])
                                    <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-slate-200 bg-slate-50 text-slate-700">
                                        {{ $qc['hint'] }}
                                    </span>
                                @endif
                            </div>

                            <div class="mt-5">
                                <a href="{{ $qc['href'] }}"
                                   class="inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold text-white shadow-sm hover:opacity-95"
                                   style="background-color: {{ $oaPrimary }};">
                                    {{ $qc['cta'] }} <span class="ml-2">→</span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Pending reviews (Flowbite table) --}}
            @if(($pendingReviews?->count() ?? 0) > 0)
                <section class="mt-10">
                    <div class="mb-4 flex items-end justify-between gap-4">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900">Pending reviews</h2>
                            <p class="mt-1 text-sm text-slate-600">A quick review helps professionals improve, and helps other patients choose.</p>
                        </div>

                        <a href="{{ route('patient.bookings.index') }}"
                           class="text-sm font-semibold hover:underline"
                           style="color: {{ $oaPrimary }};">
                            View all <span class="ml-1">→</span>
                        </a>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm text-slate-600">
                                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Professional</th>
                                    <th scope="col" class="px-6 py-3">Service</th>
                                    <th scope="col" class="px-6 py-3">Date</th>
                                    <th scope="col" class="px-6 py-3 text-right">Action</th>
                                </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                @foreach($recentReviewItems as $item)
                                    <tr class="bg-white">
                                        <td class="px-6 py-4 font-medium text-slate-900">
                                            {{ $item->resourcePerson?->name ?? 'Professional' }}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ $item->serviceProgram?->title ?? 'Session' }}
                                        </td>
                                        <td class="px-6 py-4">
                                            {{ optional($item->scheduled_at)->format('M d, Y') ?? '—' }}
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="{{ route('patient.bookings.show', $item) }}"
                                               class="inline-flex items-center justify-center rounded-lg bg-white px-3 py-1.5 text-xs font-semibold text-slate-900 ring-1 ring-slate-200 hover:bg-slate-50">
                                                Open <span class="ml-1">→</span>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if(($pendingReviews?->count() ?? 0) > 5)
                            <div class="border-t border-slate-100 px-6 py-4 text-xs text-slate-500">
                                Showing 5 of {{ (int) $pendingReviews->count() }} pending reviews.
                            </div>
                        @endif
                    </div>
                </section>
            @endif

            {{-- Placeholder / future widgets --}}
            <section class="mt-10">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm text-sm text-slate-600">
                    Recent activity and recommendations will appear here.
                </div>
            </section>

            <div class="h-6"></div>
        </div>
    </div>
@endsection
