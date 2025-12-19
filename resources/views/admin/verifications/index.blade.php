@extends('layouts.admin')

@section('title', 'Admin - Verification Queue')

@section('content')
    @php
        $statusBadges = [
            'pending' => 'bg-yellow-50 text-yellow-800 ring-1 ring-yellow-200',
            'verified' => 'bg-emerald-50 text-emerald-800 ring-1 ring-emerald-200',
            'rejected' => 'bg-red-50 text-red-800 ring-1 ring-red-200',
        ];
    @endphp

    <div class="min-h-screen bg-slate-50/60">
        <div class="mx-auto w-full max-w-[1600px] px-4 sm:px-6 lg:px-8 py-6 lg:py-8">

            {{-- Header --}}
            <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-emerald-600">Moderation</p>
                    <h1 class="mt-1 text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">
                        Verification Queue
                    </h1>
                    <p class="mt-1 text-sm text-slate-600">
                        Review and approve professional credentials.
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <span
                        class="inline-flex items-center gap-2 rounded-full bg-white px-3 py-2 text-xs font-medium text-slate-600 ring-1 ring-slate-200 shadow-sm">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Pending: <span class="font-semibold text-slate-900">{{ $profiles->total() ?? 0 }}</span>
                    </span>
                </div>
            </div>

            {{-- Flash messages --}}
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
                    {{ session('error') }}
                </div>
            @endif

            @if ($profiles->total() === 0)
                {{-- Empty state --}}
                <div class="rounded-xl border border-slate-200 bg-white p-10 text-center shadow-sm">
                    <div
                        class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-50 ring-1 ring-slate-200">
                        <svg class="h-6 w-6 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-semibold text-slate-900">No pending verifications</h3>
                    <p class="mt-1 text-sm text-slate-600">All professional profiles have been reviewed.</p>
                </div>
            @else
                {{-- List --}}
                <div class="rounded-xl border border-slate-200 bg-white shadow-sm overflow-hidden">
                    <div class="border-b border-slate-200 px-5 py-4 sm:px-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-base font-semibold text-slate-900">Pending Verifications</h2>
                                <p class="mt-1 text-sm text-slate-600">
                                    Click “View details” to review documents, then approve or reject.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="divide-y divide-slate-200">
                        @foreach ($profiles as $profile)
                            @php
                                $name = $profile->user->name ?? '—';
                                $initial = strtoupper(mb_substr($name, 0, 1));
                                $submitted = $profile->created_at?->diffForHumans() ?? '—';
                                $statusKey = $profile->verification_status->value ?? 'pending';
                                $statusCls =
                                    $statusBadges[$statusKey] ?? 'bg-slate-50 text-slate-700 ring-1 ring-slate-200';

                                // If specializations stored as JSON string
                                $specializations = $profile->specializations
                                    ? (is_array($profile->specializations)
                                        ? $profile->specializations
                                        : json_decode($profile->specializations, true) ?? [])
                                    : [];
                            @endphp

                            <div class="p-5 sm:p-6 hover:bg-slate-50/60 transition">
                                <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">

                                    {{-- Left --}}
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-start gap-4">
                                            <div
                                                class="h-12 w-12 rounded-xl bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100 flex items-center justify-center font-semibold">
                                                {{ $initial }}
                                            </div>

                                            <div class="min-w-0">
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <h3 class="text-base font-semibold text-slate-900 truncate">
                                                        {{ $name }}
                                                    </h3>

                                                    <span
                                                        class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium {{ $statusCls }}">
                                                        {{ ucfirst(str_replace('_', ' ', $statusKey)) }}
                                                    </span>
                                                </div>

                                                <p class="mt-1 text-sm text-slate-600 truncate">
                                                    {{ $profile->user->email ?? '—' }}
                                                </p>

                                                <p class="mt-1 text-xs text-slate-500">
                                                    Submitted {{ $submitted }}
                                                </p>
                                            </div>
                                        </div>

                                        {{-- Details grid --}}
                                        <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            @if ($profile->professional_title)
                                                <div class="rounded-lg border border-slate-200 bg-white p-4">
                                                    <p
                                                        class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                                        Professional title</p>
                                                    <p class="mt-1 text-sm font-semibold text-slate-900">
                                                        {{ $profile->professional_title }}</p>
                                                </div>
                                            @endif

                                            @if ($profile->years_of_experience)
                                                <div class="rounded-lg border border-slate-200 bg-white p-4">
                                                    <p
                                                        class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                                        Experience</p>
                                                    <p class="mt-1 text-sm font-semibold text-slate-900">
                                                        {{ $profile->years_of_experience }} years</p>
                                                </div>
                                            @endif
                                        </div>

                                        {{-- Specializations --}}
                                        @if (!empty($specializations))
                                            <div class="mt-4 rounded-lg border border-slate-200 bg-white p-4">
                                                <p
                                                    class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                                                    Specializations</p>
                                                <div class="flex flex-wrap gap-2">
                                                    @foreach ($specializations as $s)
                                                        <span
                                                            class="inline-flex items-center rounded-full bg-slate-50 px-2.5 py-1 text-xs font-medium text-slate-700 ring-1 ring-slate-200">
                                                            {{ $s }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif

                                        {{-- Qualifications --}}
                                        @if ($profile->qualifications?->isNotEmpty())
                                            <div class="mt-4 rounded-lg border border-slate-200 bg-white p-4">
                                                <p
                                                    class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                                                    Qualifications</p>
                                                <div class="space-y-2">
                                                    @foreach ($profile->qualifications as $q)
                                                        <div class="rounded-lg border border-slate-200 bg-slate-50/50 p-3">
                                                            <p class="text-sm font-semibold text-slate-900">
                                                                {{ $q->degree }} <span
                                                                    class="text-slate-300 px-2">•</span>
                                                                {{ $q->institution }}
                                                            </p>
                                                            <p class="mt-1 text-xs text-slate-600">{{ $q->year_obtained }}
                                                            </p>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif

                                        {{-- Bio preview --}}
                                        @if ($profile->bio)
                                            <div class="mt-4 rounded-lg border border-slate-200 bg-white p-4">
                                                <p
                                                    class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                                                    Bio</p>
                                                <p class="text-sm text-slate-700 leading-relaxed">
                                                    {{ \Illuminate\Support\Str::limit($profile->bio, 240) }}
                                                </p>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Right actions --}}
                                    <div class="w-full lg:w-[260px] shrink-0">
                                        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                                            <div class="space-y-2">
                                                <a href="{{ route('admin.verifications.show', $profile) }}"
                                                    class="inline-flex w-full items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                                    View details
                                                </a>

                                                <form action="{{ route('admin.verifications.approve', $profile) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                        class="inline-flex w-full items-center justify-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                                                        Approve
                                                    </button>
                                                </form>

                                                <form action="{{ route('admin.verifications.reject', $profile) }}"
                                                    method="POST" onsubmit="return confirm('Reject this verification?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                        class="inline-flex w-full items-center justify-center rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-100">
                                                        Reject
                                                    </button>
                                                </form>
                                            </div>

                                            <p class="mt-3 text-xs text-slate-500">
                                                Tip: Review documents in “View details” before approving.
                                            </p>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    @if ($profiles->hasPages())
                        <div class="border-t border-slate-200 bg-slate-50 px-5 py-4 sm:px-6">
                            {{ $profiles->links() }}
                        </div>
                    @endif
                </div>
            @endif

        </div>
    </div>
@endsection
