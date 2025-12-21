@extends('layouts.app')

@section('title', 'Payment Successful')

@section('content')
<div class="min-h-screen bg-slate-50">
  <div class="mx-auto w-full max-w-3xl px-4 py-10 lg:py-14">

    <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
      {{-- Icon --}}
      <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-full border border-emerald-200 bg-emerald-50">
        <svg class="h-8 w-8 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
      </div>

      <div class="text-center">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Payment successful</h1>
        <p class="mt-2 text-sm leading-6 text-slate-600">
          Your booking has been confirmed and your payment was processed successfully.
        </p>
      </div>

      {{-- Next steps --}}
      <div class="mt-6 flex gap-3 rounded-2xl border border-blue-200 bg-blue-50 p-5 text-blue-900">
        <div class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-blue-100">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z"/>
          </svg>
        </div>
        <div class="text-sm leading-6">
          <p class="font-bold">Tip</p>
          <p class="mt-1">
            You can review session details from <span class="font-semibold">My Bookings</span>. If you need to reschedule,
            do it as early as possible to keep availability.
          </p>
        </div>
      </div>

      {{-- Actions --}}
      <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-center">
        <a href="{{ route('patient.bookings.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12h18M3 6h18M3 18h18"/>
          </svg>
          View my bookings
        </a>

        <a href="{{ route('patient.dashboard') }}"
           class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-900 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-200">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6"/>
          </svg>
          Go to dashboard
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
