<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Booking;

$user = User::where('email', 'john.doe@example.com')->first();

if (!$user) {
    echo "John Doe user not found!\n";
    exit;
}

echo "John Doe ID: {$user->id}\n";
echo "Total Bookings: " . Booking::where('patient_id', $user->id)->count() . "\n\n";

$bookings = Booking::where('patient_id', $user->id)->with('serviceProgram')->get();

foreach ($bookings as $booking) {
    echo "Booking #{$booking->id}:\n";
    echo "  Status: {$booking->status->value}\n";
    echo "  Scheduled: {$booking->scheduled_at}\n";
    echo "  Is Future: " . ($booking->scheduled_at->isFuture() ? 'YES' : 'NO') . "\n";
    echo "  Service: {$booking->serviceProgram->title}\n\n";
}
