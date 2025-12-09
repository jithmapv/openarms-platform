<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('google_calendar_event_id')->nullable()->after('reschedule_reason');
            $table->text('google_meet_link')->nullable()->after('google_calendar_event_id');
            $table->timestamp('meet_link_generated_at')->nullable()->after('google_meet_link');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['google_calendar_event_id', 'google_meet_link', 'meet_link_generated_at']);
        });
    }
};
