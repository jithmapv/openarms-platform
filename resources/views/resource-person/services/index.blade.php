@extends('layouts.app')

@php
    $fullBleed = true;
@endphp

@section('title', 'My Services')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            {{-- Header --}}
            <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="text-2xl font-semibold tracking-tight text-slate-900">My Services</h1>
                    <p class="mt-1 text-sm text-slate-600">
                        Manage your service programs and offerings.
                    </p>
                </div>
                <a href="{{ route('resource-person.services.create') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Add New Service
                </a>
            </div>

            {{-- Messages --}}
            @if (session('success'))
                <div
                    class="mb-4 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900">
                    <div class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-emerald-100">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div class="text-sm font-medium">{{ session('success') }}</div>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-900">
                    <div class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-rose-100">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                    <div class="text-sm font-medium">{{ session('error') }}</div>
                </div>
            @endif

            @if ($services->isEmpty())
                {{-- Empty State --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-12 text-center shadow-sm">
                    <svg class="mx-auto h-16 w-16 text-slate-400 mb-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <h3 class="text-base font-semibold text-slate-900 mb-2">No services yet</h3>
                    <p class="text-sm text-slate-600 mb-6">Create your first service program to start accepting bookings</p>
                    <a href="{{ route('resource-person.services.create') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Create Your First Service
                    </a>
                </div>
            @else
                {{-- Services Grid --}}
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($services as $service)
                        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:shadow-md">
                            {{-- Service Header --}}
                            <div class="border-b border-slate-200 p-6">
                                <div class="mb-3 flex items-start justify-between">
                                    <h3 class="flex-1 text-base font-semibold text-slate-900">{{ $service->title }}</h3>
                                    @if ($service->is_active)
                                        <span
                                            class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                            Active
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center rounded-full bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-700 ring-1 ring-inset ring-slate-200">
                                            Inactive
                                        </span>
                                    @endif
                                </div>
                                <p class="line-clamp-3 text-sm text-slate-600">{{ $service->description }}</p>
                            </div>

                            {{-- Service Details --}}
                            <div class="space-y-3 bg-slate-50 p-6">
                                <div class="flex items-center text-sm">
                                    <svg class="mr-3 h-5 w-5 text-slate-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="text-slate-700">{{ $service->duration_minutes }} minutes</span>
                                </div>

                                <div class="flex items-center text-sm">
                                    <svg class="mr-3 h-5 w-5 text-slate-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span
                                        class="font-semibold text-slate-700">${{ number_format($service->price, 2) }}</span>
                                </div>

                                <div class="flex items-center text-sm">
                                    <svg class="mr-3 h-5 w-5 text-slate-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span
                                        class="capitalize text-slate-700">{{ str_replace('_', ' ', $service->delivery_mode->value ?? $service->delivery_mode) }}</span>
                                </div>

                                @if ($service->bookings_count > 0)
                                    <div class="flex items-center border-t border-slate-200 pt-2 text-sm">
                                        <svg class="mr-3 h-5 w-5 text-slate-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span class="text-slate-700">{{ $service->bookings_count }}
                                            {{ Str::plural('booking', $service->bookings_count) }}</span>
                                    </div>
                                @endif
                            </div>

                            {{-- Actions --}}
                            <div class="flex gap-2 border-t border-slate-200 bg-white p-4">
                                <a href="{{ route('resource-person.services.edit', $service) }}"
                                    class="flex-1 rounded-xl bg-slate-100 px-4 py-2 text-center text-sm font-medium text-slate-800 transition hover:bg-slate-200">
                                    Edit
                                </a>
                                <form action="{{ route('resource-person.services.destroy', $service) }}" method="POST"
                                    class="flex-1"
                                    onsubmit="return confirm('Are you sure you want to delete this service?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="w-full rounded-xl bg-rose-50 px-4 py-2 text-sm font-medium text-rose-600 transition hover:bg-rose-100">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
