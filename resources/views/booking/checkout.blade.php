@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50/60">
  <div class="mx-auto max-w-7xl px-4 py-8 lg:py-10 sm:px-6 lg:px-8">
    {{-- Header --}}
    <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <p class="text-xs font-medium uppercase tracking-[0.18em] text-emerald-600">Checkout</p>
        <h1 class="mt-1 text-3xl font-semibold tracking-tight text-slate-900">Complete your booking</h1>
        <p class="mt-1 text-sm text-slate-600">Review details and pay securely to confirm your session.</p>
      </div>

      <div class="flex items-center gap-2">
        <span class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-medium text-slate-700 shadow-sm">
          <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
          Secure payment
        </span>
      </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
      {{-- Left: Summary --}}
      <div class="lg:col-span-7">
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
          <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
            <h2 class="text-base font-semibold text-slate-900">Booking summary</h2>
            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
              {{ $booking->serviceProgram->duration_minutes }} min
            </span>
          </div>

          <div class="px-6 py-5">
            <dl class="divide-y divide-slate-100">
              <div class="flex items-start justify-between gap-6 py-3">
                <dt class="text-sm text-slate-600">Service</dt>
                <dd class="text-right text-sm font-medium text-slate-900">
                  {{ $booking->serviceProgram->title }}
                </dd>
              </div>

              <div class="flex items-start justify-between gap-6 py-3">
                <dt class="text-sm text-slate-600">Professional</dt>
                <dd class="text-right text-sm font-medium text-slate-900">
                  {{ $booking->resourcePerson->name }}
                </dd>
              </div>

              <div class="flex items-start justify-between gap-6 py-3">
                <dt class="text-sm text-slate-600">Date & time</dt>
                <dd class="text-right text-sm font-medium text-slate-900">
                  {{ $booking->scheduled_at->format('M d, Y \a\t g:i A') }}
                </dd>
              </div>

              <div class="flex items-start justify-between gap-6 py-3">
                <dt class="text-sm text-slate-600">Delivery mode</dt>
                <dd class="text-right">
                  <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                    {{ str_replace('_', ' ', $booking->serviceProgram->delivery_mode->value ?? $booking->serviceProgram->delivery_mode) }}
                  </span>
                </dd>
              </div>
            </dl>

            <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-4">
              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-slate-700">Total amount</span>
                <span class="text-2xl font-semibold tracking-tight text-emerald-700">
                  ${{ number_format($booking->serviceProgram->price, 2) }}
                </span>
              </div>
              <p class="mt-1 text-xs text-slate-500">You will be charged once you confirm payment.</p>
            </div>
          </div>
        </div>

        {{-- Cancellation policy --}}
        <div class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-5">
          <div class="flex items-start gap-3">
            <div class="mt-0.5 inline-flex h-9 w-9 items-center justify-center rounded-xl bg-amber-100">
              <svg class="h-5 w-5 text-amber-700" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 9v2m0 4h.01M10.29 3.86l-7.1 12.3A2 2 0 004.92 19h14.16a2 2 0 001.73-2.84l-7.1-12.3a2 2 0 00-3.42 0z"/>
              </svg>
            </div>

            <div class="flex-1">
              <h3 class="text-sm font-semibold text-amber-900">Cancellation policy</h3>
              <ul class="mt-2 space-y-1 text-sm text-amber-900/90">
                <li>• Free cancellation up to <span class="font-semibold">24 hours</span> before your session</li>
                <li>• Cancellations within 24 hours are <span class="font-semibold">non-refundable</span></li>
                <li>• Refunds are processed within <span class="font-semibold">5–7 business days</span></li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      {{-- Right: Payment --}}
      <div class="lg:col-span-5">
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
          <div class="border-b border-slate-100 px-6 py-4">
            <h2 class="text-base font-semibold text-slate-900">Payment</h2>
            <p class="mt-1 text-sm text-slate-600">Card details are securely processed by Stripe.</p>
          </div>

          <div class="px-6 py-5">
            <div class="mb-4 flex items-center gap-2 text-xs text-slate-500">
              <svg class="h-4 w-4 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 11V7a4 4 0 10-8 0v4m1 10h6a2 2 0 002-2v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2z"/>
              </svg>
              <span>Encrypted • PCI compliant • No card data stored on our servers</span>
            </div>

            {{-- Stripe --}}
            <div id="payment-form" class="space-y-4">
              <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Card information</label>
                <div id="card-element"
                     class="rounded-xl border border-slate-200 bg-white p-3 shadow-sm focus-within:ring-2 focus-within:ring-emerald-500">
                  {{-- Stripe injects input here --}}
                </div>
                <p id="card-errors" class="mt-2 text-sm text-rose-600"></p>
              </div>

              <button id="submit-payment"
                      class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white
                             shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500
                             disabled:cursor-not-allowed disabled:opacity-50">
                <span id="button-text">Pay ${{ number_format($booking->serviceProgram->price, 2) }}</span>
                <span id="spinner" class="hidden">Processing…</span>
              </button>

              <p class="text-center text-xs text-slate-500">
                By paying, you agree to the platform’s booking and cancellation policy.
              </p>
            </div>
          </div>
        </div>

        {{-- Optional: Help box --}}
        <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
          <h3 class="text-sm font-semibold text-slate-900">Need help?</h3>
          <p class="mt-1 text-sm text-slate-600">
            If your payment fails, try another card or refresh and retry. You won’t be charged unless the payment succeeds.
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://js.stripe.com/v3/"></script>
<script>
  const stripe = Stripe(@json(config('services.stripe.key')));
  const elements = stripe.elements();

  const cardElement = elements.create('card', {
    style: {
      base: {
        fontSize: '16px',
        color: '#0f172a',
        fontFamily: '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif',
        '::placeholder': { color: '#94a3b8' }
      },
      invalid: { color: '#e11d48', iconColor: '#e11d48' }
    }
  });

  cardElement.mount('#card-element');

  cardElement.on('change', function (event) {
    const displayError = document.getElementById('card-errors');
    displayError.textContent = event.error ? event.error.message : '';
  });

  const submitButton = document.getElementById('submit-payment');

  submitButton.addEventListener('click', async function (e) {
    e.preventDefault();
    setLoading(true);

    try {
      const response = await fetch(@json(route('payment.create-intent', $booking)), {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': @json(csrf_token()),
        }
      });

      const data = await response.json();
      if (!response.ok || data.error) {
        showError(data.error || 'Unable to start payment. Please try again.');
        setLoading(false);
        return;
      }

      const { error: stripeError, paymentIntent } = await stripe.confirmCardPayment(data.clientSecret, {
        payment_method: {
          card: cardElement,
          billing_details: {
            name: @json(auth()->user()->name),
            email: @json(auth()->user()->email),
          }
        }
      });

      if (stripeError) {
        showError(stripeError.message);
        setLoading(false);
        return;
      }

      if (paymentIntent?.status === 'succeeded') {
        window.location.href = @json(route('patient.bookings.show', $booking));
      } else {
        showError('Payment could not be completed. Please try again.');
        setLoading(false);
      }
    } catch (err) {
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
    document.getElementById('card-errors').textContent = message;
  }
</script>
@endsection
