@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <a href="{{ route('admin.verifications.index') }}" class="text-primary hover:text-primary-dark mb-2 inline-flex items-center">
                        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Back to Queue
                    </a>
                    <h1 class="text-3xl font-bold text-gray-900">Verification Review</h1>
                    <p class="text-gray-600 mt-1">{{ $profile->user->name }}</p>
                </div>
                <div>
                    <span class="px-4 py-2 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-800">
                        Pending Review
                    </span>
                </div>
            </div>
        </div>

        <!-- Profile Information -->
        <div class="bg-white rounded-lg shadow-md mb-6">
            <div class="px-6 py-4 bg-primary border-b">
                <h2 class="text-xl font-bold text-white">Professional Information</h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <p class="text-gray-900">{{ $profile->user->name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <p class="text-gray-900">{{ $profile->user->email }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Modalities</label>
                        <p class="text-gray-900">{{ $profile->modalities ? implode(', ', $profile->modalities) : 'Not specified' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Years of Experience</label>
                        <p class="text-gray-900">{{ $profile->years_experience ? $profile->years_experience . ' years' : 'Not specified' }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Bio</label>
                        <p class="text-gray-900 whitespace-pre-line">{{ $profile->bio ?? 'No bio provided' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Languages</label>
                        <p class="text-gray-900">{{ $profile->languages ? implode(', ', array_map('ucfirst', $profile->languages)) : 'Not specified' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Hourly Rate</label>
                        <p class="text-gray-900">{{ $profile->hourly_rate ? $profile->currency . ' ' . number_format($profile->hourly_rate, 2) : 'Not specified' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Mode</label>
                        <p class="text-gray-900">{{ $profile->delivery_mode ? ucfirst($profile->delivery_mode->value) : 'Not specified' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Qualifications -->
        <div class="bg-white rounded-lg shadow-md mb-6">
            <div class="px-6 py-4 bg-primary border-b">
                <h2 class="text-xl font-bold text-white">Qualifications & Credentials</h2>
            </div>
            <div class="p-6">
                @if($profile->qualifications->isEmpty())
                    <p class="text-gray-600 text-center py-4">No qualifications submitted</p>
                @else
                    <div class="space-y-4">
                        @foreach($profile->qualifications as $qualification)
                        <div class="border rounded-lg p-4 hover:shadow-md transition-shadow">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-900">{{ $qualification->degree }}</h3>
                                    <p class="text-gray-700">{{ $qualification->institution }}</p>
                                    <p class="text-sm text-gray-600">{{ $qualification->field_of_study }}</p>
                                    <p class="text-sm text-gray-500">{{ $qualification->year_obtained }}</p>
                                </div>
                                @if($qualification->verification_document_path)
                                <a href="{{ Storage::url($qualification->verification_document_path) }}"
                                   target="_blank"
                                   class="ml-4 px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-dark transition-colors">
                                    View Document
                                </a>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Decision Forms -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Approve -->
            <div class="bg-white rounded-lg shadow-md">
                <div class="px-6 py-4 bg-green-600 border-b">
                    <h2 class="text-xl font-bold text-white">Approve Verification</h2>
                </div>
                <form action="{{ route('admin.verifications.approve', $profile) }}" method="POST" class="p-6">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Approval Notes (Optional)</label>
                        <textarea name="notes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Add any notes about this approval..."></textarea>
                    </div>

                    <button type="submit" class="w-full bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition-colors font-semibold">
                        ✓ Approve & Verify
                    </button>
                </form>
            </div>

            <!-- Reject -->
            <div class="bg-white rounded-lg shadow-md">
                <div class="px-6 py-4 bg-red-600 border-b">
                    <h2 class="text-xl font-bold text-white">Reject Verification</h2>
                </div>
                <form action="{{ route('admin.verifications.reject', $profile) }}" method="POST" class="p-6">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Rejection Reason (Required)</label>
                        <textarea name="notes" rows="3" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500" placeholder="Explain why this verification is being rejected..."></textarea>
                        <p class="text-xs text-gray-500 mt-1">This message will be sent to the professional.</p>
                    </div>

                    <button type="submit" class="w-full bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition-colors font-semibold">
                        ✗ Reject Verification
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
