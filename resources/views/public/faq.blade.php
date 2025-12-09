@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900">Frequently Asked Questions</h1>
        <p class="mt-4 text-lg text-gray-600">Find answers to common questions about our platform.</p>
    </div>

    <div class="space-y-6">
        <!-- Booking & Scheduling -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">How do I book a session?</h3>
            <p class="text-gray-700">Browse our professionals, select a service, choose an available time slot, and complete payment. You'll receive instant confirmation via email.</p>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Can I reschedule my appointment?</h3>
            <p class="text-gray-700">Yes! You can reschedule appointments at least 24 hours before the scheduled time through your bookings dashboard.</p>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">What is your cancellation policy?</h3>
            <p class="text-gray-700">Cancellations made 24+ hours before your appointment receive a full refund. Cancellations within 24 hours are non-refundable.</p>
        </div>

        <!-- Payments -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">What payment methods do you accept?</h3>
            <p class="text-gray-700">We accept all major credit and debit cards through our secure Stripe payment gateway.</p>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">How do refunds work?</h3>
            <p class="text-gray-700">Refunds for eligible cancellations are processed within 5-10 business days to your original payment method.</p>
        </div>

        <!-- Sessions -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">How do online sessions work?</h3>
            <p class="text-gray-700">Online sessions use Google Meet. You'll receive a link before your appointment. Just click to join at your scheduled time.</p>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Can I choose between online and in-person sessions?</h3>
            <p class="text-gray-700">Yes! Each professional specifies their available delivery modes. You can filter by online-only, in-person, or both.</p>
        </div>

        <!-- Privacy & Security -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Is my information confidential?</h3>
            <p class="text-gray-700">Absolutely. We use industry-standard encryption and never share your personal information without your explicit consent. Read our <a href="{{ route('privacy') }}" class="text-blue-600 hover:text-blue-800">Privacy Policy</a> for details.</p>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Are all professionals verified?</h3>
            <p class="text-gray-700">Yes! Every mental health professional goes through our verification process where we review credentials, licenses, and certifications.</p>
        </div>

        <!-- Technical -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">What if I have technical issues during an online session?</h3>
            <p class="text-gray-700">Contact your professional through our messaging system. If the session couldn't proceed due to technical issues on our end, we'll help arrange a rescheduled session at no extra cost.</p>
        </div>

        <!-- For Professionals -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">I'm a mental health professional. How can I join?</h3>
            <p class="text-gray-700">Register as a Resource Person during signup. You'll need to provide your credentials for verification. Once approved, you can create service offerings and start accepting bookings.</p>
        </div>

        <!-- Crisis Support -->
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-red-500">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">What if I'm in crisis?</h3>
            <p class="text-gray-700 mb-3">Our platform is NOT for emergency situations. If you're experiencing a mental health crisis, please contact emergency services or use the crisis hotlines on our <a href="{{ route('crisis-support') }}" class="text-red-600 hover:text-red-800 font-medium">Crisis Support page</a>.</p>
            <a href="{{ route('crisis-support') }}" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 inline-block text-sm">
                Get Immediate Help
            </a>
        </div>
    </div>

    <div class="mt-12 bg-gray-50 rounded-lg p-8 text-center">
        <h2 class="text-xl font-bold text-gray-900 mb-3">Still have questions?</h2>
        <p class="text-gray-700 mb-6">We're here to help. Contact us at support@mentalhealth.com</p>
        <a href="{{ route('search.professionals') }}" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 inline-block">
            Get Started
        </a>
    </div>
</div>
@endsection
