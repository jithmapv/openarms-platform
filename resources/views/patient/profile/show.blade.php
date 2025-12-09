@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">My Profile</h1>
        <div class="mt-2 flex gap-3">
            <a href="{{ route('patient.profile.edit') }}" class="text-blue-600 hover:text-blue-800">
                Edit Profile →
            </a>
        </div>
    </div>

    <!-- Basic Information -->
    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Basic Information</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Full Name</label>
                <p class="text-gray-900">{{ $user->name }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Email</label>
                <p class="text-gray-900">{{ $user->email }}</p>
            </div>
            @if($profile)
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Phone</label>
                    <p class="text-gray-900">{{ $profile->phone ?? 'Not provided' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Date of Birth</label>
                    <p class="text-gray-900">{{ $profile->date_of_birth ? $profile->date_of_birth->format('F j, Y') : 'Not provided' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Gender</label>
                    <p class="text-gray-900">{{ $profile->gender ? ucfirst($profile->gender) : 'Not provided' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Emergency Contact</label>
                    <p class="text-gray-900">{{ $profile->emergency_contact ?? 'Not provided' }}</p>
                </div>
            @endif
        </div>
    </div>

    @if($profile && $profile->medical_history)
        <!-- Medical Information -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Medical History</h2>
            <div class="prose max-w-none">
                <p class="text-gray-700 whitespace-pre-line">{{ $profile->medical_history }}</p>
            </div>
        </div>
    @endif

    @if($profile && $profile->preferences)
        <!-- Preferences -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Preferences</h2>
            <div class="prose max-w-none">
                <p class="text-gray-700 whitespace-pre-line">{{ $profile->preferences }}</p>
            </div>
        </div>
    @endif

    @if(!$profile)
        <!-- No Profile -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-center">
            <p class="text-yellow-800 mb-4">Your profile is incomplete.</p>
            <a href="{{ route('patient.profile.edit') }}" class="px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 inline-block">
                Complete Profile
            </a>
        </div>
    @endif
</div>
@endsection
