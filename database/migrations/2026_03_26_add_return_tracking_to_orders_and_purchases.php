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
        // Add return_quantity column to order_products (customer returns)
        if (!Schema::hasColumn('order_products', 'return_quantity')) {
            Schema::table('order_products', function (Blueprint $table) {
                $table->integer('return_quantity')->default(0)->after('quantity');
                $table->text('return_reason')->nullable()->after('return_quantity');
            });
        }

        // Add return_quantity column to purchase_items (supplier returns)
        if (!Schema::hasColumn('purchase_items', 'return_quantity')) {
            Schema::table('purchase_items', function (Blueprint $table) {
                $table->integer('return_quantity')->default(0)->after('quantity');
                $table->text('return_reason')->nullable()->after('return_quantity');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_products', function (Blueprint $table) {
            $table->dropColumn(['return_quantity', 'return_reason']);
        });

        Schema::table('purchase_items', function (Blueprint $table) {
            $table->dropColumn(['return_quantity', 'return_reason']);
        });
    }
};
