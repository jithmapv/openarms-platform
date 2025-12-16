@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="mb-8">
        <a href="{{ route('reports.index') }}" class="text-blue-600 hover:text-blue-800 mb-4 inline-block">
            ← Back to My Reports
        </a>
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Report #{{ $report->id }}</h1>
    </div>

    <!-- Status Badge -->
    <div class="mb-6">
        @php
            $statusColors = [
                'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
                'investigating' => 'bg-blue-100 text-blue-800 border-blue-300',
                'resolved' => 'bg-green-100 text-green-800 border-green-300',
                'dismissed' => 'bg-gray-100 text-gray-800 border-gray-300',
            ];
            $statusColor = $statusColors[$report->status] ?? 'bg-gray-100 text-gray-800';
        @endphp
        <span class="inline-flex items-center px-4 py-2 border rounded-full text-sm font-semibold {{ $statusColor }}">
            {{ ucfirst($report->status) }}
        </span>
    </div>

    <!-- Report Details -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
        <div class="p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Report Details</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Report Type</label>
                    <p class="text-gray-900">{{ ucfirst(str_replace('_', ' ', $report->report_type)) }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Submitted On</label>
                    <p class="text-gray-900">{{ $report->created_at->format('F j, Y \a\t g:i A') }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Reported User</label>
                    <p class="text-gray-900">{{ $report->reportedUser->name }}</p>
                </div>

                @if($report->resolved_at)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ $report->status === 'resolved' ? 'Resolved' : 'Updated' }} On</label>
                    <p class="text-gray-900">{{ $report->resolved_at->format('F j, Y \a\t g:i A') }}</p>
                </div>
                @endif
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Your Description</label>
                <p class="text-gray-900 bg-gray-50 p-4 rounded-lg">{{ $report->description }}</p>
            </div>
        </div>
    </div>

    <!-- Status Updates -->
    @if($report->status === 'pending')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-blue-700">
                    Your report is being reviewed by our moderation team. You will receive a notification once it has been processed.
                </p>
            </div>
        </div>
    </div>
    @elseif($report->status === 'investigating')
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-yellow-700">
                    Your report is currently under investigation by our team. We'll notify you of the outcome soon.
                </p>
            </div>
        </div>
    </div>
    @elseif($report->status === 'resolved')
    <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-green-700">
                    Thank you for your report. Our team has reviewed it and taken appropriate action.
                </p>
            </div>
        </div>
    </div>
    @elseif($report->status === 'dismissed')
    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-6">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-gray-700">
                    After reviewing your report, our team determined that no action was required at this time.
                </p>
            </div>
        </div>
    </div>
    @endif

    @if($report->resolution_notes && ($report->status === 'resolved' || $report->status === 'dismissed'))
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Admin Response</h2>
            <p class="text-gray-700">{{ $report->resolution_notes }}</p>
        </div>
    </div>
    @endif
</div>
@endsection
