@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Review Moderation</h1>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-yellow-50 rounded-lg p-6">
            <div class="text-3xl font-bold text-yellow-900">{{ $pendingCount }}</div>
            <div class="text-sm text-yellow-700">Pending Reviews</div>
        </div>
        <div class="bg-green-50 rounded-lg p-6">
            <div class="text-3xl font-bold text-green-900">{{ $publishedCount }}</div>
            <div class="text-sm text-green-700">Published Reviews</div>
        </div>
        <div class="bg-gray-50 rounded-lg p-6">
            <div class="text-3xl font-bold text-gray-900">{{ $hiddenCount }}</div>
            <div class="text-sm text-gray-700">Hidden Reviews</div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
        <form method="GET" class="flex gap-4">
            <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg" onchange="this.form.submit()">
                <option value="">All Reviews</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                <option value="hidden" {{ request('status') == 'hidden' ? 'selected' : '' }}>Hidden</option>
            </select>
        </form>
    </div>

    <!-- Reviews List -->
    <div class="space-y-4">
        @forelse($reviews as $review)
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <div class="text-yellow-400">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $review->rating)
                                        ★
                                    @else
                                        ☆
                                    @endif
                                @endfor
                            </div>
                            <span class="text-sm text-gray-500">({{ $review->rating }}/5)</span>
                        </div>
                        <p class="text-sm text-gray-600">
                            By <strong>{{ $review->patient->name }}</strong> for <strong>{{ $review->resourcePerson->name }}</strong>
                        </p>
                        <p class="text-xs text-gray-500">{{ $review->created_at->diffForHumans() }}</p>
                    </div>
                    <span @class([
                        'px-3 py-1 text-xs font-medium rounded-full',
                        'bg-yellow-100 text-yellow-800' => $review->status === 'pending',
                        'bg-green-100 text-green-800' => $review->status === 'published',
                        'bg-gray-100 text-gray-800' => $review->status === 'hidden',
                    ])>
                        {{ ucfirst($review->status) }}
                    </span>
                </div>

                @if($review->comment)
                    <div class="mb-4 p-4 bg-gray-50 rounded-lg">
                        <p class="text-gray-700">{{ $review->comment }}</p>
                    </div>
                @endif

                <!-- Replies Section -->
                @if($review->replies && $review->replies->isNotEmpty())
                    <div class="ml-8 space-y-3 mb-4">
                        @foreach($review->replies as $reply)
                            <div class="p-4 bg-blue-50 rounded-lg border-l-4 border-blue-400">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900">
                                            {{ $reply->user->name }}
                                            @if($reply->user->role->value === 'admin')
                                                <span class="text-xs bg-purple-100 text-purple-800 px-2 py-1 rounded">Admin</span>
                                            @elseif($reply->user->role->value === 'resource_person')
                                                <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">Provider</span>
                                            @endif
                                        </p>
                                        <p class="text-xs text-gray-500">{{ $reply->created_at->diffForHumans() }}</p>
                                    </div>
                                    <form method="POST" action="{{ route('admin.review-replies.destroy', $reply) }}" onsubmit="return confirm('Delete this reply?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 text-xs">Delete</button>
                                    </form>
                                </div>
                                <p class="text-gray-700">{{ $reply->reply }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Admin Reply Form -->
                <div class="ml-8 mb-4">
                    <form action="{{ route('admin.review-replies.store', $review) }}" method="POST">
                        @csrf
                        <div class="mb-2">
                            <label for="reply-{{ $review->id }}" class="block text-sm font-medium text-gray-700 mb-1">
                                Add admin reply
                            </label>
                            <textarea
                                name="reply"
                                id="reply-{{ $review->id }}"
                                rows="2"
                                maxlength="1000"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm"
                                placeholder="Add a professional response..."
                            ></textarea>
                        </div>
                        <button
                            type="submit"
                            class="px-3 py-1.5 bg-purple-600 text-white rounded-lg hover:bg-purple-700 text-xs font-medium"
                        >
                            Post Admin Reply
                        </button>
                    </form>
                </div>

                <div class="flex gap-3">
                    @if($review->status !== 'published')
                        <form method="POST" action="{{ route('admin.reviews.publish', $review) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm">
                                Publish
                            </button>
                        </form>
                    @endif
                    @if($review->status !== 'hidden')
                        <form method="POST" action="{{ route('admin.reviews.hide', $review) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 text-sm">
                                Hide
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white rounded-lg shadow-sm p-12 text-center text-gray-500">
                No reviews found.
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $reviews->links() }}
    </div>
</div>
@endsection
