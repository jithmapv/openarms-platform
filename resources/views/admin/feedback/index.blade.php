@extends('layouts.admin')

@section('title', 'Admin - Platform Feedback')

@section('content')
@php
    $oaPrimary = '#3FC787';

    $statusPills = [
        'new'       => 'bg-blue-50 text-blue-700 ring-1 ring-blue-200',
        'in_review' => 'bg-amber-50 text-amber-800 ring-1 ring-amber-200',
        'resolved'  => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200',
    ];

    $statCards = [
        [
            'label' => 'New Feedback',
            'value' => $newCount ?? 0,
            'bg'    => 'bg-blue-50',
            'ring'  => 'ring-blue-200',
            'text'  => 'text-blue-900',
            'sub'   => 'text-blue-700',
        ],
        [
            'label' => 'In Review',
            'value' => $inReviewCount ?? 0,
            'bg'    => 'bg-amber-50',
            'ring'  => 'ring-amber-200',
            'text'  => 'text-amber-900',
            'sub'   => 'text-amber-700',
        ],
        [
            'label' => 'Resolved',
            'value' => $resolvedCount ?? 0,
            'bg'    => 'bg-emerald-50',
            'ring'  => 'ring-emerald-200',
            'text'  => 'text-emerald-900',
            'sub'   => 'text-emerald-700',
        ],
    ];

    $hasFilters = (request('status') || request('category') || request('search'));
@endphp

{{-- Header --}}
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Feedback</p>
        <h1 class="mt-1 text-2xl sm:text-3xl font-semibold text-gray-900">Platform Feedback</h1>
        <p class="mt-1 text-sm text-gray-500">Review product feedback, triage issues, and close the loop.</p>
    </div>

    <div class="flex items-center gap-2">
        @if($hasFilters)
            <a href="{{ route('admin.feedback.index') }}"
               class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                Clear filters
            </a>
        @endif

        <span class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-600 shadow-sm">
            <span class="inline-block h-2 w-2 rounded-full" style="background-color: {{ $oaPrimary }};"></span>
            Total: {{ $feedback->total() }}
        </span>
    </div>
</div>

{{-- Stats --}}
<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @foreach($statCards as $c)
        <div class="rounded-2xl p-5 ring-1 {{ $c['bg'] }} {{ $c['ring'] }}">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-gray-500">{{ $c['label'] }}</p>
            <p class="mt-2 text-3xl font-semibold tracking-tight {{ $c['text'] }}">{{ number_format($c['value']) }}</p>
            <p class="mt-1 text-sm {{ $c['sub'] }}">Current count</p>
        </div>
    @endforeach
</div>

{{-- Filters --}}
<div class="mt-6 rounded-2xl border border-gray-200 bg-white shadow-sm">
    <div class="border-b border-gray-200 px-5 py-4">
        <h2 class="text-base font-semibold text-gray-900">Filters</h2>
        <p class="mt-1 text-sm text-gray-500">Narrow down feedback by status, category, or keyword.</p>
    </div>

    <div class="p-5">
        <form method="GET" class="grid grid-cols-1 gap-4 md:grid-cols-12">
            <div class="md:col-span-3">
                <label class="mb-2 block text-sm font-medium text-gray-700">Status</label>
                <select name="status" class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 focus:border-emerald-300 focus:ring-4 focus:ring-emerald-100"
                        onchange="this.form.submit()">
                    <option value="">All</option>
                    @foreach(\App\Enums\FeedbackStatus::cases() as $status)
                        <option value="{{ $status->value }}" {{ request('status') == $status->value ? 'selected' : '' }}>
                            {{ $status->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-4">
                <label class="mb-2 block text-sm font-medium text-gray-700">Category</label>
                <select name="category" class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 focus:border-emerald-300 focus:ring-4 focus:ring-emerald-100"
                        onchange="this.form.submit()">
                    <option value="">All</option>
                    @foreach(\App\Enums\FeedbackCategory::cases() as $category)
                        <option value="{{ $category->value }}" {{ request('category') == $category->value ? 'selected' : '' }}>
                            {{ $category->icon() }} {{ $category->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-4">
                <label class="mb-2 block text-sm font-medium text-gray-700">Search</label>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search by message / user..."
                       class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 focus:border-emerald-300 focus:ring-4 focus:ring-emerald-100" />
            </div>

            <div class="md:col-span-1 flex items-end">
                <button type="submit"
                        class="w-full inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold text-white shadow-sm focus:outline-none focus:ring-4"
                        style="background-color: {{ $oaPrimary }};"
                        onmouseover="this.style.filter='brightness(0.95)'"
                        onmouseout="this.style.filter='none'">
                    Apply
                </button>
            </div>
        </form>
    </div>
</div>

{{-- List --}}
<div class="mt-6 space-y-4">
    @forelse($feedback as $item)
        @php
            $pill = $statusPills[$item->status->value] ?? 'bg-gray-50 text-gray-700 ring-1 ring-gray-200';
        @endphp

        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="p-5">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gray-50 ring-1 ring-gray-200 text-xl">
                                {{ $item->category->icon() }}
                            </span>

                            <div class="min-w-0">
                                <h3 class="truncate text-base font-semibold text-gray-900">
                                    {{ $item->category->label() }}
                                </h3>

                                <p class="mt-1 text-sm text-gray-500">
                                    By <span class="font-semibold text-gray-900">{{ $item->user->name }}</span>
                                    <span class="text-gray-300 px-2">•</span>
                                    {{ $item->role->label() }}
                                    <span class="text-gray-300 px-2">•</span>
                                    {{ $item->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>

                        @if($item->rating)
                            <div class="mt-3">
                                <x-rating-stars :rating="$item->rating" :size="4" />
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $pill }}">
                            {{ $item->status->label() }}
                        </span>
                    </div>
                </div>

                <div class="mt-4 rounded-xl border border-gray-200 bg-gray-50 p-4">
                    <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $item->message }}</p>
                </div>

                <div class="mt-5 flex flex-wrap items-center gap-2">
                    @if($item->status->value === 'new')
                        <form method="POST" action="{{ route('admin.feedback.mark-in-review', $item) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="inline-flex items-center justify-center rounded-xl bg-white px-4 py-2 text-sm font-semibold text-gray-900 ring-1 ring-gray-200 hover:bg-gray-50">
                                Mark In Review
                            </button>
                        </form>
                    @endif

                    @if($item->status->value !== 'resolved')
                        <form method="POST" action="{{ route('admin.feedback.resolve', $item) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold text-white shadow-sm focus:outline-none focus:ring-4"
                                    style="background-color: {{ $oaPrimary }};"
                                    onmouseover="this.style.filter='brightness(0.95)'"
                                    onmouseout="this.style.filter='none'">
                                Mark Resolved
                            </button>
                        </form>
                    @endif

                    <form method="POST" action="{{ route('admin.feedback.destroy', $item) }}"
                          onsubmit="return confirm('Are you sure you want to delete this feedback?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center justify-center rounded-xl bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 ring-1 ring-rose-200 hover:bg-rose-100">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="rounded-2xl border border-gray-200 bg-white p-12 text-center shadow-sm">
            <p class="text-sm font-semibold text-gray-900">No feedback found</p>
            <p class="mt-1 text-sm text-gray-500">Try adjusting filters or clearing search.</p>
        </div>
    @endforelse
</div>

{{-- Pagination --}}
<div class="mt-6">
    {{ $feedback->links() }}
</div>
@endsection
