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
        if (!Schema::hasTable('prescribers')) {
            Schema::create('prescribers', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('license_number')->unique()->nullable();
                $table->string('specialization')->nullable();
                $table->string('phone')->nullable();
                $table->string('email')->unique()->nullable();
                $table->string('clinic_name')->nullable();
                $table->text('address')->nullable();
                $table->boolean('status')->default(1);
                $table->timestamps();
                
                $table->index('name');
                $table->index('license_number');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescribers');
    }
};
