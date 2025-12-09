@extends('layouts.app')

@section('title', 'Resource Person Dashboard')

@section('content')
<div class="container" style="padding: 40px 0;">
    <h1 style="margin-bottom: 30px; color: #2d3748;">Welcome, {{ $user->name }}</h1>

    @if($profile->verification_status->value === 'pending')
        <div class="alert alert-warning">
            <strong>⏳ Verification Pending</strong><br>
            Your profile is under review. You'll be notified once verified.
        </div>
    @elseif($profile->verification_status->value === 'rejected')
        <div class="alert alert-error">
            <strong>❌ Verification Rejected</strong><br>
            {{ $profile->verification_notes }}
        </div>
    @elseif($profile->verification_status->value === 'verified')
        <div class="alert alert-success">
            <strong>✓ Verified Professional</strong><br>
            Your profile is live and visible to clients.
        </div>
    @endif

    <!-- Dashboard Stats -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 40px;">
        <div class="stat-card">
            <h3 style="color: var(--primary); margin: 0 0 10px 0; font-size: 32px; font-weight: bold;">0</h3>
            <p style="margin: 0; color: #718096; font-size: 14px;">Upcoming Sessions</p>
        </div>
        <div class="stat-card">
            <h3 style="color: var(--color-2); margin: 0 0 10px 0; font-size: 32px; font-weight: bold;">0</h3>
            <p style="margin: 0; color: #718096; font-size: 14px;">Total Bookings</p>
        </div>
        <div class="stat-card">
            <h3 style="color: var(--color-4); margin: 0 0 10px 0; font-size: 32px; font-weight: bold;">0</h3>
            <p style="margin: 0; color: #718096; font-size: 14px;">Active Services</p>
        </div>
        <div class="stat-card">
            <h3 style="color: var(--color-3); margin: 0 0 10px 0; font-size: 32px; font-weight: bold;">
                {{ number_format($profile->average_rating, 1) }}⭐
            </h3>
            <p style="margin: 0; color: #718096; font-size: 14px;">Average Rating</p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 40px;">
        <div class="card">
            <h3 style="margin-top: 0; color: #2d3748;">Manage Services</h3>
            <p style="color: #718096; margin-bottom: 20px;">Create and manage your service offerings and pricing.</p>
            <a href="{{ route('resource-person.services.index') }}" class="btn btn-primary">View Services</a>
        </div>

        <div class="card">
            <h3 style="margin-top: 0; color: #2d3748;">Set Availability</h3>
            <p style="color: #718096; margin-bottom: 20px;">Configure your weekly schedule and manage time slots.</p>
            <a href="{{ route('resource-person.availability.index') }}" class="btn btn-primary">Manage Availability</a>
        </div>

        <div class="card">
            <h3 style="margin-top: 0; color: #2d3748;">My Bookings</h3>
            <p style="color: #718096; margin-bottom: 20px;">View and manage your client appointments.</p>
            <a href="{{ route('resource-person.bookings.index') }}" class="btn btn-primary">View Bookings</a>
        </div>

        <div class="card">
            <h3 style="margin-top: 0; color: #2d3748;">Connect Google Calendar</h3>
            <p style="color: #718096; margin-bottom: 20px;">Enable automatic meeting links and calendar sync.</p>
            
            @if($profile->google_access_token)
                <div style="background: #e6fffa; border: 1px solid #38b2ac; border-radius: 6px; padding: 12px; margin-bottom: 15px;">
                    <div style="display: flex; align-items: center; gap: 8px; color: #234e52;">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <strong>Connected</strong>
                    </div>
                    <p style="margin: 5px 0 0 0; font-size: 13px; color: #2c7a7b;">
                        Google Meet links are automatically created for all bookings
                    </p>
                </div>
                <a href="{{ route('resource-person.google.disconnect') }}" class="btn btn-secondary" 
                   onclick="return confirm('Are you sure you want to disconnect Google Calendar?')">
                    Disconnect
                </a>
            @else
                <a href="{{ route('resource-person.google.connect') }}" class="btn btn-primary">Connect Now</a>
            @endif
        </div>
    </div>

    @if($profile->verified_at)
    <div class="card" style="border-left: 4px solid var(--primary);">
        <div style="display: flex; align-items: center; gap: 10px;">
            <span style="font-size: 32px;">✓</span>
            <div>
                <h3 style="margin: 0; color: var(--primary);">Verified Professional</h3>
                <p style="margin: 5px 0 0 0; color: #718096;">
                    Verified on {{ $profile->verified_at->format('M d, Y') }} •
                    {{ number_format($profile->average_rating, 1) }} ⭐ rating from {{ $profile->total_reviews }} reviews
                </p>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
