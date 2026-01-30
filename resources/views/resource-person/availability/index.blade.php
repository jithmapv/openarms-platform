@extends('layouts.app')

@php
    $fullBleed = true;
@endphp

@section('title', 'Manage Availability')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
            {{-- Header --}}
            <div class="mb-6">
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Manage Availability</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Set your weekly availability schedule.
                </p>
            </div>

            @if (session('success'))
                <div
                    class="mb-4 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900">
                    <div class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-emerald-100">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div class="text-sm font-medium">{{ session('success') }}</div>
                </div>
            @endif

            {{-- Add New Slot Form --}}
            <div class="mb-6 rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h2 class="text-base font-semibold text-slate-900">Add Availability Slot</h2>
                </div>

                <form action="{{ route('resource-person.availability.store') }}" method="POST" class="p-6">
                    @csrf

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                        {{-- Day of Week --}}
                        <div>
                            <label for="day_of_week" class="mb-1 block text-sm font-semibold text-slate-900">
                                Day of Week <span class="text-rose-600">*</span>
                            </label>
                            <select id="day_of_week" name="day_of_week"
                                class="block w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-200 @error('day_of_week') border-rose-500 @enderror"
                                required>
                                <option value="">Select Day</option>
                                <option value="0">Sunday</option>
                                <option value="1">Monday</option>
                                <option value="2">Tuesday</option>
                                <option value="3">Wednesday</option>
                                <option value="4">Thursday</option>
                                <option value="5">Friday</option>
                                <option value="6">Saturday</option>
                            </select>
                            @error('day_of_week')
                                <p class="mt-1 text-sm text-rose-700">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Start Time --}}
                        <div>
                            <label for="start_time" class="mb-1 block text-sm font-semibold text-slate-900">
                                Start Time <span class="text-rose-600">*</span>
                            </label>
                            <input type="time" id="start_time" name="start_time"
                                class="block w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-200 @error('start_time') border-rose-500 @enderror"
                                required>
                            @error('start_time')
                                <p class="mt-1 text-sm text-rose-700">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- End Time --}}
                        <div>
                            <label for="end_time" class="mb-1 block text-sm font-semibold text-slate-900">
                                End Time <span class="text-rose-600">*</span>
                            </label>
                            <input type="time" id="end_time" name="end_time"
                                class="block w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-200 @error('end_time') border-rose-500 @enderror"
                                required>
                            @error('end_time')
                                <p class="mt-1 text-sm text-rose-700">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-6 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                            Add Slot
                        </button>
                    </div>
                </form>
            </div>

            {{-- Current Availability --}}
            <div class="rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h2 class="text-base font-semibold text-slate-900">Current Availability</h2>
                </div>

            </div>

            @if ($slotsByDay->isEmpty())
                <div class="p-10 text-center">
                    <svg class="mx-auto h-12 w-12 text-slate-400 mb-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-sm text-slate-600">No availability slots set. Add your first slot above.</p>
                </div>
            @else
                <div class="divide-y divide-slate-200">
                    @php
                        $dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                    @endphp

                    @foreach ([0, 1, 2, 3, 4, 5, 6] as $day)
                        @if ($slotsByDay->has($day))
                            <div class="p-6">
                                <h3 class="mb-4 text-base font-semibold text-slate-900">{{ $dayNames[$day] }}</h3>

                                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                                    @foreach ($slotsByDay[$day] as $slot)
                                        <div
                                            class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 p-4">
                                            <div class="flex items-center gap-3">
                                                <svg class="h-5 w-5 text-emerald-600" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span class="text-sm font-medium text-slate-900">
                                                    {{ \Carbon\Carbon::parse($slot->start_time)->format('g:i A') }} -
                                                    {{ \Carbon\Carbon::parse($slot->end_time)->format('g:i A') }}
                                                </span>
                                            </div>

                                            <form action="{{ route('resource-person.availability.destroy', $slot) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this slot?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-rose-600 hover:text-rose-800 transition">
                                                    <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Help Text --}}
        <div class="mt-6 rounded-2xl border border-sky-200 bg-sky-50 p-4">
            <div class="flex">
                <svg class="h-5 w-5 text-sky-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="ml-3">
                    <h3 class="text-sm font-semibold text-sky-900">Availability Tips</h3>
                    <div class="mt-2 text-sm text-sky-800">
                        <ul class="list-disc list-inside space-y-1">
                            <li>Set your regular weekly availability</li>
                            <li>You can add multiple time slots for each day</li>
                            <li>Patients will only be able to book during your available times</li>
                            <li>You can delete slots at any time</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
