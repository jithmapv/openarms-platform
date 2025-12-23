@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-3xl mx-auto">
            <!-- Header -->
            <div class="mb-8">
                <div class="flex items-center mb-4">
                    <a href="{{ route('resource-person.services.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Create New Service</h1>
                        <p class="text-gray-600 mt-1">Add a new service program for clients to book</p>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <div class="bg-white rounded-lg shadow-md p-8">
                <form action="{{ route('resource-person.services.store') }}" method="POST">
                    @csrf

                    <!-- Title -->
                    <div class="mb-6">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                            Service Title <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}"
                            @class([
                                'w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent',
                                'border-red-500' => $errors->has('title'),
                                'border-gray-300' => !$errors->has('title'),
                            ]) placeholder="e.g., Individual Counseling Session" required
                            data-testid="service-title">
                        @error('title')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Description <span class="text-red-500">*</span>
                        </label>
                        <textarea name="description" id="description" rows="5" @class([
                            'w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent',
                            'border-red-500' => $errors->has('description'),
                            'border-gray-300' => !$errors->has('description'),
                        ])
                            placeholder="Describe your service, what it includes, and what clients can expect..." required
                            data-testid="service-description">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-gray-500 text-sm mt-1">Provide a detailed description to help clients understand your
                            service</p>
                    </div>

                    <!-- Duration & Price -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="duration_minutes" class="block text-sm font-medium text-gray-700 mb-2">
                                Duration (minutes) <span class="text-red-500">*</span>
                            </label>
                            <select name="duration_minutes" id="duration_minutes" @class([
                                'w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent',
                                'border-red-500' => $errors->has('duration_minutes'),
                                'border-gray-300' => !$errors->has('duration_minutes'),
                            ]) required
                                data-testid="service-duration">
                                <option value="">Select duration</option>
                                <option value="15" {{ old('duration_minutes') == 15 ? 'selected' : '' }}>15 minutes
                                </option>
                                <option value="30" {{ old('duration_minutes') == 30 ? 'selected' : '' }}>30 minutes
                                </option>
                                <option value="45" {{ old('duration_minutes') == 45 ? 'selected' : '' }}>45 minutes
                                </option>
                                <option value="60" {{ old('duration_minutes') == 60 ? 'selected' : '' }}>1 hour</option>
                                <option value="90" {{ old('duration_minutes') == 90 ? 'selected' : '' }}>1.5 hours
                                </option>
                                <option value="120" {{ old('duration_minutes') == 120 ? 'selected' : '' }}>2 hours
                                </option>
                                <option value="180" {{ old('duration_minutes') == 180 ? 'selected' : '' }}>3 hours
                                </option>
                            </select>
                            @error('duration_minutes')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="price_per_session" class="block text-sm font-medium text-gray-700 mb-2">
                                Price per Session ($) <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-500">$</span>
                                <input type="number" name="price_per_session" id="price_per_session"
                                    value="{{ old('price_per_session') }}" step="0.01" min="0"
                                    @class([
                                        'w-full pl-8 pr-4 py-2 border rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent',
                                        'border-red-500' => $errors->has('price_per_session'),
                                        'border-gray-300' => !$errors->has('price_per_session'),
                                    ]) placeholder="0.00" required data-testid="service-rate">
                            </div>
                            @error('price_per_session')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Delivery Mode -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Delivery Mode <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <label @class([
                                'relative flex items-center p-4 border-2 rounded-lg cursor-pointer hover:bg-gray-50 transition has-[:checked]:border-primary has-[:checked]:bg-green-50',
                                'border-red-500' => $errors->has('delivery_mode'),
                                'border-gray-300' => !$errors->has('delivery_mode'),
                            ])>
                                <input type="radio" name="delivery_mode" value="online"
                                    {{ old('delivery_mode') == 'online' ? 'checked' : '' }} class="sr-only" required
                                    data-testid="service-mode-online">
                                <div class="flex items-center">
                                    <svg class="w-6 h-6 text-gray-400 mr-3" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    <span class="font-medium text-gray-900">Online</span>
                                </div>
                            </label>

                            <label @class([
                                'relative flex items-center p-4 border-2 rounded-lg cursor-pointer hover:bg-gray-50 transition has-[:checked]:border-primary has-[:checked]:bg-green-50',
                                'border-red-500' => $errors->has('delivery_mode'),
                                'border-gray-300' => !$errors->has('delivery_mode'),
                            ])>
                                <input type="radio" name="delivery_mode" value="in_person"
                                    {{ old('delivery_mode') == 'in_person' ? 'checked' : '' }} class="sr-only">
                                <div class="flex items-center">
                                    <svg class="w-6 h-6 text-gray-400 mr-3" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span class="font-medium text-gray-900">In-Person</span>
                                </div>
                            </label>

                            <label @class([
                                'relative flex items-center p-4 border-2 rounded-lg cursor-pointer hover:bg-gray-50 transition has-[:checked]:border-primary has-[:checked]:bg-green-50',
                                'border-red-500' => $errors->has('delivery_mode'),
                                'border-gray-300' => !$errors->has('delivery_mode'),
                            ])>
                                <input type="radio" name="delivery_mode" value="both"
                                    {{ old('delivery_mode') == 'both' ? 'checked' : '' }} class="sr-only">
                                <div class="flex items-center">
                                    <svg class="w-6 h-6 text-gray-400 mr-3" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                                    </svg>
                                    <span class="font-medium text-gray-900">Both</span>
                                </div>
                            </label>
                        </div>
                        @error('delivery_mode')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Active Status -->
                    <div class="mb-8">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="is_active" value="1"
                                {{ old('is_active', true) ? 'checked' : '' }}
                                class="w-5 h-5 text-primary rounded focus:ring-primary">
                            <span class="ml-3 text-sm font-medium text-gray-700">
                                Activate this service immediately
                            </span>
                        </label>
                        <p class="text-gray-500 text-sm mt-1 ml-8">Clients can book this service once it's active</p>
                    </div>

                    <!-- Actions -->
                    <div class="flex space-x-4">
                        <button type="submit"
                            class="flex-1 px-6 py-3 bg-primary hover:opacity-90 text-white rounded-lg font-medium transition"
                            data-testid="service-submit">
                            Create Service
                        </button>
                        <a href="{{ route('resource-person.services.index') }}"
                            class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-lg font-medium transition">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>

            <!-- Help Section -->
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h3 class="font-medium text-blue-900 mb-2 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Tips for Creating Services
                </h3>
                <ul class="text-blue-800 text-sm space-y-1 ml-7">
                    <li>• Use clear, descriptive titles that explain what the service is</li>
                    <li>• Include specific details about what's covered in each session</li>
                    <li>• Set competitive pricing based on your experience and market rates</li>
                    <li>• Choose appropriate session lengths based on service complexity</li>
                </ul>
            </div>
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

        .has-\[\:checked\]\:border-primary:has(:checked) {
            border-color: var(--primary);
        }

        .text-primary {
            color: var(--primary);
        }
    </style>
@endsection
