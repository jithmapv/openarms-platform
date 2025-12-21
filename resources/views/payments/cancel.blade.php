@extends('layouts.app')

@section('title', 'Payment Cancelled')

@section('content')
<div class="min-h-screen bg-slate-50">
  <div class="mx-auto w-full max-w-3xl px-4 py-10 lg:py-14">

    <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
      {{-- Icon --}}
      <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-full border border-amber-200 bg-amber-50">
        <svg class="h-8 w-8 text-amber-700" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 9v4m0 4h.01M10.29 3.86l-7.4 12.8A2 2 0 004.62 20h14.76a2 2 0 001.73-3.34l-7.4-12.8a2 2 0 00-3.42 0z"/>
        </svg>
      </div>

      <div class="text-center">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Payment cancelled</h1>
        <p class="mt-2 text-sm leading-6 text-slate-600">
          Your payment was cancelled and no charges were made to your account.
        </p>
      </div>

      {{-- Guidance --}}
      <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-5">
        <p class="text-sm font-semibold text-slate-900">What you can do next</p>
        <ul class="mt-2 space-y-1 text-sm text-slate-600">
          <li>• Try booking again with the same professional.</li>
          <li>• Choose another professional if your preferred slot is unavailable.</li>
          <li>• If you were charged, contact support with the payment reference.</li>
        </ul>
      </div>

      {{-- Actions --}}
      <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-center">
        <a href="{{ route('patient.bookings.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12h18M3 6h18M3 18h18"/>
          </svg>
          Back to my bookings
        </a>

        <a href="{{ route('search.professionals') }}"
           class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-900 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-200">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
          </svg>
          Find another professional
        </a>
      </div>

      <p class="mt-7 text-center text-xs text-slate-500">
        Need help?
        <a href="mailto:support@consultancy.com" class="font-semibold text-emerald-700 hover:text-emerald-800 hover:underline">
          Contact support
        </a>
      </p>
    </div>

  </div>
</div>
@endsection
