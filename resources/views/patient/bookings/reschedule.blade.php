@extends('layouts.app')

@php
    $fullBleed = true;
@endphp

@section('title', 'Reschedule Booking')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto max-w-md px-4 py-10">

            <div class="mb-6 text-center">
                <h1 class="text-xl font-semibold text-slate-900">Reschedule Session</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Choose a new time for your session.
                </p>
            </div>

            <form method="POST" action="{{ route('patient.bookings.reschedule.store', $booking->id) }}"
                class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-4">
                @csrf

                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">
                        New Date & Time
                    </label>
                    <input type="datetime-local" name="scheduled_at" required
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm
                           focus:outline-none focus:ring-2 focus:ring-emerald-500" />
                </div>

                <button type="submit"
                    class="w-full rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white
                       hover:bg-emerald-700 focus:ring-2 focus:ring-emerald-500">
                    Confirm Reschedule
                </button>
            </form>

        </div>
    </div>
@endsection
