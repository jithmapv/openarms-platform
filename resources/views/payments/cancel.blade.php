@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-16">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-md p-8 text-center">
            <!-- Cancel Icon -->
            <div class="mb-6">
                <svg class="w-20 h-20 text-yellow-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>

            <h1 class="text-3xl font-bold text-gray-900 mb-4">Payment Cancelled</h1>
            <p class="text-lg text-gray-600 mb-6">
                Your payment was cancelled and no charges were made to your account.
            </p>

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-3">What Happened?</h2>
                <p class="text-gray-700 mb-4">
                    You cancelled the payment process before it was completed. Your booking is still pending and requires payment to be confirmed.
                </p>
                <p class="text-sm text-gray-600">
                    If you experienced any issues during checkout, please contact our support team for assistance.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('patient.bookings.index') }}" class="btn btn-primary">
                    Back to My Bookings
                </a>
                <a href="{{ route('search.professionals') }}" class="btn btn-secondary">
                    Find Another Professional
                </a>
            </div>

            <p class="text-sm text-gray-500 mt-6">
                Need help? <a href="mailto:support@consultancy.com" class="text-primary hover:underline">Contact Support</a>
            </p>
        </div>
    </div>
</div>
@endsection
