@extends('layouts.admin')

@section('title', 'Admin - Platform Settings')

@section('content')
@php
    $oaPrimary = '#3FC787';

    $commission = old('commission_rate', $settings['commission_rate']->value ?? '0.15');
    $commissionPct = is_numeric($commission) ? (float)$commission * 100 : 15;

    $cancellation = old('cancellation_hours', $settings['cancellation_hours']->value ?? '24');
    $reschedule   = old('reschedule_hours', $settings['reschedule_hours']->value ?? '24');
@endphp

{{-- Header --}}
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Admin</p>
        <h1 class="mt-1 text-2xl sm:text-3xl font-semibold text-gray-900">Platform Settings</h1>
        <p class="mt-1 text-sm text-gray-500">Control platform-wide rules and payout parameters.</p>
    </div>

    <span class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-600 shadow-sm">
        <span class="inline-block h-2 w-2 rounded-full" style="background-color: {{ $oaPrimary }};"></span>
        Settings
    </span>
</div>

{{-- Success --}}
@if(session('success'))
    <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-900">
        <div class="flex items-start gap-3">
            <div class="mt-0.5 h-9 w-9 rounded-xl bg-white/70 flex items-center justify-center ring-1 ring-emerald-200">
                <svg class="h-5 w-5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <div>
                <p class="font-semibold">Saved</p>
                <p class="text-sm text-emerald-800/90">{{ session('success') }}</p>
            </div>
        </div>
    </div>
@endif

<form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
    @csrf
    @method('PUT')

    {{-- Card: Platform Rules --}}
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
        <div class="border-b border-gray-200 px-5 py-4">
            <h3 class="text-base font-semibold text-gray-900">Platform Rules</h3>
            <p class="mt-1 text-sm text-gray-500">Define cancellation and rescheduling windows.</p>
        </div>

        <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Cancellation Hours --}}
            <div>
                <label for="cancellation_hours" class="block text-sm font-medium text-gray-700">
                    Minimum cancellation window
                </label>
                <p class="mt-1 text-xs text-gray-500">Hours before the booking when cancellation/refund is allowed.</p>

                <div class="mt-3 flex items-center gap-3">
                    <div class="relative w-40">
                        <input
                            type="number"
                            name="cancellation_hours"
                            id="cancellation_hours"
                            min="0"
                            max="168"
                            value="{{ $cancellation }}"
                            @class([
                                'w-full rounded-lg border bg-white px-3 py-2 pr-12 text-sm text-gray-900',
                                'border-red-300 focus:border-red-300 focus:ring-4 focus:ring-red-100' => $errors->has('cancellation_hours'),
                                'border-gray-200 focus:border-emerald-300 focus:ring-4 focus:ring-emerald-100' => ! $errors->has('cancellation_hours'),
                            ])
                        />
                        <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-xs font-semibold text-gray-400">
                            hrs
                        </span>
                    </div>

                    <span class="text-xs text-gray-500">
                        Suggested: <span class="font-semibold text-gray-700">24</span>–<span class="font-semibold text-gray-700">48</span>
                    </span>
                </div>

                @error('cancellation_hours')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Reschedule Hours --}}
            <div>
                <label for="reschedule_hours" class="block text-sm font-medium text-gray-700">
                    Minimum rescheduling window
                </label>
                <p class="mt-1 text-xs text-gray-500">Hours before the booking when rescheduling is allowed.</p>

                <div class="mt-3 flex items-center gap-3">
                    <div class="relative w-40">
                        <input
                            type="number"
                            name="reschedule_hours"
                            id="reschedule_hours"
                            min="0"
                            max="168"
                            value="{{ $reschedule }}"
                            @class([
                                'w-full rounded-lg border bg-white px-3 py-2 pr-12 text-sm text-gray-900',
                                'border-red-300 focus:border-red-300 focus:ring-4 focus:ring-red-100' => $errors->has('reschedule_hours'),
                                'border-gray-200 focus:border-emerald-300 focus:ring-4 focus:ring-emerald-100' => ! $errors->has('reschedule_hours'),
                            ])
                        />
                        <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-xs font-semibold text-gray-400">
                            hrs
                        </span>
                    </div>

                    <span class="text-xs text-gray-500">
                        Suggested: <span class="font-semibold text-gray-700">24</span>
                    </span>
                </div>

                @error('reschedule_hours')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    {{-- Card: Revenue --}}
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
        <div class="border-b border-gray-200 px-5 py-4">
            <h3 class="text-base font-semibold text-gray-900">Revenue & Commission</h3>
            <p class="mt-1 text-sm text-gray-500">Set the platform commission taken from each completed payment.</p>
        </div>

        <div class="p-5">
            <label for="commission_rate" class="block text-sm font-medium text-gray-700">
                Commission rate
            </label>
            <p class="mt-1 text-xs text-gray-500">Use decimal format (0.15 = 15%). Allowed: 0 to 1.</p>

            <div class="mt-3 flex flex-col sm:flex-row sm:items-center gap-3">
                <div class="flex items-center gap-3">
                    <div class="relative w-44">
                        <input
                            type="number"
                            name="commission_rate"
                            id="commission_rate"
                            step="0.01"
                            min="0"
                            max="1"
                            value="{{ $commission }}"
                            @class([
                                'w-full rounded-lg border bg-white px-3 py-2 text-sm text-gray-900',
                                'border-red-300 focus:border-red-300 focus:ring-4 focus:ring-red-100' => $errors->has('commission_rate'),
                                'border-gray-200 focus:border-emerald-300 focus:ring-4 focus:ring-emerald-100' => ! $errors->has('commission_rate'),
                            ])
                        />
                    </div>

                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ring-1"
                          style="background-color: rgba(63, 199, 135, 0.14); color: #0f3d2a; border-color: rgba(63, 199, 135, 0.25);">
                        <span id="commission-percent">{{ (int) round($commissionPct) }}</span>%
                    </span>
                </div>

                <div class="text-xs text-gray-500">
                    Typical range: <span class="font-semibold text-gray-700">10%</span>–<span class="font-semibold text-gray-700">20%</span>
                </div>
            </div>

            @error('commission_rate')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror

            {{-- gentle hint box --}}
            <div class="mt-4 rounded-xl border border-gray-200 bg-gray-50 p-4">
                <p class="text-sm text-gray-700">
                    <span class="font-semibold text-gray-900">Tip:</span>
                    Keep this stable. Changing commission affects provider expectations and reporting.
                </p>
            </div>
        </div>
    </div>

    {{-- Footer actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-end gap-3">
        <button type="submit"
                class="inline-flex items-center justify-center rounded-lg px-5 py-2.5 text-sm font-semibold text-white shadow-sm focus:outline-none focus:ring-4"
                style="background-color: {{ $oaPrimary }};"
                onmouseover="this.style.filter='brightness(0.95)'"
                onmouseout="this.style.filter='none'">
            Save Settings
        </button>
    </div>
</form>

<script>
(function () {
    const input = document.getElementById('commission_rate');
    const out = document.getElementById('commission-percent');

    if (!input || !out) return;

    const update = () => {
        const value = parseFloat(input.value);
        const pct = isFinite(value) ? Math.max(0, Math.min(100, value * 100)) : 0;
        out.textContent = Math.round(pct);
    };

    input.addEventListener('input', update);
    update();
})();
</script>
@endsection
