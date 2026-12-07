<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->after('id')->constrained('roles')->nullOnDelete();
            $table->foreignId('department_id')->nullable()->after('role_id')->constrained('departments')->nullOnDelete();
            $table->string('employee_number', 50)->nullable()->unique();
            $table->string('phone', 40)->nullable(); $table->string('photo')->nullable(); $table->string('position', 100)->nullable();
            $table->boolean('is_active')->default(true)->index();
        });
    }
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']); $table->dropForeign(['department_id']);
            $table->dropUnique(['employee_number']); $table->dropIndex(['is_active']);
            $table->dropColumn(['role_id', 'department_id', 'employee_number', 'phone', 'photo', 'position', 'is_active']);
        });
    }
};
