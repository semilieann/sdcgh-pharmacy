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
        //Modify the product_id column to have a default value (NULL)
        Schema::table('notifications', function (Blueprint $table) {
            $table->unsignedBigInteger('product_id')->nullable()->default(null)->change();
            $table->unsignedBigInteger('batch_stock_id')->nullable()->default(null)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->unsignedBigInteger('product_id')->change();
            $table->unsignedBigInteger('batch_stock_id')->change();
        });
    }
};
