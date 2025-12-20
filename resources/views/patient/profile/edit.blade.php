@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
<div class="min-h-screen bg-slate-50">
    <div class="mx-auto w-full max-w-4xl px-4 py-8 lg:py-10">

        {{-- Header --}}
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Edit profile</h1>
                <p class="mt-1 text-sm text-slate-600">Update your details to help us personalize your care.</p>
            </div>

            <a href="{{ route('patient.dashboard') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-800 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-200">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Back to dashboard
            </a>
        </div>

        {{-- Flash --}}
        @if(session('success'))
            <div class="mb-4 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900">
                <div class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-emerald-100">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div class="text-sm font-medium">{{ session('success') }}</div>
            </div>
        @endif

        {{-- Form --}}
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <form method="POST" action="{{ route('patient.profile.update') }}" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Account (read-only) --}}
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <div class="mb-3 flex items-center justify-between">
                        <p class="text-sm font-semibold text-slate-900">Account</p>
                        <span class="text-xs font-semibold text-slate-600">Read-only</span>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <p class="text-xs font-semibold text-slate-600">Name</p>
                            <p class="mt-1 text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-600">Email</p>
                            <p class="mt-1 text-sm font-semibold text-slate-900">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                </div>

                {{-- Basics --}}
                <div class="grid gap-6 sm:grid-cols-2">
                    {{-- Age range --}}
                    <div>
                        <label for="age_range" class="mb-1 block text-sm font-semibold text-slate-900">
                            Age range <span class="text-rose-600">*</span>
                        </label>
                        <select id="age_range" name="age_range"
                                class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                            <option value="">Select age range…</option>
                            @foreach($ageRanges as $value => $label)
                                <option value="{{ $value }}" {{ old('age_range', $profile->age_range) == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('age_range')
                            <p class="mt-1 text-sm text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Timezone --}}
                    <div>
                        <label for="timezone" class="mb-1 block text-sm font-semibold text-slate-900">
                            Timezone <span class="text-rose-600">*</span>
                        </label>
                        <select id="timezone" name="timezone"
                                class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                            <option value="">Select timezone…</option>
                            @foreach($timezones as $tz)
                                <option value="{{ $tz }}" {{ old('timezone', $profile->timezone) == $tz ? 'selected' : '' }}>
                                    {{ $tz }}
                                </option>
                            @endforeach
                        </select>
                        @error('timezone')
                            <p class="mt-1 text-sm text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>
                </div>



                {{-- Preferred language (single) --}}
                <div class="mt-6">
                    <label for="preferred_language" class="mb-1 block text-sm font-semibold text-slate-900">
                        Preferred language <span class="text-rose-600">*</span>
                    </label>
                    <select id="preferred_language" name="preferred_language"
                            class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                        <option value="">Select preferred language…</option>
                        @foreach($availableLanguages as $language)
                            <option value="{{ $language }}" {{ old('preferred_language', $profile->preferred_language) == $language ? 'selected' : '' }}>
                                {{ $language }}
                            </option>
                        @endforeach
                    </select>
                    @error('preferred_language')
                        <p class="mt-1 text-sm text-rose-700">{{ $message }}</p>
                    @enderror
                </div>


                {{-- Primary main concern (single) --}}
                <div class="mt-6">
    <label class="mb-2 block text-sm font-semibold text-slate-900">
        Main concerns <span class="text-rose-600">*</span>
        <span class="ml-1 text-xs text-slate-500">(Select all that apply, choose one primary)</span>
    </label>

    <div class="space-y-2">
        @foreach($availableConcerns as $concern)
            @php
                $selected = in_array($concern, old('main_concerns', $profile->main_concerns ?? []));
                $isPrimary = old('main_concern', $profile->main_concern) === $concern;
            @endphp

            <label class="flex items-center justify-between rounded-xl border p-3
                {{ $selected ? 'border-emerald-300 bg-emerald-50' : 'border-slate-200 bg-white' }}">

                <div class="flex items-center gap-3">
                    <input type="checkbox"
                           name="main_concerns[]"
                           value="{{ $concern }}"
                           {{ $selected ? 'checked' : '' }}
                           class="h-4 w-4 text-emerald-600">

                    <span class="text-sm font-medium text-slate-900">{{ $concern }}</span>
                </div>

                <label class="flex items-center gap-2 text-xs font-semibold text-slate-600">
                    <input type="radio"
                           name="main_concern"
                           value="{{ $concern }}"
                           {{ $isPrimary ? 'checked' : '' }}
                           class="h-4 w-4 text-emerald-600">
                    Primary
                </label>
            </label>
        @endforeach
    </div>
</div>

                {{-- Emergency contact --}}
                <div class="mt-6 grid gap-6 sm:grid-cols-2">
                    <div>
                        <label for="emergency_contact_name" class="mb-1 block text-sm font-semibold text-slate-900">
                            Emergency contact name
                        </label>
                        <input id="emergency_contact_name" type="text" name="emergency_contact_name"
                               value="{{ old('emergency_contact_name', $profile->emergency_contact_name) }}"
                               placeholder="Full name"
                               class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                        @error('emergency_contact_name')
                            <p class="mt-1 text-sm text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="emergency_contact_phone" class="mb-1 block text-sm font-semibold text-slate-900">
                            Emergency contact phone
                        </label>
                        <input id="emergency_contact_phone" type="text" name="emergency_contact_phone"
                               value="{{ old('emergency_contact_phone', $profile->emergency_contact_phone) }}"
                               placeholder="+94 …"
                               class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                        @error('emergency_contact_phone')
                            <p class="mt-1 text-sm text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
                    <a href="{{ route('patient.profile.show') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-800 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-200">
                        Cancel
                    </a>

                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                        Save changes
                    </button>
                </div>

                {{-- Meta / completion hint --}}
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm text-slate-700">
                        <span class="font-semibold">Profile completion:</span>
                        {{ $profile->profile_completed ? 'Completed' : 'Incomplete' }}
                        <span class="text-slate-500">— fill required fields to enable faster booking and better matching.</span>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
