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
        Schema::create('platform_feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('role'); // patient, resource_person
            $table->string('category'); // bug, feature, compliment, other
            $table->unsignedTinyInteger('rating')->nullable(); // 1-5 platform rating
            $table->text('message');
            $table->string('status')->default('new'); // new, in_review, resolved
            $table->timestamps();

            $table->index('user_id');
            $table->index('category');
            $table->index('status');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('platform_feedback');
    }
};
