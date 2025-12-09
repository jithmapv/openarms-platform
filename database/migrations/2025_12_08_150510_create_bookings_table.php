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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('resource_person_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('service_program_id')->constrained()->onDelete('cascade');
            $table->timestamp('scheduled_at');
            $table->string('status')->default('pending'); // pending, confirmed, completed, cancelled, no_show
            $table->text('patient_notes')->nullable();
            $table->text('resource_person_notes')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancelled_by')->nullable(); // patient, resource_person, admin
            $table->text('cancellation_reason')->nullable();
            $table->timestamp('rescheduled_from')->nullable();
            $table->text('reschedule_reason')->nullable();
            $table->timestamps();

            $table->index(['patient_id', 'status']);
            $table->index(['resource_person_id', 'status']);
            $table->index('scheduled_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
