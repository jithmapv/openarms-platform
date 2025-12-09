@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Verification Queue</h1>
            <p class="text-gray-600 mt-2">Review and approve resource person credentials</p>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-6">
            {{ session('error') }}
        </div>
        @endif

        @if($profiles->isEmpty())
        <!-- Empty State -->
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No pending verifications</h3>
            <p class="text-gray-600">All resource person profiles have been reviewed</p>
        </div>
        @else
        <!-- Verification Queue -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 bg-primary border-b">
                <h2 class="text-xl font-bold text-white">Pending Verifications ({{ $profiles->total() }})</h2>
            </div>

            <div class="divide-y divide-gray-200">
                @foreach($profiles as $profile)
                <div class="p-6 hover:bg-gray-50 transition">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <!-- User Info -->
                            <div class="flex items-start space-x-4 mb-4">
                                <div class="shrink-0">
                                    <div class="w-16 h-16 bg-linear-to-br from-primary to-color-2 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                                        {{ substr($profile->user->name, 0, 1) }}
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-xl font-semibold text-gray-900">{{ $profile->user->name }}</h3>
                                    <p class="text-sm text-gray-600">{{ $profile->user->email }}</p>
                                    <p class="text-sm text-gray-500 mt-1">Submitted {{ $profile->created_at->diffForHumans() }}</p>
                                </div>
                            </div>

                            <!-- Professional Details -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                @if($profile->professional_title)
                                <div>
                                    <p class="text-xs text-gray-500 uppercase">Professional Title</p>
                                    <p class="text-sm text-gray-900 font-medium mt-1">{{ $profile->professional_title }}</p>
                                </div>
                                @endif

                                @if($profile->years_of_experience)
                                <div>
                                    <p class="text-xs text-gray-500 uppercase">Experience</p>
                                    <p class="text-sm text-gray-900 font-medium mt-1">{{ $profile->years_of_experience }} years</p>
                                </div>
                                @endif

                                @if($profile->specializations)
                                <div class="md:col-span-2">
                                    <p class="text-xs text-gray-500 uppercase mb-2">Specializations</p>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach(json_decode($profile->specializations, true) ?? [] as $specialization)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                            {{ $specialization }}
                                        </span>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            </div>

                            <!-- Qualifications -->
                            @if($profile->qualifications->isNotEmpty())
                            <div class="mb-4">
                                <p class="text-xs text-gray-500 uppercase mb-2">Qualifications</p>
                                <div class="space-y-2">
                                    @foreach($profile->qualifications as $qualification)
                                    <div class="p-3 bg-gray-50 rounded-lg">
                                        <p class="text-sm font-medium text-gray-900">{{ $qualification->degree }} - {{ $qualification->institution }}</p>
                                        <p class="text-xs text-gray-600 mt-1">{{ $qualification->year_obtained }}</p>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @endif

                            <!-- Bio -->
                            @if($profile->bio)
                            <div class="p-3 bg-gray-50 rounded-lg">
                                <p class="text-xs text-gray-500 uppercase mb-1">Bio</p>
                                <p class="text-sm text-gray-900">{{ Str::limit($profile->bio, 200) }}</p>
                            </div>
                            @endif
                        </div>

                        <!-- Actions -->
                        <div class="ml-6 flex flex-col space-y-2">
                            <a href="{{ route('admin.verifications.show', $profile) }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-lg text-sm font-medium text-center transition">
                                View Details
                            </a>
                            <form action="{{ route('admin.verifications.approve', $profile) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg text-sm font-medium transition">
                                    Approve
                                </button>
                            </form>
                            <form action="{{ route('admin.verifications.reject', $profile) }}" method="POST" onsubmit="return confirm('Are you sure you want to reject this verification?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg text-sm font-medium transition">
                                    Reject
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($profiles->hasPages())
            <div class="px-6 py-4 bg-gray-50 border-t">
                {{ $profiles->links() }}
            </div>
            @endif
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

.from-primary {
    --tw-gradient-from: var(--primary);
}

.to-color-2 {
    --tw-gradient-to: var(--color-2);
}
</style>
@endsection
