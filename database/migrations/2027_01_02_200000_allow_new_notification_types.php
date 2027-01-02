<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * The type was a fixed list, which refused appointments, contact messages and approved purchases
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE notifications MODIFY type VARCHAR(50) NOT NULL');
    }

    public function down(): void
    {
        $types = ['expiring', 'out_of_stock', 'low_stock', 'purchase_approval'];

        DB::table('notifications')->whereNotIn('type', $types)->delete();
        DB::statement("ALTER TABLE notifications MODIFY type ENUM('" . implode("', '", $types) . "') NOT NULL");
    }
};
