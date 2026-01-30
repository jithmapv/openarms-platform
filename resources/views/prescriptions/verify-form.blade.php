@extends('layouts.app')

@php
    $fullBleed = true;
@endphp

@section('title', 'Verify Prescription')

@section('content')
    <x-guest-navbar />

    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto w-full max-w-4xl px-4 py-10 lg:py-14">

            {{-- Header --}}
            <div class="mb-6 text-center">
                <div
                    class="mx-auto inline-flex items-center justify-center rounded-2xl bg-white px-4 py-2 shadow-sm ring-1 ring-slate-200">
                    <span class="text-sm font-bold tracking-tight text-slate-900">OpenArms</span>
                    <span class="mx-2 h-4 w-px bg-slate-200"></span>
                    <span class="text-sm font-semibold text-slate-600">Prescription verification</span>
                </div>
                <h1 class="mt-4 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Verify a prescription</h1>
                <p class="mt-2 text-sm text-slate-600">
                    Enter a prescription verification code or prescription code to check its validity and status.
                </p>
            </div>

            {{-- Body --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

                @if (session('error'))
                    <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-5 text-rose-900">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-rose-100">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </div>
                            <p class="text-sm leading-6">
                                <span class="font-bold">Error:</span> {{ session('error') }}
                            </p>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('prescriptions.verify.byCode') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="code" class="block text-sm font-semibold text-slate-900">
                            Verification Code or Prescription Code
                        </label>
                        <div class="mt-2">
                            <input type="text" name="code" id="code" required value="{{ old('code') }}"
                                placeholder="Enter code (e.g., VER-XXXXXX or PRX-XXXXXX)"
                                class="block w-full rounded-lg border-slate-300 px-4 py-3 text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
                        </div>
                        @error('code')
                            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <button type="submit"
                            class="w-full inline-flex items-center justify-center rounded-lg bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                            Verify Prescription
                        </button>
                    </div>
                </form>

                {{-- Info box --}}
                <div class="mt-8 rounded-2xl border border-blue-200 bg-blue-50 p-5 text-blue-900">
                    <div class="flex items-start gap-3">
                        <div class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-blue-100">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z" />
                            </svg>
                        </div>
                        <div class="text-sm leading-6">
                            <p class="font-bold">How to find your code:</p>
                            <ul class="mt-2 list-inside list-disc space-y-1">
                                <li>The verification code is provided on the prescription document</li>
                                <li>You can also use the prescription code (PRX-XXXXXX format)</li>
                                <li>Contact your prescribing doctor if you don't have access to these codes</li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Privacy notice --}}
                <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <div class="flex items-start gap-3">
                        <div class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-slate-200">
                            <svg class="h-4 w-4 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <p class="text-xs leading-6 text-slate-600">
                            <span class="font-bold">Privacy notice:</span>
                            This verification confirms prescription status and basic metadata only. Full medical details are
                            accessible only to the patient and prescribing doctor.
                        </p>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="mt-8 text-center text-xs text-slate-500">
                    &copy; {{ date('Y') }} OpenArms Platform. All rights reserved. •
                    <span class="font-semibold">Support:</span> support@OpenArms.com
                </div>
            </div>

        </div>
    </div>
@endsection
