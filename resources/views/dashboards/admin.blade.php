@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container" style="padding: 40px 0;">
    <h1 style="margin-bottom: 30px; color: #2d3748;">Admin Dashboard</h1>

    <!-- Dashboard Stats -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 40px;">
        <div class="stat-card">
            <h3 style="color: var(--primary); margin: 0 0 10px 0; font-size: 32px; font-weight: bold;">
                {{ $stats['pending_verifications'] }}
            </h3>
            <p style="margin: 0; color: #718096; font-size: 14px;">Pending Verifications</p>
        </div>
        <div class="stat-card">
            <h3 style="color: var(--color-2); margin: 0 0 10px 0; font-size: 32px; font-weight: bold;">
                {{ $stats['total_users'] }}
            </h3>
            <p style="margin: 0; color: #718096; font-size: 14px;">Total Users</p>
        </div>
        <div class="stat-card">
            <h3 style="color: var(--color-4); margin: 0 0 10px 0; font-size: 32px; font-weight: bold;">
                {{ $stats['total_bookings'] }}
            </h3>
            <p style="margin: 0; color: #718096; font-size: 14px;">Total Bookings</p>
        </div>
        <div class="stat-card">
            <h3 style="color: #ef4444; margin: 0 0 10px 0; font-size: 32px; font-weight: bold;">
                {{ $stats['pending_reports'] }}
            </h3>
            <p style="margin: 0; color: #718096; font-size: 14px;">Active Reports</p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 40px;">
        <div class="card">
            <h3 style="margin-top: 0; color: #2d3748;">Verification Queue</h3>
            <p style="color: #718096; margin-bottom: 20px;">Review and approve resource person credentials and qualifications.</p>
            <a href="{{ route('admin.verifications.index') }}" class="btn btn-primary">Review Queue</a>
        </div>

        <div class="card">
            <h3 style="margin-top: 0; color: #2d3748;">User Management</h3>
            <p style="color: #718096; margin-bottom: 20px;">Manage user accounts, roles, and permissions.</p>
            <a href="{{ route('admin.users.index') }}" class="btn btn-primary">Manage Users</a>
        </div>

        <div class="card">
            <h3 style="margin-top: 0; color: #2d3748;">Reports & Moderation</h3>
            <p style="color: #718096; margin-bottom: 20px;">Handle user reports and moderate platform content.</p>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-primary">View Reports</a>
        </div>

        <div class="card">
            <h3 style="margin-top: 0; color: #2d3748;">Platform Analytics</h3>
            <p style="color: #718096; margin-bottom: 20px;">View detailed statistics and performance metrics.</p>
            <a href="{{ route('admin.analytics') }}" class="btn btn-primary">View Analytics</a>
        </div>
    </div>

    @if($stats['pending_verifications'] > 0)
    <!-- Urgent Actions -->
    <div class="card" style="border-left: 4px solid #f59e0b; background-color: #fffbeb;">
        <h3 style="margin-top: 0; color: #92400e; display: flex; align-items: center; gap: 10px;">
            <span style="font-size: 24px;">⚠️</span> Pending Verifications Require Attention
        </h3>
        <p style="color: #78350f; margin-bottom: 15px;">
            There are <strong>{{ $stats['pending_verifications'] }}</strong> resource person(s) waiting for verification.
            Timely verification helps professionals start serving patients faster.
        </p>
        <a href="{{ route('admin.verifications.index') }}" class="btn btn-primary">Review Now</a>
    </div>
    @endif

    @if($stats['pending_reports'] > 0)
    <div class="card" style="border-left: 4px solid #ef4444; background-color: #fef2f2; margin-top: 20px;">
        <h3 style="margin-top: 0; color: #991b1b; display: flex; align-items: center; gap: 10px;">
            <span style="font-size: 24px;">🚨</span> Active Reports Need Review
        </h3>
        <p style="color: #7f1d1d; margin-bottom: 15px;">
            There are <strong>{{ $stats['pending_reports'] }}</strong> active report(s) requiring moderation action.
        </p>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-primary" style="background-color: #ef4444; border-color: #ef4444;">Review Reports</a>
    </div>
    @endif
</div>
@endsection
