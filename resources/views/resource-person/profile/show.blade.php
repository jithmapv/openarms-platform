@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">My Public Profile Preview</h1>
        <p class="mt-2 text-gray-600">This is how patients see your profile</p>
        <div class="mt-3">
            <a href="{{ route('resource-person.profile.edit') }}" class="text-blue-600 hover:text-blue-800">
                Edit Profile →
            </a>
        </div>
    </div>

    @if($profile)
        <!-- Profile Header -->
        <div class="bg-white rounded-lg shadow-sm p-8 mb-6">
            <div class="flex items-start gap-6">
                <div class="flex-shrink-0">
                    @if($profile->profile_picture)
                        <img src="{{ Storage::url($profile->profile_picture) }}" alt="{{ $user->name }}" class="w-24 h-24 rounded-full object-cover">
                    @else
                        <div class="w-24 h-24 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 text-3xl font-bold">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                    @endif
                </div>
                <div class="flex-1">
                    <h2 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h2>
                    @if($profile->specialization)
                        <p class="text-lg text-gray-600 mt-1">{{ $profile->specialization }}</p>
                    @endif
                    <div class="mt-3 flex items-center gap-4">
                        @if($profile->years_of_experience)
                            <span class="text-sm text-gray-600">{{ $profile->years_of_experience }} years experience</span>
                        @endif
                        @if($profile->verification_status === 'verified')
                            <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">
                                ✓ Verified
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- About -->
        @if($profile->bio)
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-3">About</h3>
                <p class="text-gray-700 whitespace-pre-line">{{ $profile->bio }}</p>
            </div>
        @endif

        <!-- Qualifications -->
        @if($profile->qualifications && $profile->qualifications->count() > 0)
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Qualifications</h3>
                <ul class="space-y-2">
                    @foreach($profile->qualifications as $qualification)
                        <li class="flex items-start gap-2">
                            <span class="text-blue-600">•</span>
                            <span class="text-gray-700">{{ $qualification->degree }} - {{ $qualification->institution }} ({{ $qualification->year }})</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Services -->
        @if($profile->servicePrograms && $profile->servicePrograms->count() > 0)
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Services Offered</h3>
                <div class="space-y-4">
                    @foreach($profile->servicePrograms as $service)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="font-medium text-gray-900">{{ $service->name }}</h4>
                                    <p class="text-sm text-gray-600 mt-1">{{ $service->description }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-semibold text-blue-600">${{ number_format($service->price, 2) }}</p>
                                    <p class="text-xs text-gray-500">per session</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @else
        <!-- No Profile -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-8 text-center">
            <p class="text-yellow-800 mb-4">Your profile is not yet complete.</p>
            <a href="{{ route('resource-person.profile.edit') }}" class="px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 inline-block">
                Complete Profile
            </a>
        </div>
    @endif
</div>
@endsection
