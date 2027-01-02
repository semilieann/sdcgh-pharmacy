<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('phone', 30);
            $table->string('email')->nullable();
            $table->date('preferred_date');
            $table->string('preferred_time', 10);
            $table->foreignId('prescriber_id')->nullable()->constrained('prescribers')->nullOnDelete();
            $table->text('reason')->nullable();
            $table->timestamps();
        });

        // Only admins can see patient requests until another role is given this permission
        $permission = Permission::firstOrCreate(['name' => 'appointment_view', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web'])->givePermissionTo($permission);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
        Permission::where('name', 'appointment_view')->delete();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
