<?php
 
use Illuminate\Database\Migrations\Migration;

use Illuminate\Support\Facades\DB;
 
return new class extends Migration

{

    public function up(): void

    {

        $allowed = ['retail', 'inpatient', 'outpatient', 'in-patient', 'out-patient'];
 
        if (DB::table('customers')->whereNotIn('customer_type', $allowed)->exists()) {

            throw new RuntimeException('Unsupported customer types exist; review them before migrating.');

        }
 
        DB::statement("ALTER TABLE customers MODIFY COLUMN customer_type ENUM('retail', 'inpatient', 'outpatient', 'in-patient', 'out-patient') NOT NULL DEFAULT 'retail'");
 
        DB::table('customers')->where('customer_type', 'in-patient')

            ->update(['customer_type' => 'inpatient']);
 
        DB::table('customers')->where('customer_type', 'out-patient')

            ->update(['customer_type' => 'outpatient']);
 
        DB::statement("ALTER TABLE customers MODIFY COLUMN customer_type ENUM('retail', 'inpatient', 'outpatient') NOT NULL DEFAULT 'retail'");

    }
 
    public function down(): void

    {

        if (DB::table('customers')

            ->whereNotIn('customer_type', ['inpatient', 'outpatient', 'in-patient', 'out-patient'])

            ->exists()) {

            throw new RuntimeException('Cannot roll back while retail or unsupported customer types exist.');

        }
 
        DB::statement("ALTER TABLE customers MODIFY COLUMN customer_type ENUM('inpatient', 'outpatient', 'in-patient', 'out-patient') NOT NULL DEFAULT 'out-patient'");
 
        DB::table('customers')->where('customer_type', 'inpatient')

            ->update(['customer_type' => 'in-patient']);
 
        DB::table('customers')->where('customer_type', 'outpatient')

            ->update(['customer_type' => 'out-patient']);
 
        DB::statement("ALTER TABLE customers MODIFY COLUMN customer_type ENUM('in-patient', 'out-patient') NOT NULL DEFAULT 'out-patient'");

    }

};
 