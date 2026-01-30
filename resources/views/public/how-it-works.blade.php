@extends('layouts.app')

@php $fullBleed = true; @endphp

@section('title', 'How It Works')

@section('content')
    <x-guest-navbar />

    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto w-full max-w-6xl px-4 py-8 lg:py-10">

            {{-- Header --}}
            <div class="mb-8 text-center">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">How it works</h1>
                <p class="mt-2 text-sm leading-6 text-slate-600">
                    Getting started is simple. Follow these steps to begin your journey.
                </p>
            </div>

            {{-- Steps --}}
            <div class="grid gap-6 lg:grid-cols-2">
                @php
                    $steps = [
                        [
                            'n' => 1,
                            'title' => 'Create your account',
                            'desc' => 'Sign up and complete your basic profile so we can personalize the experience.',
                        ],
                        [
                            'n' => 2,
                            'title' => 'Browse professionals',
                            'desc' =>
                                'Use search and filters to find a professional by specialization, language, and reviews.',
                        ],
                        [
                            'n' => 3,
                            'title' => 'Choose a service and time',
                            'desc' => 'Select a program and pick an available one-hour session slot.',
                        ],
                        [
                            'n' => 4,
                            'title' => 'Attend and review',
                            'desc' => 'Join your session. After completion, share feedback to help others.',
                        ],
                    ];
                @endphp

                @foreach ($steps as $s)
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-start gap-4">
                            <div
                                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-600 text-lg font-bold text-white">
                                {{ $s['n'] }}
                            </div>
                            <div class="min-w-0">
                                <h2 class="text-lg font-bold text-slate-900">{{ $s['title'] }}</h2>
                                <p class="mt-2 text-sm leading-6 text-slate-600">{{ $s['desc'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- CTA + crisis --}}
            <div class="mt-10 grid gap-6 lg:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-slate-900">Start booking</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Ready to begin? Browse professionals and choose a service that fits your needs.
                    </p>
                    <a href="{{ route('search.professionals') }}"
                        class="mt-5 inline-flex w-full items-center justify-center rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                        Find a professional
                    </a>
                </div>

                <div class="rounded-2xl border border-rose-200 bg-rose-50 p-6 text-rose-900">
                    <div class="flex items-start gap-3">
                        <div class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-rose-100">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="text-sm leading-6">
                            <p class="font-bold">Need help now?</p>
                            <p class="mt-1">
                                If you're in crisis or need immediate assistance, please use crisis support resources.
                            </p>
                        </div>
                    </div>

                    <a href="{{ route('crisis-support') }}"
                        class="mt-4 inline-flex w-full items-center justify-center rounded-lg border border-rose-200 bg-white px-5 py-2.5 text-sm font-semibold text-rose-800 shadow-sm transition hover:bg-rose-100 focus:outline-none focus:ring-4 focus:ring-rose-200">
                        Crisis support resources
                    </a>
                </div>
            </div>

        </div>
    </div>
@endsection
