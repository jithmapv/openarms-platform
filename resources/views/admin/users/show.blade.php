@extends('layouts.admin')

@section('title', 'Admin - User Details')

@section('content')
    @php
        $oaPrimary = '#3FC787';

        $roleKey = $user->role->value ?? $user->role;

        $roleBadges = [
            'patient' => 'bg-blue-50 text-blue-800 ring-1 ring-blue-200',
            'resource_person' => 'bg-emerald-50 text-emerald-800 ring-1 ring-emerald-200',
            'admin' => 'bg-purple-50 text-purple-800 ring-1 ring-purple-200',
        ];

        $roleCls = $roleBadges[$roleKey] ?? 'bg-gray-50 text-gray-800 ring-1 ring-gray-200';

        $isActive = $user->is_active ?? true;
    @endphp

    {{-- Header --}}
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">User</p>
            <h1 class="mt-1 text-2xl sm:text-3xl font-semibold text-gray-900">
                User Details <span class="text-gray-400">#{{ $user->id }}</span>
            </h1>
            <p class="mt-1 text-sm text-gray-500">Profile overview, role-specific details, and admin actions.</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.users.index') }}"
                class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Back
            </a>

            <a href="{{ route('admin.users.edit', $user) }}"
                class="inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-white shadow-sm"
                style="background: linear-gradient(135deg, {{ $oaPrimary }}, #2FA278);">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Edit User
            </a>

            <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium {{ $roleCls }}">
                {{ ucfirst(str_replace('_', ' ', $roleKey)) }}
            </span>

            @if ($isActive)
                <span
                    class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium bg-emerald-50 text-emerald-800 ring-1 ring-emerald-200">
                    Active
                </span>
            @else
                <span
                    class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium bg-red-50 text-red-800 ring-1 ring-red-200">
                    Inactive
                </span>
            @endif
        </div>
    </div>

    {{-- Flash --}}
    @if (session('success'))
        <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-900">
            <p class="font-semibold">Success</p>
            <p class="text-sm text-emerald-800/90 mt-1">{{ session('success') }}</p>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-red-900">
            <p class="font-semibold">Error</p>
            <p class="text-sm text-red-800/90 mt-1">{{ session('error') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left: Core info --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- User info card --}}
            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
                <div class="border-b border-gray-200 px-5 py-4">
                    <h2 class="text-base font-semibold text-gray-900">User Information</h2>
                    <p class="mt-1 text-sm text-gray-500">Basic identity and account metadata.</p>
                </div>

                <div class="p-5">
                    <div class="flex items-start gap-4">
                        <div class="h-12 w-12 rounded-full flex items-center justify-center text-white font-semibold"
                            style="background: linear-gradient(135deg, #3DB5A9, #3DC7AE);">
                            {{ mb_substr($user->name ?? 'U', 0, 1) }}
                        </div>

                        <div class="min-w-0 flex-1">
                            <p class="text-lg font-semibold text-gray-900 truncate">{{ $user->name }}</p>
                            <p class="text-sm text-gray-600 truncate">{{ $user->email }}</p>

                            <div class="mt-3 flex flex-wrap items-center gap-2">
                                <span
                                    class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium {{ $roleCls }}">
                                    {{ ucfirst(str_replace('_', ' ', $roleKey)) }}
                                </span>

                                @if ($user->email_verified_at)
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-800 ring-1 ring-emerald-200">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4" />
                                        </svg>
                                        Email verified ({{ $user->email_verified_at->format('M j, Y') }})
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full bg-red-50 px-2.5 py-1 text-xs font-medium text-red-800 ring-1 ring-red-200">
                                        Email not verified
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                            <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Created</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">
                                {{ $user->created_at?->format('M j, Y') ?? '—' }}
                            </p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $user->created_at?->format('g:i A') ?? '' }}</p>
                        </div>

                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                            <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Updated</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">
                                {{ $user->updated_at?->diffForHumans() ?? '—' }}
                            </p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $user->updated_at?->format('M j, Y g:i A') ?? '' }}
                            </p>
                        </div>

                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                            <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Account Status</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">
                                {{ $isActive ? 'Active' : 'Inactive' }}
                            </p>
                            <p class="text-xs text-gray-500 mt-0.5">Admin controlled</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Admin Permissions --}}
            @if ($user->isAdmin())
                <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
                    <div class="border-b border-gray-200 px-5 py-4">
                        <h2 class="text-base font-semibold text-gray-900">Admin Permissions</h2>
                        <p class="mt-1 text-sm text-gray-500">Access control and capabilities assigned to this
                            administrator.</p>
                    </div>

                    <div class="p-5">
                        @php
                            $groupedPermissions = \App\Enums\Permission::grouped();
                            $userPermissions = $user->permissions ?? [];
                            $hasAnyPermissions = !empty($userPermissions);
                        @endphp

                        @if ($hasAnyPermissions)
                            <div class="space-y-6">
                                @foreach ($groupedPermissions as $category => $permissions)
                                    @php
                                        $categoryPerms = array_filter($permissions, function ($perm) use (
                                            $userPermissions,
                                        ) {
                                            return in_array($perm->value, $userPermissions);
                                        });
                                    @endphp

                                    @if (count($categoryPerms) > 0)
                                        <div>
                                            <h3 class="text-sm font-semibold text-gray-900 mb-3">{{ $category }}</h3>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                                @foreach ($categoryPerms as $permission)
                                                    <div
                                                        class="flex items-start gap-2 p-3 rounded-lg bg-emerald-50 border border-emerald-200">
                                                        <svg class="h-5 w-5 text-emerald-600 mt-0.5 flex-shrink-0"
                                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                        <div class="flex-1 min-w-0">
                                                            <p class="text-sm font-medium text-gray-900">
                                                                {{ $permission->label() }}</p>
                                                            <p class="text-xs text-gray-600 mt-0.5">
                                                                {{ $permission->description() }}</p>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        @else
                            <div class="rounded-lg bg-purple-50 border border-purple-200 p-4">
                                <div class="flex items-start gap-3">
                                    <svg class="h-5 w-5 text-purple-600 mt-0.5" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                    <div>
                                        <p class="text-sm font-semibold text-purple-900">Full Access</p>
                                        <p class="text-xs text-purple-800 mt-1">This admin has unrestricted access to all
                                            platform features and settings.</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Patient profile --}}
            @if ($user->isPatient() && $user->patientProfile)
                <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
                    <div class="border-b border-gray-200 px-5 py-4">
                        <h2 class="text-base font-semibold text-gray-900">Patient Profile</h2>
                        <p class="mt-1 text-sm text-gray-500">Demographics and optional emergency contact.</p>
                    </div>

                    <div class="p-5 space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Age Range</p>
                                <p class="mt-1 text-sm font-semibold text-gray-900">
                                    {{ $user->patientProfile->age_range ?? 'Not specified' }}</p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Timezone</p>
                                <p class="mt-1 text-sm font-semibold text-gray-900">
                                    {{ $user->patientProfile->timezone ?? 'Not specified' }}</p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Profile</p>
                                @if ($user->patientProfile->profile_completed)
                                    <span
                                        class="mt-1 inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium bg-emerald-50 text-emerald-800 ring-1 ring-emerald-200">
                                        Complete
                                    </span>
                                @else
                                    <span
                                        class="mt-1 inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium bg-yellow-50 text-yellow-800 ring-1 ring-yellow-200">
                                        Incomplete
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if ($user->patientProfile->main_concerns)
                            <div class="pt-4 border-t border-gray-200">
                                <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase mb-2">Main Concerns
                                </p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($user->patientProfile->main_concerns as $concern)
                                        <span
                                            class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-800 ring-1 ring-blue-200">
                                            {{ ucfirst(str_replace('_', ' ', $concern)) }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if ($user->patientProfile->emergency_contact_name)
                            <div class="pt-4 border-t border-gray-200">
                                <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase mb-2">Emergency
                                    Contact</p>
                                <p class="text-sm text-gray-700">
                                    <span
                                        class="font-semibold text-gray-900">{{ $user->patientProfile->emergency_contact_name }}</span>
                                    <span class="text-gray-300 px-2">•</span>
                                    {{ $user->patientProfile->emergency_contact_phone ?? 'No phone' }}
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Professional profile --}}
            @if ($user->isResourcePerson() && $user->resourcePersonProfile)
                @php
                    $v = $user->resourcePersonProfile->verification_status->value ?? null;
                    $veriBadges = [
                        'verified' => 'bg-emerald-50 text-emerald-800 ring-1 ring-emerald-200',
                        'pending' => 'bg-yellow-50 text-yellow-800 ring-1 ring-yellow-200',
                        'rejected' => 'bg-red-50 text-red-800 ring-1 ring-red-200',
                    ];
                    $veriCls = $veriBadges[$v] ?? 'bg-gray-50 text-gray-800 ring-1 ring-gray-200';
                @endphp

                <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
                    <div class="border-b border-gray-200 px-5 py-4">
                        <h2 class="text-base font-semibold text-gray-900">Professional Profile</h2>
                        <p class="mt-1 text-sm text-gray-500">Verification, pricing, and public-facing profile details.</p>
                    </div>

                    <div class="p-5 space-y-5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span
                                class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium {{ $veriCls }}">
                                Verification: {{ ucfirst($v ?? 'unknown') }}
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                                <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Experience</p>
                                <p class="mt-1 text-sm font-semibold text-gray-900">
                                    {{ $user->resourcePersonProfile->years_experience ?? 0 }} yrs
                                </p>
                            </div>

                            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                                <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Hourly Rate</p>
                                <p class="mt-1 text-sm font-semibold text-gray-900">
                                    ${{ number_format($user->resourcePersonProfile->hourly_rate ?? 0, 2) }}
                                </p>
                            </div>

                            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                                <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Avg Rating</p>
                                <p class="mt-1 text-sm font-semibold text-gray-900">
                                    {{ number_format($user->resourcePersonProfile->average_rating ?? 0, 1) }}
                                    <span class="text-yellow-500">★</span>
                                </p>
                            </div>

                            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                                <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Reviews</p>
                                <p class="mt-1 text-sm font-semibold text-gray-900">
                                    {{ $user->resourcePersonProfile->total_reviews ?? 0 }}
                                </p>
                            </div>
                        </div>

                        @if ($user->resourcePersonProfile->bio)
                            <div class="pt-4 border-t border-gray-200">
                                <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase mb-2">Bio</p>
                                <p class="text-sm text-gray-700 whitespace-pre-line">
                                    {{ $user->resourcePersonProfile->bio }}</p>
                            </div>
                        @endif

                        @if ($user->resourcePersonProfile->modalities)
                            <div class="pt-4 border-t border-gray-200">
                                <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase mb-2">Modalities</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($user->resourcePersonProfile->modalities as $modality)
                                        <span
                                            class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-800 ring-1 ring-blue-200">
                                            {{ $modality }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

        </div>

        {{-- Right: Actions --}}
        <div class="space-y-6">

            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
                <div class="border-b border-gray-200 px-5 py-4">
                    <h2 class="text-base font-semibold text-gray-900">Actions</h2>
                    <p class="mt-1 text-sm text-gray-500">Admin controls for this user.</p>
                </div>

                <div class="p-5 space-y-3">
                    <form action="{{ route('admin.users.toggleStatus', $user) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-800 hover:bg-gray-50"
                            onclick="return confirm('Are you sure you want to {{ $isActive ? 'suspend' : 'activate' }} this user?');">
                            @if ($isActive)
                                <svg class="h-4 w-4 text-gray-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M18.364 5.636l-12.728 12.728M6.343 6.343l11.314 11.314" />
                                </svg>
                                Suspend Account
                            @else
                                <svg class="h-4 w-4 text-gray-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Activate Account
                            @endif
                        </button>
                    </form>

                    @if ($user->isResourcePerson() && $user->resourcePersonProfile)
                        <a href="{{ route('admin.verifications.show', $user->resourcePersonProfile) }}"
                            class="w-full inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold text-white shadow-sm focus:outline-none focus:ring-4"
                            style="background-color: {{ $oaPrimary }};"
                            onmouseover="this.style.filter='brightness(0.95)'" onmouseout="this.style.filter='none'">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            View Verification Details
                        </a>
                    @endif
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm p-5">
                <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Tip</p>
                <p class="mt-2 text-sm text-gray-600">
                    Keep moderation actions consistent: resolve related reports/reviews before suspending users when
                    possible.
                </p>
            </div>
        </div>
    </div>
@endsection
