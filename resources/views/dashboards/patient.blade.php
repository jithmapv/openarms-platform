@extends('layouts.app')

@php
    $fullBleed = true;
    $hideTopNav = true;

    $oaPrimary = '#3FC787';

    // Safe defaults (so dashboard never crashes if null)
    $pendingReviews = $pendingReviews ?? collect();
    $stats = $stats ?? [];

    $upcomingSessions = (int)($stats['upcoming_sessions'] ?? 0);
    $completedSessions = (int)($stats['completed_sessions'] ?? 0);
    $savedProfessionals = (int)($stats['saved_professionals'] ?? 0);
@endphp

@section('title', $title ?? 'Patient Dashboard')

@section('content')
<div class="min-h-screen bg-slate-50">
    <div class="mx-auto w-full max-w-[1600px] px-4 sm:px-6 lg:px-8 py-6">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-[16rem_1fr]">

            {{-- Sidebar --}}
            <aside class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="mb-6">
                    <div class="flex items-center gap-2">
                        <span class="text-lg font-semibold tracking-tight text-slate-900">Open</span>
                        <span class="text-lg font-semibold tracking-tight" style="color: {{ $oaPrimary }};">Arms</span>
                    </div>
                    <p class="mt-1 text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Patient</p>
                </div>

                <nav class="space-y-1">
                    <a href="{{ route('patient.dashboard') }}"
                       class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-semibold
                              bg-emerald-50 text-emerald-800">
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

                    <div class="my-4 border-t border-slate-200"></div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                            <span>🚪</span> Logout
                        </button>
                    </form>
                </nav>
            </aside>

            {{-- Main --}}
            <main class="space-y-6">
                <div>
                    <h1 class="text-2xl font-semibold tracking-tight text-slate-900">
                        Welcome back <span class="ml-1">👋</span>
                    </h1>
                    <p class="mt-1 text-sm text-slate-600">
                        Manage your bookings, find professionals, and keep your profile up to date.
                    </p>
                </div>

                {{-- Stats --}}
                <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <p class="text-sm text-slate-600">Upcoming Bookings</p>
                        <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $upcomingSessions }}</p>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <p class="text-sm text-slate-600">Completed Sessions</p>
                        <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $completedSessions }}</p>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <p class="text-sm text-slate-600">Saved Professionals</p>
                        <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $savedProfessionals }}</p>
                    </div>
                </section>

                {{-- Placeholder panel --}}
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-600">
                        Recent activity and recommendations will appear here.
                    </p>
                </section>
            </main>

        </div>
    </div>
</div>
@endsection
