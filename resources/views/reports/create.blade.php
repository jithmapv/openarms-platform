@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Submit a Report</h1>

    <!-- Info Box -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-blue-700">
                    Your report will be reviewed by our moderation team. Please provide as much detail as possible to help us investigate the issue.
                </p>
            </div>
        </div>
    </div>

    <!-- Error Messages -->
    @if($errors->any())
    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
        <ul class="list-disc list-inside text-sm text-red-700">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Report Form -->
    <form action="{{ route('reports.store') }}" method="POST" class="bg-white rounded-lg shadow-md p-6">
        @csrf

        <input type="hidden" name="reported_user_id" value="{{ $reportedUserId }}">
        <input type="hidden" name="target_type" value="{{ $targetType }}">
        <input type="hidden" name="target_id" value="{{ $targetId }}">

        <!-- Report Type -->
        <div class="mb-6">
            <label for="report_type" class="block text-sm font-medium text-gray-700 mb-2">
                What type of issue are you reporting? <span class="text-red-500">*</span>
            </label>
            <select id="report_type" name="report_type" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="">Select a category...</option>
                <option value="harassment" {{ old('report_type') == 'harassment' ? 'selected' : '' }}>Harassment or Bullying</option>
                <option value="inappropriate_content" {{ old('report_type') == 'inappropriate_content' ? 'selected' : '' }}>Inappropriate Content</option>
                <option value="misconduct" {{ old('report_type') == 'misconduct' ? 'selected' : '' }}>Professional Misconduct</option>
                <option value="fraud" {{ old('report_type') == 'fraud' ? 'selected' : '' }}>Fraud or Scam</option>
                <option value="spam" {{ old('report_type') == 'spam' ? 'selected' : '' }}>Spam or Trolling</option>
                <option value="other" {{ old('report_type') == 'other' ? 'selected' : '' }}>Other</option>
            </select>
        </div>

        <!-- Description -->
        <div class="mb-6">
            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                Please describe the issue in detail <span class="text-red-500">*</span>
            </label>
            <textarea id="description" name="description" rows="6" required
                      maxlength="1000"
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                      placeholder="Provide details about what happened, when it occurred, and any other relevant information...">{{ old('description') }}</textarea>
            <p class="mt-1 text-xs text-gray-500">Maximum 1000 characters</p>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-3 justify-end">
            <a href="{{ url()->previous() }}" class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition">
                Submit Report
            </button>
        </div>
    </form>
</div>
@endsection
