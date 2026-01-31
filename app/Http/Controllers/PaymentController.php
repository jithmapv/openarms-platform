<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Jobs\GenerateGoogleMeetLink;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\PlatformSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Stripe\Exception\ApiErrorException;
use Stripe\PaymentIntent;
use Stripe\Stripe;
use Stripe\Webhook;
use Illuminate\Support\Facades\Auth;


class PaymentController extends Controller
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    /**
     * Create payment intent for booking
     *
     * @param Booking $booking
     * @return \Illuminate\Http\JsonResponse
     */
    public function createPaymentIntent(Booking $booking)
    {
        try {
            // Verify booking belongs to authenticated user
            if ($booking->patient_id !== Auth::id()) {

                return response()->json(['error' => 'Unauthorized'], 403);
            }

            // Verify booking is still pending
            if ($booking->status !== BookingStatus::PENDING) {
                return response()->json(['error' => 'Booking already processed'], 400);
            }

            // Load relationships
            $booking->load(['serviceProgram', 'resourcePerson']);

            /** @var float $amount */
            $amount = $booking->serviceProgram->price;

            // Get current platform commission rate from settings
            $commissionPercentage = (float) PlatformSetting::get('platform_commission_percentage', 20.00);
            $commission = ($amount * $commissionPercentage) / 100;

            // Create PaymentIntent and payment record in transaction
            $clientSecret = DB::transaction(function () use ($booking, $amount, $commission, $commissionPercentage) {
                // Create Stripe PaymentIntent
                $paymentIntent = PaymentIntent::create([
                    'amount' => round($amount * 100), // Convert to cents
                    'currency' => 'usd',
                    'metadata' => [
                        'booking_id' => $booking->id,
                        'patient_id' => $booking->patient_id,
                        'resource_person_id' => $booking->resource_person_id,
                        'service_id' => $booking->service_program_id,
                    ],
                    'description' => "Booking for {$booking->serviceProgram->title} with {$booking->resourcePerson->name}",
                ]);

                // Create payment record
                Payment::create([
                    'booking_id' => $booking->id,
                    'stripe_payment_intent_id' => $paymentIntent->id,
                    'amount' => $amount,
                    'currency' => 'USD',
                    'platform_commission' => $commission,
                    'commission_percentage' => $commissionPercentage,
                    'status' => 'pending',
                    'stripe_metadata' => $paymentIntent->toArray(),
                ]);

                return $paymentIntent->client_secret;
            });

            return response()->json([
                'clientSecret' => $clientSecret,
            ]);
        } catch (ApiErrorException $e) {
            Log::error('Stripe PaymentIntent creation failed', [
                'booking_id' => $booking->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json(['error' => 'Payment setup failed. Please try again.'], 500);
        }
    }

    /**
     * Handle Stripe webhook events
     */
    public function webhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $webhookSecret = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $webhookSecret);
        } catch (\UnexpectedValueException $e) {
            // Invalid payload
            Log::error('Stripe webhook invalid payload', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Invalid payload'], 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            // Invalid signature
            Log::error('Stripe webhook invalid signature', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        // Handle the event
        switch ($event->type) {
            case 'payment_intent.succeeded':
                $this->handlePaymentSucceeded($event->data->object);
                break;

            case 'payment_intent.payment_failed':
                $this->handlePaymentFailed($event->data->object);
                break;

            default:
                Log::info('Unhandled Stripe webhook event', ['type' => $event->type]);
        }

        return response()->json(['status' => 'success']);
    }

    /**
     * Handle successful payment
     */
    private function handlePaymentSucceeded($paymentIntent)
    {
        // Stripe sends PaymentIntent as object, access properties directly
        $paymentIntentId = is_object($paymentIntent) ? $paymentIntent->id : $paymentIntent['id'];

        $payment = Payment::where('stripe_payment_intent_id', $paymentIntentId)->first();

        if (!$payment) {
            Log::error('Payment not found for PaymentIntent', ['payment_intent_id' => $paymentIntentId]);
            return;
        }

        // Convert PaymentIntent to array for storage
        $metadata = is_object($paymentIntent) ? json_decode(json_encode($paymentIntent), true) : $paymentIntent;

        // Update payment status
        $payment->update([
            'status' => 'completed',
            'paid_at' => now(),
            'stripe_metadata' => $metadata,
        ]);

        // Update booking status to confirmed
        $booking = $payment->booking;
        $booking->update(['status' => BookingStatus::CONFIRMED]);

        // Dispatch job to generate Google Meet link
        GenerateGoogleMeetLink::dispatch($booking);

        // TODO: Send confirmation email to patient and resource person

        Log::info('Payment succeeded and booking confirmed', [
            'booking_id' => $booking->id,
            'payment_id' => $payment->id,
        ]);
    }

    /**
     * Handle failed payment
     */
    private function handlePaymentFailed($paymentIntent)
    {
        // Stripe sends PaymentIntent as object, access properties directly
        $paymentIntentId = is_object($paymentIntent) ? $paymentIntent->id : $paymentIntent['id'];

        $payment = Payment::where('stripe_payment_intent_id', $paymentIntentId)->first();

        if (!$payment) {
            return;
        }

        // Convert PaymentIntent to array for storage
        $metadata = is_object($paymentIntent) ? json_decode(json_encode($paymentIntent), true) : $paymentIntent;

        $payment->update([
            'status' => 'failed',
            'stripe_metadata' => $metadata,
        ]);

        Log::warning('Payment failed', [
            'booking_id' => $payment->booking_id,
            'payment_id' => $payment->id,
        ]);

        // TODO: Notify patient of payment failure
    }
}
