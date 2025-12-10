@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Platform Feedback</h1>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-blue-50 rounded-lg p-6">
            <div class="text-3xl font-bold text-blue-900">{{ $newCount }}</div>
            <div class="text-sm text-blue-700">New Feedback</div>
        </div>
        <div class="bg-yellow-50 rounded-lg p-6">
            <div class="text-3xl font-bold text-yellow-900">{{ $inReviewCount }}</div>
            <div class="text-sm text-yellow-700">In Review</div>
        </div>
        <div class="bg-green-50 rounded-lg p-6">
            <div class="text-3xl font-bold text-green-900">{{ $resolvedCount }}</div>
            <div class="text-sm text-green-700">Resolved</div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
        <form method="GET" class="flex flex-wrap gap-4">
            <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                @foreach(\App\Enums\FeedbackStatus::cases() as $status)
                    <option value="{{ $status->value }}" {{ request('status') == $status->value ? 'selected' : '' }}>
                        {{ $status->label() }}
                    </option>
                @endforeach
            </select>

            <select name="category" class="px-4 py-2 border border-gray-300 rounded-lg" onchange="this.form.submit()">
                <option value="">All Categories</option>
                @foreach(\App\Enums\FeedbackCategory::cases() as $category)
                    <option value="{{ $category->value }}" {{ request('category') == $category->value ? 'selected' : '' }}>
                        {{ $category->icon() }} {{ $category->label() }}
                    </option>
                @endforeach
            </select>

            <input
                type="text"
                name="search"
                placeholder="Search feedback..."
                value="{{ request('search') }}"
                class="px-4 py-2 border border-gray-300 rounded-lg"
            >

            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Filter
            </button>

            @if(request()->hasAny(['status', 'category', 'search']))
                <a href="{{ route('admin.feedback.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                    Clear Filters
                </a>
            @endif
        </form>
    </div>

    <!-- Feedback List -->
    <div class="space-y-4">
        @forelse($feedback as $item)
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex justify-between items-start mb-4">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="text-2xl">{{ $item->category->icon() }}</span>
                            <h3 class="font-semibold text-lg">{{ $item->category->label() }}</h3>
                            @if($item->rating)
                                <x-rating-stars :rating="$item->rating" :size="4" />
                            @endif
                        </div>
                        <p class="text-sm text-gray-600">
                            By <strong>{{ $item->user->name }}</strong> ({{ $item->role->label() }})
                            • {{ $item->created_at->diffForHumans() }}
                        </p>
                    </div>
                    <span @class([
                        'px-3 py-1 text-xs font-medium rounded-full',
                        'bg-blue-100 text-blue-800' => $item->status->value === 'new',
                        'bg-yellow-100 text-yellow-800' => $item->status->value === 'in_review',
                        'bg-green-100 text-green-800' => $item->status->value === 'resolved',
                    ])>
                        {{ $item->status->label() }}
                    </span>
                </div>

                <div class="mb-4 p-4 bg-gray-50 rounded-lg">
                    <p class="text-gray-700 whitespace-pre-wrap">{{ $item->message }}</p>
                </div>

                <div class="flex gap-3">
                    @if($item->status->value === 'new')
                        <form method="POST" action="{{ route('admin.feedback.mark-in-review', $item) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 text-sm">
                                Mark In Review
                            </button>
                        </form>
                    @endif

                    @if($item->status->value !== 'resolved')
                        <form method="POST" action="{{ route('admin.feedback.resolve', $item) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm">
                                Mark Resolved
                            </button>
                        </form>
                    @endif

                    <form method="POST" action="{{ route('admin.feedback.destroy', $item) }}" onsubmit="return confirm('Are you sure you want to delete this feedback?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                <p class="text-gray-500">No feedback found.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $feedback->links() }}
    </div>
</div>
@endsection
