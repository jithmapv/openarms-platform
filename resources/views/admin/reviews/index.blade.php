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
