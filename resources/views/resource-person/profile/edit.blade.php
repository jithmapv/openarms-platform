@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-3xl mx-auto">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Edit Professional Profile</h1>
                <p class="text-gray-600 mt-2">Update your professional information and credentials</p>
            </div>

            <!-- Success Message -->
            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Profile Status -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">Verification Status</h2>
                        <p class="text-sm text-gray-600 mt-1">Your profile verification status</p>
                    </div>
                    <div>
                        @php
                            $statusColors = [
                                'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
                                'verified' => 'bg-green-100 text-green-800 border-green-300',
                                'rejected' => 'bg-red-100 text-red-800 border-red-300',
                            ];
                            $statusColor =
                                $statusColors[$profile->verification_status->value] ?? 'bg-gray-100 text-gray-800';
                        @endphp
                        <span
                            class="inline-flex items-center px-4 py-2 border rounded-full text-sm font-semibold {{ $statusColor }}"
                            data-testid="verification-status">
                            {{ ucfirst($profile->verification_status->value) }}
                        </span>
                    </div>
                </div>
                @if ($profile->verification_status->value === 'rejected' && $profile->rejection_reason)
                    <div class="mt-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <p class="text-sm font-medium text-red-900">Rejection Reason:</p>
                        <p class="text-sm text-red-800 mt-1">{{ $profile->rejection_reason }}</p>
                    </div>
                @endif
            </div>

            <!-- Profile Form -->
            <form action="{{ route('resource-person.profile.update') }}" method="POST"
                class="bg-white rounded-lg shadow-md p-6">
                @csrf
                @method('PUT')

                <!-- Bio -->
                <div class="mb-6">
                    <label for="bio" class="block text-sm font-medium text-gray-700 mb-2">
                        Professional Bio <span class="text-red-500">*</span>
                    </label>
                    <textarea id="bio" name="bio" rows="5" @class([
                        'w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent',
                        'border-red-500' => $errors->has('bio'),
                        'border-gray-300' => !$errors->has('bio'),
                    ])
                        placeholder="Tell us about your professional background, expertise, and approach..." required data-testid="bio">{{ old('bio', $profile->bio) }}</textarea>
                    @error('bio')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500">Maximum 1000 characters</p>
                </div>

                <!-- Specialization -->
                <div class="mb-6">
                    <label for="specialization" class="block text-sm font-medium text-gray-700 mb-2">
                        Specialization <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="specialization" name="specialization"
                        value="{{ old('specialization', $profile->specialization) }}" @class([
                            'w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent',
                            'border-red-500' => $errors->has('specialization'),
                            'border-gray-300' => !$errors->has('specialization'),
                        ])
                        placeholder="e.g., Clinical Psychology, Career Counseling, Life Coaching" required
                        data-testid="specialization">
                    @error('specialization')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Years of Experience -->
                <div class="mb-6">
                    <label for="years_of_experience" class="block text-sm font-medium text-gray-700 mb-2">
                        Years of Experience <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="years_of_experience" name="years_of_experience"
                        value="{{ old('years_of_experience', $profile->years_of_experience) }}" min="0"
                        max="100" @class([
                            'w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent',
                            'border-red-500' => $errors->has('years_of_experience'),
                            'border-gray-300' => !$errors->has('years_of_experience'),
                        ]) required data-testid="years-of-experience">
                    @error('years_of_experience')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Languages -->
                <div class="mb-6">
                    <label for="languages" class="block text-sm font-medium text-gray-700 mb-2">
                        Languages Spoken
                    </label>
                    <input type="text" id="languages" name="languages"
                        value="{{ old('languages', is_array($profile->languages) ? implode(', ', $profile->languages) : $profile->languages) }}"
                        @class([
                            'w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent',
                            'border-red-500' => $errors->has('languages'),
                            'border-gray-300' => !$errors->has('languages'),
                        ]) placeholder="e.g., English, Spanish, French" data-testid="languages">
                    @error('languages')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Education -->
                <div class="mb-6">
                    <label for="education" class="block text-sm font-medium text-gray-700 mb-2">
                        Education
                    </label>
                    <textarea id="education" name="education" rows="3" @class([
                        'w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent',
                        'border-red-500' => $errors->has('education'),
                        'border-gray-300' => !$errors->has('education'),
                    ])
                        placeholder="List your degrees and educational qualifications..." data-testid="education">{{ old('education', $profile->education) }}</textarea>
                    @error('education')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Certifications -->
                <div class="mb-6">
                    <label for="certifications" class="block text-sm font-medium text-gray-700 mb-2">
                        Certifications & Licenses
                    </label>
                    <textarea id="certifications" name="certifications" rows="3" @class([
                        'w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent',
                        'border-red-500' => $errors->has('certifications'),
                        'border-gray-300' => !$errors->has('certifications'),
                    ])
                        placeholder="List your professional certifications and licenses..." data-testid="certifications">{{ old('certifications', $profile->certifications) }}</textarea>
                    @error('certifications')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Hourly Rate -->
                <div class="mb-6">
                    <label for="hourly_rate" class="block text-sm font-medium text-gray-700 mb-2">
                        Hourly Rate (USD)
                    </label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">$</span>
                        <input type="number" id="hourly_rate" name="hourly_rate"
                            value="{{ old('hourly_rate', $profile->hourly_rate) }}" min="0" step="0.01"
                            @class([
                                'w-full pl-8 pr-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent',
                                'border-red-500' => $errors->has('hourly_rate'),
                                'border-gray-300' => !$errors->has('hourly_rate'),
                            ]) placeholder="0.00" data-testid="hourly-rate">
                    </div>
                    @error('hourly_rate')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-between pt-6 border-t">
                    <a href="{{ route('resource-person.dashboard') }}"
                        class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg font-semibold transition">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-6 py-2 bg-primary hover:opacity-90 text-white rounded-lg font-semibold transition"
                        data-testid="profile-save">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        :root {
            --primary: #3FC787;
            --color-2: #39AC9F;
            --color-3: #3DB5A9;
            --color-4: #28C1A3;
            --color-5: #3DC7AE;
        }

        .bg-primary {
            background-color: var(--primary);
        }

        .focus\:ring-primary:focus {
            --tw-ring-color: var(--primary);
        }
    </style>
@endsection
