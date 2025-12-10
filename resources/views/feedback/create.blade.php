@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Platform Feedback</h1>
        <p class="mt-2 text-gray-600">Help us improve by sharing your thoughts, suggestions, or reporting issues.</p>
    </div>

    @if (session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-400 p-4">
            <p class="text-green-700">{{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-sm p-6">
        <form action="{{ route('feedback.store') }}" method="POST">
            @csrf

            <!-- Category -->
            <div class="mb-6">
                <label for="category" class="block text-sm font-medium text-gray-700 mb-2">
                    Category *
                </label>
                <select
                    name="category"
                    id="category"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    required
                >
                    <option value="">Select a category</option>
                    @foreach(\App\Enums\FeedbackCategory::cases() as $category)
                        <option value="{{ $category->value }}" {{ old('category') == $category->value ? 'selected' : '' }}>
                            {{ $category->icon() }} {{ $category->label() }}
                        </option>
                    @endforeach
                </select>
                @error('category')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Platform Rating (Optional) -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-3">
                    How would you rate your overall experience? (Optional)
                </label>
                <x-rating-input name="rating" id="platform_rating" :value="old('rating')" />
            </div>

            <!-- Message -->
            <div class="mb-6">
                <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                    Your Feedback *
                </label>
                <textarea
                    name="message"
                    id="message"
                    rows="6"
                    maxlength="2000"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Please provide as much detail as possible..."
                    required
                >{{ old('message') }}</textarea>
                <p class="mt-1 text-sm text-gray-500">Minimum 10 characters, maximum 2000 characters</p>
                @error('message')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Privacy Notice -->
            <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
                <p class="text-sm text-blue-700">
                    <strong>Privacy Notice:</strong> Your feedback will be reviewed by our team. Please avoid sharing sensitive personal information, medical records, or confidential data.
                </p>
            </div>

            <!-- Submit Button -->
            <div class="flex gap-4">
                <button
                    type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium"
                >
                    Submit Feedback
                </button>
                <a
                    href="{{ url()->previous() }}"
                    class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors font-medium"
                >
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
