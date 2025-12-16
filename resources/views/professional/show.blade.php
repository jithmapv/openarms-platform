@extends('layouts.app')

@section('content')
<div class="container" style="padding: 40px 0;">
    <!-- Back Button -->
    <div style="margin-bottom: 30px;">
        <a href="{{ route('search.professionals') }}" style="color: var(--primary); text-decoration: none; font-weight: 500;">
            ← Back to Search
        </a>
    </div>

    <div style="display: grid; grid-template-columns: 1fr; gap: 30px;">
        <!-- Main Profile Column -->
        <div style="display: flex; flex-direction: column; gap: 24px;">
            <!-- Profile Header Card -->
            <div class="card">
                <div style="display: flex; gap: 24px; align-items: flex-start;">
                    <div style="flex-shrink: 0;">
                        <div style="width: 96px; height: 96px; background: linear-gradient(135deg, var(--primary), var(--color-2)); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 36px; font-weight: bold;">
                            {{ substr($profile->user->name, 0, 1) }}
                        </div>
                    </div>
                    <div style="flex: 1;">
                        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 8px;">
                            <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                                <h1 style="font-size: 28px; font-weight: bold; color: #111827; margin: 0;">{{ $profile->user->name }}</h1>
                                <span class="badge badge-green">✓ Verified</span>
                            </div>
                            @auth
                                <x-report-button
                                    :targetType="'App\\Models\\User'"
                                    :targetId="$profile->user_id"
                                    :reportedUserId="$profile->user_id"
                                    buttonText="Report Profile"
                                    buttonClass="text-sm text-red-600 hover:text-red-800"
                                />
                            @endauth
                        </div>

                        @if($profile->professional_title)
                        <p style="font-size: 18px; color: #6b7280; margin-bottom: 12px;">{{ $profile->professional_title }}</p>
                        @endif

                        <div style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap;">
                            @if($profile->average_rating > 0)
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <x-rating-stars :rating="$profile->average_rating" :size="5" :showRating="true" :count="$profile->total_reviews" />
                            </div>
                            @endif

                            @if($profile->years_experience)
                            <span style="color: #6b7280;">{{ $profile->years_experience }} years experience</span>
                            @endif
                        </div>
                    </div>
                </div>

                @if($profile->bio)
                <div style="margin-top: 24px; padding-top: 24px; border-top: 1px solid #e5e7eb;">
                    <h3 style="font-weight: 600; color: #111827; margin-bottom: 12px;">About</h3>
                    <p style="color: #374151; line-height: 1.6; white-space: pre-line;">{{ $profile->bio }}</p>
                </div>
                @endif

                @if($profile->modalities)
                <div style="margin-top: 24px; padding-top: 24px; border-top: 1px solid #e5e7eb;">
                    <h3 style="font-weight: 600; color: #111827; margin-bottom: 12px;">Specializations</h3>
                    <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                        @foreach($profile->modalities as $modality)
                        <span class="badge badge-blue">{{ $modality }}</span>
                        @endforeach
                    </div>
                </div>
                @endif

                @if($profile->languages_spoken)
                <div style="margin-top: 24px; padding-top: 24px; border-top: 1px solid #e5e7eb;">
                    <h3 style="font-weight: 600; color: #111827; margin-bottom: 12px;">Languages</h3>
                    <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                        @foreach($profile->languages_spoken as $language)
                        <span style="display: inline-block; padding: 6px 12px; background: #f3f4f6; color: #374151; border-radius: 6px; font-size: 13px; font-weight: 500;">{{ $language }}</span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- Services Card -->
            <div class="card">
                <h2 style="font-size: 22px; font-weight: bold; color: #111827; margin-bottom: 20px;">Available Services</h2>

                @if($profile->services->isEmpty())
                <p style="color: #6b7280; text-align: center; padding: 40px 0;">No services available</p>
                @else
                <div style="display: grid; gap: 16px;">
                    @foreach($profile->services as $service)
                    <div style="padding: 20px; border: 1px solid #e5e7eb; border-radius: 8px; transition: all 0.2s;">
                        <h3 style="font-weight: 600; color: #111827; margin-bottom: 8px; font-size: 17px;">{{ $service->title }}</h3>
                        <p style="font-size: 14px; color: #6b7280; margin-bottom: 16px;">{{ $service->description }}</p>

                        <div style="display: flex; flex-direction: column; gap: 8px; margin-bottom: 16px;">
                            <div style="display: flex; align-items: center; font-size: 14px; color: #374151;">
                                <span style="color: #9ca3af; margin-right: 8px;">🕒</span>
                                {{ $service->duration_minutes }} minutes
                            </div>
                            <div style="display: flex; align-items: center; font-size: 14px; color: #374151;">
                                <span style="color: #9ca3af; margin-right: 8px;">📍</span>
                                {{ ucfirst(str_replace('_', ' ', $service->delivery_mode->value ?? $service->delivery_mode)) }}
                            </div>
                        </div>

                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                            <span style="font-size: 24px; font-weight: bold; color: var(--primary);">${{ number_format($service->price, 2) }}</span>
                            <a href="{{ route('booking.create', $service) }}" class="btn btn-primary">
                                Book Now
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            <!-- Qualifications Card -->
            @if($profile->qualifications->isNotEmpty())
            <div class="card">
                <h2 style="font-size: 22px; font-weight: bold; color: #111827; margin-bottom: 20px;">Qualifications</h2>
                <div style="display: flex; flex-direction: column; gap: 16px;">
                    @foreach($profile->qualifications as $qualification)
                    <div style="display: flex; gap: 16px; padding: 16px; background: #f9fafb; border-radius: 8px;">
                        <div style="flex-shrink: 0;">
                            <span style="color: var(--primary); font-size: 24px;">🎓</span>
                        </div>
                        <div style="flex: 1;">
                            <h3 style="font-weight: 600; color: #111827; margin-bottom: 4px;">{{ $qualification->degree }}</h3>
                            <p style="color: #6b7280;">{{ $qualification->institution }}</p>
                            <p style="font-size: 13px; color: #9ca3af; margin-top: 4px;">{{ $qualification->year_obtained }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Reviews Card -->
            <div class="card">
                <h2 style="font-size: 22px; font-weight: bold; color: #111827; margin-bottom: 20px;">Reviews</h2>
                @if($reviews->isEmpty())
                <p style="color: #6b7280; text-align: center; padding: 40px 0;">No reviews yet</p>
                @else
                <div style="display: flex; flex-direction: column; gap: 24px;">
                    @foreach($reviews as $review)
                    <div style="border-bottom: 1px solid #e5e7eb; padding-bottom: 24px;">
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; flex-wrap: wrap; gap: 12px;">
                            <div>
                                <p style="font-weight: 600; color: #111827; margin-bottom: 8px;">{{ $review->patient->name }}</p>
                                <x-rating-stars :rating="$review->rating" :size="4" />
                            </div>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <span style="font-size: 13px; color: #9ca3af;">{{ $review->created_at->diffForHumans() }}</span>
                                @auth
                                    <x-report-button
                                        :targetType="'App\\Models\\Review'"
                                        :targetId="$review->id"
                                        :reportedUserId="$review->patient_id"
                                        buttonText="Report"
                                        buttonClass="text-xs text-red-600 hover:text-red-800"
                                    />
                                @endauth
                            </div>
                        </div>
                        @if($review->comment)
                            <p style="color: #374151; line-height: 1.6; margin-bottom: 16px;">{{ $review->comment }}</p>
                        @endif

                        @if($review->replies && $review->replies->isNotEmpty())
                            <div style="margin-left: 32px; margin-top: 16px; padding-left: 16px; border-left: 3px solid #3b82f6;">
                                @foreach($review->replies as $reply)
                                    <div style="background: #eff6ff; padding: 12px; border-radius: 8px; margin-bottom: 8px;">
                                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                                            <p style="font-weight: 600; font-size: 14px; color: #1f2937;">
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
                                        <p style="color: #374151; font-size: 14px; line-height: 1.5;">{{ $reply->reply }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    @endforeach
                </div>

                @if($reviews->hasPages())
                <div style="margin-top: 24px;">
                    {{ $reviews->links() }}
                </div>
                @endif
                @endif
            </div>
        </div>
    </div>
</div>

<style>
@media (min-width: 1024px) {
    .profile-grid {
        grid-template-columns: 1fr !important;
        max-width: 900px;
        margin: 0 auto;
    }
}
</style>
@endsection
