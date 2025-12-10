@extends('layouts.app')

@section('content')
<div class="container" style="padding: 40px 0;">
    <h1 style="font-size: 28px; font-weight: bold; color: #111827; margin-bottom: 30px;">My Reviews</h1>

    @if (session('success'))
        <div style="margin-bottom: 24px; background: #d1fae5; border-left: 4px solid var(--primary); padding: 16px; border-radius: 6px;">
            <p style="color: #065f46; margin: 0;">{{ session('success') }}</p>
        </div>
    @endif

    @if (session('error'))
        <div style="margin-bottom: 24px; background: #fee2e2; border-left: 4px solid #dc2626; padding: 16px; border-radius: 6px;">
            <p style="color: #991b1b; margin: 0;">{{ session('error') }}</p>
        </div>
    @endif

    <!-- Summary Stats -->
    @php
        $totalReviews = $reviews->total();
        $averageRating = auth()->user()->resourcePersonProfile->average_rating ?? 0;
    @endphp

    @if($totalReviews > 0)
    <div class="card" style="margin-bottom: 30px; background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 24px; align-items: center;">
            <div style="text-align: center;">
                <div style="display: flex; align-items: center; justify-content: center; gap: 8px; margin-bottom: 8px;">
                    <span style="font-size: 48px; font-weight: bold; color: #1e40af;">{{ number_format($averageRating, 1) }}</span>
                    <span style="font-size: 24px; color: #fbbf24;">⭐</span>
                </div>
                <p style="color: #6b7280; font-size: 14px; margin: 0;">Average Rating</p>
            </div>
            <div style="text-align: center;">
                <p style="font-size: 48px; font-weight: bold; color: #1e40af; margin: 0;">{{ $totalReviews }}</p>
                <p style="color: #6b7280; font-size: 14px; margin: 0;">Total Reviews</p>
            </div>
            <div style="text-align: center;">
                <p style="font-size: 48px; font-weight: bold; color: #1e40af; margin: 0;">
                    {{ $reviews->filter(fn($r) => !$r->replies->where('user_id', auth()->id())->count())->count() }}
                </p>
                <p style="color: #6b7280; font-size: 14px; margin: 0;">Unreplied</p>
            </div>
        </div>
    </div>
    @endif

    <div style="display: grid; gap: 24px;">
        @forelse($reviews as $review)
            <div class="card">
                <!-- Review Header -->
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; flex-wrap: wrap; gap: 12px;">
                    <div style="flex: 1;">
                        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px; flex-wrap: wrap;">
                            <x-rating-stars :rating="$review->rating" :showRating="true" />
                            <span style="font-size: 14px; color: #6b7280;">{{ $review->created_at->format('M j, Y') }}</span>
                            @if($review->status->value === 'published')
                                <span style="display: inline-block; padding: 2px 8px; background: #d1fae5; color: #065f46; border-radius: 12px; font-size: 11px; font-weight: 600;">
                                    Published
                                </span>
                            @elseif($review->status->value === 'pending')
                                <span style="display: inline-block; padding: 2px 8px; background: #fef3c7; color: #92400e; border-radius: 12px; font-size: 11px; font-weight: 600;">
                                    Pending Review
                                </span>
                            @elseif($review->status->value === 'hidden')
                                <span style="display: inline-block; padding: 2px 8px; background: #f3f4f6; color: #6b7280; border-radius: 12px; font-size: 11px; font-weight: 600;">
                                    Hidden
                                </span>
                            @endif
                        </div>
                        <p style="font-size: 14px; color: #6b7280; margin: 0;">
                            From <strong style="color: #111827;">{{ $review->patient->name }}</strong> •
                            {{ $review->booking->serviceProgram->title }}
                        </p>
                    </div>
                </div>

                <!-- Review Comment -->
                @if($review->comment)
                    <div style="margin-bottom: 16px; padding: 16px; background: #f9fafb; border-radius: 8px; border-left: 4px solid #e5e7eb;">
                        <p style="color: #374151; line-height: 1.6; margin: 0;">{{ $review->comment }}</p>
                    </div>
                @endif

                <!-- Existing Replies -->
                @if($review->replies->isNotEmpty())
                    <div style="margin-left: 32px; margin-bottom: 16px;">
                        <p style="font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 0.5px;">Responses</p>
                        <div style="display: grid; gap: 12px;">
                            @foreach($review->replies as $reply)
                                <div style="padding: 16px; background: #eff6ff; border-radius: 8px; border-left: 4px solid #3b82f6;">
                                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 8px; flex-wrap: wrap; gap: 8px;">
                                        <div>
                                            <p style="font-size: 14px; font-weight: 600; color: #111827; margin: 0;">
                                                {{ $reply->user->name }}
                                                @if($reply->user->role->value === 'admin')
                                                    <span style="display: inline-block; padding: 2px 8px; background: #9333ea; color: white; border-radius: 12px; font-size: 11px; font-weight: 600; margin-left: 6px;">
                                                        Admin
                                                    </span>
                                                @elseif($reply->user_id === $review->resource_person_id)
                                                    <span style="display: inline-block; padding: 2px 8px; background: #3b82f6; color: white; border-radius: 12px; font-size: 11px; font-weight: 600; margin-left: 6px;">
                                                        You
                                                    </span>
                                                @endif
                                            </p>
                                            <p style="font-size: 12px; color: #9ca3af; margin: 4px 0 0 0;">{{ $reply->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                    <p style="color: #374151; line-height: 1.6; margin: 0;">{{ $reply->reply }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Reply Form -->
                @if(!$review->replies->where('user_id', auth()->id())->count())
                    <div style="margin-left: 32px; margin-top: 16px; padding: 16px; background: #f9fafb; border-radius: 8px;">
                        <form action="{{ route('resource-person.reviews.reply', $review) }}" method="POST">
                            @csrf
                            <div style="margin-bottom: 12px;">
                                <label for="reply-{{ $review->id }}" style="display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px;">
                                    Reply to this review
                                </label>
                                <textarea
                                    name="reply"
                                    id="reply-{{ $review->id }}"
                                    rows="3"
                                    maxlength="1000"
                                    class="form-control"
                                    placeholder="Thank you for your feedback..."
                                    required
                                    style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; line-height: 1.5;"
                                ></textarea>
                                <p style="font-size: 12px; color: #6b7280; margin: 4px 0 0 0;">
                                    💡 Tip: Be professional and thank the patient for their feedback
                                </p>
                                @error('reply')
                                    <p style="margin-top: 4px; font-size: 14px; color: #dc2626;">{{ $message }}</p>
                                @enderror
                            </div>
                            <button
                                type="submit"
                                class="btn btn-primary"
                                style="font-size: 14px;"
                            >
                                Post Reply
                            </button>
                        </form>
                    </div>
                @else
                    <div style="margin-left: 32px; margin-top: 16px; padding: 12px; background: #f0fdf4; border-radius: 6px; border-left: 3px solid var(--primary);">
                        <p style="font-size: 14px; color: #065f46; margin: 0;">
                            ✓ You've replied to this review
                        </p>
                    </div>
                @endif
            </div>
        @empty
            <div class="card" style="text-align: center; padding: 60px 20px;">
                <div style="font-size: 64px; margin-bottom: 16px;">⭐</div>
                <p style="color: #6b7280; font-size: 18px; margin: 0;">No reviews yet</p>
                <p style="color: #9ca3af; font-size: 14px; margin-top: 8px;">Reviews from patients will appear here</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($reviews->hasPages())
        <div style="margin-top: 24px;">
            {{ $reviews->links() }}
        </div>
    @endif
</div>
@endsection
