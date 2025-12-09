@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8 text-center">
        <h1 class="text-4xl font-bold text-gray-900">How It Works</h1>
        <p class="mt-4 text-lg text-gray-600">Getting started is simple. Follow these steps to begin your journey.</p>
    </div>

    <div class="space-y-8">
        <!-- Step 1 -->
        <div class="bg-white rounded-lg shadow-sm p-8">
            <div class="flex items-start gap-6">
                <div class="flex-shrink-0 w-16 h-16 bg-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-bold">
                    1
                </div>
                <div class="flex-1">
                    <h2 class="text-2xl font-bold text-gray-900 mb-3">Create Your Account</h2>
                    <p class="text-gray-700 mb-4">Sign up with your email and complete your profile. Tell us about your preferences and what you're looking for in a mental health professional.</p>
                    <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-800 font-medium">Create Account →</a>
                </div>
            </div>
        </div>

        <!-- Step 2 -->
        <div class="bg-white rounded-lg shadow-sm p-8">
            <div class="flex items-start gap-6">
                <div class="flex-shrink-0 w-16 h-16 bg-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-bold">
                    2
                </div>
                <div class="flex-1">
                    <h2 class="text-2xl font-bold text-gray-900 mb-3">Find the Right Professional</h2>
                    <p class="text-gray-700 mb-4">Browse our verified mental health professionals. Filter by expertise, availability, and session type (online or in-person). Read reviews from other patients to make an informed choice.</p>
                    <a href="{{ route('search.professionals') }}" class="text-blue-600 hover:text-blue-800 font-medium">Search Professionals →</a>
                </div>
            </div>
        </div>

        <!-- Step 3 -->
        <div class="bg-white rounded-lg shadow-sm p-8">
            <div class="flex items-start gap-6">
                <div class="flex-shrink-0 w-16 h-16 bg-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-bold">
                    3
                </div>
                <div class="flex-1">
                    <h2 class="text-2xl font-bold text-gray-900 mb-3">Book Your Session</h2>
                    <p class="text-gray-700 mb-4">Select a convenient time slot and choose your preferred session mode. Complete secure payment through our platform. You'll receive instant confirmation and booking details via email.</p>
                </div>
            </div>
        </div>

        <!-- Step 4 -->
        <div class="bg-white rounded-lg shadow-sm p-8">
            <div class="flex items-start gap-6">
                <div class="flex-shrink-0 w-16 h-16 bg-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-bold">
                    4
                </div>
                <div class="flex-1">
                    <h2 class="text-2xl font-bold text-gray-900 mb-3">Attend Your Session</h2>
                    <p class="text-gray-700 mb-4">For online sessions, you'll receive a Google Meet link before your appointment. For in-person sessions, you'll get the location details. Your professional will be ready to support you.</p>
                </div>
            </div>
        </div>

        <!-- Step 5 -->
        <div class="bg-white rounded-lg shadow-sm p-8">
            <div class="flex items-start gap-6">
                <div class="flex-shrink-0 w-16 h-16 bg-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-bold">
                    5
                </div>
                <div class="flex-1">
                    <h2 class="text-2xl font-bold text-gray-900 mb-3">Continue Your Journey</h2>
                    <p class="text-gray-700 mb-4">After your session, you can leave a review, book follow-up appointments, or explore other professionals. We're here to support your ongoing mental health journey.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-12 bg-blue-50 rounded-lg p-8 text-center">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Need Help?</h2>
        <p class="text-gray-700 mb-6">If you're in crisis or need immediate support, please visit our crisis support page for emergency resources.</p>
        <a href="{{ route('crisis-support') }}" class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 inline-block">
            Crisis Support Resources
        </a>
    </div>
</div>
@endsection
