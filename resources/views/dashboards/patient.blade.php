@extends('layouts.app')

@section('title', 'Patient Dashboard')

@section('content')
<div class="container" style="padding: 40px 0;">
    <h1 style="margin-bottom: 30px; color: #2d3748;">Welcome, {{ $user->name }}</h1>

    @if(!$profile->profile_completed)
        <div class="alert alert-warning">
            <strong>Complete your profile</strong> to get matched with the right resource persons.
            <a href="{{ route('patient.profile.edit') }}" style="text-decoration: underline; color: inherit; font-weight: 600;">Complete now</a>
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
            <h3 style="color: var(--color-4); margin: 0 0 10px 0; font-size: 32px; font-weight: bold;">
                {{ $profile->profile_completed ? '100' : '60' }}%
            </h3>
            <p style="margin: 0; color: #718096; font-size: 14px;">Profile Complete</p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 40px;">
        <div class="card">
            <h3 style="margin-top: 0; color: #2d3748;">Find Professionals</h3>
            <p style="color: #718096; margin-bottom: 20px;">Search for qualified therapists and counselors based on your needs.</p>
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

    <!-- Profile Status -->
    @if($profile->profile_completed)
    <div class="card" style="border-left: 4px solid var(--primary);">
        <div style="display: flex; align-items: center; gap: 10px;">
            <span style="font-size: 32px;">✓</span>
            <div>
                <h3 style="margin: 0; color: var(--primary);">Profile Complete</h3>
                <p style="margin: 5px 0 0 0; color: #718096;">You're all set to book sessions with professionals.</p>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
