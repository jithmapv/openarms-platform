@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">My Certificates</h1>

    <div class="mb-6">
        <a href="{{ route('resource-person.certificates.create') }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 inline-block">
            Upload New Certificate
        </a>
    </div>

    <div class="space-y-4">
        @forelse($certificates as $certificate)
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $certificate->title }}</h3>
                        <p class="text-sm text-gray-600 mt-1">{{ $certificate->issuing_organization }}</p>

                        @if($certificate->credential_id)
                            <p class="text-sm text-gray-500 mt-1">ID: {{ $certificate->credential_id }}</p>
                        @endif

                        <div class="mt-2 flex gap-4 text-sm text-gray-600">
                            @if($certificate->issue_date)
                                <span>Issued: {{ $certificate->issue_date->format('M Y') }}</span>
                            @endif
                            @if($certificate->expiry_date)
                                <span>Expires: {{ $certificate->expiry_date->format('M Y') }}</span>
                                @if($certificate->isExpired())
                                    <span class="text-red-600 font-medium">EXPIRED</span>
                                @endif
                            @endif
                        </div>

                        <div class="mt-3">
                            <span @class([
                                'px-3 py-1 text-xs font-medium rounded-full',
                                'bg-yellow-100 text-yellow-800' => $certificate->verification_status === 'pending',
                                'bg-green-100 text-green-800' => $certificate->verification_status === 'verified',
                                'bg-red-100 text-red-800' => $certificate->verification_status === 'rejected',
                            ])>
                                {{ ucfirst($certificate->verification_status) }}
                            </span>
                        </div>

                        @if($certificate->verification_notes)
                            <div class="mt-3 p-3 bg-gray-50 rounded text-sm text-gray-700">
                                <strong>Admin Notes:</strong> {{ $certificate->verification_notes }}
                            </div>
                        @endif
                    </div>

                    <div class="ml-6">
                        <form method="POST" action="{{ route('resource-person.certificates.destroy', $certificate) }}" onsubmit="return confirm('Are you sure you want to delete this certificate?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-lg shadow-sm p-12 text-center text-gray-500">
                <p class="mb-4">No certificates uploaded yet.</p>
                <a href="{{ route('resource-person.certificates.create') }}" class="text-blue-600 hover:text-blue-800">
                    Upload your first certificate
                </a>
            </div>
        @endforelse
    </div>
</div>
@endsection
