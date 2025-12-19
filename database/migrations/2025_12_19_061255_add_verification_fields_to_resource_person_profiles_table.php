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
        Schema::table('resource_person_profiles', function (Blueprint $table) {
            // Skip 'bio' and 'verification_status' as they already exist in the original migration
            $table->date('date_of_birth')->nullable()->after('bio');
            $table->string('profile_photo_path')->nullable()->after('date_of_birth');
            $table->string('country')->nullable()->after('profile_photo_path');
            $table->string('city')->nullable()->after('country');
            $table->string('timezone')->default('Asia/Colombo')->after('city');
            $table->string('street_address')->nullable()->after('timezone');
            $table->string('postal_code')->nullable()->after('street_address');
            $table->boolean('profile_complete')->default(false)->after('postal_code');
            $table->integer('verification_score')->default(0)->after('verification_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('resource_person_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'date_of_birth',
                'profile_photo_path',
                'country',
                'city',
                'timezone',
                'street_address',
                'postal_code',
                'profile_complete',
                'verification_score'
            ]);
        });
    }
};
