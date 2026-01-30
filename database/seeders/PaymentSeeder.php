<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Payment;
use App\Enums\BookingStatus;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get completed and confirmed bookings that need payments
        $bookings = Booking::whereIn('status', [BookingStatus::COMPLETED, BookingStatus::CONFIRMED])
            ->whereDoesntHave('payment')
            ->with('serviceProgram')
            ->get();

        if ($bookings->isEmpty()) {
            $this->command->warn('No bookings found to create payments for.');
            return;
        }

        $platformCommissionRate = 0.15; // 15% platform commission
        $paymentsCreated = 0;

        foreach ($bookings as $booking) {
            if (!$booking->serviceProgram) {
                continue;
            }

            $amount = $booking->serviceProgram->price;
            $platformCommission = $amount * $platformCommissionRate;

            // Create payment with succeeded status
            $payment = Payment::create([
                'booking_id' => $booking->id,
                'stripe_payment_intent_id' => 'pi_test_' . uniqid(),
                'amount' => $amount,
                'currency' => $booking->serviceProgram->currency ?? 'USD',
                'platform_commission' => $platformCommission,
                'commission_percentage' => $platformCommissionRate * 100,
                'status' => 'succeeded',
                'paid_at' => $booking->status === BookingStatus::COMPLETED
                    ? $booking->scheduled_at->subHours(1)
                    : now()->subHours(2),
                'stripe_metadata' => [
                    'booking_id' => $booking->id,
                    'patient_email' => $booking->patient->email,
                    'professional_name' => $booking->resourcePerson->name,
                    'service_title' => $booking->serviceProgram->title,
                ],
            ]);

            $paymentsCreated++;

            $this->command->info("✓ Created payment for Booking #{$booking->id} - Amount: {$payment->currency} {$payment->amount}");
        }

        $this->command->info("Created {$paymentsCreated} payments successfully.");
    }
}
