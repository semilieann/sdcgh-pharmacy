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
        // Add batch_stock_id to order_products to track which batch was used
        if (!Schema::hasColumn('order_products', 'batch_stock_id')) {
            Schema::table('order_products', function (Blueprint $table) {
                $table->unsignedBigInteger('batch_stock_id')->nullable()->after('product_id');
                $table->foreign('batch_stock_id')->references('id')->on('batch_stocks')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('order_products', 'batch_stock_id')) {
            Schema::table('order_products', function (Blueprint $table) {
                $table->dropForeign(['batch_stock_id']);
                $table->dropColumn('batch_stock_id');
            });
        }
    }
};
