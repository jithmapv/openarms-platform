@extends('layouts.app')

@php $fullBleed = true; @endphp

@section('title', 'Submit a Report')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto w-full max-w-4xl px-4 py-8 lg:py-10">

            {{-- Header --}}
            <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div class="min-w-0">
                    <a href="{{ url()->previous() }}"
                        class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-700 hover:text-emerald-800">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Back
                    </a>

                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Submit a report</h1>
                    <p class="mt-1 text-sm text-slate-600">
                        Use this form to report inappropriate behavior or content. Reports are reviewed by admins.
                    </p>
                </div>
            </div>

            {{-- Success message (after submit + redirect back) --}}
            @if (session('success'))
                <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-5 text-emerald-900">
                    <div class="flex items-start gap-3">
                        <div class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-emerald-100">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <div class="text-sm leading-6">
                            <p class="font-bold">Report submitted</p>
                            <p class="mt-1">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Guidance --}}
            <div class="mb-6 rounded-2xl border border-blue-200 bg-blue-50 p-5 text-blue-900">
                <div class="flex items-start gap-3">
                    <div class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-blue-100">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z" />
                        </svg>
                    </div>
                    <div class="text-sm leading-6">
                        <p class="font-bold">Before you submit</p>
                        <ul class="mt-1 space-y-1">
                            <li>• Include only relevant details (no personal contact details).</li>
                            <li>• If this is urgent or a safety issue, use the Crisis Support resources.</li>
                        </ul>
                    </div>
                </div>
                <a href="{{ route('crisis-support') }}"
                    class="mt-4 inline-flex items-center justify-center rounded-lg border border-blue-200 bg-white px-4 py-2 text-sm font-semibold text-blue-900 shadow-sm transition hover:bg-blue-50 focus:outline-none focus:ring-4 focus:ring-blue-200">
                    Crisis support resources
                </a>
            </div>

            {{-- Form card --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form method="POST" action="{{ route('reports.store') }}" class="space-y-6">
                    @csrf

                    {{-- Targets --}}
                    <input type="hidden" name="target_type"
                        value="{{ old('target_type', $targetType ?? request('target_type')) }}">
                    <input type="hidden" name="target_id"
                        value="{{ old('target_id', $targetId ?? request('target_id')) }}">
                    <input type="hidden" name="reported_user_id"
                        value="{{ old('reported_user_id', $reportedUserId ?? request('reported_user_id')) }}">
                    {{-- Optional: only if you use it elsewhere --}}
                    <input type="hidden" name="booking_id"
                        value="{{ old('booking_id', $bookingId ?? request('booking_id')) }}">

                    {{-- Report Type (MUST match controller: report_type) --}}
                    <div>
                        <label for="report_type" class="mb-1 block text-sm font-semibold text-slate-900">
                            Category <span class="text-rose-600">*</span>
                        </label>

                        @php
                            // MUST match ReportController validation Rule::in(...)
                            $types = [
                                'spam' => 'Spam / Scam',
                                'harassment' => 'Harassment',
                                'inappropriate_content' => 'Inappropriate content',
                                'misconduct' => 'Misconduct',
                                'fraud' => 'Fraud',
                                'other' => 'Other',
                            ];
                        @endphp

                        <select id="report_type" name="report_type" required @class([
                            'block w-full rounded-lg border bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:outline-none focus:ring-4',
                            'border-slate-200 focus:border-emerald-500 focus:ring-emerald-200' => !$errors->has(
                                'report_type'),
                            'border-rose-300 focus:border-rose-500 focus:ring-rose-200' => $errors->has(
                                'report_type'),
                        ])>
                            <option value="">Select a category</option>
                            @foreach ($types as $key => $label)
                                <option value="{{ $key }}" @selected(old('report_type') === $key)>{{ $label }}
                                </option>
                            @endforeach
                        </select>

                        @error('report_type')
                            <p class="mt-1 text-sm text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div>
                        <label for="description" class="mb-1 block text-sm font-semibold text-slate-900">
                            Description <span class="text-rose-600">*</span>
                        </label>

                        <textarea id="description" name="description" rows="6" required maxlength="1000"
                            placeholder="What happened? Include dates, context, and any relevant details." @class([
                                'block w-full rounded-lg border bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:outline-none focus:ring-4',
                                'border-slate-200 focus:border-emerald-500 focus:ring-emerald-200' => !$errors->has(
                                    'description'),
                                'border-rose-300 focus:border-rose-500 focus:ring-rose-200' => $errors->has(
                                    'description'),
                            ])>{{ old('description') }}</textarea>

                        <div class="mt-2 flex items-center justify-between">
                            @error('description')
                                <p class="text-sm text-rose-700">{{ $message }}</p>
                            @else
                                <p class="text-xs text-slate-500">Max 1000 characters</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <a href="{{ url()->previous() }}"
                            class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-900 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-200">
                            Cancel
                        </a>

                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-lg bg-rose-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-700 focus:outline-none focus:ring-4 focus:ring-rose-200">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 19V5m0 0l-7 7m7-7l7 7" />
                            </svg>
                            Submit report
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
@endsection
