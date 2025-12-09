@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Upload Certificate</h1>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <form method="POST" action="{{ route('resource-person.certificates.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-6">
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                    Certificate Title *
                </label>
                <input
                    type="text"
                    name="title"
                    id="title"
                    required
                    value="{{ old('title') }}"
                    placeholder="e.g., Licensed Clinical Psychologist"
                    @class([
                        'w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500',
                        'border-red-300' => $errors->has('title'),
                        'border-gray-300' => !$errors->has('title'),
                    ])>
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="issuing_organization" class="block text-sm font-medium text-gray-700 mb-2">
                    Issuing Organization *
                </label>
                <input
                    type="text"
                    name="issuing_organization"
                    id="issuing_organization"
                    required
                    value="{{ old('issuing_organization') }}"
                    placeholder="e.g., American Psychological Association"
                    @class([
                        'w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500',
                        'border-red-300' => $errors->has('issuing_organization'),
                        'border-gray-300' => !$errors->has('issuing_organization'),
                    ])>
                @error('issuing_organization')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="credential_id" class="block text-sm font-medium text-gray-700 mb-2">
                    Credential ID / License Number
                </label>
                <input
                    type="text"
                    name="credential_id"
                    id="credential_id"
                    value="{{ old('credential_id') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="issue_date" class="block text-sm font-medium text-gray-700 mb-2">
                        Issue Date
                    </label>
                    <input
                        type="date"
                        name="issue_date"
                        id="issue_date"
                        value="{{ old('issue_date') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label for="expiry_date" class="block text-sm font-medium text-gray-700 mb-2">
                        Expiry Date
                    </label>
                    <input
                        type="date"
                        name="expiry_date"
                        id="expiry_date"
                        value="{{ old('expiry_date') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    @error('expiry_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-6">
                <label for="file" class="block text-sm font-medium text-gray-700 mb-2">
                    Certificate File * (PDF, JPG, or PNG, max 5MB)
                </label>
                <input
                    type="file"
                    name="file"
                    id="file"
                    required
                    accept=".pdf,.jpg,.jpeg,.png"
                    @class([
                        'w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500',
                        'border-red-300' => $errors->has('file'),
                        'border-gray-300' => !$errors->has('file'),
                    ])>
                @error('file')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
                <p class="text-sm text-blue-700">
                    Your certificate will be reviewed by our admin team. Verification typically takes 1-3 business days.
                </p>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Upload Certificate
                </button>
                <a href="{{ route('resource-person.certificates.index') }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
