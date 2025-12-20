@extends('layouts.app')

@php
    $fullBleed = true;

    // SAFETY: guarantee collection
    $bookings = $bookings ?? collect();
@endphp

@section('title', 'My Bookings')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

            <div class="mb-6">
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900">My Bookings</h1>
                <p class="mt-1 text-sm text-slate-600">
                    View and manage your upcoming and past sessions.
                </p>
            </div>

            @if ($bookings->isNotEmpty())

                <div class="grid gap-4">
                    @foreach ($bookings as $booking)
                        @php
                            $professional = $booking->resourcePerson?->user;
                        @endphp

                        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                                <div>
                                    <h3 class="text-base font-semibold text-slate-900">
                                        {{ $professional->name ?? 'Professional' }}
                                    </h3>

                                    <p class="mt-1 text-sm text-slate-600">
                                        {{ $booking->scheduled_at?->format('d M Y · h:i A') ?? '—' }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        Status:
                                        <span class="font-medium capitalize text-emerald-700">
                                            {{ $booking->status }}
                                        </span>
                                    </p>
                                </div>

                                <div class="flex gap-2">
                                    <a href="{{ route('patient.bookings.show', $booking->id) }}"
                                        class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                                        View
                                    </a>

                                    @if (method_exists($booking, 'canReschedule') && $booking->canReschedule())
                                        <a href="{{ route('patient.bookings.reschedule', $booking->id) }}"
                                            class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                                            Reschedule
                                        </a>
                                    @endif
                                </div>

                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination (ONLY if paginator) --}}
                @if ($bookings instanceof \Illuminate\Pagination\LengthAwarePaginator)
                    <div class="mt-6">
                        {{ $bookings->links() }}
                    </div>
                @endif
            @else
                <div class="rounded-2xl border border-slate-200 bg-white p-10 text-center shadow-sm">
                    <h3 class="text-base font-semibold text-slate-900">No bookings yet</h3>
                    <p class="mt-2 text-sm text-slate-600">
                        Browse professionals and book your first session.
                    </p>
                </div>
            @endif

        </div>
    </div>
@endsection
