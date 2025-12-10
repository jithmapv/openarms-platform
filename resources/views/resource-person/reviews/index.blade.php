@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">My Reviews</h1>

    @if (session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-400 p-4">
            <p class="text-green-700">{{ session('success') }}</p>
        </div>
    @endif

    <div class="space-y-6">
        @forelse($reviews as $review)
            <div class="bg-white rounded-lg shadow-sm p-6">
                <!-- Review Header -->
                <div class="flex justify-between items-start mb-4">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-2">
                            <x-rating-stars :rating="$review->rating" :size="5" :showRating="true" />
                            <span class="text-sm text-gray-500">{{ $review->created_at->format('M j, Y') }}</span>
                        </div>
                        <p class="text-sm text-gray-600">
                            From <strong>{{ $review->patient->name }}</strong> •
                            {{ $review->booking->serviceProgram->name }}
                        </p>
                    </div>
                </div>

                <!-- Review Comment -->
                @if($review->comment)
                    <div class="mb-4 p-4 bg-gray-50 rounded-lg">
                        <p class="text-gray-700">{{ $review->comment }}</p>
                    </div>
                @endif

                <!-- Existing Replies -->
                @if($review->replies->isNotEmpty())
                    <div class="ml-8 space-y-3 mb-4">
                        @foreach($review->replies as $reply)
                            <div class="p-4 bg-blue-50 rounded-lg border-l-4 border-blue-400">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900">
                                            {{ $reply->user->name }}
                                            @if($reply->user->role->value === 'admin')
                                                <span class="text-xs bg-purple-100 text-purple-800 px-2 py-1 rounded">Admin</span>
                                            @elseif($reply->user_id === $review->resource_person_id)
                                                <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">You</span>
                                            @endif
                                        </p>
                                        <p class="text-xs text-gray-500">{{ $reply->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <p class="text-gray-700">{{ $reply->reply }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Reply Form -->
                @if(!$review->replies->where('user_id', auth()->id())->count())
                    <div class="ml-8 mt-4">
                        <form action="{{ route('resource-person.reviews.reply', $review) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="reply-{{ $review->id }}" class="block text-sm font-medium text-gray-700 mb-2">
                                    Reply to this review
                                </label>
                                <textarea
                                    name="reply"
                                    id="reply-{{ $review->id }}"
                                    rows="3"
                                    maxlength="1000"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    placeholder="Thank you for your feedback..."
                                    required
                                ></textarea>
                                @error('reply')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <button
                                type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium"
                            >
                                Post Reply
                            </button>
                        </form>
                    </div>
                @else
                    <div class="ml-8 mt-4">
                        <p class="text-sm text-gray-500 italic">You've already replied to this review</p>
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                <p class="text-gray-500">No reviews yet.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($reviews->hasPages())
        <div class="mt-6">
            {{ $reviews->links() }}
        </div>
    @endif
</div>
@endsection
