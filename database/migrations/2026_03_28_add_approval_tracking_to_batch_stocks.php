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
        Schema::table('batch_stocks', function (Blueprint $table) {
            // Add approval tracking columns
            $table->tinyInteger('approval_status')->default(0)->after('status'); // 0 = pending, 1 = approved, 2 = rejected
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete()->after('approval_status');
            $table->timestamp('approved_at')->nullable()->after('approved_by');
            $table->foreignId('purchase_id')->nullable()->constrained()->nullOnDelete()->after('approved_at');
            
            // Add index for faster queries
            $table->index('approval_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('batch_stocks', function (Blueprint $table) {
            // Drop foreign keys first
            if (Schema::hasColumn('batch_stocks', 'approved_by')) {
                $table->dropForeign(['approved_by']);
            }
            if (Schema::hasColumn('batch_stocks', 'purchase_id')) {
                $table->dropForeign(['purchase_id']);
            }
            // Drop columns
            $table->dropColumn([
                'approval_status',
                'approved_by',
                'approved_at',
                'purchase_id'
            ]);
        });
    }
};
