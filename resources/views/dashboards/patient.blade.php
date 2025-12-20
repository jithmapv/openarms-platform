@php
    $hideTopNav = true;
    $dashboardSidebar = true;

    // Narrower sidebar than admin
    $sidebarWidthClass  = 'lg:w-60';
    $sidebarOffsetClass = 'lg:ml-60';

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
    $upcomingSessions = (int)($stats['upcoming_sessions'] ?? 0);
    $totalBookings    = (int)($stats['total_bookings'] ?? 0);

    $profilePct = $profile->profile_completed ? 100 : (int)($stats['profile_pct'] ?? 60);

    $statCards = [
        [
            'labelTop' => 'Upcoming',
            'label'    => 'Sessions',
            'value'    => $upcomingSessions,
            'href'     => route('patient.bookings.index'),
            'link'     => 'View schedule',
            'tone'     => 'emerald',
            'icon'     => 'calendar',
        ],
        [
            'labelTop' => 'Total',
            'label'    => 'Bookings',
            'value'    => $totalBookings,
            'href'     => route('patient.bookings.index'),
            'link'     => 'View history',
            'tone'     => 'slate',
            'icon'     => 'list',
        ],
        [
            'labelTop' => 'Pending',
            'label'    => 'Reviews',
            'value'    => (int)($pendingReviews?->count() ?? 0),
            'href'     => route('patient.bookings.index'),
            'link'     => 'Write reviews',
            'tone'     => 'cyan',
            'icon'     => 'star',
        ],
        [
            'labelTop' => 'Profile',
            'label'    => 'Completion',
            'value'    => $profilePct . '%',
            'href'     => route('patient.profile.edit'),
            'link'     => 'Update profile',
            'tone'     => 'rose',
            'icon'     => 'user',
        ],
    ];

    $toneMap = [
        'emerald' => ['bg' => 'rgba(63, 199, 135, 0.14)', 'fg' => $oaPrimary, 'ring' => 'ring-emerald-100'],
        'slate'   => ['bg' => 'rgba(15, 23, 42, 0.04)',   'fg' => '#0f172a',  'ring' => 'ring-slate-200'],
        'cyan'    => ['bg' => 'rgba(61, 199, 174, 0.14)', 'fg' => '#0b3f36',  'ring' => 'ring-emerald-100'],
        'rose'    => ['bg' => 'rgba(244, 63, 94, 0.10)',  'fg' => '#9f1239',  'ring' => 'ring-rose-100'],
    ];

    $quickCards = [
        [
            'title' => 'Find Professionals',
            'desc'  => 'Browse verified professionals and book a session that fits your schedule.',
            'href'  => route('search.professionals'),
            'cta'   => 'Browse directory',
            'hint'  => null,
        ],
        [
            'title' => 'My Bookings',
            'desc'  => 'View upcoming sessions, meeting links, and your session history.',
            'href'  => route('patient.bookings.index'),
            'cta'   => 'View bookings',
            'hint'  => null,
        ],
        [
            'title' => 'Profile & Preferences',
            'desc'  => 'Keep your details up to date so professionals can support you better.',
            'href'  => route('patient.profile.edit'),
            'cta'   => 'Edit profile',
            'hint'  => $profile->profile_completed ? 'Complete' : 'Action needed',
        ],
    ];
@endphp

@extends('layouts.app')
@section('title', $vm['title'])

@section('sidebar')
    <div class="flex h-full w-full flex-col border-r border-slate-200 bg-white">
        <div class="px-5 py-5">
            <a href="{{ route('patient.dashboard') }}" class="inline-flex items-center gap-2">
                <span class="text-lg font-semibold tracking-tight text-slate-900">Open</span>
                <span class="text-lg font-semibold tracking-tight text-emerald-600">Arms</span>
            </a>
            <p class="mt-1 text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Patient</p>
        </div>

        <nav class="flex-1 px-3 pb-5">
            <div class="space-y-1">
                <a href="{{ route('patient.dashboard') }}"
                   class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-slate-900 bg-emerald-50">
                    <span>🏠</span> Dashboard
                </a>

                <a href="{{ route('search.professionals') }}"
                   class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    <span>🔎</span> Find Professionals
                </a>

                <a href="{{ route('patient.bookings.index') }}"
                   class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    <span>📅</span> My Bookings
                </a>

                <a href="{{ route('patient.profile.edit') }}"
                   class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    <span>👤</span> My Profile
                </a>
            </div>

            <div class="my-5 border-t border-slate-200"></div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    <span>🚪</span> Logout
                </button>
            </form>
        </nav>

        <div class="px-5 py-4 border-t border-slate-200 text-xs text-slate-500">
            © {{ date('Y') }} OpenArms
        </div>
    </div>
@endsection

@section('content')
    <div class="min-h-screen">
        {{-- Header --}}
        <div class="mb-8 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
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
            </div>
        </div>

        {{-- Profile hint --}}
        @if(!$profile->profile_completed)
            <section class="mb-6">
                <div class="rounded-2xl border border-amber-200 bg-white p-5 shadow-sm">
                    <h3 class="text-sm font-semibold text-slate-900">Complete your profile for better matches</h3>
                    <p class="mt-1 text-sm text-slate-600">
                        Add a few details so professionals can understand your needs before the first session.
                    </p>
                    <div class="mt-4">
                        <a href="{{ route('patient.profile.edit') }}"
                           class="inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold text-white"
                           style="background-color: {{ $oaPrimary }};">
                            Complete profile
                        </a>
                    </div>
                </div>
            </section>
        @endif

        {{-- Stats --}}
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach($statCards as $card)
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
                            <span class="text-sm">
                                @if($card['icon'] === 'calendar') 📅
                                @elseif($card['icon'] === 'list') 📋
                                @elseif($card['icon'] === 'star') ⭐
                                @else 👤
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </section>

        {{-- Quick actions --}}
        <section class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-3">
            @foreach($quickCards as $qc)
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-sm font-semibold text-slate-900">{{ $qc['title'] }}</h3>
                            <p class="mt-1 text-sm text-slate-600">{{ $qc['desc'] }}</p>
                        </div>

                        @if($qc['hint'])
                            <span class="inline-flex rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-semibold text-slate-700">
                                {{ $qc['hint'] }}
                            </span>
                        @endif
                    </div>

                    <div class="mt-4">
                        <a href="{{ $qc['href'] }}"
                           class="inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold text-white"
                           style="background-color: {{ $oaPrimary }};">
                            {{ $qc['cta'] }} <span class="ml-2">→</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </section>

        {{-- Placeholder --}}
        <section class="mt-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm text-sm text-slate-600">
                Recent activity and recommendations will appear here.
            </div>
        </section>
    </div>
@endsection
