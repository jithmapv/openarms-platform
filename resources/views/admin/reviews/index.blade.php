@extends('layouts.admin')

@section('title', 'Admin - Review Moderation')

@section('content')
@php
    $oaPrimary = '#3FC787';

    $statusBadges = [
        'pending'   => 'bg-yellow-100 text-yellow-800 ring-1 ring-yellow-200',
        'published' => 'bg-emerald-100 text-emerald-800 ring-1 ring-emerald-200',
        'hidden'    => 'bg-gray-100 text-gray-800 ring-1 ring-gray-200',
    ];

    $statusKey = request('status');
@endphp

{{-- Header --}}
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Moderation</p>
        <h1 class="mt-1 text-2xl sm:text-3xl font-semibold text-gray-900">Review Moderation</h1>
        <p class="mt-1 text-sm text-gray-500">Publish, hide, and respond to reviews in a professional way.</p>
    </div>

    <div class="flex items-center gap-2">
        @if(request()->has('status') && request('status') !== null && request('status') !== '')
            <a href="{{ route('admin.reviews.index') }}"
               class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Clear filter
            </a>
        @endif

        <span class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-600 shadow-sm">
            <span class="inline-block h-2 w-2 rounded-full" style="background-color: {{ $oaPrimary }};"></span>
            Total: {{ $reviews->total() }}
        </span>
    </div>
</div>

{{-- Stats --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="rounded-2xl border border-yellow-200 bg-yellow-50 shadow-sm">
        <div class="p-5">
            <p class="text-xs font-semibold tracking-wider text-yellow-700 uppercase">Pending</p>
            <p class="mt-2 text-3xl font-semibold text-yellow-900">{{ $pendingCount }}</p>
            <p class="mt-1 text-sm text-yellow-800/80">Needs moderation</p>
        </div>
    </div>

    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 shadow-sm">
        <div class="p-5">
            <p class="text-xs font-semibold tracking-wider text-emerald-700 uppercase">Published</p>
            <p class="mt-2 text-3xl font-semibold text-emerald-900">{{ $publishedCount }}</p>
            <p class="mt-1 text-sm text-emerald-800/80">Visible to users</p>
        </div>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-gray-50 shadow-sm">
        <div class="p-5">
            <p class="text-xs font-semibold tracking-wider text-gray-600 uppercase">Hidden</p>
            <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $hiddenCount }}</p>
            <p class="mt-1 text-sm text-gray-600">Removed from public view</p>
        </div>
    </div>
</div>

