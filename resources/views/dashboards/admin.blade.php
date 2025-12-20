@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
@php
    $oaPrimary = '#3FC787';

    $pendingVerifications = $stats['pending_verifications'] ?? 0;
    $totalUsers          = $stats['total_users'] ?? 0;
    $totalBookings       = $stats['total_bookings'] ?? 0;
    $pendingReports      = $stats['pending_reports'] ?? 0;

    $quickCards = [
        [
            'title' => 'Verification Queue',
            'desc'  => 'Review and approve professional credentials and qualifications.',
            'href'  => route('admin.verifications.index'),
            'cta'   => 'Review queue',
            'hint'  => $pendingVerifications > 0 ? "{$pendingVerifications} pending" : null,
            'icon'  => 'shield',
        ],
        [
            'title' => 'User Management',
            'desc'  => 'Manage user accounts and access states.',
            'href'  => route('admin.users.index'),
            'cta'   => 'Manage users',
            'hint'  => null,
            'icon'  => 'users',
        ],
        [
            'title' => 'Reports & Moderation',
            'desc'  => 'Handle user reports and resolve content issues.',
            'href'  => route('admin.reports.index'),
            'cta'   => 'View reports',
            'hint'  => $pendingReports > 0 ? "{$pendingReports} active" : null,
            'icon'  => 'flag',
        ],
        [
            'title' => 'Bookings',
            'desc'  => 'View bookings and open details for support or audits.',
            'href'  => route('admin.bookings.index'),
            'cta'   => 'View bookings',
            'hint'  => null,
            'icon'  => 'calendar',
        ],
        [
            'title' => 'Payments',
            'desc'  => 'Track payment history and investigate payment issues.',
            'href'  => route('admin.payments.index'),
            'cta'   => 'View payments',
            'hint'  => null,
            'icon'  => 'credit',
            'secondary' => [
                'href' => route('admin.payments.refunds'),
                'cta'  => 'Refunds',
            ],
        ],
        [
            'title' => 'Reviews & Replies',
            'desc'  => 'Moderate reviews and manage professional replies.',
            'href'  => route('admin.reviews.index'),
            'cta'   => 'Moderate reviews',
            'hint'  => null,
            'icon'  => 'chat',
        ],
        [
            'title' => 'Platform Feedback',
            'desc'  => 'Review feedback submitted by users and mark items resolved.',
            'href'  => route('admin.feedback.index'),
            'cta'   => 'View feedback',
            'hint'  => null,
            'icon'  => 'inbox',
        ],
        [
            'title' => 'Platform Settings',
            'desc'  => 'Configure platform-wide settings and operational toggles.',
            'href'  => route('admin.settings.index'),
            'cta'   => 'Open settings',
            'hint'  => null,
            'icon'  => 'settings',
        ],
        [
            'title' => 'Platform Analytics',
            'desc'  => 'View performance metrics and platform statistics.',
            'href'  => route('admin.analytics'),
            'cta'   => 'View analytics',
            'hint'  => null,
            'icon'  => 'chart',
        ],
    ];

    $statCards = [
        [
            'labelTop' => 'Pending',
            'label'    => 'Verifications',
            'value'    => $pendingVerifications,
            'href'     => route('admin.verifications.index'),
            'link'     => 'Review queue',
            'tone'     => 'emerald',
            'icon'     => 'shieldCheck',
        ],
        [
            'labelTop' => 'Total',
            'label'    => 'Users',
            'value'    => $totalUsers,
            'href'     => route('admin.users.index'),
            'link'     => 'Manage users',
            'tone'     => 'slate',
            'icon'     => 'user',
        ],
        [
            'labelTop' => 'Total',
            'label'    => 'Bookings',
            'value'    => $totalBookings,
            'href'     => route('admin.bookings.index'),
            'link'     => 'View bookings',
            'tone'     => 'cyan',
            'icon'     => 'calendar',
        ],
        [
            'labelTop' => 'Active',
            'label'    => 'Reports',
            'value'    => $pendingReports,
            'href'     => route('admin.reports.index'),
            'link'     => 'Review reports',
            'tone'     => 'rose',
            'icon'     => 'flag',
        ],
    ];

    $toneMap = [
        'emerald' => ['bg' => 'rgba(63, 199, 135, 0.14)', 'fg' => $oaPrimary, 'ring' => 'ring-emerald-100'],
        'slate'   => ['bg' => 'rgba(15, 23, 42, 0.04)',  'fg' => '#0f172a',  'ring' => 'ring-slate-200'],
        'cyan'    => ['bg' => 'rgba(61, 199, 174, 0.14)', 'fg' => '#0b3f36', 'ring' => 'ring-emerald-100'],
        'rose'    => ['bg' => 'rgba(244, 63, 94, 0.10)',  'fg' => '#9f1239', 'ring' => 'ring-rose-100'],
    ];
@endphp

