@extends('layouts.admin')

@section('title', 'Admin - Verification Review')

@section('content')
@php
    $status = $profile->verification_status->value ?? 'pending';

    $statusMap = [
        'pending'  => ['label' => 'Pending review', 'cls' => 'bg-yellow-50 text-yellow-800 ring-1 ring-yellow-200'],
        'verified' => ['label' => 'Verified', 'cls' => 'bg-emerald-50 text-emerald-800 ring-1 ring-emerald-200'],
        'rejected' => ['label' => 'Rejected', 'cls' => 'bg-red-50 text-red-800 ring-1 ring-red-200'],
    ];

    $badge = $statusMap[$status] ?? ['label' => ucfirst($status), 'cls' => 'bg-slate-50 text-slate-700 ring-1 ring-slate-200'];

    $modalities = $profile->modalities ?? [];
    $languages  = $profile->languages ?? [];

    // if stored as JSON string in DB
    if (is_string($modalities)) $modalities = json_decode($modalities, true) ?? [];
    if (is_string($languages))  $languages  = json_decode($languages, true) ?? [];
@endphp

<div class="min-h-screen bg-slate-50/60">
    <div class="mx-auto w-full max-w-[1200px] px-4 sm:px-6 lg:px-8 py-6 lg:py-8">

        {{-- Header --}}
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div class="min-w-0">
                <a href="{{ route('admin.verifications.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-slate-900">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to queue
                </a>

                <p class="mt-3 text-xs font-semibold uppercase tracking-[0.18em] text-emerald-600">Moderation</p>
                <h1 class="mt-1 text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">
                    Verification Review
                </h1>
                <p class="mt-1 text-sm text-slate-600 truncate">
                    {{ $profile->user->name }} <span class="text-slate-300 px-1">•</span> {{ $profile->user->email }}
                </p>
            </div>

            <div class="flex items-center gap-2">
                <span class="inline-flex items-center rounded-full px-3 py-2 text-xs font-semibold {{ $badge['cls'] }}">
                    {{ $badge['label'] }}
                </span>
            </div>
        </div>

        {{-- Flash --}}
        @if(session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
                {{ session('error') }}
            </div>
        @endif

        {{-- Content --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Left: Profile --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Professional info --}}
                <div class="rounded-xl border border-slate-200 bg-white shadow-sm overflow-hidden">
                    <div class="border-b border-slate-200 px-5 py-4 sm:px-6">
                        <h2 class="text-base font-semibold text-slate-900">Professional Information</h2>
                        <p class="mt-1 text-sm text-slate-600">Review the profile details before making a decision.</p>
                    </div>

                    <div class="px-5 py-5 sm:px-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="rounded-lg border border-slate-200 bg-white p-4">
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Full name</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">{{ $profile->user->name }}</p>
                            </div>

                            <div class="rounded-lg border border-slate-200 bg-white p-4">
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Email</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">{{ $profile->user->email }}</p>
                            </div>

                            <div class="rounded-lg border border-slate-200 bg-white p-4">
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Years of experience</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">
                                    {{ $profile->years_experience ? $profile->years_experience.' years' : 'Not specified' }}
                                </p>
                            </div>

                            <div class="rounded-lg border border-slate-200 bg-white p-4">
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Delivery mode</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">
                                    {{ $profile->delivery_mode ? ucfirst($profile->delivery_mode->value) : 'Not specified' }}
                                </p>
                            </div>

                            <div class="rounded-lg border border-slate-200 bg-white p-4">
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Hourly rate</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">
                                    {{ $profile->hourly_rate ? ($profile->currency.' '.number_format($profile->hourly_rate, 2)) : 'Not specified' }}
                                </p>
                            </div>

                            <div class="rounded-lg border border-slate-200 bg-white p-4">
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Modalities</p>
                                @if(!empty($modalities))
                                    <div class="mt-2 flex flex-wrap gap-2">
                                        @foreach($modalities as $m)
                                            <span class="inline-flex items-center rounded-full bg-slate-50 px-2.5 py-1 text-xs font-medium text-slate-700 ring-1 ring-slate-200">
                                                {{ $m }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="mt-1 text-sm font-semibold text-slate-900">Not specified</p>
                                @endif
                            </div>

                            <div class="sm:col-span-2 rounded-lg border border-slate-200 bg-white p-4">
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Languages</p>
                                @if(!empty($languages))
                                    <div class="mt-2 flex flex-wrap gap-2">
                                        @foreach($languages as $l)
                                            <span class="inline-flex items-center rounded-full bg-slate-50 px-2.5 py-1 text-xs font-medium text-slate-700 ring-1 ring-slate-200">
                                                {{ ucfirst($l) }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="mt-1 text-sm font-semibold text-slate-900">Not specified</p>
                                @endif
                            </div>

                            <div class="sm:col-span-2 rounded-lg border border-slate-200 bg-white p-4">
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Bio</p>
                                <p class="mt-2 text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                                    {{ $profile->bio ?? 'No bio provided.' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Qualifications --}}
                <div class="rounded-xl border border-slate-200 bg-white shadow-sm overflow-hidden">
                    <div class="border-b border-slate-200 px-5 py-4 sm:px-6">
                        <h2 class="text-base font-semibold text-slate-900">Qualifications & Credentials</h2>
                        <p class="mt-1 text-sm text-slate-600">Verify degrees, institutions, and attached documents.</p>
                    </div>

                    <div class="px-5 py-5 sm:px-6">
                        @if($profile->qualifications->isEmpty())
                            <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-8 text-center">
                                <p class="text-sm text-slate-600">No qualifications submitted.</p>
                            </div>
                        @else
                            <div class="space-y-3">
                                @foreach($profile->qualifications as $q)
                                    <div class="rounded-xl border border-slate-200 bg-white p-4 hover:bg-slate-50/60 transition">
                                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                            <div class="min-w-0">
                                                <p class="text-sm font-semibold text-slate-900">
                                                    {{ $q->degree }}
                                                    @if($q->field_of_study)
                                                        <span class="text-slate-300 px-2">•</span>
                                                        <span class="text-slate-700 font-medium">{{ $q->field_of_study }}</span>
                                                    @endif
                                                </p>
                                                <p class="mt-1 text-sm text-slate-700">{{ $q->institution }}</p>
                                                <p class="mt-1 text-xs text-slate-500">{{ $q->year_obtained }}</p>
                                            </div>

                                            @if($q->verification_document_path)
                                                <a href="{{ Storage::url($q->verification_document_path) }}"
                                                   target="_blank"
                                                   class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                                    View document
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Right: Decision --}}
            <div class="space-y-6">

                {{-- Approve --}}
                <div class="rounded-xl border border-slate-200 bg-white shadow-sm overflow-hidden">
                    <div class="border-b border-slate-200 px-5 py-4">
                        <h3 class="text-base font-semibold text-slate-900">Approve verification</h3>
                        <p class="mt-1 text-sm text-slate-600">Mark this professional as verified.</p>
                    </div>

                    <form action="{{ route('admin.verifications.approve', $profile) }}" method="POST" class="p-5">
                        @csrf
                        @method('PATCH')

                        <label class="block text-sm font-medium text-slate-700 mb-2">Approval notes (optional)</label>
                        <textarea
                            name="notes"
                            rows="3"
                            class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                            placeholder="Short note for internal tracking..."></textarea>

                        <button type="submit"
                                class="mt-4 inline-flex w-full items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">
                            Approve & verify
                        </button>
                    </form>
                </div>

                {{-- Reject --}}
                <div class="rounded-xl border border-slate-200 bg-white shadow-sm overflow-hidden">
                    <div class="border-b border-slate-200 px-5 py-4">
                        <h3 class="text-base font-semibold text-slate-900">Reject verification</h3>
                        <p class="mt-1 text-sm text-slate-600">Provide a clear reason. This may be shared.</p>
                    </div>

                    <form action="{{ route('admin.verifications.reject', $profile) }}" method="POST" class="p-5"
                          onsubmit="return confirm('Reject this verification request?');">
                        @csrf
                        @method('PATCH')

                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Rejection reason <span class="text-red-600">*</span>
                        </label>
                        <textarea
                            name="notes"
                            rows="3"
                            required
                            class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-red-500"
                            placeholder="Explain what is missing or incorrect..."></textarea>

                        <p class="mt-2 text-xs text-slate-500">
                            Keep it professional and actionable (e.g., missing license document, unclear institution, etc.).
                        </p>

                        <button type="submit"
                                class="mt-4 inline-flex w-full items-center justify-center rounded-lg border border-red-200 bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-700 hover:bg-red-100">
                            Reject verification
                        </button>
                    </form>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
