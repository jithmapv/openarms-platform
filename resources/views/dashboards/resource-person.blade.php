@php
    $oaPrimary = '#3FC787';

    $vm = $vm ?? get_defined_vars();
    $title = $vm['title'] ?? 'Resource Person Dashboard';

    $user = $vm['user'] ?? auth()->user();
    $profile = $vm['profile'] ?? null;

    $stats = $vm['stats'] ?? [];
    $pendingBookings = (int) ($stats['pending_bookings'] ?? 0);
    $upcomingBookings = (int) ($stats['upcoming_bookings'] ?? 0);
    $totalServices = (int) ($stats['total_services'] ?? 0);
    $totalEarnings = $stats['total_earnings'] ?? null; // optional

    $verification = $profile?->verification_status?->value ?? ($profile?->verification_status ?? 'unknown');
    $verification = is_string($verification) ? strtolower($verification) : 'unknown';
    $isVerified = $verification === 'verified';

    $hasBookingsRoute = \Illuminate\Support\Facades\Route::has('resource-person.bookings.index');
    $hasServicesRoute = \Illuminate\Support\Facades\Route::has('resource-person.services.index');

    $statCards = [
        [
            'labelTop' => 'Pending',
            'label' => 'Bookings',
            'value' => $pendingBookings,
            'href' => $hasBookingsRoute ? route('resource-person.bookings.index') : '#',
            'link' => 'Review requests',
            'tone' => 'amber',
            'icon' => 'inbox',
        ],
        [
            'labelTop' => 'Upcoming',
            'label' => 'Sessions',
            'value' => $upcomingBookings,
            'href' => $hasBookingsRoute ? route('resource-person.bookings.index') : '#',
            'link' => 'View schedule',
            'tone' => 'emerald',
            'icon' => 'calendar',
        ],
        [
            'labelTop' => 'Active',
            'label' => 'Services',
            'value' => $totalServices,
            'href' => $hasServicesRoute ? route('resource-person.services.index') : '#',
            'link' => 'Manage services',
            'tone' => 'slate',
            'icon' => 'briefcase',
        ],
        [
            'labelTop' => 'Verification',
            'label' => 'Status',
            'value' => ucfirst($verification),
            'href' => route('resource-person.profile.edit'),
            'link' => 'Update profile',
            'tone' => $isVerified ? 'emerald' : 'rose',
            'icon' => 'shield',
        ],
    ];

    $toneMap = [
        'emerald' => ['bg' => 'rgba(63, 199, 135, 0.14)', 'fg' => $oaPrimary, 'ring' => 'ring-emerald-100'],
        'slate' => ['bg' => 'rgba(15, 23, 42, 0.04)', 'fg' => '#0f172a', 'ring' => 'ring-slate-200'],
        'amber' => ['bg' => 'rgba(245, 158, 11, 0.14)', 'fg' => '#92400e', 'ring' => 'ring-amber-100'],
        'rose' => ['bg' => 'rgba(244, 63, 94, 0.10)', 'fg' => '#9f1239', 'ring' => 'ring-rose-100'],
    ];

    $quickCards = [
        [
            'title' => 'Booking Requests',
            'desc' => 'Approve or reject incoming session requests without missing deadlines.',
            'href' => $hasBookingsRoute ? route('resource-person.bookings.index') : '#',
            'cta' => 'Open bookings',
            'hint' => $pendingBookings > 0 ? "{$pendingBookings} pending" : null,
        ],
        [
            'title' => 'Services & Pricing',
            'desc' => 'Keep service titles, hourly rate, and descriptions accurate for higher conversion.',
            'href' => $hasServicesRoute ? route('resource-person.services.index') : '#',
            'cta' => 'Manage services',
            'hint' => null,
        ],
        [
            'title' => 'Profile & Verification',
            'desc' => 'Complete bio, qualifications, and verification documents to be visible in booking pages.',
            'href' => route('resource-person.profile.edit'),
            'cta' => 'Update profile',
            'hint' => $isVerified ? 'Verified' : 'Action needed',
        ],
    ];
@endphp

@extends('layouts.app')
@section('title', $title)

