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
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->onDelete('cascade');
            $table->foreignId('patient_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('resource_person_id')->constrained('users')->onDelete('cascade');
            $table->string('prescription_code')->unique();
            $table->string('verification_code')->unique();
            $table->json('data')->comment('Structured data: diagnosis, notes, follow-up instructions');
            $table->string('pdf_path')->nullable();
            $table->enum('status', ['issued', 'revoked', 'expired'])->default('issued');
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->index(['prescription_code', 'verification_code']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
};
