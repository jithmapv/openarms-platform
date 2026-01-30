<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Booking;
use App\Enums\BookingStatus;

echo "\n=== Checking Booking #1 ===\n\n";

$booking = Booking::find(1);

if ($booking) {
    echo "Booking ID: {$booking->id}\n";
    echo "Status: {$booking->status->value}\n";
    echo "Scheduled: {$booking->scheduled_at}\n";
    echo "Has Meet Link: " . ($booking->google_meet_link ? 'YES' : 'NO') . "\n";
    if ($booking->google_meet_link) {
        echo "Meet Link: {$booking->google_meet_link}\n";
        echo "Generated: " . ($booking->meet_link_generated_at ? $booking->meet_link_generated_at->diffForHumans() : 'N/A') . "\n";
    }
} else {
    echo "Booking #1 not found\n";
}

echo "\n=== Resource Person Dashboard Stats ===\n\n";

// Get all resource persons
$resourcePersons = User::where('role', \App\Enums\UserRole::RESOURCE_PERSON)->get();

foreach ($resourcePersons as $rp) {
    echo "Professional: {$rp->name}\n";
    echo "  Email: {$rp->email}\n";

    $pending = Booking::where('resource_person_id', $rp->id)
        ->where('status', BookingStatus::PENDING)
        ->count();

    $confirmed = Booking::where('resource_person_id', $rp->id)
        ->where('status', BookingStatus::CONFIRMED)
        ->count();

    $upcoming = Booking::where('resource_person_id', $rp->id)
        ->whereIn('status', [BookingStatus::CONFIRMED])
        ->where('scheduled_at', '>', now())
        ->count();

    $totalServices = \App\Models\ServiceProgram::where('resource_person_id', $rp->id)
        ->where('is_active', true)
        ->count();

    echo "  Pending Bookings: {$pending}\n";
    echo "  Total Confirmed: {$confirmed}\n";
    echo "  Upcoming Sessions: {$upcoming}\n";
    echo "  Active Services: {$totalServices}\n";
    echo str_repeat('-', 70) . "\n";
}

echo "\n=== Bookings with Google Meet Links ===\n\n";

$bookings = Booking::with(['patient', 'resourcePerson'])
    ->whereNotNull('google_meet_link')
    ->get();

if ($bookings->isEmpty()) {
    echo "No bookings with Google Meet links found.\n";
} else {
    foreach ($bookings as $booking) {
        echo "ID: {$booking->id}\n";
        echo "Status: {$booking->status->value}\n";
        echo "Patient: {$booking->patient->name}\n";
        echo "Professional: {$booking->resourcePerson->name}\n";
        echo "Scheduled: {$booking->scheduled_at->format('Y-m-d H:i')}\n";
        echo "Meet Link: {$booking->google_meet_link}\n";
        echo "Generated: " . ($booking->meet_link_generated_at ? $booking->meet_link_generated_at->diffForHumans() : 'N/A') . "\n";
        echo str_repeat('-', 70) . "\n";
    }

    echo "\nTotal: {$bookings->count()} bookings with Meet links\n";
}

echo "\n=== All Confirmed Bookings ===\n\n";

$confirmed = Booking::with(['patient', 'resourcePerson'])
    ->where('status', \App\Enums\BookingStatus::CONFIRMED)
    ->get();

foreach ($confirmed as $booking) {
    echo "ID: {$booking->id} | Patient: {$booking->patient->name} | ";
    echo "Has Meet Link: " . ($booking->google_meet_link ? 'YES' : 'NO') . "\n";
}

echo "\nTotal confirmed: {$confirmed->count()}\n\n";

$bookings = Booking::where('patient_id', $user->id)->with('serviceProgram')->get();

foreach ($bookings as $booking) {
    echo "Booking #{$booking->id}:\n";
    echo "  Status: {$booking->status->value}\n";
    echo "  Scheduled: {$booking->scheduled_at}\n";
    echo "  Is Future: " . ($booking->scheduled_at->isFuture() ? 'YES' : 'NO') . "\n";
    echo "  Service: {$booking->serviceProgram->title}\n\n";
}
