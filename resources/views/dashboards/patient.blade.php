@php
    $vm = view_contract(
        $vm ?? get_defined_vars(),
        required: ['user', 'profile', 'pendingReviews'],
        defaults: ['title' => 'Patient Dashboard'],
    );
@endphp

@extends('layouts.app')

@section('title', $vm['title'])

@section('content')
    <div class="container" style="padding: 40px 0;">
        <h1 style="margin-bottom: 30px; color: #2d3748;">Welcome, {{ $vm['user']->name }}</h1>

        @if (!$vm['profile']->profile_completed)
            <div class="alert alert-warning">
                <strong>Complete your profile</strong> to get matched with the right resource persons.
                <a href="{{ route('patient.profile.edit') }}"
                    style="text-decoration: underline; color: inherit; font-weight: 600;">Complete now</a>
            </div>
        @endif

        <!-- Dashboard Stats -->
        <div
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 40px;">
            <div class="stat-card">
                <h3 style="color: var(--primary); margin: 0 0 10px 0; font-size: 32px; font-weight: bold;">0</h3>
                <p style="margin: 0; color: #718096; font-size: 14px;">Upcoming Sessions</p>
            </div>
            <div class="stat-card">
                <h3 style="color: var(--color-2); margin: 0 0 10px 0; font-size: 32px; font-weight: bold;">0</h3>
                <p style="margin: 0; color: #718096; font-size: 14px;">Total Bookings</p>
            </div>
            <div class="stat-card">
                <h3 style="color: var(--color-4); margin: 0 0 10px 0; font-size: 32px; font-weight: bold;">
                    {{ $vm['profile']->profile_completed ? '100' : '60' }}%
                </h3>
                <p style="margin: 0; color: #718096; font-size: 14px;">Profile Complete</p>
            </div>
        </div>

        <!-- Quick Actions -->
        <div
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 40px;">
            <div class="card">
                <h3 style="margin-top: 0; color: #2d3748;">Find Professionals</h3>
                <p style="color: #718096; margin-bottom: 20px;">Search for qualified therapists and counselors based on your
                    needs.</p>
                <a href="{{ route('search.professionals') }}" class="btn btn-primary">Browse Directory</a>
            </div>

            <div class="card">
                <h3 style="margin-top: 0; color: #2d3748;">My Bookings</h3>
                <p style="color: #718096; margin-bottom: 20px;">View and manage your upcoming and past sessions.</p>
                <a href="{{ route('patient.bookings.index') }}" class="btn btn-primary">View Bookings</a>
            </div>

            <div class="card">
                <h3 style="margin-top: 0; color: #2d3748;">Complete Your Profile</h3>
                <p style="color: #718096; margin-bottom: 20px;">Help professionals understand your needs better.</p>
                <a href="{{ route('patient.profile.edit') }}" class="btn btn-primary">Edit Profile</a>
            </div>
        </div>

        <!-- Pending Reviews -->
        @if ($pendingReviews && $pendingReviews->count() > 0)
            <div class="card"
                style="background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border-left: 4px solid #3b82f6; margin-bottom: 40px;">
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
                    <span style="font-size: 32px;">⭐</span>
                    <div>
                        <h3 style="margin: 0; color: #1e40af; font-size: 20px;">Pending Reviews</h3>
                        <p style="margin: 4px 0 0 0; color: #1e40af;">Share your experience with
                            {{ $pendingReviews->count() }} completed
                            {{ $pendingReviews->count() === 1 ? 'session' : 'sessions' }}</p>
                    </div>
                </div>

                <div style="display: grid; gap: 12px;">
                    @foreach ($pendingReviews as $booking)
                        <div
                            style="background: white; padding: 16px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; gap: 16px;">
                            <div style="flex: 1;">
                                <p style="margin: 0; font-weight: 600; color: #111827;">
                                    {{ $booking->serviceProgram->title }}</p>
                                <p style="margin: 4px 0 0 0; color: #6b7280; font-size: 14px;">
                                    With {{ $booking->resourcePerson->name }} •
                                    {{ $booking->scheduled_at->format('M d, Y') }}
                                </p>
                            </div>
                            <a href="{{ route('patient.bookings.review.create', $booking) }}" class="btn btn-primary"
                                style="white-space: nowrap;">
                                Write Review
                            </a>
                        </div>
                    @endforeach
                </div>

                @if ($pendingReviews->count() === 5)
                    <div style="text-align: center; margin-top: 12px;">
                        <a href="{{ route('patient.bookings.index') }}"
                            style="color: #1e40af; font-size: 14px; text-decoration: underline;">
                            View all bookings →
                        </a>
                    </div>
                @endif
            </div>
        @endif

        <!-- Profile Status -->
        @if ($profile->profile_completed)
            <div class="card" style="border-left: 4px solid var(--primary);">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="font-size: 32px;">✓</span>
                    <div>
                        <h3 style="margin: 0; color: var(--primary);">Profile Complete</h3>
                        <p style="margin: 5px 0 0 0; color: #718096;">You're all set to book sessions with professionals.
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
