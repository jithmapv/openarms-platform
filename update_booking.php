<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$booking = App\Models\Booking::find(1);

if ($booking) {
    $booking->update([
        'google_meet_link' => 'https://meet.google.com/abc-demo-xyz',
        'meet_link_generated_at' => now(),
    ]);

    echo "✓ Updated Booking #1 with Google Meet link\n";
    echo "Link: {$booking->google_meet_link}\n";
} else {
    echo "Booking #1 not found\n";
}
