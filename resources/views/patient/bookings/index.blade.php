@extends('layouts.app')

@section('title', 'My Bookings')

@section('content')
<div class="container" style="padding: 40px 0;">
    <h1 style="margin-bottom: 30px; color: #2d3748;">My Bookings</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Upcoming Bookings -->
    <div style="margin-bottom: 40px;">
        <h2 style="margin-bottom: 20px; color: #2d3748; font-size: 24px;">Upcoming Sessions</h2>

        @if($upcomingBookings->count() > 0)
            <div style="display: grid; gap: 20px;">
                @foreach($upcomingBookings as $booking)
                    @php
                        $status = $booking->status->value;
                        $borderColor = match ($status) {
                            'confirmed' => 'var(--primary)',
                            'pending' => '#f59e0b',
                            default => '#718096',
                        };
                    @endphp
                    <div class="card" style="border-left: 4px solid {{ $borderColor }}">
                        <div style="display: grid; grid-template-columns: 1fr auto; gap: 20px; align-items: start;">
                            <div>
                                <h3 style="margin: 0 0 10px 0; color: #2d3748; font-size: 18px;">
                                    {{ $booking->serviceProgram?->title ?? 'Service Unavailable' }}
                                </h3>
                                <p style="margin: 5px 0; color: #718096;">
                                    With: <strong>{{ $booking->resourcePerson?->name ?? 'Professional Unavailable' }}</strong>
                                </p>
                                <p style="margin: 5px 0; color: #718096;">
                                    📅 {{ $booking->scheduled_at->format('l, M d, Y') }}
                                </p>
                                <p style="margin: 5px 0; color: #718096;">
                                    🕒 {{ $booking->scheduled_at->format('g:i A') }}
                                    ({{ $booking->serviceProgram?->duration_minutes ?? 'N/A' }} minutes)
                                </p>
                                <p style="margin: 5px 0; color: #718096;">
                                    📍 {{ ucfirst($booking->delivery_mode) }}
                                </p>
                                <p style="margin: 10px 0 0 0;">
                                    <span style="display: inline-block; padding: 4px 12px; border-radius: 12px; font-size: 13px; font-weight: 600;
                                        @if($booking->status->value === 'confirmed')
                                            background-color: #d1fae5; color: var(--primary);
                                        @elseif($booking->status->value === 'pending')
                                            background-color: #fef3c7; color: #f59e0b;
                                        @endif
                                    ">
                                        {{ ucfirst($booking->status->value) }}
                                    </span>
                                </p>
                            </div>
                            <div style="text-align: right;">
                                @if($booking->google_meet_link && $booking->status->value === 'confirmed')
                                    <a href="{{ $booking->google_meet_link }}" target="_blank"
                                       class="btn btn-primary" style="margin-bottom: 10px; display: inline-block;">
                                        Join Meeting
                                    </a>
                                @endif
                                <a href="{{ route('patient.bookings.show', $booking) }}"
                                   class="btn btn-secondary" style="display: inline-block;">
                                    View Details
                                </a>
                                @if($booking->status->value === 'pending' || $booking->status->value === 'confirmed')
                                    <form action="{{ route('patient.bookings.cancel', $booking) }}"
                                          method="POST" style="display: inline-block; margin-top: 10px;"
                                          onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-secondary"
                                                style="background-color: #ef4444; border-color: #ef4444;">
                                            Cancel Booking
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="card" style="text-align: center; padding: 40px 20px;">
                <p style="color: #718096; margin: 0 0 15px 0;">No upcoming bookings</p>
                <a href="{{ route('search.professionals') }}" class="btn btn-primary">Find Professionals</a>
            </div>
        @endif
    </div>

    <!-- Past Bookings -->
    <div>
        <h2 style="margin-bottom: 20px; color: #2d3748; font-size: 24px;">Past Sessions</h2>

        @if($pastBookings->count() > 0)
            <div style="display: grid; gap: 20px;">
                @foreach($pastBookings as $booking)
                    <div class="card">
                        <div style="display: grid; grid-template-columns: 1fr auto; gap: 20px;">
                            <div>
                                <h3 style="margin: 0 0 10px 0; color: #2d3748; font-size: 16px;">
                                    {{ $booking->serviceProgram?->title ?? 'Service Unavailable' }}
                                </h3>
                                <p style="margin: 5px 0; color: #718096; font-size: 14px;">
                                    With: {{ $booking->resourcePerson?->name ?? 'Professional Unavailable' }} •
                                    {{ $booking->scheduled_at->format('M d, Y') }}
                                </p>
                                <p style="margin: 5px 0 0 0;">
                                    <span style="display: inline-block; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;
                                        @if($booking->status->value === 'completed')
                                            background-color: #d1fae5; color: var(--primary);
                                        @elseif($booking->status->value === 'cancelled')
                                            background-color: #fee2e2; color: #dc2626;
                                        @else
                                            background-color: #f3f4f6; color: #6b7280;
                                        @endif
                                    ">
                                        {{ ucfirst($booking->status->value) }}
                                    </span>
                                    @if($booking->status->value === 'completed' && !$booking->review)
                                        <span style="display: inline-block; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600; background-color: #dbeafe; color: #1e40af; margin-left: 8px;">
                                            ⭐ Review Pending
                                        </span>
                                    @endif
                                </p>
                            </div>
                            <div>
                                @if($booking->status->value === 'completed' && !$booking->review)
                                    <a href="{{ route('patient.bookings.review.create', $booking) }}"
                                       class="btn btn-primary" style="font-size: 14px; padding: 8px 16px; margin-bottom: 8px; display: block;">
                                        ⭐ Write Review
                                    </a>
                                @endif
                                <a href="{{ route('patient.bookings.show', $booking) }}"
                                   class="btn btn-secondary" style="font-size: 14px; padding: 8px 16px;">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="card" style="text-align: center; padding: 40px 20px;">
                <p style="color: #718096; margin: 0;">No past bookings</p>
            </div>
        @endif
    </div>
</div>
@endsection
