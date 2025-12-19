<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update any 'pending' values to 'pending_profile' for consistency
        // This allows the new system to work while keeping backward compatibility
        DB::table('resource_person_profiles')
            ->where('verification_status', 'pending')
            ->update(['verification_status' => 'pending_profile']);

        // Optional: Update any null values
        DB::table('resource_person_profiles')
            ->whereNull('verification_status')
            ->update(['verification_status' => 'pending_profile']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to 'pending' if needed
        DB::table('resource_person_profiles')
            ->where('verification_status', 'pending_profile')
            ->update(['verification_status' => 'pending']);
    }
};
