@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Complete Your Booking</h1>

        <div class="bg-white rounded-lg shadow-md p-8 mb-6">
            <!-- Booking Summary -->
            <h2 class="text-xl font-bold text-gray-900 mb-6">Booking Summary</h2>

            <div class="space-y-4 mb-6">
                <div class="flex justify-between">
                    <span class="text-gray-600">Service</span>
                    <span class="font-medium text-gray-900">{{ $booking->serviceProgram->title }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Professional</span>
                    <span class="font-medium text-gray-900">{{ $booking->resourcePerson->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Date & Time</span>
                    <span class="font-medium text-gray-900">{{ $booking->scheduled_at->format('M d, Y \a\t g:i A') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Duration</span>
                    <span class="font-medium text-gray-900">{{ $booking->serviceProgram->duration_minutes }} minutes</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Delivery Mode</span>
                    <span class="font-medium text-gray-900 capitalize">{{ str_replace('_', ' ', $booking->serviceProgram->delivery_mode->value ?? $booking->serviceProgram->delivery_mode) }}</span>
                </div>
            </div>

            <div class="border-t pt-4">
                <div class="flex justify-between items-center mb-6">
                    <span class="text-lg font-semibold text-gray-900">Total Amount</span>
                    <span class="text-2xl font-bold text-primary">${{ number_format($booking->serviceProgram->price, 2) }}</span>
                </div>

                <!-- Payment Form -->
                <div id="payment-form">
                    <div id="card-element" class="p-4 border border-gray-300 rounded-lg mb-4">
                        <!-- Stripe card element will be inserted here -->
                    </div>
                    <div id="card-errors" class="text-red-500 text-sm mb-4"></div>

                    <button id="submit-payment"
                            class="w-full px-6 py-3 bg-primary hover:opacity-90 text-white rounded-lg font-medium transition disabled:opacity-50 disabled:cursor-not-allowed">
                        <span id="button-text">Pay ${{ number_format($booking->serviceProgram->price, 2) }}</span>
                        <span id="spinner" class="hidden">Processing...</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Cancellation Policy -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
            <h3 class="font-semibold text-yellow-900 mb-2 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                Cancellation Policy
            </h3>
            <ul class="text-yellow-800 text-sm space-y-1 ml-7">
                <li>• Free cancellation up to 24 hours before your session</li>
                <li>• Cancellations within 24 hours are non-refundable</li>
                <li>• Refunds are processed within 5-7 business days</li>
            </ul>
        </div>
    </div>
</div>

<script src="https://js.stripe.com/v3/"></script>
<script>
// Initialize Stripe (you'll need to add your publishable key)
const stripe = Stripe('{{ config("services.stripe.key") }}');
const elements = stripe.elements();

// Create card element
const cardElement = elements.create('card', {
    style: {
        base: {
            fontSize: '16px',
            color: '#32325d',
            fontFamily: '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif',
            '::placeholder': {
                color: '#aab7c4'
            }
        },
        invalid: {
            color: '#fa755a',
            iconColor: '#fa755a'
        }
    }
});

cardElement.mount('#card-element');

// Handle real-time validation errors
cardElement.on('change', function(event) {
    const displayError = document.getElementById('card-errors');
    if (event.error) {
        displayError.textContent = event.error.message;
    } else {
        displayError.textContent = '';
    }
});

// Handle form submission
const form = document.getElementById('payment-form');
const submitButton = document.getElementById('submit-payment');

submitButton.addEventListener('click', async function(e) {
    e.preventDefault();
    setLoading(true);

    try {
        // Create payment intent on server
        const response = await fetch('{{ route("payment.create-intent", $booking) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });

        const { clientSecret, error } = await response.json();

        if (error) {
            showError(error);
            setLoading(false);
            return;
        }

        // Confirm payment with Stripe
        const { error: stripeError, paymentIntent } = await stripe.confirmCardPayment(clientSecret, {
            payment_method: {
                card: cardElement,
                billing_details: {
                    name: '{{ auth()->user()->name }}',
                    email: '{{ auth()->user()->email }}'
                }
            }
        });

        if (stripeError) {
            showError(stripeError.message);
            setLoading(false);
        } else if (paymentIntent.status === 'succeeded') {
            // Payment successful - redirect to booking page
            window.location.href = '{{ route("patient.bookings.show", $booking) }}';
        }
    } catch (error) {
        showError('An unexpected error occurred. Please try again.');
        setLoading(false);
    }
});

function setLoading(isLoading) {
    submitButton.disabled = isLoading;
    document.getElementById('button-text').classList.toggle('hidden', isLoading);
    document.getElementById('spinner').classList.toggle('hidden', !isLoading);
}

function showError(message) {
    const errorDiv = document.getElementById('card-errors');
    errorDiv.textContent = message;
}
</script>

<style>
:root {
    --primary: #3FC787;
}
.bg-primary { background-color: var(--primary); }
.text-primary { color: var(--primary); }
</style>
@endsection
