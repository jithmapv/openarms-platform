<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('platform_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // 'commission_rate', 'cancellation_hours', etc.
            $table->text('value'); // JSON or string value
            $table->string('type')->default('string'); // 'string', 'integer', 'decimal', 'json', 'boolean'
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Insert default settings
        DB::table('platform_settings')->insert([
            [
                'key' => 'commission_rate',
                'value' => '0.15',
                'type' => 'decimal',
                'description' => 'Platform commission rate (0.15 = 15%)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'cancellation_hours',
                'value' => '24',
                'type' => 'integer',
                'description' => 'Minimum hours before booking to allow cancellation',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'reschedule_hours',
                'value' => '24',
                'type' => 'integer',
                'description' => 'Minimum hours before booking to allow rescheduling',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('platform_settings');
    }
};