<div class="min-h-screen bg-slate-50/60">
    <div class="mx-auto w-full max-w-[1600px] px-4 sm:px-6 lg:px-8 py-6 lg:py-8">

        {{-- Header --}}
        <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em]" style="color: {{ $oaPrimary }};">Admin</p>
                <h1 class="mt-1 text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">Dashboard</h1>
                <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-600">
                    Quick overview and shortcuts for moderation and operations.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-white px-3 py-1 text-xs text-gray-600 shadow-sm">
                    <span class="h-2 w-2 rounded-full" style="background-color: {{ $oaPrimary }};"></span>
                    System active
                </span>

                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-white px-3 py-1 text-xs text-gray-700 shadow-sm hover:bg-slate-50/60">
                    Home <span class="text-gray-400">→</span>
                </a>
            </div>
        </div>

        {{-- Stats --}}
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach($statCards as $card)
                @php
                    $tone = $toneMap[$card['tone']] ?? $toneMap['slate'];
                @endphp

                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wide text-gray-500">{{ $card['labelTop'] }}</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">{{ $card['label'] }}</p>
                            <p class="mt-4 text-3xl font-semibold tracking-tight text-gray-900">{{ $card['value'] }}</p>

                            <a href="{{ $card['href'] }}"
                               class="mt-3 inline-flex items-center text-xs font-semibold hover:underline"
                               style="color: {{ $oaPrimary }};">
                                {{ $card['link'] }} <span class="ml-1">→</span>
                            </a>
                        </div>

                        <div class="flex h-10 w-10 items-center justify-center rounded-xl ring-1 {{ $tone['ring'] }}"
                             style="background-color: {{ $tone['bg'] }}; color: {{ $tone['fg'] }};">
                            {{-- Simple inline icons --}}
                            @switch($card['icon'])
                                @case('shieldCheck')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                @break

                                @case('user')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M16 14a4 4 0 10-8 0m8 0a4 4 0 01-8 0m8 0v1a7 7 0 01-14 0v-1"/>
                                    </svg>
                                @break

                                @case('calendar')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                @break

                                @case('flag')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M5 5v16M5 5h11l-1 4 4 2-4 2 1 4H5"/>
                                    </svg>
                                @break
                            @endswitch
                        </div>
                    </div>
                </div>
            @endforeach
        </section>

        {{-- Calm alerts --}}
        @if($pendingVerifications > 0 || $pendingReports > 0)
            <section class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
                @if($pendingVerifications > 0)
                    <div class="rounded-2xl border border-amber-200 bg-white p-5 shadow-sm">
                        <h3 class="text-sm font-semibold text-gray-900">Pending verifications need attention</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            <span class="font-semibold text-gray-900">{{ $pendingVerifications }}</span> professional(s) waiting for verification.
                        </p>
                        <div class="mt-4">
                            <a href="{{ route('admin.verifications.index') }}"
                               class="inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold text-white"
                               style="background-color: {{ $oaPrimary }};">
                                Review now
                            </a>
                        </div>
                    </div>
                @endif

                @if($pendingReports > 0)
                    <div class="rounded-2xl border border-rose-200 bg-white p-5 shadow-sm">
                        <h3 class="text-sm font-semibold text-gray-900">Active reports require review</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            <span class="font-semibold text-gray-900">{{ $pendingReports }}</span> report(s) require moderation action.
                        </p>
                        <div class="mt-4">
                            <a href="{{ route('admin.reports.index') }}"
                               class="inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold text-white"
                               style="background-color: {{ $oaPrimary }};">
                                Review reports
                            </a>
                        </div>
                    </div>
                @endif
            </section>
        @endif

        {{-- Quick actions --}}
        <section class="mt-10">
            <div class="mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Quick actions</h2>
                <p class="mt-1 text-sm text-gray-600">Jump straight to the admin modules.</p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach($quickCards as $card)
                    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="text-base font-semibold text-gray-900">{{ $card['title'] }}</h3>
                                <p class="mt-2 text-sm leading-6 text-gray-600">{{ $card['desc'] }}</p>
                            </div>

                            @if(!empty($card['hint']))
                                <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold ring-1"
                                      style="background-color: rgba(63, 199, 135, 0.12); color: {{ $oaPrimary }}; border-color: rgba(63, 199, 135, 0.22);">
                                    {{ $card['hint'] }}
                                </span>
                            @endif
                        </div>

                        <div class="mt-5 flex flex-wrap items-center gap-2">
                            <a href="{{ $card['href'] }}"
                               class="inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold text-white"
                               style="background-color: {{ $oaPrimary }};">
                                {{ $card['cta'] }}
                            </a>

                            @if(!empty($card['secondary']))
                                <a href="{{ $card['secondary']['href'] }}"
                                   class="inline-flex items-center justify-center rounded-xl bg-white px-4 py-2 text-sm font-semibold text-gray-900 ring-1 ring-gray-200 hover:bg-slate-50/60">
                                    {{ $card['secondary']['cta'] }}
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <p class="mt-6 text-xs text-gray-500">
                Tip: keep verifications and reports low to improve platform trust and user conversion.
            </p>
        </section>

        <div class="h-6"></div>
    </div>
</div>
@endsection
