@extends('layouts.app')

@php
    $fullBleed = true;
@endphp

@section('title', 'Leave Review')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto max-w-md px-4 py-10">

            <div class="mb-6 text-center">
                <h1 class="text-xl font-semibold text-slate-900">Leave a Review</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Share your experience with the professional.
                </p>
            </div>

            <form method="POST" action="{{ route('patient.bookings.review.store', $booking->id) }}"
                class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-4">
                @csrf

                <div>patient.bookings.review.store
                    <label class="mb-1 block text-sm font-medium text-slate-700">Rating</label>
                    <select name="rating" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                        @for ($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}">{{ $i }} ⭐</option>
                        @endfor
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Review</label>
                    <textarea name="comment" rows="4" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"></textarea>
                </div>

                <button type="submit"
                    class="w-full rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                    Submit Review
                </button>
            </form>

        </div>
    </div>
@endsection
