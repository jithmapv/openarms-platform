@extends('layouts.admin')

@section('title', 'Admin - User Management')

@section('content')
    @php
        $oaPrimary = '#3FC787';

        // If you already pass these from controller, use them.
        // Otherwise, fall back gracefully (no DB queries here).
        $totalUsers = $totalUsers ?? $users->total();

        // NOTE: If $users is a paginator, $users->where(...) is NOT reliable for global counts.
        // Prefer passing $patientsCount/$professionalsCount/$adminsCount from controller.
        $patientsCount = $patientsCount ?? null;
        $professionalsCount = $professionalsCount ?? null;
        $adminsCount = $adminsCount ?? null;

        $roleBadge = [
            'patient' => 'bg-blue-50 text-blue-800 ring-1 ring-blue-200',
            'resource_person' => 'bg-emerald-50 text-emerald-800 ring-1 ring-emerald-200',
            'admin' => 'bg-purple-50 text-purple-800 ring-1 ring-purple-200',
        ];
    @endphp

    {{-- Header --}}
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Administration</p>
            <h1 class="mt-1 text-2xl sm:text-3xl font-semibold text-gray-900">User Management</h1>
            <p class="mt-1 text-sm text-gray-500">Manage accounts, roles and status.</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.users.create') }}"
                class="inline-flex items-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold text-white shadow-sm"
                style="background: linear-gradient(135deg, {{ $oaPrimary }}, #2FA278);">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Create User
            </a>
        </div>
    </div>

    {{-- Filters --}}
    <div class="mb-6">
        <form method="GET" action="{{ route('admin.users.index') }}"
            class="flex flex-col sm:flex-row gap-2 sm:items-center">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or email..."
                    class="w-full rounded-lg border border-gray-200 bg-white pl-10 pr-3 py-2 text-sm text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-4 focus:ring-emerald-100" />
            </div>

            <select name="role"
                class="w-full sm:w-44 rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 focus:outline-none focus:ring-4 focus:ring-emerald-100">
                <option value="">All roles</option>
                <option value="patient" {{ request('role') === 'patient' ? 'selected' : '' }}>Patient</option>
                <option value="resource_person" {{ request('role') === 'resource_person' ? 'selected' : '' }}>Professional
                </option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>

            <div class="flex gap-2">
                <button type="submit"
                    class="inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold text-white shadow-sm focus:outline-none focus:ring-4"
                    style="background-color: {{ $oaPrimary }};" onmouseover="this.style.filter='brightness(0.95)'"
                    onmouseout="this.style.filter='none'">
                    Filter
                </button>

                @if (request()->hasAny(['search', 'role']))
                    <a href="{{ route('admin.users.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                        Clear
                    </a>
                @endif
            </div>
        </form>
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

    {{-- Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm p-5">
            <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Total Users</p>
            <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $totalUsers }}</p>
        </div>

        <div class="rounded-2xl border border-blue-200 bg-blue-50 shadow-sm p-5">
            <p class="text-xs font-semibold tracking-wider text-blue-700 uppercase">Patients</p>
            <p class="mt-2 text-3xl font-semibold text-blue-900">
                {{ $patientsCount ?? '—' }}
            </p>

        </div>

        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 shadow-sm p-5">
            <p class="text-xs font-semibold tracking-wider text-emerald-700 uppercase">Professionals</p>
            <p class="mt-2 text-3xl font-semibold text-emerald-900">
                {{ $professionalsCount ?? '—' }}
            </p>

        </div>

        <div class="rounded-2xl border border-purple-200 bg-purple-50 shadow-sm p-5">
            <p class="text-xs font-semibold tracking-wider text-purple-700 uppercase">Admins</p>
            <p class="mt-2 text-3xl font-semibold text-purple-900">
                {{ $adminsCount ?? '—' }}
            </p>

        </div>
    </div>

    {{-- Table --}}
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
        <div class="border-b border-gray-200 px-5 py-4 flex items-center justify-between">
            <div>
                <h2 class="text-base font-semibold text-gray-900">All Users</h2>
                <p class="mt-1 text-sm text-gray-500">Showing {{ $users->count() }} of {{ $users->total() }}</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">User
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Role
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Joined
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Actions</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($users as $user)
                        @php
                            $roleKey = $user->role->value ?? $user->role;
                            $roleCls = $roleBadge[$roleKey] ?? 'bg-gray-50 text-gray-800 ring-1 ring-gray-200';
                            $isActive = $user->is_active ?? true;
                        @endphp

                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-full flex items-center justify-center text-white font-semibold"
                                        style="background: linear-gradient(135deg, #3DB5A9, #3DC7AE);">
                                        {{ mb_substr($user->name ?? 'U', 0, 1) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-gray-900 truncate">{{ $user->name }}</p>
                                        <p class="text-sm text-gray-600 truncate">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium {{ $roleCls }}">
                                    {{ ucfirst(str_replace('_', ' ', $roleKey)) }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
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
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ $user->created_at?->format('M j, Y') ?? '—' }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('admin.users.show', $user) }}"
                                        class="text-sm font-semibold hover:underline" style="color: {{ $oaPrimary }};">
                                        View
                                    </a>

                                    <a href="{{ route('admin.users.edit', $user) }}"
                                        class="text-sm font-semibold text-gray-700 hover:text-gray-900">
                                        Edit
                                    </a>

                                    @if ($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.toggleStatus', $user) }}" method="POST"
                                            class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="text-sm font-semibold text-gray-700 hover:text-gray-900"
                                                onclick="return confirm('Toggle user status (activate/suspend)?');">
                                                {{ $isActive ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="border-t border-gray-200 bg-gray-50 px-6 py-4">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection
