@extends('layouts.auth')

@section('title', 'Forgot password - ' . config('app.name'))

@section('content')
<div class="min-h-screen bg-slate-50">
    <div class="min-h-screen lg:grid lg:grid-cols-2">
        {{-- Left: Brand + message --}}
        <aside class="hidden lg:flex flex-col justify-between border-r border-slate-200
                      bg-gradient-to-br from-emerald-50 via-white to-white px-14 py-14">
            <div>
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2">
                    <span class="text-2xl font-semibold tracking-tight text-slate-900">Open</span>
                    <span class="text-2xl font-semibold tracking-tight text-emerald-600">Arms</span>
                </a>

                <div class="mt-12 max-w-xl">
                    <h1 class="text-4xl font-semibold tracking-tight text-slate-900">
                        Reset your password
                    </h1>
                    <p class="mt-4 text-base leading-relaxed text-slate-600">
                        Enter your email address and we’ll send a secure reset link. If you don’t receive it, check spam/junk and try again.
                    </p>

                    <div class="mt-8 space-y-3 text-sm text-slate-600">
                        <div class="flex gap-3">
                            <span class="mt-1 h-2 w-2 rounded-full bg-emerald-500"></span>
                            <p>Link expires automatically for safety.</p>
                        </div>
                        <div class="flex gap-3">
                            <span class="mt-1 h-2 w-2 rounded-full bg-emerald-500"></span>
                            <p>Use the email address you registered with.</p>
                        </div>
                        <div class="flex gap-3">
                            <span class="mt-1 h-2 w-2 rounded-full bg-emerald-500"></span>
                            <p>If you still don’t receive it, try again in a few minutes.</p>
                        </div>
                    </div>
                </div>
            </div>

            <p class="text-sm text-slate-500">
                © {{ date('Y') }} OpenArms. Secure access for your account.
            </p>
        </aside>

        {{-- Right: Form --}}
        <main class="flex items-center justify-center px-6 py-12 sm:px-10">
            <div class="w-full max-w-md">
                {{-- Mobile brand --}}
                <div class="lg:hidden mb-8 text-center">
                    <div class="inline-flex items-center gap-2">
                        <span class="text-2xl font-semibold tracking-tight text-slate-900">Open</span>
                        <span class="text-2xl font-semibold tracking-tight text-emerald-600">Arms</span>
                    </div>
                    <p class="mt-2 text-sm text-slate-600">Reset your password securely</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
                    <div class="flex items-start gap-3">
                        <div class="mt-0.5 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50">
                            <svg class="h-5 w-5 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 9v2m0 4h.01M7 9V7a5 5 0 0110 0v2m-1 12H8a2 2 0 01-2-2v-8a2 2 0 012-2h8a2 2 0 012 2v8a2 2 0 01-2 2z"/>
                            </svg>
                        </div>

                        <div class="flex-1">
                            <h2 class="text-xl font-semibold text-slate-900">Forgot your password?</h2>
                            <p class="mt-1 text-sm text-slate-600">We’ll email you a reset link.</p>
                        </div>
                    </div>

                    @if (session('status'))
                        <div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status" aria-live="polite">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5">
                        @csrf

                        <div>
                            <label for="email" class="mb-2 block text-sm font-medium text-slate-700">
                                Email address <span class="text-rose-500">*</span>
                            </label>

                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <svg class="h-5 w-5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>

                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="email"
                                    placeholder="you@example.com"
                                    class="block w-full rounded-xl border bg-white py-3 pl-11 pr-3 text-sm text-slate-900
                                           placeholder:text-slate-400 focus:outline-none focus:ring-2
                                           {{ $errors->has('email') ? 'border-rose-300 focus:ring-rose-500' : 'border-slate-200 focus:ring-emerald-500' }}"
                                />
                            </div>

                            @error('email')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button
                            type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3
                                   text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700
                                   focus:outline-none focus:ring-2 focus:ring-emerald-500"
                        >
                            Send reset link
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </button>

                        <div class="flex items-center justify-between text-sm">
                            <a href="{{ route('login') }}" class="font-medium text-emerald-700 hover:text-emerald-800 hover:underline">
                                Back to login
                            </a>
                            <a href="{{ route('register') }}" class="font-medium text-slate-700 hover:text-slate-900 hover:underline">
                                Create account
                            </a>
                        </div>

                        <p class="text-xs text-slate-500 leading-relaxed">
                            If you don’t receive an email, check spam/junk or try again with the correct address.
                        </p>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection
