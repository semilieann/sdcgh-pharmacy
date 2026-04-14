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
        // Modify the enum type to include 'purchase_approval'
        Schema::table('notifications', function (Blueprint $table) {
            $table->enum('type', ['expiring', 'out_of_stock', 'low_stock', 'purchase_approval'])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->enum('type', ['expiring', 'out_of_stock', 'low_stock'])->change();
        });
    }
};
