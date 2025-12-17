@extends('layouts.app')

@php
  // full-bleed + hide top nav if your layout supports it
  $fullBleed = true;
  $hideTopNav = true;
@endphp

@section('content')
<div class="min-h-screen bg-slate-50">
    <div class="mx-auto flex min-h-screen max-w-7xl items-center justify-center px-4 py-10 sm:px-6 lg:px-8">
        <div class="w-full max-w-lg">
            {{-- Brand --}}
            <div class="mb-6 text-center">
                <div class="mx-auto inline-flex items-center gap-2">
                    <span class="text-2xl font-semibold tracking-tight text-slate-900">Open</span>
                    <span class="text-2xl font-semibold tracking-tight text-emerald-600">Arms</span>
                </div>
                <p class="mt-2 text-sm text-slate-600">Create a strong new password for your account</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <div class="flex items-start gap-3">
                    <div class="mt-0.5 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50">
                        <svg class="h-5 w-5 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 9v2m0 4h.01M7 9V7a5 5 0 0110 0v2m-1 12H8a2 2 0 01-2-2v-8a2 2 0 012-2h8a2 2 0 012 2v8a2 2 0 01-2 2z"/>
                        </svg>
                    </div>

                    <div class="flex-1">
                        <h1 class="text-xl font-semibold text-slate-900">Reset password</h1>
                        <p class="mt-1 text-sm text-slate-600">
                            Enter your new password below and confirm it to finish.
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-5">
                    @csrf

                    <input type="hidden" name="token" value="{{ $token }}">
                    <input type="hidden" name="email" value="{{ $email ?? old('email') }}">

                    {{-- Email (read-only display) --}}
                    <div>
                        <label for="email_display" class="mb-2 block text-sm font-medium text-slate-700">
                            Email address
                        </label>

                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="h-5 w-5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>

                            <input
                                id="email_display"
                                type="email"
                                value="{{ $email ?? old('email') }}"
                                readonly
                                class="block w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-3 text-sm text-slate-700"
                            />
                        </div>
                    </div>

                    {{-- New password --}}
                    <div>
                        <label for="password" class="mb-2 block text-sm font-medium text-slate-700">
                            New password <span class="text-rose-500">*</span>
                        </label>

                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="h-5 w-5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M12 11c0-1.657-1.343-3-3-3s-3 1.343-3 3v2h6v-2zm0 0a3 3 0 013 3v2H9v-2a3 3 0 013-3zm-6 9h12a2 2 0 002-2v-3a2 2 0 00-2-2H6a2 2 0 00-2 2v3a2 2 0 002 2z"/>
                                </svg>
                            </div>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                required
                                autofocus
                                placeholder="••••••••"
                                class="block w-full rounded-xl border bg-white py-3 pl-11 pr-3 text-sm text-slate-900 placeholder:text-slate-400
                                       focus:outline-none focus:ring-2
                                       {{ $errors->has('password') ? 'border-rose-300 focus:ring-rose-500' : 'border-slate-200 focus:ring-emerald-500' }}"
                            />
                        </div>

                        @error('password')
                            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                        @enderror

                        <p class="mt-2 text-xs text-slate-500">
                            Use at least 8 characters. Mix letters, numbers, and symbols for best security.
                        </p>
                    </div>

                    {{-- Confirm password --}}
                    <div>
                        <label for="password_confirmation" class="mb-2 block text-sm font-medium text-slate-700">
                            Confirm password <span class="text-rose-500">*</span>
                        </label>

                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="h-5 w-5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M12 11c0-1.657-1.343-3-3-3s-3 1.343-3 3v2h6v-2zm0 0a3 3 0 013 3v2H9v-2a3 3 0 013-3zm-6 9h12a2 2 0 002-2v-3a2 2 0 00-2-2H6a2 2 0 00-2 2v3a2 2 0 002 2z"/>
                                </svg>
                            </div>

                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                required
                                placeholder="••••••••"
                                class="block w-full rounded-xl border bg-white py-3 pl-11 pr-3 text-sm text-slate-900 placeholder:text-slate-400
                                       focus:outline-none focus:ring-2
                                       {{ $errors->has('password_confirmation') ? 'border-rose-300 focus:ring-rose-500' : 'border-slate-200 focus:ring-emerald-500' }}"
                            />
                        </div>

                        @error('password_confirmation')
                            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white
                               shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                    >
                        Reset password
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </button>

                    <div class="text-center">
                        <a href="{{ route('login') }}" class="text-sm font-medium text-emerald-700 hover:text-emerald-800 hover:underline">
                            Back to login
                        </a>
                    </div>
                </form>
            </div>

            <p class="mt-6 text-center text-xs text-slate-500">
                If you didn’t request a password reset, you can safely ignore this page.
            </p>
        </div>
    </div>
</div>
@endsection
