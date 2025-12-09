@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900">About Our Platform</h1>
        <p class="mt-4 text-lg text-gray-600">Connecting individuals with qualified mental health professionals for accessible, confidential, and quality care.</p>
    </div>

    <div class="prose max-w-none">
        <div class="bg-white rounded-lg shadow-sm p-8 mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Our Mission</h2>
            <p class="text-gray-700 leading-relaxed">
                We believe everyone deserves access to quality mental health support. Our platform bridges the gap between individuals seeking help and qualified mental health professionals, making it easier than ever to find the right support for your needs.
            </p>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-8 mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">How We're Different</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <div class="text-4xl mb-3">✓</div>
                    <h3 class="text-lg font-semibold mb-2">Verified Professionals</h3>
                    <p class="text-gray-600">All resource persons are verified by our admin team to ensure qualifications and credentials.</p>
                </div>
                <div>
                    <div class="text-4xl mb-3">🔒</div>
                    <h3 class="text-lg font-semibold mb-2">Secure & Private</h3>
                    <p class="text-gray-600">Your data is encrypted and protected. We never share your information without consent.</p>
                </div>
                <div>
                    <div class="text-4xl mb-3">💻</div>
                    <h3 class="text-lg font-semibold mb-2">Flexible Sessions</h3>
                    <p class="text-gray-600">Choose between online video sessions or in-person appointments based on your preference.</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Our Values</h2>
            <ul class="space-y-3 text-gray-700">
                <li class="flex items-start">
                    <span class="text-blue-600 mr-2">•</span>
                    <span><strong>Accessibility:</strong> Making mental health support available to everyone</span>
                </li>
                <li class="flex items-start">
                    <span class="text-blue-600 mr-2">•</span>
                    <span><strong>Quality:</strong> Maintaining high standards for professional credentials</span>
                </li>
                <li class="flex items-start">
                    <span class="text-blue-600 mr-2">•</span>
                    <span><strong>Privacy:</strong> Protecting your confidentiality at every step</span>
                </li>
                <li class="flex items-start">
                    <span class="text-blue-600 mr-2">•</span>
                    <span><strong>Support:</strong> Being there when you need help most</span>
                </li>
            </ul>
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('search.professionals') }}" class="px-8 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 inline-block text-lg">
                Find a Professional
            </a>
        </div>
    </div>
</div>
@endsection
