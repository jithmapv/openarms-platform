@extends('layouts.app')

@section('content')
<div class="container" style="padding: 40px 0;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1 style="font-size: 28px; font-weight: bold; color: #111827; margin-bottom: 8px;">User Details</h1>
            <p style="color: #6b7280;">User ID: #{{ $user->id }}</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
            Back to Users
        </a>
    </div>

    <!-- User Information -->
    <div class="card" style="margin-bottom: 24px;">
        <h2 style="font-size: 20px; font-weight: bold; color: #111827; margin-bottom: 20px;">User Information</h2>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px;">
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Name</label>
                <p style="color: #111827; font-weight: 500; font-size: 16px;">{{ $user->name }}</p>
            </div>

            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Email</label>
                <p style="color: #111827; font-weight: 500;">{{ $user->email }}</p>
            </div>

            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Role</label>
                <span style="display: inline-block; padding: 6px 12px; border-radius: 16px; font-size: 13px; font-weight: 600;
                    {{ $user->role->value === 'admin' ? 'background: #9333ea; color: white;' : '' }}
                    {{ $user->role->value === 'resource_person' ? 'background: #3b82f6; color: white;' : '' }}
                    {{ $user->role->value === 'patient' ? 'background: #10b981; color: white;' : '' }}">
                    {{ ucfirst(str_replace('_', ' ', $user->role->value)) }}
                </span>
            </div>

            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Email Verified</label>
                @if($user->email_verified_at)
                    <span style="display: inline-flex; align-items: center; gap: 6px; color: #065f46;">
                        <span style="font-size: 18px;">✓</span>
                        <span>{{ $user->email_verified_at->format('M j, Y') }}</span>
                    </span>
                @else
                    <span style="color: #dc2626;">Not verified</span>
                @endif
            </div>

            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Account Created</label>
                <p style="color: #111827; font-weight: 500;">{{ $user->created_at->format('M j, Y g:i A') }}</p>
            </div>

            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Last Updated</label>
                <p style="color: #111827; font-weight: 500;">{{ $user->updated_at->diffForHumans() }}</p>
            </div>
        </div>
    </div>

    <!-- Profile Information -->
    @if($user->isPatient() && $user->patientProfile)
        <div class="card" style="margin-bottom: 24px;">
            <h2 style="font-size: 20px; font-weight: bold; color: #111827; margin-bottom: 20px;">Patient Profile</h2>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Age Range</label>
                    <p style="color: #111827;">{{ $user->patientProfile->age_range ?? 'Not specified' }}</p>
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Timezone</label>
                    <p style="color: #111827;">{{ $user->patientProfile->timezone ?? 'Not specified' }}</p>
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Profile Status</label>
                    @if($user->patientProfile->profile_completed)
                        <span style="color: #065f46; font-weight: 600;">✓ Complete</span>
                    @else
                        <span style="color: #dc2626; font-weight: 600;">Incomplete</span>
                    @endif
                </div>
            </div>

            @if($user->patientProfile->main_concerns)
                <div style="margin-top: 24px; padding-top: 24px; border-top: 1px solid #e5e7eb;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 8px;">Main Concerns</label>
                    <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                        @foreach($user->patientProfile->main_concerns as $concern)
                            <span style="display: inline-block; padding: 6px 12px; background: #eff6ff; color: #1e40af; border-radius: 16px; font-size: 13px;">
                                {{ ucfirst(str_replace('_', ' ', $concern)) }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($user->patientProfile->emergency_contact_name)
                <div style="margin-top: 24px; padding-top: 24px; border-top: 1px solid #e5e7eb;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 8px;">Emergency Contact</label>
                    <p style="color: #111827;">
                        {{ $user->patientProfile->emergency_contact_name }} -
                        {{ $user->patientProfile->emergency_contact_phone ?? 'No phone' }}
                    </p>
                </div>
            @endif
        </div>
    @endif

    @if($user->isResourcePerson() && $user->resourcePersonProfile)
        <div class="card" style="margin-bottom: 24px;">
            <h2 style="font-size: 20px; font-weight: bold; color: #111827; margin-bottom: 20px;">Professional Profile</h2>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Verification Status</label>
                    <span style="display: inline-block; padding: 6px 12px; border-radius: 16px; font-size: 13px; font-weight: 600;
                        {{ $user->resourcePersonProfile->verification_status->value === 'verified' ? 'background: #d1fae5; color: #065f46;' : '' }}
                        {{ $user->resourcePersonProfile->verification_status->value === 'pending' ? 'background: #fef3c7; color: #92400e;' : '' }}
                        {{ $user->resourcePersonProfile->verification_status->value === 'rejected' ? 'background: #fee2e2; color: #991b1b;' : '' }}">
                        {{ ucfirst($user->resourcePersonProfile->verification_status->value) }}
                    </span>
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Experience</label>
                    <p style="color: #111827; font-weight: 500;">{{ $user->resourcePersonProfile->years_experience ?? 0 }} years</p>
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Hourly Rate</label>
                    <p style="color: #111827; font-weight: 500; font-size: 18px;">
                        ${{ number_format($user->resourcePersonProfile->hourly_rate ?? 0, 2) }}
                    </p>
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Average Rating</label>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 24px; font-weight: bold; color: #111827;">
                            {{ number_format($user->resourcePersonProfile->average_rating ?? 0, 1) }}
                        </span>
                        <span style="color: #fbbf24; font-size: 20px;">⭐</span>
                        <span style="color: #6b7280; font-size: 14px;">
                            ({{ $user->resourcePersonProfile->total_reviews ?? 0 }} reviews)
                        </span>
                    </div>
                </div>
            </div>

            @if($user->resourcePersonProfile->bio)
                <div style="margin-top: 24px; padding-top: 24px; border-top: 1px solid #e5e7eb;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 8px;">Bio</label>
                    <p style="color: #374151; line-height: 1.6;">{{ $user->resourcePersonProfile->bio }}</p>
                </div>
            @endif

            @if($user->resourcePersonProfile->modalities)
                <div style="margin-top: 24px; padding-top: 24px; border-top: 1px solid #e5e7eb;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 8px;">Modalities</label>
                    <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                        @foreach($user->resourcePersonProfile->modalities as $modality)
                            <span style="display: inline-block; padding: 6px 12px; background: #eff6ff; color: #1e40af; border-radius: 16px; font-size: 13px;">
                                {{ $modality }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @endif

    <!-- Actions -->
    <div class="card">
        <h2 style="font-size: 20px; font-weight: bold; color: #111827; margin-bottom: 16px;">Actions</h2>

        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
            <form action="{{ route('admin.users.toggleStatus', $user) }}" method="POST" style="display: inline-block;">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-secondary">
                    {{ $user->is_active ? '🚫 Suspend Account' : '✓ Activate Account' }}
                </button>
            </form>

            @if($user->isResourcePerson() && $user->resourcePersonProfile)
                <a href="{{ route('admin.verifications.show', $user->resourcePersonProfile) }}" class="btn btn-primary">
                    View Verification Details
                </a>
            @endif
        </div>
    </div>
</div>
@endsection
