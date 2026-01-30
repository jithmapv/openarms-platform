@extends('layouts.app')

@php
    $fullBleed = true;

    use Illuminate\Support\Facades\Route;

    $appName = config('app.name', 'OpenArms');

    $href = function (string $routeName, string $fallbackPath) {
        return Route::has($routeName) ? route($routeName) : url($fallbackPath);
    };

    $publicLinks = [
        ['label' => 'How it works', 'href' => $href('how-it-works', '/how-it-works')],
        ['label' => 'FAQ', 'href' => $href('faq', '/faq')],
        ['label' => 'About', 'href' => $href('about', '/about')],
    ];

    $legalLinks = [
        ['label' => 'Crisis support', 'href' => $href('crisis-support', '/crisis-support')],
        ['label' => 'Privacy policy', 'href' => $href('privacy', '/privacy')],
        ['label' => 'Terms of service', 'href' => $href('terms', '/terms')],
    ];

    $guestLinks = [
        ['label' => 'Professionals', 'href' => $href('search.professionals', '/professionals')],
        ['label' => 'Verify prescription', 'href' => $href('prescriptions.verify.form', '/prescriptions/verify')],
        ['label' => 'Login', 'href' => $href('login', '/login')],
        ['label' => 'Register', 'href' => $href('register', '/register')],
    ];
@endphp

@section('title', $appName)

