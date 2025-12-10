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
        Schema::table('reviews', function (Blueprint $table) {
            // Drop old columns
            $table->dropColumn([
                'is_published',
                'unpublished_at',
                'unpublished_by',
                'unpublish_reason'
            ]);

            // Add new status column
            $table->string('status')->default('published')->after('comment');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            // Drop new column
            $table->dropColumn('status');

            // Restore old columns
            $table->boolean('is_published')->default(true);
            $table->timestamp('unpublished_at')->nullable();
            $table->foreignId('unpublished_by')->nullable()->constrained('users');
            $table->text('unpublish_reason')->nullable();
        });
    }
};
