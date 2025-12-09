@extends('layouts.app')

@section('title', 'Find Professionals')

@section('content')
<div class="container" style="padding: 40px 0;">
    <h1 style="margin-bottom: 30px; color: #2d3748;">Find Qualified Professionals</h1>

    <!-- Search and Filters -->
    <div class="card" style="margin-bottom: 30px;">
        <form method="GET" action="{{ route('search.professionals') }}">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #2d3748;">Search</label>
                    <input type="text" name="search" placeholder="Name, specialization..."
                           value="{{ request('search') }}"
                           style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 8px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #2d3748;">Delivery Mode</label>
                    <select name="delivery_mode"
                            style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 8px;">
                        <option value="">All Modes</option>
                        <option value="online" {{ request('delivery_mode') === 'online' ? 'selected' : '' }}>Online</option>
                        <option value="in_person" {{ request('delivery_mode') === 'in_person' ? 'selected' : '' }}>In Person</option>
                        <option value="both" {{ request('delivery_mode') === 'both' ? 'selected' : '' }}>Both</option>
                    </select>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr auto; gap: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #2d3748;">Min Rating</label>
                    <select name="min_rating"
                            style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 8px;">
                        <option value="">Any Rating</option>
                        <option value="4.5" {{ request('min_rating') == '4.5' ? 'selected' : '' }}>4.5+ ⭐</option>
                        <option value="4.0" {{ request('min_rating') == '4.0' ? 'selected' : '' }}>4.0+ ⭐</option>
                        <option value="3.5" {{ request('min_rating') == '3.5' ? 'selected' : '' }}>3.5+ ⭐</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #2d3748;">Sort By</label>
                    <select name="sort_by"
                            style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 8px;">
                        <option value="rating" {{ request('sort_by') === 'rating' ? 'selected' : '' }}>Highest Rated</option>
                        <option value="reviews" {{ request('sort_by') === 'reviews' ? 'selected' : '' }}>Most Reviews</option>
                        <option value="experience" {{ request('sort_by') === 'experience' ? 'selected' : '' }}>Most Experience</option>
                    </select>
                </div>
                <div style="display: flex; align-items: flex-end;">
                    <button type="submit" class="btn btn-primary" style="white-space: nowrap;">Search</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Results -->
    @if($professionals->count() > 0)
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 20px;">
            @foreach($professionals as $profile)
                <div class="card" style="display: flex; flex-direction: column;">
                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                        <div style="width: 60px; height: 60px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--color-2)); display: flex; align-items: center; justify-content: center; color: white; font-size: 24px; font-weight: bold;">
                            {{ substr($profile->user->name, 0, 1) }}
                        </div>
                        <div style="flex: 1;">
                            <h3 style="margin: 0; color: #2d3748; font-size: 18px;">{{ $profile->user->name }}</h3>
                            <p style="margin: 5px 0 0 0; color: #718096; font-size: 14px;">
                                {{ number_format($profile->average_rating, 1) }} ⭐
                                ({{ $profile->total_reviews }} reviews)
                            </p>
                        </div>
                    </div>

                    <div style="margin-bottom: 10px;">
                        @if($profile->specializations)
                            @foreach(json_decode($profile->specializations, true) as $specialization)
                                <span style="display: inline-block; background-color: #e0f2f1; color: var(--primary); padding: 4px 10px; border-radius: 12px; font-size: 12px; margin-right: 5px; margin-bottom: 5px;">
                                    {{ $specialization }}
                                </span>
                            @endforeach
                        @endif
                    </div>

                    <p style="color: #718096; font-size: 14px; margin-bottom: 15px; flex-grow: 1;">
                        {{ Str::limit($profile->bio, 120) }}
                    </p>

                    <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 15px; border-top: 1px solid #e5e7eb;">
                        <span style="color: #2d3748; font-weight: 600;">
                            ${{ number_format($profile->services->min('price_per_session'), 0) }}/session
                        </span>
                        <a href="{{ route('professional.show', $profile->user->id) }}" class="btn btn-primary" style="padding: 8px 16px; font-size: 14px;">View Profile</a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div style="margin-top: 30px;">
            {{ $professionals->links() }}
        </div>
    @else
        <div class="card" style="text-align: center; padding: 60px 20px;">
            <h3 style="color: #718096; margin-bottom: 10px;">No professionals found</h3>
            <p style="color: #9ca3af;">Try adjusting your search filters</p>
        </div>
    @endif
</div>
@endsection
