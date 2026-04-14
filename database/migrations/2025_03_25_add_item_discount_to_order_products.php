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
        if (!Schema::hasColumn('order_products', 'item_discount_percent')) {
            Schema::table('order_products', function (Blueprint $table) {
                $table->decimal('item_discount_percent', 5, 2)->default(0)->after('quantity');
                $table->decimal('item_discount', 10, 2)->default(0)->after('item_discount_percent');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_products', function (Blueprint $table) {
            $table->dropColumn(['item_discount_percent', 'item_discount']);
        });
    }
};
