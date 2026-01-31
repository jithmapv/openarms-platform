@extends('layouts.admin')

@section('title', 'Admin - Resource Persons Analytics')

@section('content')
    @php
        $oaPrimary = '#3FC787';
    @endphp

    {{-- Header --}}
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Analytics</p>
            <h1 class="mt-1 text-2xl sm:text-3xl font-semibold text-gray-900">Resource Persons</h1>
            <p class="mt-1 text-sm text-gray-500">View bookings, revenue, and performance metrics for professionals.</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="mb-6">
        <form method="GET" action="{{ route('admin.resource-persons.index') }}"
            class="flex flex-col sm:flex-row gap-2 sm:items-center">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search by name or email..."
                    class="w-full rounded-lg border border-gray-200 bg-white pl-10 pr-3 py-2 text-sm text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-4 focus:ring-emerald-100" />
            </div>

            <select name="verification_status"
                class="w-full sm:w-44 rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 focus:outline-none focus:ring-4 focus:ring-emerald-100">
                <option value="">All Statuses</option>
                <option value="pending" {{ request('verification_status') === 'pending' ? 'selected' : '' }}>Pending
                </option>
                <option value="verified" {{ request('verification_status') === 'verified' ? 'selected' : '' }}>Verified
                </option>
                <option value="rejected" {{ request('verification_status') === 'rejected' ? 'selected' : '' }}>Rejected
                </option>
            </select>

            <div class="flex gap-2">
                <button type="submit" class="rounded-lg px-4 py-2 text-sm font-semibold text-white shadow-sm"
                    style="background: linear-gradient(135deg, {{ $oaPrimary }}, #2FA278);">
                    Apply Filters
                </button>
                @if (request()->hasAny(['search', 'verification_status']))
                    <a href="{{ route('admin.resource-persons.index') }}"
                        class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                        Clear
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Resource Persons Table --}}
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Professional</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Specialization</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Verification</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Experience</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($resourcePersons as $person)
                        @php
                            $profile = $person->resourcePersonProfile;
                            $verificationStatus = $profile?->verification_status?->value ?? 'pending';
                            $verificationBadge = [
                                'pending' => 'bg-yellow-50 text-yellow-800 ring-1 ring-yellow-200',
                                'verified' => 'bg-emerald-50 text-emerald-800 ring-1 ring-emerald-200',
                                'rejected' => 'bg-red-50 text-red-800 ring-1 ring-red-200',
                            ];
                            $badgeCls =
                                $verificationBadge[$verificationStatus] ??
                                'bg-gray-50 text-gray-800 ring-1 ring-gray-200';
                        @endphp

                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-full flex items-center justify-center text-white font-semibold text-sm"
                                        style="background: linear-gradient(135deg, #3DB5A9, #3DC7AE);">
                                        {{ mb_substr($person->name ?? 'U', 0, 1) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-gray-900 truncate">{{ $person->name }}</p>
                                        <p class="text-sm text-gray-600 truncate">{{ $person->email }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                @if ($profile?->modalities && is_array($profile->modalities))
                                    <div class="flex flex-wrap gap-1">
                                        @foreach (array_slice($profile->modalities, 0, 2) as $modality)
                                            <span
                                                class="inline-flex items-center rounded-full bg-blue-50 px-2 py-0.5 text-xs font-medium text-blue-800 ring-1 ring-blue-200">
                                                {{ $modality }}
                                            </span>
                                        @endforeach
                                        @if (count($profile->modalities) > 2)
                                            <span
                                                class="text-xs text-gray-500">+{{ count($profile->modalities) - 2 }}</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-sm text-gray-500">—</span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium {{ $badgeCls }}">
                                    {{ ucfirst($verificationStatus) }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ $profile?->years_experience ? $profile->years_experience . ' years' : '—' }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('admin.resource-persons.show', $person) }}"
                                        class="text-sm font-semibold hover:underline" style="color: {{ $oaPrimary }};">
                                        View Analytics
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                No resource persons found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($resourcePersons->hasPages())
            <div class="border-t border-gray-200 px-6 py-4">
                {{ $resourcePersons->links() }}
            </div>
        @endif
    </div>
@endsection
