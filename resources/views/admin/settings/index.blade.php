@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Platform Settings</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-sm p-6">
        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            @method('PUT')

            <!-- Commission Rate -->
            <div class="mb-6">
                <label for="commission_rate" class="block text-sm font-medium text-gray-700 mb-2">
                    Commission Rate
                </label>
                <div class="flex items-center gap-3">
                    <input
                        type="number"
                        name="commission_rate"
                        id="commission_rate"
                        step="0.01"
                        min="0"
                        max="1"
                        value="{{ old('commission_rate', $settings['commission_rate']->value ?? '0.15') }}"
                        @class([
                            'w-32 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500',
                            'border-red-300' => $errors->has('commission_rate'),
                            'border-gray-300' => !$errors->has('commission_rate'),
                        ])>
                    <span class="text-gray-600">( <span id="commission-percent">15</span>% )</span>
                </div>
                <p class="mt-1 text-sm text-gray-500">Platform commission rate as a decimal (0.15 = 15%)</p>
                @error('commission_rate')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Cancellation Hours -->
            <div class="mb-6">
                <label for="cancellation_hours" class="block text-sm font-medium text-gray-700 mb-2">
                    Minimum Cancellation Hours
                </label>
                <div class="flex items-center gap-3">
                    <input
                        type="number"
                        name="cancellation_hours"
                        id="cancellation_hours"
                        min="0"
                        max="168"
                        value="{{ old('cancellation_hours', $settings['cancellation_hours']->value ?? '24') }}"
                        @class([
                            'w-32 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500',
                            'border-red-300' => $errors->has('cancellation_hours'),
                            'border-gray-300' => !$errors->has('cancellation_hours'),
                        ])>
                    <span class="text-gray-600">hours</span>
                </div>
                <p class="mt-1 text-sm text-gray-500">Minimum hours before booking to allow cancellation with refund</p>
                @error('cancellation_hours')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Reschedule Hours -->
            <div class="mb-6">
                <label for="reschedule_hours" class="block text-sm font-medium text-gray-700 mb-2">
                    Minimum Rescheduling Hours
                </label>
                <div class="flex items-center gap-3">
                    <input
                        type="number"
                        name="reschedule_hours"
                        id="reschedule_hours"
                        min="0"
                        max="168"
                        value="{{ old('reschedule_hours', $settings['reschedule_hours']->value ?? '24') }}"
                        @class([
                            'w-32 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500',
                            'border-red-300' => $errors->has('reschedule_hours'),
                            'border-gray-300' => !$errors->has('reschedule_hours'),
                        ])>
                    <span class="text-gray-600">hours</span>
                </div>
                <p class="mt-1 text-sm text-gray-500">Minimum hours before booking to allow rescheduling</p>
                @error('reschedule_hours')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-6 border-t">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Save Settings
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('commission_rate').addEventListener('input', function(e) {
    const value = parseFloat(e.target.value) || 0;
    const percent = (value * 100).toFixed(0);
    document.getElementById('commission-percent').textContent = percent;
});
</script>
@endsection
