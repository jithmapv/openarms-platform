@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Report Details</h1>
                <p class="text-gray-600 mt-2">Report #{{ $report->id }}</p>
            </div>
            <a href="{{ route('admin.reports.index') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition">
                Back to Reports
            </a>
        </div>

        <!-- Success Message -->
        @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
        @endif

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

        <!-- Report Information -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
            <div class="p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Report Information</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Report Type</label>
                        <p class="text-gray-900">{{ ucfirst(str_replace('_', ' ', $report->report_type)) }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Reported At</label>
                        <p class="text-gray-900">{{ $report->created_at->format('F j, Y \a\t g:i A') }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Reporter</label>
                        <p class="text-gray-900">{{ $report->reporter->name }}</p>
                        <p class="text-sm text-gray-600">{{ $report->reporter->email }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Reported User</label>
                        <p class="text-gray-900">{{ $report->reportedUser->name }}</p>
                        <p class="text-sm text-gray-600">{{ $report->reportedUser->email }}</p>
                    </div>

                    @if($report->booking_id)
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Related Booking</label>
                        <a href="{{ route('admin.bookings.show', $report->booking_id) }}" class="text-blue-600 hover:underline">
                            Booking #{{ $report->booking_id }} - View Details →
                        </a>
                    </div>
                    @endif

                    @if($report->target_type && $report->target_id)
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Reported Content</label>
                        <p class="text-gray-900">
                            {{ class_basename($report->target_type) }} #{{ $report->target_id }}
                        </p>
                    </div>
                    @endif
                </div>

                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <p class="text-gray-900 bg-gray-50 p-4 rounded-lg">{{ $report->description }}</p>
                </div>
            </div>
        </div>

        <!-- Resolution Information (if resolved) -->
        @if($report->status === 'resolved' && $report->resolution_notes)
        <div class="bg-green-50 border border-green-200 rounded-lg overflow-hidden mb-6">
            <div class="p-6">
                <h2 class="text-xl font-bold text-green-900 mb-4">Resolution Details</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-green-700 mb-1">Resolved At</label>
                        <p class="text-green-900">{{ $report->resolved_at?->format('F j, Y \a\t g:i A') }}</p>
                    </div>

                    @if($report->assignedTo)
                    <div>
                        <label class="block text-sm font-medium text-green-700 mb-1">Resolved By</label>
                        <p class="text-green-900">{{ $report->assignedTo->name }}</p>
                    </div>
                    @endif
                </div>

                <div>
                    <label class="block text-sm font-medium text-green-700 mb-1">Resolution Notes</label>
                    <p class="text-green-900 bg-white p-4 rounded-lg">{{ $report->resolution_notes }}</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Content Context (if target exists) -->
        @if($report->target)
        <div class="bg-blue-50 border border-blue-200 rounded-lg overflow-hidden mb-6">
            <div class="p-6">
                <h2 class="text-xl font-bold text-blue-900 mb-4">Reported Content</h2>

                @if($report->target_type === 'App\\Models\\Review')
                    <div class="bg-white p-4 rounded-lg">
                        <p class="text-sm text-gray-600 mb-2">Review by {{ $report->target->patient->name }}</p>
                        <div class="flex items-center gap-2 mb-2">
                            <x-rating-stars :rating="$report->target->rating" :size="4" />
                        </div>
                        <p class="text-gray-900">{{ $report->target->comment }}</p>
                    </div>
                @elseif($report->target_type === 'App\\Models\\User')
                    <div class="bg-white p-4 rounded-lg">
                        <p class="font-semibold text-gray-900">{{ $report->target->name }}</p>
                        <p class="text-sm text-gray-600">{{ $report->target->email }}</p>
                        <p class="text-sm text-gray-600">Role: {{ ucfirst($report->target->role->value) }}</p>
                        <a href="{{ route('admin.users.show', $report->target) }}" class="text-blue-600 hover:underline text-sm mt-2 inline-block">
                            View Full Profile →
                        </a>
                    </div>
                @elseif($report->target_type === 'App\\Models\\Message')
                    <div class="bg-white p-4 rounded-lg">
                        <p class="text-sm text-gray-600 mb-2">Message from {{ $report->target->sender->name }}</p>
                        <p class="text-gray-900">{{ $report->target->content }}</p>
                    </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Moderation Actions (Quick Actions) -->
        @if($report->status === 'pending' && $report->target)
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg overflow-hidden mb-6">
            <div class="p-6">
                <h2 class="text-xl font-bold text-yellow-900 mb-4">Quick Moderation Actions</h2>

                <div class="space-y-3">
                    @if($report->target_type === 'App\\Models\\Review')
                        <div class="flex gap-3">
                            <form action="{{ route('admin.reviews.hide', $report->target_id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white rounded-lg text-sm transition"
                                        onclick="return confirm('Hide this review from public view?')">
                                    Hide Review
                                </button>
                            </form>
                            <form action="{{ route('admin.reviews.destroy', $report->target_id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm transition"
                                        onclick="return confirm('Permanently delete this review?')">
                                    Delete Review
                                </button>
                            </form>
                        </div>
                    @endif

                    <div class="pt-3 border-t border-yellow-300">
                        <p class="text-sm font-medium text-yellow-900 mb-2">User Actions:</p>
                        <div class="flex gap-3">
                            <a href="{{ route('admin.users.show', $report->reported_user_id) }}"
                               class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm transition">
                                View User Profile
                            </a>
                            <form action="{{ route('admin.users.toggleStatus', $report->reported_user_id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg text-sm transition"
                                        onclick="return confirm('Toggle user status (suspend/activate)?')">
                                    {{ $report->reportedUser->status === 'active' ? 'Suspend User' : 'Activate User' }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Actions -->
        @if($report->status === 'pending')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <!-- Resolve Report -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Resolve Report</h2>

                    <form action="{{ route('admin.reports.resolve', $report) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="mb-4">
                            <label for="resolution_notes" class="block text-sm font-medium text-gray-700 mb-2">
                                Resolution Notes <span class="text-red-500">*</span>
                            </label>
                            <textarea
                                id="resolution_notes"
                                name="resolution_notes"
                                rows="3"
                                @class([
                                    'w-full px-4 py-2 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent',
                                    'border border-red-500' => $errors->has('resolution_notes'),
                                    'border border-gray-300' => ! $errors->has('resolution_notes'),
                                ])
                                placeholder="Describe the action taken..."
                                required
                            >{{ old('resolution_notes') }}</textarea>
                            @error('resolution_notes')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="w-full px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg font-semibold transition">
                            Mark as Resolved
                        </button>
                    </form>
                </div>
            </div>

            <!-- Dismiss Report -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Dismiss Report</h2>

                    <form action="{{ route('admin.reports.dismiss', $report) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="mb-4">
                            <label for="dismissal_reason" class="block text-sm font-medium text-gray-700 mb-2">
                                Reason for Dismissal
                            </label>
                            <textarea
                                id="dismissal_reason"
                                name="dismissal_reason"
                                rows="3"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-500 focus:border-transparent"
                                placeholder="Optional: Explain why this report is being dismissed..."
                            >{{ old('dismissal_reason') }}</textarea>
                        </div>

                        <button type="submit" class="w-full px-6 py-3 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-semibold transition"
                                onclick="return confirm('Dismiss this report as false/invalid?')">
                            Dismiss Report
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<style>
:root {
    --primary: #3FC787;
    --color-2: #39AC9F;
    --color-3: #3DB5A9;
    --color-4: #28C1A3;
    --color-5: #3DC7AE;
}

.bg-primary {
    background-color: var(--primary);
}

.focus\:ring-primary:focus {
    --tw-ring-color: var(--primary);
}
</style>
@endsection
