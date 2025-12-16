@extends('layouts.app')

@section('content')
<div class="container" style="padding: 40px 0;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1 style="font-size: 28px; font-weight: bold; color: #111827; margin-bottom: 8px;">Booking Details</h1>
            <p style="color: #6b7280;">Booking #{{ $booking->id }}</p>
        </div>
        <a href="{{ route('patient.bookings.index') }}" class="btn btn-secondary">
            Back to Bookings
        </a>
    </div>

    <!-- Status Badge -->
    <div style="margin-bottom: 24px;">
        @php
            $statusStyles = [
                'pending' => 'background: #fef3c7; color: #92400e; border: 1px solid #fbbf24',
                'confirmed' => 'background: #dbeafe; color: #1e40af; border: 1px solid #60a5fa',
                'completed' => 'background: #d1fae5; color: #065f46; border: 1px solid var(--primary)',
                'cancelled' => 'background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5',
                'no_show' => 'background: #f3f4f6; color: #374151; border: 1px solid #d1d5db',
            ];
            $statusStyle = $statusStyles[$booking->status->value] ?? 'background: #f3f4f6; color: #374151; border: 1px solid #d1d5db';
        @endphp
        <span style="display: inline-flex; align-items: center; padding: 8px 16px; border-radius: 20px; font-size: 14px; font-weight: 600; {{ $statusStyle }}">
            {{ ucfirst(str_replace('_', ' ', $booking->status->value)) }}
        </span>
    </div>

    <!-- Booking Information -->
    <div class="card" style="margin-bottom: 24px;">
        <h2 style="font-size: 20px; font-weight: bold; color: #111827; margin-bottom: 20px;">Session Information</h2>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px;">
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Service</label>
                <p style="color: #111827; font-weight: 500;">{{ $booking->serviceProgram->title }}</p>
            </div>

            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Scheduled Date & Time</label>
                <p style="color: #111827; font-weight: 500;">{{ $booking->scheduled_at->format('F j, Y \a\t g:i A') }}</p>
            </div>

            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Duration</label>
                <p style="color: #111827; font-weight: 500;">{{ $booking->serviceProgram->duration_minutes }} minutes</p>
            </div>

            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Price</label>
                <p style="color: #111827; font-weight: 500; font-size: 18px;">${{ number_format($booking->serviceProgram->price, 2) }}</p>
            </div>
        </div>

        @if($booking->patient_notes)
        <div style="margin-top: 24px; padding-top: 24px; border-top: 1px solid #e5e7eb;">
            <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Your Notes</label>
            <p style="color: #111827; background: #f9fafb; padding: 16px; border-radius: 8px; line-height: 1.6;">{{ $booking->patient_notes }}</p>
        </div>
        @endif

        @if($booking->resource_person_notes)
        <div style="margin-top: 24px; padding-top: 24px; border-top: 1px solid #e5e7eb;">
            <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Professional's Notes</label>
            <p style="color: #111827; background: #f9fafb; padding: 16px; border-radius: 8px; line-height: 1.6;">{{ $booking->resource_person_notes }}</p>
        </div>
        @endif
    </div>

    <!-- Google Meet Link -->
    @if($booking->status->value === 'confirmed' || $booking->status->value === 'completed')
        @if($booking->google_meet_link)
        <div class="card" style="margin-bottom: 24px; border-left: 4px solid var(--primary);">
            <h2 style="font-size: 20px; font-weight: bold; color: #111827; margin-bottom: 16px;">🎥 Video Session Link</h2>
            <p style="color: #6b7280; margin-bottom: 16px;">Click the button below to join your video session:</p>
            <a href="{{ $booking->google_meet_link }}" target="_blank" class="btn btn-primary" style="display: inline-block;">
                Join Google Meet
            </a>
            <p style="color: #9ca3af; font-size: 13px; margin-top: 12px;">
                📍 <strong>Where to find this link:</strong> It will always be available here on this booking details page, and you can also access it from the "My Bookings" list.
            </p>
            <p style="color: #9ca3af; font-size: 13px; margin-top: 8px;">Link generated at: {{ $booking->meet_link_generated_at->format('F j, Y g:i A') }}</p>
        </div>
        @else
        <div class="card" style="margin-bottom: 24px; border-left: 4px solid #f59e0b; background: #fffbeb;">
            <h2 style="font-size: 20px; font-weight: bold; color: #92400e; margin-bottom: 16px;">⏳ Google Meet Link Generating...</h2>
            <p style="color: #78350f; margin-bottom: 12px;">Your video session link is being generated. This usually takes a few moments.</p>
            <p style="color: #78350f; font-size: 14px;">
                📍 <strong>Where to find the link:</strong> Once ready, it will appear here on this booking details page. You can also refresh this page or check the "My Bookings" list.
            </p>
            <p style="color: #92400e; font-size: 13px; margin-top: 12px; font-style: italic;">
                The link will be available shortly. We'll also send you an email notification once it's ready.
            </p>
        </div>
        @endif
    @endif

    <!-- Professional Information -->
    <div class="card" style="margin-bottom: 24px;">
        <h2 style="font-size: 20px; font-weight: bold; color: #111827; margin-bottom: 20px;">Professional</h2>

        <div style="display: flex; align-items: center; gap: 16px;">
            <div style="width: 64px; height: 64px; background: linear-gradient(135deg, var(--primary), var(--color-2)); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px; font-weight: bold; flex-shrink: 0;">
                {{ substr($booking->resourcePerson->name, 0, 1) }}
            </div>
            <div>
                <h3 style="font-size: 17px; font-weight: 600; color: #111827; margin-bottom: 4px;">{{ $booking->resourcePerson->name }}</h3>
                <p style="color: #6b7280;">{{ $booking->resourcePerson->email }}</p>
            </div>
        </div>
    </div>

    <!-- Payment Information -->
    @if($booking->payment)
    <div class="card" style="margin-bottom: 24px;">
        <h2 style="font-size: 20px; font-weight: bold; color: #111827; margin-bottom: 20px;">Payment Information</h2>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 24px;">
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Amount Paid</label>
                <p style="color: #111827; font-weight: 600; font-size: 20px;">${{ number_format($booking->payment->amount, 2) }}</p>
            </div>

            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Payment Status</label>
                <p style="color: #111827; font-weight: 500;">
                    <span class="badge {{ $booking->payment->status === 'completed' ? 'badge-green' : 'badge-yellow' }}">
                        {{ ucfirst($booking->payment->status) }}
                    </span>
                </p>
            </div>

            @if($booking->payment->payment_method)
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Payment Method</label>
                <p style="color: #111827; font-weight: 500;">{{ ucfirst($booking->payment->payment_method) }}</p>
            </div>
            @endif

            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Payment Date</label>
                <p style="color: #111827; font-weight: 500;">{{ $booking->payment->created_at->format('F j, Y') }}</p>
            </div>
        </div>
    </div>
    @endif

    <!-- Review Section -->
    @if($booking->status->value === 'completed')
        @if($booking->review)
            {{-- Display existing review --}}
            <div class="card" style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);">
                <h2 style="font-size: 20px; font-weight: bold; color: #111827; margin-bottom: 16px;">Your Review</h2>

                <div class="mb-4">
                    <div class="flex items-center gap-2 mb-3">
                        <x-rating-stars :rating="$booking->review->rating" :showRating="true" />
                        <span class="text-sm text-gray-500">• {{ $booking->review->created_at->format('M j, Y') }}</span>
                    </div>

                    @if($booking->review->comment)
                        <div class="p-4 bg-white rounded-lg border border-green-200">
                            <p class="text-gray-700">{{ $booking->review->comment }}</p>
                        </div>
                    @endif

                    <div class="mt-3">
                        <span class="px-3 py-1 text-xs font-medium rounded-full
                            {{ $booking->review->status->value === 'published' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $booking->review->status->value === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $booking->review->status->value === 'hidden' ? 'bg-gray-100 text-gray-800' : '' }}">
                            {{ $booking->review->status->label() }}
                        </span>
                    </div>

                    @if($booking->review->isEditable())
                        <p class="text-sm text-gray-600 mt-3">
                            <a href="{{ route('patient.bookings.review.create', $booking) }}" class="text-blue-600 hover:underline">
                                Edit your review
                            </a>
                            <span class="text-gray-400 mx-1">•</span>
                            <span>You can edit within 7 days of posting</span>
                        </p>
                    @endif

                    {{-- Display replies from provider/admin --}}
                    @if($booking->review->replies && $booking->review->replies->isNotEmpty())
                        <div style="margin-top: 20px; padding-top: 20px; border-top: 2px solid #d1fae5;">
                            <h3 style="font-size: 16px; font-weight: 600; color: #111827; margin-bottom: 12px;">Responses</h3>
                            @foreach($booking->review->replies as $reply)
                                <div style="background: white; padding: 16px; border-radius: 8px; margin-bottom: 12px; border-left: 3px solid #3b82f6;">
                                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                                        <p style="font-weight: 600; font-size: 14px; color: #111827; margin: 0;">
                                            {{ $reply->user->name }}
                                        </p>
                                        @if($reply->user->role->value === 'resource_person')
                                            <span style="display: inline-block; padding: 2px 8px; background: #3b82f6; color: white; border-radius: 12px; font-size: 11px; font-weight: 600;">
                                                Provider
                                            </span>
                                        @elseif($reply->user->role->value === 'admin')
                                            <span style="display: inline-block; padding: 2px 8px; background: #9333ea; color: white; border-radius: 12px; font-size: 11px; font-weight: 600;">
                                                Admin
                                            </span>
                                        @endif
                                        <span style="font-size: 12px; color: #9ca3af;">{{ $reply->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p style="color: #374151; font-size: 14px; line-height: 1.6; margin: 0;">{{ $reply->reply }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @else
            {{-- Prompt to leave a review --}}
            <div class="card" style="background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);">
                <div class="flex items-start gap-4">
                    <div class="text-4xl">⭐</div>
                    <div class="flex-1">
                        <h2 style="font-size: 20px; font-weight: bold; color: #111827; margin-bottom: 8px;">How was your session?</h2>
                        <p style="color: #6b7280; margin-bottom: 16px;">
                            Share your experience with {{ $booking->resourcePerson->name }}. Your feedback helps others make informed decisions.
                        </p>
                        <a href="{{ route('patient.bookings.review.create', $booking) }}" class="btn btn-primary">
                            ⭐ Write a Review
                        </a>
                    </div>
                </div>
            </div>
        @endif
    @endif

    <!-- Actions -->
    @if($booking->status->value !== 'cancelled' && $booking->status->value !== 'completed')
    <div class="card">
        <h2 style="font-size: 20px; font-weight: bold; color: #111827; margin-bottom: 16px;">Actions</h2>

        @if($booking->scheduled_at->isFuture() && $booking->scheduled_at->diffInHours(now()) > 24)
        <p style="color: #6b7280; margin-bottom: 16px;">You can cancel this booking and receive a full refund (must be cancelled at least 24 hours before the scheduled time).</p>
        <form action="{{ route('patient.bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking? You will receive a full refund.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                Cancel Booking
            </button>
        </form>
        @elseif($booking->scheduled_at->isFuture())
        <p style="color: #dc2626; padding: 12px; background: #fee2e2; border-radius: 6px; border: 1px solid #fca5a5;">
            ⚠️ Cancellation is no longer available. The session is within 24 hours.
        </p>
        @endif
    </div>
    @endif

    <!-- Report Session -->
    <div class="card" style="background: #fef2f2; border: 1px solid #fee2e2;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <svg class="w-5 h-5" style="color: #dc2626;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <div style="flex: 1;">
                <p style="font-weight: 600; color: #991b1b; margin-bottom: 4px;">Report an Issue</p>
                <p style="font-size: 14px; color: #7f1d1d;">If you experienced any issues with this session or the provider, please let us know.</p>
            </div>
            <x-report-button
                :targetType="'App\\Models\\Booking'"
                :targetId="$booking->id"
                :reportedUserId="$booking->resourcePerson->id"
                buttonText="Report Session"
                buttonClass="btn btn-sm"
                style="background: #dc2626; color: white; border-color: #dc2626;"
            />
        </div>
    </div>
</div>
@endsection
