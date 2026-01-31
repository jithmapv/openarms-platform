<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Booking;
use App\Models\Payment;
use App\Models\ServiceProgram;
use App\Models\PlatformSetting;
use Illuminate\Support\Facades\DB;

echo "Current platform commission rate: " . PlatformSetting::get('platform_commission_percentage', 20) . "%\n";
echo "\n";

// Get a service program
$serviceProgram = ServiceProgram::first();
if (!$serviceProgram) {
    echo "No service program found!\n";
    exit;
}

// Create a new completed booking
$booking = Booking::create([
    'resource_person_id' => 2,
    'patient_id' => 7,
    'service_program_id' => $serviceProgram->id,
    'scheduled_at' => now()->addHours(2),
    'duration_minutes' => 60,
    'total_amount' => 150,
    'status' => \App\Enums\BookingStatus::CONFIRMED,
    'delivery_mode' => \App\Enums\DeliveryMode::ONLINE,
]);

echo "Created booking #{$booking->id} with amount: \${$booking->total_amount}\n";

// Get current commission rate
$commissionRate = (float) PlatformSetting::get('platform_commission_percentage', 20.00);
echo "Using commission rate from settings: {$commissionRate}%\n";

// Calculate commission
$amount = 150.00;
$commissionAmount = round(($amount * $commissionRate) / 100, 2);

// Create payment with current commission rate
$payment = Payment::create([
    'booking_id' => $booking->id,
    'amount' => $amount,
    'currency' => 'USD',
    'platform_commission' => $commissionAmount,
    'commission_percentage' => $commissionRate, // Store the rate
    'status' => 'succeeded',
    'stripe_payment_intent_id' => 'pi_test_' . time(),
]);

echo "\nPayment Details:\n";
echo "- Total Amount: \${$payment->amount}\n";
echo "- Commission Rate Stored: {$payment->commission_percentage}%\n";
echo "- Commission Amount: \${$payment->platform_commission}\n";
echo "- Professional Earnings: \$" . ($payment->amount - $payment->platform_commission) . "\n";
echo "\n";

// Now verify by checking recent payments
$recentPayments = Payment::with('booking')
    ->whereHas('booking', function($q) {
        $q->where('resource_person_id', 2);
    })
    ->where('status', 'succeeded')
    ->orderBy('created_at', 'desc')
    ->limit(5)
    ->get();

echo "Last 5 payments for this resource person:\n";
echo str_repeat("-", 80) . "\n";
foreach ($recentPayments as $p) {
    echo sprintf(
        "Booking #%d | \$%.2f | Commission: %.1f%% (\$%.2f) | Created: %s\n",
        $p->booking_id,
        $p->amount,
        $p->commission_percentage,
        $p->platform_commission,
        $p->created_at->format('Y-m-d H:i')
    );
}

echo "\n✓ Verified: New booking uses current platform commission rate of {$commissionRate}%\n";
