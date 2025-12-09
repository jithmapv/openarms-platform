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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('type'); // 'booking_confirmed', 'payment_success', 'meet_link_ready', etc.
            $table->string('title');
            $table->text('message');
            $table->string('action_url')->nullable(); // Link to relevant page
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            // Index for fetching user notifications
            $table->index(['user_id', 'read_at', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