@section('content')
    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto w-full max-w-[1600px] px-4 sm:px-6 lg:px-8 py-6 lg:py-8">

            {{-- Header --}}
            <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em]" style="color: {{ $oaPrimary }};">Resource
                        person</p>
                    <h1 class="mt-1 text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">Dashboard</h1>
                    <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-600">
                        Welcome back, <span class="font-semibold text-slate-900">{{ $user?->name }}</span>.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-semibold text-slate-700 shadow-sm">
                        <span class="h-2 w-2 rounded-full {{ $isVerified ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                        Verification: {{ ucfirst($verification) }}
                    </span>

                    <a href="{{ route('resource-person.profile.edit') }}"
                        class="inline-flex items-center gap-2 rounded-full bg-white px-3 py-1 text-xs font-semibold text-slate-700 shadow-sm ring-1 ring-slate-200 hover:bg-slate-50">
                        Edit profile <span class="text-slate-400">→</span>
                    </a>
                </div>
            </div>

            {{-- Alert: verification gate (Flowbite alert styling) --}}
            @if (!$isVerified)
                <div class="mb-6 rounded-2xl border border-amber-200 bg-white p-5 shadow-sm">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0">
                            <h3 class="text-sm font-semibold text-slate-900">Finish verification to appear in booking pages
                            </h3>
                            <p class="mt-1 text-sm text-slate-600">
                                Your profile can be edited, but it won’t be shown publicly until verification is completed.
                                Make sure bio, qualifications and documents are filled.
                            </p>
                            <ul class="mt-3 space-y-1 text-sm text-slate-700">
                                <li class="flex gap-2"><span class="mt-2 h-1.5 w-1.5 rounded-full"
                                        style="background-color: {{ $oaPrimary }};"></span> Professional bio + profile
                                    photo</li>
                                <li class="flex gap-2"><span class="mt-2 h-1.5 w-1.5 rounded-full"
                                        style="background-color: {{ $oaPrimary }};"></span> Education / professional
                                    qualifications / certifications</li>
                                <li class="flex gap-2"><span class="mt-2 h-1.5 w-1.5 rounded-full"
                                        style="background-color: {{ $oaPrimary }};"></span> Upload verification documents
                                    (PNG/JPG/PDF)</li>
                            </ul>
                        </div>

                        <div class="shrink-0">
                            <a href="{{ route('resource-person.profile.edit') }}"
                                class="inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold text-white shadow-sm hover:opacity-95"
                                style="background-color: {{ $oaPrimary }};">
                                Complete verification
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Stats --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($statCards as $card)
                    @php $tone = $toneMap[$card['tone']] ?? $toneMap['slate']; @endphp

                    <div
                        class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">
                                    {{ $card['labelTop'] }}</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">{{ $card['label'] }}</p>
                                <p class="mt-4 text-3xl font-semibold tracking-tight text-slate-900">{{ $card['value'] }}
                                </p>

                                <a href="{{ $card['href'] }}"
                                    class="mt-3 inline-flex items-center text-xs font-semibold hover:underline"
                                    style="color: {{ $oaPrimary }};">
                                    {{ $card['link'] }} <span class="ml-1">→</span>
                                </a>
                            </div>

                            <div class="flex h-10 w-10 items-center justify-center rounded-xl ring-1 {{ $tone['ring'] }}"
                                style="background-color: {{ $tone['bg'] }}; color: {{ $tone['fg'] }};">
                                @switch($card['icon'])
                                    @case('inbox')
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0l-2 5H8l-2-5m16 0H4" />
                                        </svg>
                                    @break

                                    @case('calendar')
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    @break

                                    @case('briefcase')
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M10 6a2 2 0 012-2h0a2 2 0 012 2v2h4a2 2 0 012 2v9a2 2 0 01-2 2H6a2 2 0 01-2-2v-9a2 2 0 012-2h4V6z" />
                                        </svg>
                                    @break

                                    @default
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 2l7 4v6c0 5-3 9-7 10-4-1-7-5-7-10V6l7-4z" />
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
                    <p class="mt-1 text-sm text-slate-600">The high-impact actions that affect visibility and bookings.</p>
                </div>

                <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
                    @foreach ($quickCards as $qc)
                        <div
                            class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-base font-semibold text-slate-900">{{ $qc['title'] }}</h3>
                                    <p class="mt-2 text-sm leading-6 text-slate-600">{{ $qc['desc'] }}</p>
                                </div>

                                @if (!empty($qc['hint']))
                                    <span
                                        class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-slate-200 bg-slate-50 text-slate-700">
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

                <p class="mt-6 text-xs text-slate-500">
                    Tip: Keeping your services accurate and responding to booking requests quickly improves conversion.
                </p>
            </section>

            {{-- Recent Activity --}}
            <section class="mt-10">
                <div class="mb-4">
                    <h2 class="text-lg font-semibold text-slate-900">Recent bookings</h2>
                    <p class="mt-1 text-sm text-slate-600">Latest booking requests and upcoming sessions.</p>
                </div>

                @php
                    $recentBookings = $vm['recentBookings'] ?? collect();
                @endphp

                @if ($recentBookings->isEmpty())
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm text-sm text-slate-600">
                        No recent bookings. New requests and upcoming sessions will appear here.
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach ($recentBookings as $booking)
                            @php
                                $statusValue = $booking->status->value;
                                $statusBadge = match ($statusValue) {
                                    'confirmed' => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200',
                                    'pending' => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200',
                                    default => 'bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-200',
                                };
                            @endphp

                            <div
                                class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-start gap-3">
                                            <div class="flex-1">
                                                <h3 class="text-base font-semibold text-slate-900">
                                                    {{ $booking->serviceProgram->title ?? 'Session' }}
                                                </h3>
                                                <p class="mt-1 text-sm text-slate-600">
                                                    with {{ $booking->patient->name ?? 'Patient' }}
                                                </p>
                                                <div class="mt-2 flex flex-wrap items-center gap-2 text-sm">
                                                    <span class="font-medium text-slate-900">
                                                        {{ $booking->scheduled_at->format('D, M j, Y · g:i A') }}
                                                    </span>
                                                    <span
                                                        class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $statusBadge }}">
                                                        {{ ucfirst($statusValue) }}
                                                    </span>
                                                </div>
                                                @if ($booking->google_meet_link && $statusValue === 'confirmed')
                                                    <div class="mt-2">
                                                        <a href="{{ $booking->google_meet_link }}" target="_blank"
                                                            rel="noopener noreferrer"
                                                            class="inline-flex items-center gap-1.5 text-xs font-medium hover:underline"
                                                            style="color: {{ $oaPrimary }};">
                                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                                                                stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                                            </svg>
                                                            Google Meet Link
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex gap-2">
                                        <a href="{{ route('resource-person.bookings.show', $booking) }}"
                                            class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">
                                            View
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if ($hasBookingsRoute)
                        <div class="mt-4 text-center">
                            <a href="{{ route('resource-person.bookings.index') }}"
                                class="inline-flex items-center text-sm font-semibold hover:underline"
                                style="color: {{ $oaPrimary }};">
                                View all bookings <span class="ml-1">→</span>
                            </a>
                        </div>
                    @endif
                @endif
            </section>

            <div class="h-6"></div>
        </div>
    </div>
@endsection
