@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto w-full max-w-4xl px-4 py-8 lg:py-10">
            <div class="mb-6">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Public Profile Preview</h1>
                <p class="mt-2 text-sm text-slate-600">This is how patients see your profile</p>
                <div class="mt-3">
                    <a href="{{ route('resource-person.profile.edit') }}"
                        class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-700 hover:text-emerald-800">
                        Edit Profile
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>

            @if ($profile)
                {{-- Profile Header --}}
                <div class="mb-6 rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                    <div class="flex items-start gap-6">
                        <div class="shrink-0">
                            @if ($profile->profile_picture)
                                <img src="{{ Storage::url($profile->profile_picture) }}" alt="{{ $user->name }}"
                                    class="h-24 w-24 rounded-full object-cover">
                            @else
                                <div
                                    class="flex h-24 w-24 items-center justify-center rounded-full bg-emerald-100 text-3xl font-bold text-emerald-700">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <h2 class="text-2xl font-bold text-slate-900">{{ $user->name }}</h2>
                            @if ($profile->specialization)
                                <p class="mt-1 text-base text-slate-600">{{ $profile->specialization }}</p>
                            @endif
                            <div class="mt-3 flex flex-wrap items-center gap-4">
                                @if ($profile->years_of_experience)
                                    <span class="text-sm text-slate-600">{{ $profile->years_of_experience }} years
                                        experience</span>
                                @endif
                                @if ($profile->verification_status === 'verified')
                                    <span
                                        class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                        ✓ Verified
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- About --}}
                @if ($profile->bio)
                    <div class="mb-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h3 class="text-base font-semibold text-slate-900 mb-3">About</h3>
                        <p class="whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $profile->bio }}</p>
                    </div>
                @endif

                {{-- Qualifications --}}
                @if ($profile->qualifications && $profile->qualifications->count() > 0)
                    <div class="mb-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h3 class="text-base font-semibold text-slate-900 mb-4">Qualifications</h3>
                        <ul class="space-y-2">
                            @foreach ($profile->qualifications as $qualification)
                                <li class="flex items-start gap-2 text-sm text-slate-700">
                                    <span class="text-emerald-600">•</span>
                                    <span>{{ $qualification->degree }} - {{ $qualification->institution }}
                                        ({{ $qualification->year }})</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Services --}}
                @if ($profile->servicePrograms && $profile->servicePrograms->count() > 0)
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h3 class="text-base font-semibold text-slate-900 mb-4">Services Offered</h3>
                        <div class="space-y-4">
                            @foreach ($profile->servicePrograms as $service)
                                <div class="rounded-2xl border border-slate-200 p-4">
                                    <div class="flex items-start justify-between">
                                        <div>
                                            <h4 class="font-semibold text-slate-900">{{ $service->name }}</h4>
                                            <p class="mt-1 text-sm text-slate-600">{{ $service->description }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-lg font-semibold text-emerald-700">
                                                ${{ number_format($service->price, 2) }}</p>
                                            <p class="text-xs text-slate-500">per session</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @else
                {{-- No Profile --}}
                <div class="rounded-3xl border border-amber-200 bg-amber-50 p-8 text-center shadow-sm">
                    <p class="mb-4 text-amber-900">Your profile is not yet complete.</p>
                    <a href="{{ route('resource-person.profile.edit') }}"
                        class="inline-flex items-center justify-center rounded-xl bg-amber-600 px-6 py-2 text-sm font-semibold text-white hover:bg-amber-700">
                        Complete Profile
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
