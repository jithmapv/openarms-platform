@extends('layouts.admin')

@section('title', 'Admin - Report Details')

@section('content')
@php
    $oaPrimary = '#3FC787';

    $statusBadges = [
        'pending'       => 'bg-yellow-100 text-yellow-800 ring-1 ring-yellow-200',
        'investigating' => 'bg-blue-100 text-blue-800 ring-1 ring-blue-200',
        'resolved'      => 'bg-emerald-100 text-emerald-800 ring-1 ring-emerald-200',
        'dismissed'     => 'bg-gray-100 text-gray-800 ring-1 ring-gray-200',
    ];

    $statusKey = $report->status ?? 'pending';
    $statusCls = $statusBadges[$statusKey] ?? 'bg-gray-100 text-gray-800 ring-1 ring-gray-200';

    $typePill = 'bg-gray-100 text-gray-700 ring-1 ring-gray-200';
@endphp

{{-- Header --}}
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Moderation</p>
        <h1 class="mt-1 text-2xl sm:text-3xl font-semibold text-gray-900">
            Report Details <span class="text-gray-400">#{{ $report->id }}</span>
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Review report context, content, and take action if required.
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-2">
        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusCls }}">
            {{ ucfirst($statusKey) }}
        </span>

        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $typePill }}">
            {{ ucfirst(str_replace('_', ' ', $report->report_type)) }}
        </span>

        <a href="{{ route('admin.reports.index') }}"
           class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
            <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Back
        </a>
    </div>
</div>

{{-- Success message --}}
@if(session('success'))
    <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
        {{ session('success') }}
    </div>
@endif

