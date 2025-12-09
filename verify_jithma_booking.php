<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$jithma = App\Models\User::where('name', 'Jithma Hasara Pilana Vithanage')->first();

if (!$jithma) {
    echo "User not found!\n";
    exit(1);
}

$bookings = App\Models\Booking::with(['resourcePerson', 'serviceProgram'])
    ->where('patient_id', $jithma->id)
    ->get();

echo "Bookings for {$jithma->name} ({$jithma->email}):\n";
echo "Total bookings: " . $bookings->count() . "\n\n";

foreach ($bookings as $booking) {
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "Booking ID: {$booking->id}\n";
    echo "Therapist: {$booking->resourcePerson->name}\n";
    echo "Service: {$booking->serviceProgram->title}\n";
    echo "Price: \${$booking->serviceProgram->price}\n";
    echo "Scheduled: {$booking->scheduled_at->format('l, F j, Y \a\t g:i A')}\n";
    echo "Status: {$booking->status->value}\n";
    echo "Notes: {$booking->patient_notes}\n";
    if ($booking->google_meet_link) {
        echo "Google Meet: {$booking->google_meet_link}\n";
    }
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
}
