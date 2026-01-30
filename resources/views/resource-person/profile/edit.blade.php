@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto w-full max-w-4xl px-4 py-8 lg:py-10">

            {{-- Header --}}
            <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Edit professional profile</h1>
                    <p class="mt-1 text-sm text-slate-600">Update your professional information and credentials.</p>
                </div>

                <a href="{{ route('resource-person.dashboard') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-800 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-200">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Back to dashboard
                </a>
            </div>

            {{-- Flash --}}
            @if (session('success'))
                <div
                    class="mb-4 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900">
                    <div class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-emerald-100">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div class="text-sm font-medium">{{ session('success') }}</div>
                </div>
            @endif

            {{-- Verification Status --}}
            <div class="mb-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Verification Status</h2>
                        <p class="mt-1 text-sm text-slate-600">Your profile verification status</p>
                    </div>
                    <div>
                        @php
                            $statusBadge = match ($profile->verification_status->value) {
                                'pending' => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200',
                                'verified' => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200',
                                'rejected' => 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-200',
                                default => 'bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-200',
                            };
                        @endphp
                        <span
                            class="inline-flex items-center rounded-full px-3 py-1 text-sm font-semibold {{ $statusBadge }}"
                            data-testid="verification-status">
                            {{ ucfirst($profile->verification_status->value) }}
                        </span>
                    </div>
                </div>
                @if ($profile->verification_status->value === 'rejected' && $profile->rejection_reason)
                    <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 p-4">
                        <p class="text-sm font-semibold text-rose-900">Rejection Reason:</p>
                        <p class="mt-1 text-sm text-rose-800">{{ $profile->rejection_reason }}</p>
                    </div>
                @endif
            </div>

            {{-- Form --}}
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <form method="POST" action="{{ route('resource-person.profile.update') }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- Bio --}}
                    <div>
                        <label for="bio" class="mb-1 block text-sm font-semibold text-slate-900">
                            Professional Bio <span class="text-rose-600">*</span>
                        </label>
                        <textarea id="bio" name="bio" rows="5"
                            class="block w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-200 @error('bio') border-rose-500 @enderror"
                            placeholder="Tell us about your professional background, expertise, and approach..." required data-testid="bio">{{ old('bio', $profile->bio) }}</textarea>
                        @error('bio')
                            <p class="mt-1 text-sm text-rose-700">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-slate-500">Maximum 1000 characters</p>
                    </div>

                    {{-- Specialization & Experience --}}
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label for="specialization" class="mb-1 block text-sm font-semibold text-slate-900">
                                Specialization <span class="text-rose-600">*</span>
                            </label>
                            <input type="text" id="specialization" name="specialization"
                                value="{{ old('specialization', $profile->specialization) }}"
                                class="block w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-200 @error('specialization') border-rose-500 @enderror"
                                placeholder="e.g., Clinical Psychology" required data-testid="specialization">
                            @error('specialization')
                                <p class="mt-1 text-sm text-rose-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="years_of_experience" class="mb-1 block text-sm font-semibold text-slate-900">
                                Years of Experience <span class="text-rose-600">*</span>
                            </label>
                            <input type="number" id="years_of_experience" name="years_of_experience"
                                value="{{ old('years_of_experience', $profile->years_of_experience) }}" min="0"
                                max="100"
                                class="block w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-200 @error('years_of_experience') border-rose-500 @enderror"
                                required data-testid="years-of-experience">
                            @error('years_of_experience')
                                <p class="mt-1 text-sm text-rose-700">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Languages --}}
                    <div>
                        <label for="languages" class="mb-1 block text-sm font-semibold text-slate-900">
                            Languages Spoken
                        </label>
                        <input type="text" id="languages" name="languages"
                            value="{{ old('languages', is_array($profile->languages) ? implode(', ', $profile->languages) : $profile->languages) }}"
                            class="block w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-200 @error('languages') border-rose-500 @enderror"
                            placeholder="e.g., English, Spanish, French" data-testid="languages">
                        @error('languages')
                            <p class="mt-1 text-sm text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Education --}}
                    <div>
                        <label for="education" class="mb-1 block text-sm font-semibold text-slate-900">
                            Education
                        </label>
                        <textarea id="education" name="education" rows="3"
                            class="block w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-200 @error('education') border-rose-500 @enderror"
                            placeholder="List your degrees and educational qualifications..." data-testid="education">{{ old('education', $profile->education) }}</textarea>
                        @error('education')
                            <p class="mt-1 text-sm text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Certifications --}}
                    <div>
                        <label for="certifications" class="mb-1 block text-sm font-semibold text-slate-900">
                            Certifications & Licenses
                        </label>
                        <textarea id="certifications" name="certifications" rows="3"
                            class="block w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-200 @error('certifications') border-rose-500 @enderror"
                            placeholder="List your professional certifications and licenses..." data-testid="certifications">{{ old('certifications', $profile->certifications) }}</textarea>
                        @error('certifications')
                            <p class="mt-1 text-sm text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Hourly Rate --}}
                    <div>
                        <label for="hourly_rate" class="mb-1 block text-sm font-semibold text-slate-900">
                            Hourly Rate (USD)
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-slate-500">$</span>
                            <input type="number" id="hourly_rate" name="hourly_rate"
                                value="{{ old('hourly_rate', $profile->hourly_rate) }}" min="0" step="0.01"
                                class="block w-full rounded-lg border border-slate-200 pl-8 pr-3 py-2 text-sm text-slate-900 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-200 @error('hourly_rate') border-rose-500 @enderror"
                                placeholder="0.00" data-testid="hourly-rate">
                        </div>
                        @error('hourly_rate')
                            <p class="mt-1 text-sm text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center justify-between border-t border-slate-200 pt-6">
                        <a href="{{ route('resource-person.dashboard') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-800 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-200">
                            Cancel
                        </a>
                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-6 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200"
                            data-testid="profile-save">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
