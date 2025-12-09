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
        Schema::create('service_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resource_person_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->integer('duration_minutes'); // session duration
            $table->decimal('price', 10, 2);
            $table->string('currency', 3)->default('USD');
            $table->string('delivery_mode'); // online, in_person, both
            $table->integer('package_sessions')->nullable(); // null = single session, >1 = package
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('resource_person_id');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_programs');
    }
};
