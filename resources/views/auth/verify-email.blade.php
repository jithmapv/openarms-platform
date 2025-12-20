@extends('layouts.app')

@php
    // full-bleed for auth screens
    $fullBleed = true;
@endphp

@section('content')
    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto flex min-h-screen max-w-7xl items-center justify-center px-4 py-10 sm:px-6 lg:px-8">
            <div class="w-full max-w-md">
                {{-- Brand --}}
                <div class="mb-6 text-center">
                    <div class="mx-auto inline-flex items-center gap-2">
                        <span class="text-2xl font-semibold tracking-tight text-slate-900">Open</span>
                        <span class="text-2xl font-semibold tracking-tight text-emerald-600">Arms</span>
                    </div>
                    <p class="mt-2 text-sm text-slate-600">Email verification required</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <div class="flex items-start gap-3">
                        <div class="mt-0.5 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50">
                            <svg class="h-5 w-5 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>

                        <div class="flex-1">
                            <h1 class="text-lg font-semibold text-slate-900">Verify your email</h1>
                            <p class="mt-1 text-sm text-slate-600">
                                We’ve sent a verification link to your inbox. Please open the email and click the link to
                                continue.
                            </p>
                        </div>
                    </div>

                    @if (session('status') === 'verification-link-sent')
                        <div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                            <div class="flex items-start gap-2">
                                <svg class="mt-0.5 h-5 w-5 text-emerald-700" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4M20 12a8 8 0 11-16 0 8 8 0 0116 0z" />
                                </svg>
                                <p class="text-sm text-emerald-800">
                                    A new verification link has been sent to your email address.
                                </p>
                            </div>
                        </div>
                    @endif

                    <div class="mt-6 space-y-4">
                        <form method="POST" action="{{ route('verification.send') }}">
                            @csrf
                            <button type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white
                     shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                Resend verification email
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 12a9 9 0 11-3.24-6.92M21 3v6h-6" />
                                </svg>
                            </button>
                        </form>

                        <div class="flex items-center justify-between text-sm">
                            <p class="text-slate-600">
                                Didn’t get it?
                                <span class="text-slate-500">Check spam/junk.</span>
                            </p>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="font-medium text-slate-700 hover:text-slate-900 hover:underline">
                                    Log out
                                </button>
                            </form>
                        </div>

                        <p class="text-center text-xs text-slate-500">
                            If you used the wrong email, log out and register again with the correct address.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
