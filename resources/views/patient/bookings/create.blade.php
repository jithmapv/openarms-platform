@extends('layouts.app')

@php
  $fullBleed = true;
@endphp

@section('content')
<div class="min-h-screen bg-slate-50/60">
  <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    {{-- Header --}}
    <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <a href="{{ route('professional.show', $resourcePerson->resourcePersonProfile) }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-emerald-700 hover:text-emerald-800 hover:underline">
          <span aria-hidden="true">←</span> Back to Profile
        </a>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900">Book a session</h1>
        <p class="mt-1 text-sm text-slate-600">Pick a date and time to continue to payment.</p>
      </div>

      <div class="flex items-center gap-2">
        <span class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-medium text-slate-700 shadow-sm">
          <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
          Step 1 of 2
        </span>
      </div>
    </div>

    @if (session('error'))
      <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
        {{ session('error') }}
      </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
      {{-- Left: Form --}}
      <div class="lg:col-span-7">
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
          <div class="border-b border-slate-100 px-6 py-4">
            <h2 class="text-base font-semibold text-slate-900">Session details</h2>
            <p class="mt-1 text-sm text-slate-600">All sessions are scheduled based on availability.</p>
          </div>

          <div class="px-6 py-5">
            {{-- Service card --}}
            <div class="mb-6 rounded-2xl border border-slate-200 bg-slate-50 p-4">
              <div class="flex items-start justify-between gap-4">
                <div>
                  <h3 class="text-sm font-semibold text-slate-900">{{ $serviceProgram->title }}</h3>
                  <p class="mt-1 text-sm text-slate-600">
                    {{ $serviceProgram->duration_minutes }} minutes •
                    {{ str_replace('_', ' ', $serviceProgram->delivery_mode->value ?? $serviceProgram->delivery_mode) }}
                  </p>
                </div>
                <div class="text-right">
                  <p class="text-xs font-medium uppercase tracking-wider text-slate-500">Price</p>
                  <p class="mt-1 text-lg font-semibold text-emerald-700">${{ number_format($serviceProgram->price, 2) }}</p>
                </div>
              </div>
            </div>

            <form action="{{ route('booking.store', $serviceProgram) }}" method="POST" id="bookingForm" class="space-y-6">
              @csrf
              <input type="hidden" name="service_id" value="{{ $serviceProgram->id }}">

              {{-- Date --}}
              <div>
                <label for="scheduled_date" class="mb-2 block text-sm font-medium text-slate-700">
                  Select date <span class="text-rose-500">*</span>
                </label>

                <input
                  type="date"
                  name="scheduled_date"
                  id="scheduled_date"
                  min="{{ now()->addDay()->format('Y-m-d') }}"
                  max="{{ now()->addDays(30)->format('Y-m-d') }}"
                  value="{{ old('scheduled_date') }}"
                  required
                  class="block w-full rounded-xl border bg-white px-4 py-3 text-sm text-slate-900
                         focus:outline-none focus:ring-2
                         {{ $errors->has('scheduled_date') ? 'border-rose-300 focus:ring-rose-500' : 'border-slate-200 focus:ring-emerald-500' }}"
                  onchange="loadTimeSlots()"
                />

                @error('scheduled_date')
                  <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror

                <p class="mt-2 text-xs text-slate-500">
                  You can book up to 30 days in advance.
                </p>
              </div>

              {{-- Time --}}
              <div>
                <div class="mb-2 flex items-center justify-between">
                  <label class="block text-sm font-medium text-slate-700">
                    Select time <span class="text-rose-500">*</span>
                  </label>
                  <span class="text-xs text-slate-500">Timezone: system default</span>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-4">
                  <p id="timeSlotsHint" class="text-sm text-slate-600">Select a date to see available slots.</p>

                  <div id="timeSlotsContainer" class="mt-3 grid grid-cols-2 gap-2 sm:grid-cols-3"></div>

                  <p id="timeSlotsEmpty" class="mt-3 hidden text-sm text-slate-600">
                    No available time slots for this date.
                  </p>

                  <p id="timeSlotsError" class="mt-3 hidden text-sm text-rose-600">
                    Please select a time slot.
                  </p>
                </div>

                <input type="hidden" name="scheduled_time" id="scheduled_time" value="{{ old('scheduled_time') }}" required>

                @error('scheduled_time')
                  <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
              </div>

              {{-- Notes --}}
              <div>
                <label for="notes" class="mb-2 block text-sm font-medium text-slate-700">
                  Notes <span class="text-slate-400">(optional)</span>
                </label>

                <textarea
                  name="notes"
                  id="notes"
                  rows="4"
                  class="block w-full rounded-xl border bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400
                         focus:outline-none focus:ring-2
                         {{ $errors->has('notes') ? 'border-rose-300 focus:ring-rose-500' : 'border-slate-200 focus:ring-emerald-500' }}"
                  placeholder="Any specific concerns or topics you'd like to discuss..."
                >{{ old('notes') }}</textarea>

                @error('notes')
                  <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror

                <p class="mt-2 text-xs text-slate-500">Maximum 500 characters.</p>
              </div>

              {{-- Submit --}}
              <button type="submit"
                      class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white
                             shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                Continue to payment
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
              </button>
            </form>
          </div>
        </div>
      </div>

      {{-- Right: Sidebar --}}
      <div class="lg:col-span-5">
        <div class="sticky top-6 space-y-6">
          {{-- Professional card --}}
          <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-sm font-semibold text-slate-900">Professional</h3>

            <div class="mt-4 flex items-center gap-3">
              <div class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-emerald-50 text-emerald-700 font-semibold">
                {{ substr($resourcePerson->name, 0, 1) }}
              </div>
              <div class="min-w-0">
                <p class="truncate text-sm font-semibold text-slate-900">{{ $resourcePerson->name }}</p>
                @if ($resourcePerson->resourcePersonProfile->professional_title)
                  <p class="truncate text-sm text-slate-600">{{ $resourcePerson->resourcePersonProfile->professional_title }}</p>
                @endif
              </div>
            </div>

            <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-4">
              <dl class="space-y-2 text-sm">
                <div class="flex items-center justify-between gap-3">
                  <dt class="text-slate-600">Selected date</dt>
                  <dd id="summaryDate" class="font-medium text-slate-900">Not selected</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                  <dt class="text-slate-600">Selected time</dt>
                  <dd id="summaryTime" class="font-medium text-slate-900">Not selected</dd>
                </div>
                <div class="flex items-center justify-between gap-3 pt-2 border-t border-slate-200">
                  <dt class="text-slate-600">Total</dt>
                  <dd class="font-semibold text-emerald-700">${{ number_format($serviceProgram->price, 2) }}</dd>
                </div>
              </dl>
            </div>
          </div>

          {{-- Info box --}}
          <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-sm font-semibold text-slate-900">Important</h3>
            <ul class="mt-3 space-y-2 text-sm text-slate-700">
              <li class="flex gap-2">
                <span class="mt-0.5 h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                Payment is required to confirm the booking
              </li>
              <li class="flex gap-2">
                <span class="mt-0.5 h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                Meeting link is sent after confirmation
              </li>
              <li class="flex gap-2">
                <span class="mt-0.5 h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                Free cancellation up to 24 hours before the session
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  const availableSlots = @json($availableSlots);

  function loadTimeSlots() {
    const dateInput = document.getElementById('scheduled_date');
    const selectedDate = dateInput.value;

    const hint = document.getElementById('timeSlotsHint');
    const empty = document.getElementById('timeSlotsEmpty');
    const error = document.getElementById('timeSlotsError');
    const container = document.getElementById('timeSlotsContainer');
    const hiddenTime = document.getElementById('scheduled_time');

    // reset
    error.classList.add('hidden');
    container.innerHTML = '';
    hiddenTime.value = '';
    document.getElementById('summaryDate').textContent = selectedDate ? selectedDate : 'Not selected';
    document.getElementById('summaryTime').textContent = 'Not selected';

    if (!selectedDate) {
      hint.textContent = 'Select a date to see available slots.';
      empty.classList.add('hidden');
      return;
    }

    const slots = availableSlots[selectedDate] || [];
    hint.textContent = 'Choose an available time slot.';
    empty.classList.toggle('hidden', slots.length !== 0);

    if (slots.length === 0) return;

    slots.forEach(time => {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className =
        'time-slot rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 ' +
        'hover:border-emerald-300 hover:bg-emerald-50 ' +
        'focus:outline-none focus:ring-2 focus:ring-emerald-500 transition';

      btn.textContent = time;
      btn.addEventListener('click', () => selectTime(btn, time));
      container.appendChild(btn);
    });
  }

  function selectTime(buttonEl, time) {
    document.querySelectorAll('.time-slot').forEach(el => {
      el.classList.remove('bg-emerald-600', 'text-white', 'border-emerald-600');
      el.classList.add('bg-white', 'text-slate-700', 'border-slate-200');
    });

    buttonEl.classList.remove('bg-white', 'text-slate-700', 'border-slate-200');
    buttonEl.classList.add('bg-emerald-600', 'text-white', 'border-emerald-600');

    document.getElementById('scheduled_time').value = time;
    document.getElementById('summaryTime').textContent = time;

    document.getElementById('timeSlotsError').classList.add('hidden');
  }

  document.getElementById('bookingForm').addEventListener('submit', function (e) {
    const timeInput = document.getElementById('scheduled_time');
    if (!timeInput.value) {
      e.preventDefault();
      document.getElementById('timeSlotsError').classList.remove('hidden');
      document.getElementById('timeSlotsError').scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
  });

  // If old date exists (validation redirect), load slots on page load.
  window.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('scheduled_date').value) loadTimeSlots();
    if (document.getElementById('scheduled_time').value) {
      document.getElementById('summaryTime').textContent = document.getElementById('scheduled_time').value;
    }
  });
</script>
@endsection
