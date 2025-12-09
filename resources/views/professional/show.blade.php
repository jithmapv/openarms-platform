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
                        <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 8px;">
                            <h1 style="font-size: 28px; font-weight: bold; color: #111827; margin: 0;">{{ $profile->user->name }}</h1>
                            <span class="badge badge-green">✓ Verified</span>
                        </div>

                        @if($profile->professional_title)
                        <p style="font-size: 18px; color: #6b7280; margin-bottom: 12px;">{{ $profile->professional_title }}</p>
                        @endif

                        <div style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap;">
                            @if($profile->average_rating)
                            <div style="display: flex; align-items: center; gap: 4px;">
                                <span style="color: #fbbf24; font-size: 18px;">★</span>
                                <span style="font-weight: 600; color: #111827;">{{ number_format($profile->average_rating, 1) }}</span>
                                <span style="color: #6b7280;">({{ $profile->total_reviews }} reviews)</span>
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
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; flex-wrap: wrap; gap: 12px;">
                            <div>
                                <p style="font-weight: 600; color: #111827; margin-bottom: 4px;">{{ $review->patient->name }}</p>
                                <div style="display: flex; gap: 2px;">
                                    @for($i = 1; $i <= 5; $i++)
                                    <span style="color: {{ $i <= $review->rating ? '#fbbf24' : '#d1d5db' }}; font-size: 16px;">★</span>
                                    @endfor
                                </div>
                            </div>
                            <span style="font-size: 13px; color: #9ca3af;">{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                        <p style="color: #374151; line-height: 1.6;">{{ $review->comment }}</p>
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
