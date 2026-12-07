<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) { $table->id(); $table->string('name')->unique(); $table->string('label'); $table->text('description')->nullable(); $table->boolean('is_active')->default(true); $table->timestamps(); });
        Schema::create('departments', function (Blueprint $table) { $table->id(); $table->string('code', 50)->unique(); $table->string('name'); $table->text('description')->nullable(); $table->boolean('is_active')->default(true); $table->timestamps(); });
        Schema::create('slas', function (Blueprint $table) { $table->id(); $table->string('name')->unique(); $table->unsignedInteger('response_minutes')->default(60); $table->unsignedInteger('resolution_minutes')->default(1440); $table->text('description')->nullable(); $table->timestamps(); });
        Schema::create('areas', function (Blueprint $table) { $table->id(); $table->foreignId('parent_id')->nullable()->constrained('areas')->nullOnDelete(); $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete(); $table->string('code', 50)->unique(); $table->string('qr_token', 80)->unique(); $table->string('name'); $table->string('type', 30)->default('Area'); $table->text('description')->nullable(); $table->boolean('is_active')->default(true); $table->timestamps(); $table->index(['parent_id', 'is_active']); });
        Schema::create('priorities', function (Blueprint $table) { $table->id(); $table->string('name')->unique(); $table->string('color', 30)->default('secondary'); $table->text('description')->nullable(); $table->timestamps(); });
        Schema::create('incident_statuses', function (Blueprint $table) { $table->id(); $table->string('name')->unique(); $table->timestamps(); });
        Schema::create('work_order_statuses', function (Blueprint $table) { $table->id(); $table->string('name')->unique(); $table->timestamps(); });
        Schema::create('categories', function (Blueprint $table) { $table->id(); $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete(); $table->foreignId('sla_id')->nullable()->constrained('slas')->nullOnDelete(); $table->string('code', 50)->unique(); $table->string('name'); $table->string('icon', 50)->nullable(); $table->string('color', 30)->nullable(); $table->boolean('is_active')->default(true); $table->timestamps(); });
    }
    public function down(): void
    {
        Schema::dropIfExists('categories'); Schema::dropIfExists('work_order_statuses'); Schema::dropIfExists('incident_statuses'); Schema::dropIfExists('priorities'); Schema::dropIfExists('areas'); Schema::dropIfExists('slas'); Schema::dropIfExists('departments'); Schema::dropIfExists('roles');
    }
};
