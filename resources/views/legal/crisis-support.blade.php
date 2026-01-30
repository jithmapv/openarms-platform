@extends('layouts.app')

@section('title', 'Crisis Support')

@section('content')
    <x-guest-navbar />

    <div class="min-h-screen bg-slate-50/60">
        <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
            <!-- Emergency Alert -->
            {{-- Header --}}
            <div class="mb-6">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-emerald-600">Support</p>
                <h1 class="mt-2 text-3xl sm:text-4xl font-semibold tracking-tight text-slate-900">Crisis support</h1>
                <p class="mt-2 max-w-3xl text-sm leading-6 text-slate-600">
                    If you are in danger or need immediate help, use the emergency options below. This page is informational
                    and not a substitute for professional care.
                </p>
            </div>

            <div class="rounded-2xl border border-red-200 bg-red-50 p-6 mb-8">
                <div class="flex items-start">
                    <svg class="w-8 h-8 mr-4 shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-red-900 mb-3">⚠️ THIS IS NOT AN
                            EMERGENCY SERVICE</h1>
                        <p class="text-base sm:text-lg font-semibold text-red-900 mb-2">
                            If you or someone you know is in immediate danger or experiencing a medical emergency:
                        </p>
                        <ul class="list-disc pl-6 space-y-2 text-sm sm:text-base text-red-800">
                            <li>Call your local emergency services (911 in the US, 999 in the UK, 112 in Europe)</li>
                            <li>Go to the nearest emergency room</li>
                            <li>Contact a crisis hotline immediately (numbers below)</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white shadow-sm p-6 sm:p-8">
                <h2 class="text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900 mb-6">Crisis Resources &
                    Hotlines</h2>

                <!-- National Suicide Prevention Lifeline (US) -->
                <div class="rounded-xl border border-blue-200 bg-blue-50 p-6 mb-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">🇺🇸 United States</h3>
                    <div class="space-y-3">
                        <div>
                            <p class="font-semibold text-gray-900">National Suicide Prevention Lifeline</p>
                            <p class="text-2xl font-bold text-blue-600">988</p>
                            <p class="text-sm text-gray-600">Available 24/7 | Free & Confidential</p>
                            <p class="text-sm text-gray-600">Or call: 1-800-273-8255</p>
                            <p class="text-sm text-gray-600">Text "HELLO" to 741741</p>
                        </div>
                        <div class="mt-4">
                            <p class="font-semibold text-gray-900">Veterans Crisis Line</p>
                            <p class="text-xl font-bold text-blue-600">1-800-273-8255 (Press 1)</p>
                            <p class="text-sm text-gray-600">Or text 838255</p>
                        </div>
                    </div>
                </div>

                <!-- International Hotlines -->
                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <!-- UK -->
                    <div class="border-l-4 border-green-500 bg-green-50 p-4">
                        <h3 class="text-lg font-bold text-gray-900 mb-2">🇬🇧 United Kingdom</h3>
                        <div>
                            <p class="font-semibold text-gray-900">Samaritans</p>
                            <p class="text-xl font-bold text-green-600">116 123</p>
                            <p class="text-sm text-gray-600">Email: jo@samaritans.org</p>
                        </div>
                    </div>

                    <!-- Canada -->
                    <div class="border-l-4 border-purple-500 bg-purple-50 p-4">
                        <h3 class="text-lg font-bold text-gray-900 mb-2">🇨🇦 Canada</h3>
                        <div>
                            <p class="font-semibold text-gray-900">Talk Suicide Canada</p>
                            <p class="text-xl font-bold text-purple-600">1-833-456-4566</p>
                            <p class="text-sm text-gray-600">Text 45645 (4pm-12am ET)</p>
                        </div>
                    </div>

                    <!-- Australia -->
                    <div class="border-l-4 border-yellow-500 bg-yellow-50 p-4">
                        <h3 class="text-lg font-bold text-gray-900 mb-2">🇦🇺 Australia</h3>
                        <div>
                            <p class="font-semibold text-gray-900">Lifeline Australia</p>
                            <p class="text-xl font-bold text-yellow-600">13 11 14</p>
                            <p class="text-sm text-gray-600">Text 0477 13 11 14</p>
                        </div>
                    </div>

                    <!-- Europe -->
                    <div class="border-l-4 border-indigo-500 bg-indigo-50 p-4">
                        <h3 class="text-lg font-bold text-gray-900 mb-2">🇪🇺 Europe</h3>
                        <div>
                            <p class="font-semibold text-gray-900">European Helpline</p>
                            <p class="text-xl font-bold text-indigo-600">116 123</p>
                            <p class="text-sm text-gray-600">Varies by country</p>
                        </div>
                    </div>
                </div>

                <!-- Additional Resources -->
                <div class="bg-gray-50 rounded-lg p-6 mb-6">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Specialized Support</h3>

                    <div class="space-y-4">
                        <div>
                            <h4 class="font-semibold text-gray-900">LGBTQ+ Crisis Support</h4>
                            <p class="text-gray-700">Trevor Project: <span class="font-bold">1-866-488-7386</span></p>
                            <p class="text-sm text-gray-600">Text "START" to 678-678</p>
                        </div>

                        <div>
                            <h4 class="font-semibold text-gray-900">Substance Abuse & Mental Health (SAMHSA)</h4>
                            <p class="text-gray-700">National Helpline: <span class="font-bold">1-800-662-4357</span></p>
                            <p class="text-sm text-gray-600">Available 24/7 | Treatment referrals</p>
                        </div>

                        <div>
                            <h4 class="font-semibold text-gray-900">Domestic Violence</h4>
                            <p class="text-gray-700">National Hotline: <span class="font-bold">1-800-799-7233</span></p>
                            <p class="text-sm text-gray-600">Text "START" to 88788</p>
                        </div>

                        <div>
                            <h4 class="font-semibold text-gray-900">Sexual Assault Hotline (RAINN)</h4>
                            <p class="text-gray-700">National Hotline: <span class="font-bold">1-800-656-4673</span></p>
                            <p class="text-sm text-gray-600">Online chat available</p>
                        </div>
                    </div>
                </div>

                <!-- What Our Platform Offers -->
                <div class="border-t pt-6">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">What Our Platform Offers</h3>
                    <p class="text-gray-700 mb-4">
                        Our platform connects you with licensed mental health professionals for:
                    </p>
                    <ul class="list-disc pl-6 text-gray-700 space-y-2 mb-4">
                        <li>Scheduled therapy sessions (not immediate crisis intervention)</li>
                        <li>Ongoing mental health support and counseling</li>
                        <li>Treatment for anxiety, depression, and other conditions</li>
                        <li>Professional guidance and coping strategies</li>
                    </ul>

                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mt-4">
                        <p class="text-blue-900 font-semibold mb-2">⏰ Response Time</p>
                        <p class="text-blue-800 text-sm">
                            Professionals typically respond within 24-48 hours for booking requests. This is not suitable
                            for urgent situations requiring immediate help.
                        </p>
                    </div>
                </div>

                <!-- When to Seek Emergency Help -->
                <div class="bg-red-50 border border-red-200 rounded-lg p-6 mt-6">
                    <h3 class="text-xl font-bold text-red-900 mb-4">⚠️ Seek Immediate Help If:</h3>
                    <ul class="list-disc pl-6 text-red-800 space-y-2">
                        <li>You have thoughts of harming yourself or others</li>
                        <li>You have a specific plan to harm yourself</li>
                        <li>You're experiencing severe panic or anxiety attacks</li>
                        <li>You're hearing voices or experiencing delusions</li>
                        <li>You're in an abusive situation</li>
                        <li>You've recently experienced severe trauma</li>
                    </ul>
                    <p class="text-red-900 font-bold mt-4">
                        → Call emergency services or a crisis hotline immediately
                    </p>
                </div>

                <!-- Additional Help -->
                <div class="mt-8 text-center">
                    <p class="text-gray-700 mb-4">
                        For more international crisis resources, visit:
                    </p>
                    <a href="https://findahelpline.com/" target="_blank" class="text-primary hover:underline font-semibold">
                        FindAHelpline.com - International Crisis Services
                    </a>
                </div>
            </div>

            <div class="mt-8 text-center space-x-4">
                <a href="{{ route('home') }}" class="btn btn-secondary">Back to Home</a>
                <a href="{{ route('search.professionals') }}" class="btn btn-primary">Find a Professional</a>
            </div>
        </div>
    </div>
@endsection