@section('content')
    <div class="min-h-screen bg-white">
        {{-- Minimal top bar --}}
        <header class="sticky top-0 z-40 border-b border-slate-200/70 bg-white/85 backdrop-blur">
            <div class="mx-auto flex w-full max-w-6xl items-center justify-between px-4 py-3">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-600 text-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 21s-7-4.35-7-11a4 4 0 017-2.65A4 4 0 0119 10c0 6.65-7 11-7 11z" />
                        </svg>
                    </span>
                    <span class="text-sm font-extrabold tracking-tight text-slate-900">{{ $appName }}</span>
                </a>

                <nav class="hidden items-center gap-6 md:flex">
                    <a href="{{ $href('how-it-works', '/how-it-works') }}"
                        class="text-sm font-semibold text-slate-700 hover:text-slate-900">How it works</a>
                    <a href="{{ $href('search.professionals', '/professionals') }}"
                        class="text-sm font-semibold text-slate-700 hover:text-slate-900">Professionals</a>
                    <a href="{{ $href('faq', '/faq') }}"
                        class="text-sm font-semibold text-slate-700 hover:text-slate-900">FAQ</a>
                    <a href="{{ $href('crisis-support', '/crisis-support') }}"
                        class="text-sm font-semibold text-rose-700 hover:text-rose-800">Crisis support</a>
                </nav>

                <div class="flex items-center gap-2">
                    @auth
                        <a href="{{ $href('dashboard', '/dashboard') }}"
                            class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ $href('login', '/login') }}"
                            class="hidden rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-900 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-200 sm:inline-flex">
                            Log in
                        </a>
                        <a href="{{ $href('register', '/register') }}"
                            class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                            Create account
                        </a>
                    @endauth
                </div>
            </div>
        </header>

        {{-- Hero --}}
        <section class="relative">
            <div class="pointer-events-none absolute inset-0">
                <div class="absolute inset-x-0 top-0 h-80 from-emerald-50 to-transparent"></div>
            </div>

            <div class="mx-auto w-full max-w-6xl px-4 py-10 lg:py-14">
                <div class="grid items-start gap-10 lg:grid-cols-2">

                    {{-- Left --}}
                    <div>
                        <span
                            class="inline-flex items-center gap-2 rounded-full bg-white px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                            Safe • Private • Verified professionals
                        </span>

                        <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                            Find the right professional.
                            <span class="text-emerald-700">Book a 1-hour session</span>.
                        </h1>

                        <p class="mt-4 max-w-xl text-sm leading-6 text-slate-600">
                            Search by specialization and language, view verified profiles, and manage bookings from your
                            dashboard.
                            Profiles appear in search only after verification.
                        </p>

                        <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center">
                            <a href="{{ $href('search.professionals', '/professionals') }}"
                                class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                                Browse professionals
                            </a>

                            <a href="{{ $href('how-it-works', '/how-it-works') }}"
                                class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-900 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-200">
                                How it works
                            </a>

                            <a href="{{ $href('crisis-support', '/crisis-support') }}"
                                class="inline-flex items-center justify-center rounded-lg border border-rose-200 bg-rose-50 px-6 py-3 text-sm font-semibold text-rose-700 shadow-sm transition hover:bg-rose-100 focus:outline-none focus:ring-4 focus:ring-rose-200">
                                Urgent help
                            </a>
                        </div>

                        <div class="mt-6 grid gap-3 sm:grid-cols-2">
                            <div class="rounded-2xl border border-slate-200 bg-white p-4">
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Verification</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">Profiles go live only after review</p>
                            </div>
                            <div class="rounded-2xl border border-slate-200 bg-white p-4">
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Booking rules</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">No overlaps • 1 hour sessions</p>
                            </div>
                        </div>
                    </div>

                    {{-- Right --}}
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-bold text-slate-900">Start here</p>
                            <span
                                class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600 ring-1 ring-inset ring-slate-200">
                                Guest
                            </span>
                        </div>

                        <ol class="mt-5 space-y-4">
                            <li class="flex gap-3">
                                <span
                                    class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-emerald-600 text-xs font-bold text-white">1</span>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-900">Browse professionals</p>
                                    <p class="mt-1 text-sm text-slate-600">Find verified profiles with filters.</p>
                                </div>
                            </li>
                            <li class="flex gap-3">
                                <span
                                    class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-emerald-600 text-xs font-bold text-white">2</span>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-900">Book a slot</p>
                                    <p class="mt-1 text-sm text-slate-600">Choose a program and a 1‑hour session time.</p>
                                </div>
                            </li>
                            <li class="flex gap-3">
                                <span
                                    class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-emerald-600 text-xs font-bold text-white">3</span>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-900">Attend & review</p>
                                    <p class="mt-1 text-sm text-slate-600">After the session, leave feedback.</p>
                                </div>
                            </li>
                        </ol>

                        <div class="mt-6 grid gap-3 sm:grid-cols-2">
                            <a href="{{ $href('search.professionals', '/professionals') }}"
                                class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                                Search
                            </a>

                            <a href="{{ $href('prescriptions.verify.form', '/prescriptions/verify') }}"
                                class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-900 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-200">
                                Verify prescription
                            </a>
                        </div>

                        <div class="mt-4 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-900">
                            <div class="flex items-start gap-3">
                                <div
                                    class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-rose-100">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <p class="text-sm leading-6">
                                    <span class="font-bold">In crisis?</span> Use the crisis support page for immediate
                                    resources.
                                </p>
                            </div>
                            <a href="{{ $href('crisis-support', '/crisis-support') }}"
                                class="mt-3 inline-flex w-full items-center justify-center rounded-lg border border-rose-200 bg-white px-4 py-2 text-sm font-semibold text-rose-800 shadow-sm transition hover:bg-rose-100 focus:outline-none focus:ring-4 focus:ring-rose-200">
                                Crisis support
                            </a>
                        </div>
                    </div>

                </div>

                {{-- Feature strip --}}
                <div class="mt-10 grid gap-4 md:grid-cols-3">
                    <div class="rounded-2xl border border-slate-200 bg-white p-5">
                        <p class="text-sm font-bold text-slate-900">Verification-first</p>
                        <p class="mt-1 text-sm leading-6 text-slate-600">Professionals must complete verification before
                            appearing in booking pages.</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-5">
                        <p class="text-sm font-bold text-slate-900">Clean scheduling</p>
                        <p class="mt-1 text-sm leading-6 text-slate-600">Booking rules prevent overlaps and keep sessions
                            consistent.</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-5">
                        <p class="text-sm font-bold text-slate-900">Reporting tools</p>
                        <p class="mt-1 text-sm leading-6 text-slate-600">Users can report issues; admins review and respond
                            with resolution notes.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Footer (this is where all links live; clean + minimal) --}}
        <footer class="border-t border-slate-200 bg-white">
            <div class="mx-auto w-full max-w-6xl px-4 py-10">
                <div class="grid gap-8 md:grid-cols-4">
                    <div class="md:col-span-1">
                        <div class="flex items-center gap-2">
                            <span
                                class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-600 text-white">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 21s-7-4.35-7-11a4 4 0 017-2.65A4 4 0 0119 10c0 6.65-7 11-7 11z" />
                                </svg>
                            </span>
                            <p class="text-sm font-extrabold text-slate-900">{{ $appName }}</p>
                        </div>
                        <p class="mt-3 text-sm leading-6 text-slate-600">
                            Accessible, verified support with privacy-first workflows and clear reporting tools.
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Public</p>
                        <ul class="mt-3 space-y-2 text-sm">
                            @foreach ($publicLinks as $l)
                                <li><a href="{{ $l['href'] }}"
                                        class="font-semibold text-slate-700 hover:text-slate-900 hover:underline">{{ $l['label'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Legal</p>
                        <ul class="mt-3 space-y-2 text-sm">
                            @foreach ($legalLinks as $l)
                                <li><a href="{{ $l['href'] }}"
                                        class="font-semibold text-slate-700 hover:text-slate-900 hover:underline">{{ $l['label'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Guest</p>
                        <ul class="mt-3 space-y-2 text-sm">
                            @foreach ($guestLinks as $l)
                                <li><a href="{{ $l['href'] }}"
                                        class="font-semibold text-slate-700 hover:text-slate-900 hover:underline">{{ $l['label'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div
                    class="mt-10 flex flex-col gap-2 border-t border-slate-200 pt-6 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
                    <p>&copy; {{ date('Y') }} {{ $appName }}. All rights reserved.</p>
                    <p>Support: <span class="font-semibold text-slate-700">support@mentalhealth.com</span></p>
                </div>
            </div>
        </footer>
    </div>
@endsection
