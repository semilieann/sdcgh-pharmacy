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
        if (Schema::hasColumn('customers', 'customer_type')) {
            return;
        }

        Schema::table('customers', function (Blueprint $table) {
            $table->enum('customer_type', ['in-patient', 'out-patient'])
                  ->default('out-patient')
                  ->after('is_senior_citizen');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn('customer_type');
        });
    }
};
