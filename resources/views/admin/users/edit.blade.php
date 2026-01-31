@extends('layouts.admin')

@section('title', 'Admin - Edit User')

@section('content')
    @php
        $oaPrimary = '#3FC787';
        $roleKey = $user->role->value ?? $user->role;
    @endphp

    {{-- Header --}}
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">User Management</p>
            <h1 class="mt-1 text-2xl sm:text-3xl font-semibold text-gray-900">
                Edit User <span class="text-gray-400">#{{ $user->id }}</span>
            </h1>
            <p class="mt-1 text-sm text-gray-500">Update user information, role, and permissions.</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.users.show', $user) }}"
                class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Back
            </a>
        </div>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-red-900">
            <p class="font-semibold">Please fix the following errors:</p>
            <ul class="list-disc list-inside mt-2 text-sm text-red-800/90">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Basic Information --}}
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
            <div class="border-b border-gray-200 px-5 py-4">
                <h2 class="text-base font-semibold text-gray-900">Basic Information</h2>
                <p class="mt-1 text-sm text-gray-500">User's personal details and account credentials.</p>
            </div>

            <div class="p-5 space-y-4">
                {{-- Name --}}
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Full Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                        class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-4 focus:ring-emerald-100 @error('name') border-red-300 @enderror">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Email Address <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                        class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-4 focus:ring-emerald-100 @error('email') border-red-300 @enderror">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        New Password <span class="text-gray-500 font-normal">(leave blank to keep current)</span>
                    </label>
                    <input type="password" name="password" id="password" minlength="8"
                        class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-4 focus:ring-emerald-100 @error('password') border-red-300 @enderror">
                    <p class="mt-1 text-xs text-gray-500">Minimum 8 characters (only if changing password)</p>
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password Confirmation --}}
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Confirm New Password
                    </label>
                    <input type="password" name="password_confirmation" id="password_confirmation" minlength="8"
                        class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-4 focus:ring-emerald-100">
                </div>

                {{-- Role --}}
                <div>
                    <label for="role" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        User Role <span class="text-red-500">*</span>
                    </label>
                    <select name="role" id="role" required
                        class="w-full rounded-lg border border-gray-200 px-3.5 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-4 focus:ring-emerald-100 @error('role') border-red-300 @enderror"
                        onchange="togglePermissions()">
                        @foreach ($roles as $role)
                            <option value="{{ $role->value }}"
                                {{ old('role', $roleKey) === $role->value ? 'selected' : '' }}>
                                {{ $role->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('role')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Permissions (for Admin role only) --}}
        <div id="permissions-section" class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden"
            style="display: none;">
            <div class="border-b border-gray-200 px-5 py-4">
                <h2 class="text-base font-semibold text-gray-900">Admin Permissions</h2>
                <p class="mt-1 text-sm text-gray-500">Select specific permissions for this admin user.</p>
            </div>

            <div class="p-5">
                <div class="space-y-6">
                    @foreach ($permissions as $category => $perms)
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 mb-3">{{ $category }}</h3>
                            <div class="space-y-2">
                                @foreach ($perms as $permission)
                                    @php
                                        $userPermissions = old('permissions', $user->permissions ?? []);
                                        $isChecked = in_array($permission->value, $userPermissions);
                                    @endphp
                                    <label class="flex items-start gap-3 p-3 rounded-lg hover:bg-gray-50 cursor-pointer">
                                        <input type="checkbox" name="permissions[]" value="{{ $permission->value }}"
                                            {{ $isChecked ? 'checked' : '' }}
                                            class="mt-0.5 h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                                        <div class="flex-1">
                                            <p class="text-sm font-medium text-gray-900">{{ $permission->label() }}</p>
                                            <p class="text-xs text-gray-500 mt-0.5">{{ $permission->description() }}</p>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.users.show', $user) }}"
                class="rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                Cancel
            </a>
            <button type="submit" class="rounded-lg px-4 py-2.5 text-sm font-semibold text-white shadow-sm"
                style="background: linear-gradient(135deg, {{ $oaPrimary }}, #2FA278); hover:opacity-90;">
                Update User
            </button>
        </div>
    </form>

    <script>
        function togglePermissions() {
            const roleSelect = document.getElementById('role');
            const permissionsSection = document.getElementById('permissions-section');

            if (roleSelect.value === 'admin') {
                permissionsSection.style.display = 'block';
            } else {
                permissionsSection.style.display = 'none';
                // Uncheck all permissions
                document.querySelectorAll('input[name="permissions[]"]').forEach(cb => cb.checked = false);
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            togglePermissions();
        });
    </script>

@endsection
