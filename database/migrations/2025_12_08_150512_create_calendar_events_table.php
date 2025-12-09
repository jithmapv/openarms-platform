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
        Schema::create('calendar_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->onDelete('cascade');
            $table->string('calendar_event_id'); // Google Calendar event ID
            $table->text('meet_join_url')->nullable();
            $table->string('conference_id')->nullable();
            $table->string('status')->default('pending'); // pending, created, failed
            $table->json('error_details')->nullable();
            $table->timestamps();

            $table->unique('booking_id');
            $table->index('calendar_event_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calendar_events');
    }
};
