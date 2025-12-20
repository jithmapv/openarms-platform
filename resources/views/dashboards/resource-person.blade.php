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
    $verification = $profile?->verification_status?->value ?? ($profile?->verification_status ?? 'unknown');
@endphp

@extends('layouts.app')
@section('title', $title)

@section('content')
    <div class="min-h-screen">
        <div class="mb-8 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em]" style="color: {{ $oaPrimary }};">Resource
                    Person</p>
                <h1 class="mt-1 text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">Dashboard</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Welcome back, <span class="font-semibold text-slate-900">{{ $user?->name }}</span>.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <span
                    class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-semibold text-slate-700 shadow-sm">
                    <span
                        class="h-2 w-2 rounded-full {{ $verification === 'verified' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                    Verification: {{ ucfirst($verification) }}
                </span>
            </div>
        </div>

        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Pending</p>
                <p class="mt-1 text-sm font-semibold text-slate-900">Bookings</p>
                <p class="mt-4 text-3xl font-semibold tracking-tight text-slate-900">{{ $pendingBookings }}</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Upcoming</p>
                <p class="mt-1 text-sm font-semibold text-slate-900">Sessions</p>
                <p class="mt-4 text-3xl font-semibold tracking-tight text-slate-900">{{ $upcomingBookings }}</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Active</p>
                <p class="mt-1 text-sm font-semibold text-slate-900">Services</p>
                <p class="mt-4 text-3xl font-semibold tracking-tight text-slate-900">{{ $totalServices }}</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Next step</p>
                <p class="mt-1 text-sm font-semibold text-slate-900">Profile</p>
                <p class="mt-4 text-sm text-slate-600">
                    Keep your profile and services updated to receive more bookings.
                </p>
                <div class="mt-4">
                    <a href="{{ route('resource-person.profile.edit') }}"
                        class="inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold text-white"
                        style="background-color: {{ $oaPrimary }};">
                        Update profile →
                    </a>
                </div>
            </div>
        </section>

        <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm text-sm text-slate-600">
            Recent activity and booking requests will appear here.
        </section>
    </div>
@endsection