{{-- Filters --}}
<div class="rounded-2xl border border-gray-200 bg-white shadow-sm mb-6">
    <div class="border-b border-gray-200 px-5 py-4">
        <h3 class="text-base font-semibold text-gray-900">Filters</h3>
        <p class="mt-1 text-sm text-gray-500">Filter reviews by moderation status.</p>
    </div>

    <div class="p-5">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <div class="md:col-span-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status"
                        class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900
                               focus:border-emerald-300 focus:ring-4 focus:ring-emerald-100"
                        onchange="this.form.submit()">
                    <option value="">All Reviews</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="hidden" {{ request('status') === 'hidden' ? 'selected' : '' }}>Hidden</option>
                </select>
            </div>

            <div class="md:col-span-8 flex items-center justify-end gap-2">
                @if(request()->has('status') && request('status') !== null && request('status') !== '')
                    <a href="{{ route('admin.reviews.index') }}"
                       class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Clear
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Review list --}}
<div class="space-y-5">
    @forelse($reviews as $review)
        @php
            $badge = $statusBadges[$review->status] ?? 'bg-gray-100 text-gray-800 ring-1 ring-gray-200';
        @endphp

        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
            {{-- Card header --}}
            <div class="px-5 py-4 border-b border-gray-200 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        {{-- Rating (stars) --}}
                        <div class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800 ring-1 ring-amber-200">
                            <span class="text-amber-700">★</span>
                            <span>{{ $review->rating }}/5</span>
                        </div>

                        {{-- Status badge --}}
                        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge }}">
                            {{ ucfirst($review->status) }}
                        </span>

                        <span class="text-xs text-gray-400">•</span>
                        <span class="text-xs text-gray-500">
                            {{ $review->created_at->diffForHumans() }}
                        </span>
                    </div>

                    <p class="mt-2 text-sm text-gray-700">
                        By <span class="font-semibold text-gray-900">{{ $review->patient->name }}</span>
                        <span class="text-gray-300 px-2">→</span>
                        Professional: <span class="font-semibold text-gray-900">{{ $review->resourcePerson->name }}</span>
                    </p>
                </div>

                {{-- Primary actions --}}
                <div class="flex flex-wrap gap-2">
                    @if($review->status !== 'published')
                        <form method="POST" action="{{ route('admin.reviews.publish', $review) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-sm font-semibold text-white shadow-sm focus:outline-none focus:ring-4"
                                    style="background-color: {{ $oaPrimary }};"
                                    onmouseover="this.style.filter='brightness(0.95)'"
                                    onmouseout="this.style.filter='none'">
                                Publish
                            </button>
                        </form>
                    @endif

                    @if($review->status !== 'hidden')
                        <form method="POST" action="{{ route('admin.reviews.hide', $review) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-sm font-semibold text-white shadow-sm focus:outline-none focus:ring-4"
                                    style="background-color: #6b7280;"
                                    onmouseover="this.style.filter='brightness(0.95)'"
                                    onmouseout="this.style.filter='none'">
                                Hide
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- Comment --}}
            <div class="p-5">
                @if($review->comment)
                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                        <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase mb-2">Comment</p>
                        <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $review->comment }}</p>
                    </div>
                @else
                    <div class="rounded-xl border border-dashed border-gray-200 bg-white p-4 text-sm text-gray-500">
                        No written comment — rating only.
                    </div>
                @endif

                {{-- Replies --}}
                @if($review->replies && $review->replies->isNotEmpty())
                    <div class="mt-5">
                        <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase mb-3">Replies</p>

                        <div class="space-y-3">
                            @foreach($review->replies as $reply)
                                @php
                                    $role = $reply->user->role->value ?? 'user';
                                    $rolePill = match($role) {
                                        'admin' => 'bg-purple-100 text-purple-800 ring-1 ring-purple-200',
                                        'resource_person' => 'bg-blue-100 text-blue-800 ring-1 ring-blue-200',
                                        default => 'bg-gray-100 text-gray-800 ring-1 ring-gray-200'
                                    };
                                @endphp

                                <div class="rounded-xl border border-gray-200 bg-white p-4">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <p class="text-sm font-semibold text-gray-900">{{ $reply->user->name }}</p>
                                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold {{ $rolePill }}">
                                                    {{ $role === 'resource_person' ? 'Provider' : ucfirst($role) }}
                                                </span>
                                                <span class="text-xs text-gray-400">•</span>
                                                <span class="text-xs text-gray-500">{{ $reply->created_at->diffForHumans() }}</span>
                                            </div>

                                            <p class="mt-2 text-sm text-gray-700 whitespace-pre-wrap">{{ $reply->reply }}</p>
                                        </div>

                                        <form method="POST" action="{{ route('admin.review-replies.destroy', $reply) }}"
                                              onsubmit="return confirm('Delete this reply?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center rounded-lg px-2.5 py-2 text-xs font-semibold text-red-700 hover:bg-red-50">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Admin reply form --}}
                <div class="mt-6 rounded-xl border border-gray-200 bg-white p-4">
                    <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase mb-2">Add Admin Reply</p>

                    <form action="{{ route('admin.review-replies.store', $review) }}" method="POST" class="space-y-3">
                        @csrf

                        <textarea
                            name="reply"
                            id="reply-{{ $review->id }}"
                            rows="3"
                            maxlength="1000"
                            class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900
                                   focus:border-emerald-300 focus:ring-4 focus:ring-emerald-100"
                            placeholder="Write a calm, professional response (e.g., acknowledge, apologize if needed, explain next step)..."
                        ></textarea>

                        <div class="flex items-center justify-between gap-3">
                            <p class="text-xs text-gray-500">
                                Keep it short, respectful, and action-oriented.
                            </p>

                            <button type="submit"
                                    class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-sm font-semibold text-white shadow-sm focus:outline-none focus:ring-4"
                                    style="background: linear-gradient(135deg, #6d28d9, #8b5cf6);"
                                    onmouseover="this.style.filter='brightness(0.95)'"
                                    onmouseout="this.style.filter='none'">
                                Post Reply
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm p-12 text-center">
            <p class="text-sm text-gray-500">No reviews found.</p>
        </div>
    @endforelse
</div>

{{-- Pagination --}}
<div class="mt-6">
    {{ $reviews->links() }}
</div>
@endsection
