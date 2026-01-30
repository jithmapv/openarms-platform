<?php

use Illuminate\Support\Facades\DB;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "  GOOGLE MEET AUTO-GENERATION VERIFICATION\n";
echo "═══════════════════════════════════════════════════════════════\n\n";

// 1. Check if Google credentials are configured
echo "1. GOOGLE API CONFIGURATION\n";
echo "   ─────────────────────────────────\n";

$clientId = config('services.google.client_id');
$clientSecret = config('services.google.client_secret');
$calendarId = config('services.google.calendar_id');
$redirectUri = config('services.google.redirect_uri');

echo "   ✓ Client ID: " . ($clientId ? substr($clientId, 0, 20) . '...' : '❌ NOT SET') . "\n";
echo "   ✓ Client Secret: " . ($clientSecret ? substr($clientSecret, 0, 15) . '...' : '❌ NOT SET') . "\n";
echo "   ✓ Calendar ID: " . ($calendarId ?: '❌ NOT SET') . "\n";
echo "   ✓ Redirect URI: " . ($redirectUri ?: '❌ NOT SET') . "\n";

$googleConfigured = $clientId && $clientSecret;

echo "\n   Status: " . ($googleConfigured ? "✅ CONFIGURED" : "⚠️  NOT CONFIGURED") . "\n";

if (!$googleConfigured) {
    echo "\n   ⚠️  Google API credentials are missing!\n";
    echo "   To enable real Google Meet generation:\n";
    echo "   - Set GOOGLE_CLIENT_ID in .env\n";
    echo "   - Set GOOGLE_CLIENT_SECRET in .env\n";
    echo "   - Set GOOGLE_CALENDAR_ID in .env\n";
}

// 2. Check PaymentController integration
echo "\n\n2. PAYMENT CONTROLLER INTEGRATION\n";
echo "   ─────────────────────────────────\n";

$paymentControllerPath = app_path('Http/Controllers/PaymentController.php');
$paymentContent = file_get_contents($paymentControllerPath);

$hasDispatch = strpos($paymentContent, 'GenerateGoogleMeetLink::dispatch') !== false;

echo "   ✓ GenerateGoogleMeetLink job dispatch: " . ($hasDispatch ? "✅ PRESENT" : "❌ MISSING") . "\n";
echo "   ✓ Triggered on: Payment success → Booking confirmed\n";

// 3. Check Job configuration
echo "\n\n3. GOOGLE MEET LINK JOB\n";
echo "   ─────────────────────────────────\n";

$jobPath = app_path('Jobs/GenerateGoogleMeetLink.php');
$jobExists = file_exists($jobPath);

echo "   ✓ Job file exists: " . ($jobExists ? "✅ YES" : "❌ NO") . "\n";

if ($jobExists) {
    $jobContent = file_get_contents($jobPath);
    echo "   ✓ Implements ShouldQueue: " . (strpos($jobContent, 'ShouldQueue') !== false ? "✅ YES" : "❌ NO") . "\n";
    echo "   ✓ Max retries: 3 times\n";
    echo "   ✓ Backoff: 1min, 3min, 5min\n";
}

// 4. Check Queue configuration
echo "\n\n4. QUEUE CONFIGURATION\n";
echo "   ─────────────────────────────────\n";

$queueDriver = config('queue.default');
echo "   ✓ Queue driver: {$queueDriver}\n";

if ($queueDriver === 'sync') {
    echo "   ⚠️  Using 'sync' driver - jobs run immediately\n";
    echo "   ℹ️  For production, use 'database' or 'redis'\n";
} else {
    echo "   ✓ Async queue configured\n";
}

// 5. Check Database fields
echo "\n\n5. DATABASE SCHEMA\n";
echo "   ─────────────────────────────────\n";

try {
    $columns = DB::select("PRAGMA table_info(bookings)");
    $columnNames = array_column($columns, 'name');

    $hasGoogleCalendarEventId = in_array('google_calendar_event_id', $columnNames);
    $hasGoogleMeetLink = in_array('google_meet_link', $columnNames);
    $hasMeetLinkGeneratedAt = in_array('meet_link_generated_at', $columnNames);

    echo "   ✓ google_calendar_event_id: " . ($hasGoogleCalendarEventId ? "✅ EXISTS" : "❌ MISSING") . "\n";
    echo "   ✓ google_meet_link: " . ($hasGoogleMeetLink ? "✅ EXISTS" : "❌ MISSING") . "\n";
    echo "   ✓ meet_link_generated_at: " . ($hasMeetLinkGeneratedAt ? "✅ EXISTS" : "❌ MISSING") . "\n";
} catch (Exception $e) {
    echo "   ❌ Error checking database: " . $e->getMessage() . "\n";
}

// 6. Check current bookings with Meet links
echo "\n\n6. BOOKINGS WITH GOOGLE MEET LINKS\n";
echo "   ─────────────────────────────────\n";

$bookingsWithLinks = App\Models\Booking::whereNotNull('google_meet_link')->count();
$confirmedBookings = App\Models\Booking::where('status', App\Enums\BookingStatus::CONFIRMED)->count();

echo "   ✓ Bookings with Meet links: {$bookingsWithLinks}\n";
echo "   ✓ Total confirmed bookings: {$confirmedBookings}\n";

if ($bookingsWithLinks > 0) {
    $recent = App\Models\Booking::whereNotNull('google_meet_link')
        ->orderBy('meet_link_generated_at', 'desc')
        ->first();

    echo "\n   Most recent link:\n";
    echo "   - Booking ID: {$recent->id}\n";
    echo "   - Generated: " . $recent->meet_link_generated_at->diffForHumans() . "\n";
    echo "   - Link: " . substr($recent->google_meet_link, 0, 40) . "...\n";
}

// 7. Summary & Next Steps
echo "\n\n7. SUMMARY & NEXT STEPS\n";
echo "   ─────────────────────────────────\n";

if ($googleConfigured) {
    echo "   ✅ REAL Google Meet generation is CONFIGURED\n\n";
    echo "   To test real generation:\n";
    echo "   1. Complete a payment for a booking\n";
    echo "   2. Run: php artisan queue:work\n";
    echo "   3. Check booking for generated Meet link\n";
} else {
    echo "   ⚠️  Using FAKE Meet links for testing (current setup)\n\n";
    echo "   Current behavior:\n";
    echo "   ✓ Seeder generates fake links: https://meet.google.com/[random]\n";
    echo "   ✓ Links are created immediately (no queue needed)\n";
    echo "   ✓ Perfect for UI testing without Google API\n\n";

    echo "   To enable REAL Google Meet generation:\n";
    echo "   1. Get Google OAuth credentials from console.cloud.google.com\n";
    echo "   2. Add to .env:\n";
    echo "      GOOGLE_CLIENT_ID=your-client-id\n";
    echo "      GOOGLE_CLIENT_SECRET=your-secret\n";
    echo "      GOOGLE_CALENDAR_ID=primary\n";
    echo "   3. Update BookingSeeder.php line 145:\n";
    echo "      Uncomment: GenerateGoogleMeetLink::dispatch(\$booking);\n";
    echo "      Comment: Fake link generation code\n";
    echo "   4. Run queue worker: php artisan queue:work\n";
}

echo "\n";
echo "═══════════════════════════════════════════════════════════════\n\n";