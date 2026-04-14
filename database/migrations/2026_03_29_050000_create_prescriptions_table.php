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
        if (!Schema::hasTable('prescriptions')) {
            Schema::create('prescriptions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
                $table->foreignId('prescriber_id')->constrained()->cascadeOnDelete();
                $table->string('prescription_number')->unique();
                $table->date('issue_date');
                $table->date('expiry_date');
                $table->integer('total_refills')->default(0);
                $table->integer('refills_used')->default(0);
                $table->text('notes')->nullable();
                $table->enum('status', ['active', 'expired', 'completed'])->default('active');
                $table->timestamps();
                
                $table->index('customer_id');
                $table->index('prescriber_id');
                $table->index('prescription_number');
                $table->index('status');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
};
