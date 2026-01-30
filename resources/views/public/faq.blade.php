@extends('layouts.app')

@php $fullBleed = true; @endphp

@section('title', 'FAQ')

@section('content')
    <x-guest-navbar />

    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto w-full max-w-4xl px-4 py-8 lg:py-10">

            {{-- Header --}}
            <div class="mb-8">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Frequently asked questions</h1>
                <p class="mt-2 text-sm leading-6 text-slate-600">
                    Quick answers about booking, payments, privacy, and support.
                </p>
            </div>

            {{-- FAQ list (details = reliable + accessible) --}}
            <div class="space-y-4">
                @php
                    $faqs = [
                        [
                            'q' => 'How do I book a session?',
                            'a' =>
                                "Browse professionals, select a service/program, choose an available time slot, and complete payment. You'll receive confirmation immediately.",
                        ],
                        [
                            'q' => 'Can sessions overlap?',
                            'a' =>
                                'No. Bookings are designed to prevent overlaps for the same user and the same professional. Sessions are typically 1 hour.',
                        ],
                        [
                            'q' => 'What if I need to reschedule?',
                            'a' =>
                                'If rescheduling is allowed for your booking, you will see a Reschedule action in your booking details. Please reschedule as early as possible to keep availability.',
                        ],
                        [
                            'q' => 'How do verification and profiles work?',
                            'a' =>
                                'Professionals complete their profile and upload verification documents. Their profile becomes publicly bookable only after verification is completed.',
                        ],
                        [
                            'q' => 'How do reviews work?',
                            'a' =>
                                'After a completed session, you can submit a rating and (optional) comment. Reviews help others choose the right professional.',
                        ],
                        [
                            'q' => 'Is my data private?',
                            'a' =>
                                'We restrict access to sensitive information and provide reporting and verification flows to reduce misuse. Always avoid sharing personal contact details in public areas.',
                        ],
                        [
                            'q' => 'I’m in crisis. What should I do?',
                            'a' =>
                                "If you're in immediate danger or need urgent help, please use the Crisis Support page for emergency resources and guidance.",
                        ],
                    ];
                @endphp

                @foreach ($faqs as $i => $item)
                    <details class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-3">
                            <span class="text-sm font-semibold text-slate-900">{{ $item['q'] }}</span>
                            <span
                                class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-200 transition group-open:rotate-180">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </summary>

                        <div class="mt-3 text-sm leading-6 text-slate-600">
                            {{ $item['a'] }}
                        </div>
                    </details>
                @endforeach
            </div>

            {{-- CTA --}}
            <div class="mt-10 rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-sm">
                <h2 class="text-lg font-bold text-slate-900">Still have questions?</h2>
                <p class="mt-2 text-sm text-slate-600">
                    Contact us at <span class="font-semibold">support@mentalhealth.com</span>.
                </p>

                <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:justify-center">
                    <a href="{{ route('search.professionals') }}"
                        class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                        Get started
                    </a>

                    <a href="{{ route('crisis-support') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-rose-200 bg-rose-50 px-5 py-2.5 text-sm font-semibold text-rose-700 shadow-sm transition hover:bg-rose-100 focus:outline-none focus:ring-4 focus:ring-rose-200">
                        Get immediate help
                    </a>
                </div>
            </div>

        </div>
    </div>
@endsection
