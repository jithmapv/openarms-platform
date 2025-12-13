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
            $table->boolean('can_prescribe')->default(false)->after('delivery_mode');
            $table->string('license_number')->nullable()->after('can_prescribe');
            $table->string('clinic_name')->nullable()->after('license_number');
            $table->string('signature_path')->nullable()->after('clinic_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('resource_person_profiles', function (Blueprint $table) {
            $table->dropColumn(['can_prescribe', 'license_number', 'clinic_name', 'signature_path']);
        });
    }
};
