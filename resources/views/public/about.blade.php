@extends('layouts.app')

@php $fullBleed = true; @endphp

@section('title', 'About')

@section('content')
    <x-guest-navbar />

    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto w-full max-w-6xl px-4 py-8 lg:py-10">

            {{-- Header --}}
            <div class="mb-8">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">About our platform</h1>
                <p class="mt-2 max-w-3xl text-sm leading-6 text-slate-600">
                    Connecting individuals with qualified professionals for accessible, confidential, and quality care.
                </p>
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                {{-- Main --}}
                <div class="lg:col-span-2 space-y-6">

                    {{-- Mission --}}
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h2 class="text-lg font-bold text-slate-900">Our mission</h2>
                        <p class="mt-3 text-sm leading-6 text-slate-700">
                            We believe everyone deserves access to quality support—without unnecessary barriers.
                            Our platform makes it easy to find the right professional, book a session, and get help in a
                            secure,
                            privacy-respecting environment.
                        </p>
                    </div>

                    {{-- What we offer --}}
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h2 class="text-lg font-bold text-slate-900">What we offer</h2>

                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                                <p class="text-sm font-bold text-slate-900">Verified professionals</p>
                                <p class="mt-1 text-sm leading-6 text-slate-600">
                                    Profiles are reviewed and verified before being listed for bookings.
                                </p>
                            </div>

                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                                <p class="text-sm font-bold text-slate-900">Simple booking</p>
                                <p class="mt-1 text-sm leading-6 text-slate-600">
                                    Find a professional, choose a program, and book an available 1-hour slot.
                                </p>
                            </div>

                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                                <p class="text-sm font-bold text-slate-900">Secure records</p>
                                <p class="mt-1 text-sm leading-6 text-slate-600">
                                    Sensitive documents and prescriptions are handled with verification and auditability in
                                    mind.
                                </p>
                            </div>

                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                                <p class="text-sm font-bold text-slate-900">Respectful community</p>
                                <p class="mt-1 text-sm leading-6 text-slate-600">
                                    Reporting and moderation tools help keep the platform safe for everyone.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Values --}}
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h2 class="text-lg font-bold text-slate-900">Our values</h2>

                        <ul class="mt-4 space-y-3 text-sm text-slate-700">
                            <li class="flex gap-3">
                                <span
                                    class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                </span>
                                <div>
                                    <p class="font-semibold text-slate-900">Trust</p>
                                    <p class="mt-0.5 text-slate-600">Clear verification, transparent programs, and
                                        accountable workflows.</p>
                                </div>
                            </li>

                            <li class="flex gap-3">
                                <span
                                    class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-blue-100 text-blue-700">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z" />
                                    </svg>
                                </span>
                                <div>
                                    <p class="font-semibold text-slate-900">Privacy</p>
                                    <p class="mt-0.5 text-slate-600">We minimize exposure and keep sensitive details
                                        access-controlled.</p>
                                </div>
                            </li>

                            <li class="flex gap-3">
                                <span
                                    class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-amber-100 text-amber-700">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 11V7m0 8h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </span>
                                <div>
                                    <p class="font-semibold text-slate-900">Support</p>
                                    <p class="mt-0.5 text-slate-600">Clear guidance, crisis resources, and help when things
                                        go wrong.</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>

                {{-- Right rail --}}
                <div class="lg:col-span-1 space-y-6">

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-bold text-slate-900">Ready to get started?</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Browse professionals and choose a program that fits your needs.
                        </p>

                        <a href="{{ route('search.professionals') }}"
                            class="mt-5 inline-flex w-full items-center justify-center rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                            Find a professional
                        </a>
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
                                <span class="font-bold">Need urgent help?</span> If you’re in crisis or in immediate danger,
                                please use the crisis support resources.
                            </p>
                        </div>

                        <a href="{{ route('crisis-support') }}"
                            class="mt-4 inline-flex w-full items-center justify-center rounded-lg border border-blue-200 bg-white px-5 py-2.5 text-sm font-semibold text-blue-900 shadow-sm transition hover:bg-blue-50 focus:outline-none focus:ring-4 focus:ring-blue-200">
                            Crisis support resources
                        </a>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-bold text-slate-900">Contact</h3>
                        <p class="mt-2 text-sm text-slate-600">
                            Email: <span class="font-semibold">support@mentalhealth.com</span>
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