{{-- Top summary strip --}}
<div class="mb-6 rounded-2xl border border-gray-200 bg-white shadow-sm">
    <div class="px-5 py-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-3">
            <div class="h-10 w-10 rounded-lg flex items-center justify-center"
                 style="background-color: rgba(63, 199, 135, 0.14); color: {{ $oaPrimary }};">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>

            <div>
                <p class="text-sm font-semibold text-gray-900">
                    Reported at {{ $report->created_at->format('M j, Y') }}
                </p>
                <p class="text-sm text-gray-500">
                    {{ $report->created_at->format('g:i A') }}
                    <span class="text-gray-300 px-2">•</span>
                    Status: <span class="font-semibold text-gray-700">{{ ucfirst($statusKey) }}</span>
                </p>
            </div>
        </div>

        @if($report->booking_id)
            <a href="{{ route('admin.bookings.show', $report->booking_id) }}"
               class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                Booking #{{ $report->booking_id }}
                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        @endif
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Left: Report info + content --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- Report Information --}}
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
            <div class="border-b border-gray-200 px-5 py-4">
                <h2 class="text-base font-semibold text-gray-900">Report Information</h2>
                <p class="mt-1 text-sm text-gray-500">Core report metadata and description.</p>
            </div>

            <div class="p-5">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <dt class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Type</dt>
                        <dd class="mt-1 text-sm font-semibold text-gray-900">
                            {{ ucfirst(str_replace('_', ' ', $report->report_type)) }}
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Reported At</dt>
                        <dd class="mt-1 text-sm text-gray-700">
                            {{ $report->created_at->format('F j, Y \a\t g:i A') }}
                        </dd>
                    </div>

                    @if($report->target_type && $report->target_id)
                        <div class="md:col-span-2">
                            <dt class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Reported Content Reference</dt>
                            <dd class="mt-1 text-sm text-gray-700">
                                {{ class_basename($report->target_type) }} #{{ $report->target_id }}
                            </dd>
                        </div>
                    @endif
                </dl>

                <div class="mt-6">
                    <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase mb-2">Description</p>
                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                        <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $report->description }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Reported content context --}}
        @if($report->target)
            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
                <div class="border-b border-gray-200 px-5 py-4">
                    <h2 class="text-base font-semibold text-gray-900">Reported Content</h2>
                    <p class="mt-1 text-sm text-gray-500">Context to help you judge the report faster.</p>
                </div>

                <div class="p-5">
                    @if($report->target_type === 'App\\Models\\Review')
                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                            <p class="text-sm text-gray-600 mb-2">
                                Review by <span class="font-semibold text-gray-900">{{ $report->target->patient->name ?? 'Unknown' }}</span>
                            </p>

                            <div class="flex items-center gap-2 mb-2">
                                <x-rating-stars :rating="$report->target->rating" :size="4" />
                            </div>

                            <p class="text-sm text-gray-800 whitespace-pre-wrap">
                                {{ $report->target->comment }}
                            </p>
                        </div>
                    @elseif($report->target_type === 'App\\Models\\User')
                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                            <p class="font-semibold text-gray-900">{{ $report->target->name }}</p>
                            <p class="text-sm text-gray-600">{{ $report->target->email }}</p>
                            <p class="text-sm text-gray-600">
                                Role: {{ ucfirst($report->target->role->value ?? 'user') }}
                            </p>

                            @if(Route::has('admin.users.show'))
                                <a href="{{ route('admin.users.show', $report->target) }}"
                                   class="mt-3 inline-flex items-center gap-2 text-sm font-semibold hover:underline"
                                   style="color: {{ $oaPrimary }};">
                                    View full profile
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            @endif
                        </div>
                    @elseif($report->target_type === 'App\\Models\\Message')
                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                            <p class="text-sm text-gray-600 mb-2">
                                Message from <span class="font-semibold text-gray-900">{{ $report->target->sender->name ?? 'Unknown' }}</span>
                            </p>
                            <p class="text-sm text-gray-800 whitespace-pre-wrap">{{ $report->target->content }}</p>
                        </div>
                    @else
                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 text-sm text-gray-600">
                            Content preview not available for this target type.
                        </div>
                    @endif
                </div>
            </div>
        @endif

        {{-- Resolution info --}}
        @if($report->status === 'resolved' && $report->resolution_notes)
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 shadow-sm overflow-hidden">
                <div class="border-b border-emerald-200 px-5 py-4">
                    <h2 class="text-base font-semibold text-emerald-900">Resolution Details</h2>
                    <p class="mt-1 text-sm text-emerald-800/80">What was done and when.</p>
                </div>

                <div class="p-5 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-xs font-semibold tracking-wider text-emerald-700 uppercase">Resolved At</p>
                            <p class="mt-1 text-sm font-semibold text-emerald-900">
                                {{ $report->resolved_at?->format('F j, Y \a\t g:i A') }}
                            </p>
                        </div>

                        @if($report->assignedTo)
                            <div>
                                <p class="text-xs font-semibold tracking-wider text-emerald-700 uppercase">Resolved By</p>
                                <p class="mt-1 text-sm font-semibold text-emerald-900">
                                    {{ $report->assignedTo->name }}
                                </p>
                            </div>
                        @endif
                    </div>

                    <div class="rounded-xl border border-emerald-200 bg-white p-4">
                        <p class="text-xs font-semibold tracking-wider text-emerald-700 uppercase mb-2">Resolution Notes</p>
                        <p class="text-sm text-emerald-900 whitespace-pre-wrap">{{ $report->resolution_notes }}</p>
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- Right: People + Actions --}}
    <div class="space-y-6">

        {{-- People --}}
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
            <div class="border-b border-gray-200 px-5 py-4">
                <h2 class="text-base font-semibold text-gray-900">People</h2>
                <p class="mt-1 text-sm text-gray-500">Reporter and reported user.</p>
            </div>

            <div class="p-5 space-y-4">
                <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                    <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Reporter</p>
                    <p class="mt-1 text-sm font-semibold text-gray-900">{{ $report->reporter->name }}</p>
                    <p class="text-sm text-gray-600">{{ $report->reporter->email }}</p>
                </div>

                <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                    <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Reported User</p>
                    <p class="mt-1 text-sm font-semibold text-gray-900">{{ $report->reportedUser->name }}</p>
                    <p class="text-sm text-gray-600">{{ $report->reportedUser->email }}</p>

                    <div class="mt-3 flex flex-wrap gap-2">
                        @if(Route::has('admin.users.show'))
                            <a href="{{ route('admin.users.show', $report->reported_user_id) }}"
                               class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                                View Profile
                            </a>
                        @endif

                        @if(Route::has('admin.users.toggleStatus'))
                            <form action="{{ route('admin.users.toggleStatus', $report->reported_user_id) }}" method="POST"
                                  onsubmit="return confirm('Toggle user status (suspend/activate)?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-sm font-semibold text-white shadow-sm focus:outline-none focus:ring-4"
                                        style="background-color: #6b7280;"
                                        onmouseover="this.style.filter='brightness(0.95)'"
                                        onmouseout="this.style.filter='none'">
                                    {{ ($report->reportedUser->status ?? 'active') === 'active' ? 'Suspend User' : 'Activate User' }}
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick moderation (only pending + has target) --}}
        @if($report->status === 'pending' && $report->target)
            <div class="rounded-2xl border border-amber-200 bg-amber-50 shadow-sm overflow-hidden">
                <div class="border-b border-amber-200 px-5 py-4">
                    <h2 class="text-base font-semibold text-amber-900">Quick Moderation</h2>
                    <p class="mt-1 text-sm text-amber-900/80">Fast actions for common cases.</p>
                </div>

                <div class="p-5 space-y-3">
                    @if($report->target_type === 'App\\Models\\Review')
                        @if(Route::has('admin.reviews.hide'))
                            <form action="{{ route('admin.reviews.hide', $report->target_id) }}" method="POST"
                                  onsubmit="return confirm('Hide this review from public view?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold text-white shadow-sm focus:outline-none focus:ring-4"
                                        style="background-color: #d97706;">
                                    Hide Review
                                </button>
                            </form>
                        @endif

                        @if(Route::has('admin.reviews.destroy'))
                            <form action="{{ route('admin.reviews.destroy', $report->target_id) }}" method="POST"
                                  onsubmit="return confirm('Permanently delete this review?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold text-white shadow-sm focus:outline-none focus:ring-4"
                                        style="background-color: #ef4444;">
                                    Delete Review
                                </button>
                            </form>
                        @endif
                    @endif
                </div>
            </div>
        @endif

        {{-- Resolve / Dismiss (only pending) --}}
        @if($report->status === 'pending')
            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
                <div class="border-b border-gray-200 px-5 py-4">
                    <h2 class="text-base font-semibold text-gray-900">Decision</h2>
                    <p class="mt-1 text-sm text-gray-500">Close the report as resolved or dismiss it.</p>
                </div>

                <div class="p-5 space-y-5">
                    {{-- Resolve --}}
                    <form action="{{ route('admin.reports.resolve', $report) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="resolution_notes" class="block text-sm font-medium text-gray-700 mb-2">
                                Resolution Notes <span class="text-red-500">*</span>
                            </label>
                            <textarea
                                id="resolution_notes"
                                name="resolution_notes"
                                rows="3"
                                required
                                @class([
                                    'w-full rounded-lg border bg-white px-3 py-2 text-sm text-gray-900',
                                    'border-red-300 focus:border-red-300 focus:ring-4 focus:ring-red-100' => $errors->has('resolution_notes'),
                                    'border-gray-200 focus:border-emerald-300 focus:ring-4 focus:ring-emerald-100' => ! $errors->has('resolution_notes'),
                                ])
                                placeholder="Describe what action was taken..."
                            >{{ old('resolution_notes') }}</textarea>

                            @error('resolution_notes')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                                class="w-full inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold text-white shadow-sm focus:outline-none focus:ring-4"
                                style="background-color: {{ $oaPrimary }};"
                                onmouseover="this.style.filter='brightness(0.95)'"
                                onmouseout="this.style.filter='none'">
                            Mark as Resolved
                        </button>
                    </form>

                    <div class="border-t border-gray-200 pt-5">
                        {{-- Dismiss --}}
                        <form action="{{ route('admin.reports.dismiss', $report) }}" method="POST" class="space-y-3"
                              onsubmit="return confirm('Dismiss this report as false/invalid?');">
                            @csrf
                            @method('PATCH')

                            <div>
                                <label for="dismissal_reason" class="block text-sm font-medium text-gray-700 mb-2">
                                    Dismissal Reason <span class="text-gray-400">(optional)</span>
                                </label>
                                <textarea
                                    id="dismissal_reason"
                                    name="dismissal_reason"
                                    rows="3"
                                    class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900
                                           focus:border-gray-300 focus:ring-4 focus:ring-gray-100"
                                    placeholder="Explain why you are dismissing this report..."
                                >{{ old('dismissal_reason') }}</textarea>
                            </div>

                            <button type="submit"
                                    class="w-full inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold text-white shadow-sm focus:outline-none focus:ring-4"
                                    style="background-color: #6b7280;"
                                    onmouseover="this.style.filter='brightness(0.95)'"
                                    onmouseout="this.style.filter='none'">
                                Dismiss Report
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
