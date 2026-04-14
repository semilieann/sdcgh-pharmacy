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
        if (!Schema::hasColumn('pos_carts', 'item_discount')) {
            Schema::table('pos_carts', function (Blueprint $table) {
                $table->decimal('item_discount_percent', 5, 2)->default(0);
                $table->decimal('item_discount', 10, 2)->default(0);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pos_carts', function (Blueprint $table) {
            if (Schema::hasColumn('pos_carts', 'item_discount')) {
                $table->dropColumn('item_discount');
            }
            if (Schema::hasColumn('pos_carts', 'item_discount_percent')) {
                $table->dropColumn('item_discount_percent');
            }
        });
    }
};
