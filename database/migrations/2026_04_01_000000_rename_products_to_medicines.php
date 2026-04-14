<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Rename products table to medicines
        Schema::rename('products', 'medicines');

        // Rename order_products to order_medicines
        Schema::rename('order_products', 'order_medicines');

        // Update foreign key in order_medicines table
        Schema::table('order_medicines', function (Blueprint $table) {
            $table->renameColumn('product_id', 'medicine_id');
        });

        // Update foreign key in batch_stocks table
        Schema::table('batch_stocks', function (Blueprint $table) {
            $table->renameColumn('product_id', 'medicine_id');
        });

        // Update foreign key in prescription_items table
        Schema::table('prescription_items', function (Blueprint $table) {
            $table->renameColumn('product_id', 'medicine_id');
        });

        // Update foreign key in purchase_items table if it exists
        if (Schema::hasTable('purchase_items')) {
            Schema::table('purchase_items', function (Blueprint $table) {
                $table->renameColumn('product_id', 'medicine_id');
            });
        }

        // Update foreign key in pos_cart table if it exists
        if (Schema::hasTable('pos_cart')) {
            Schema::table('pos_cart', function (Blueprint $table) {
                $table->renameColumn('product_id', 'medicine_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert medicines back to products
        Schema::rename('medicines', 'products');

        // Revert order_medicines back to order_products
        Schema::rename('order_medicines', 'order_products');

        // Revert foreign key in order_products table
        Schema::table('order_products', function (Blueprint $table) {
            $table->renameColumn('medicine_id', 'product_id');
        });

        // Revert foreign key in batch_stocks table
        Schema::table('batch_stocks', function (Blueprint $table) {
            $table->renameColumn('medicine_id', 'product_id');
        });

        // Revert foreign key in prescription_items table
        Schema::table('prescription_items', function (Blueprint $table) {
            $table->renameColumn('medicine_id', 'product_id');
        });

        // Revert foreign key in purchase_items table if it exists
        if (Schema::hasTable('purchase_items')) {
            Schema::table('purchase_items', function (Blueprint $table) {
                $table->renameColumn('medicine_id', 'product_id');
            });
        }

        // Revert foreign key in pos_cart table if it exists
        if (Schema::hasTable('pos_cart')) {
            Schema::table('pos_cart', function (Blueprint $table) {
                $table->renameColumn('medicine_id', 'product_id');
            });
        }
    }
};
