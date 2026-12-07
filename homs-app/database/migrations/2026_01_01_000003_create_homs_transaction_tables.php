<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('incidents', function (Blueprint $table) {
            $table->id(); $table->string('incident_number')->unique(); $table->foreignId('area_id')->constrained()->restrictOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete(); $table->foreignId('incident_status_id')->constrained()->restrictOnDelete();
            $table->foreignId('priority_id')->constrained('priorities')->restrictOnDelete(); $table->string('reporter_type', 30)->default('public');
            $table->foreignId('reporter_id')->nullable()->constrained('users')->nullOnDelete(); $table->string('reporter_name'); $table->string('reporter_phone', 40)->nullable();
            $table->string('title', 180); $table->text('description'); $table->string('source', 30)->default('qr'); $table->string('qr_token', 80)->nullable();
            $table->timestamp('reported_at')->nullable(); $table->timestamp('verified_at')->nullable(); $table->timestamp('closed_at')->nullable(); $table->timestamps();
            $table->index(['incident_status_id', 'reported_at']); $table->index(['area_id', 'reported_at']);
        });
        Schema::create('work_orders', function (Blueprint $table) {
            $table->id(); $table->string('work_order_number')->unique(); $table->foreignId('incident_id')->constrained()->restrictOnDelete();
            $table->foreignId('department_id')->constrained()->restrictOnDelete(); $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('work_order_status_id')->constrained()->restrictOnDelete(); $table->foreignId('priority_id')->constrained('priorities')->restrictOnDelete();
            $table->date('deadline')->nullable(); $table->timestamp('started_at')->nullable(); $table->timestamp('completed_at')->nullable();
            $table->timestamp('verified_at')->nullable(); $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable(); $table->timestamps(); $table->index(['work_order_status_id', 'deadline']);
        });
        Schema::create('work_order_users', function (Blueprint $table) { $table->id(); $table->foreignId('work_order_id')->constrained()->cascadeOnDelete(); $table->foreignId('user_id')->constrained('users')->restrictOnDelete(); $table->timestamp('assigned_at')->nullable(); $table->timestamp('accepted_at')->nullable(); $table->timestamp('finished_at')->nullable(); $table->timestamps(); $table->unique(['work_order_id', 'user_id']); });
        Schema::create('work_order_progress', function (Blueprint $table) { $table->id(); $table->foreignId('work_order_id')->constrained()->cascadeOnDelete(); $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); $table->text('description'); $table->string('progress_status', 40)->default('update'); $table->timestamps(); });
        Schema::create('work_order_histories', function (Blueprint $table) { $table->id(); $table->foreignId('work_order_id')->constrained()->cascadeOnDelete(); $table->string('action', 100); $table->text('old_value')->nullable(); $table->text('new_value')->nullable(); $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete(); $table->timestamps(); });
        Schema::create('comments', function (Blueprint $table) { $table->id(); $table->string('module', 40); $table->unsignedBigInteger('module_id'); $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); $table->text('comment'); $table->timestamps(); $table->index(['module', 'module_id']); });
        Schema::create('media', function (Blueprint $table) { $table->id(); $table->string('module', 40); $table->unsignedBigInteger('module_id'); $table->string('category', 50)->default('attachment'); $table->string('file_name'); $table->string('file_path'); $table->string('mime_type', 120)->nullable(); $table->unsignedBigInteger('file_size')->default(0); $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete(); $table->timestamps(); $table->index(['module', 'module_id']); });
        Schema::create('notifications', function (Blueprint $table) { $table->id(); $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); $table->string('title'); $table->text('message'); $table->string('url')->nullable(); $table->boolean('is_read')->default(false); $table->timestamps(); $table->index(['user_id', 'is_read']); });
        Schema::create('activity_logs', function (Blueprint $table) { $table->id(); $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); $table->string('module', 80); $table->string('action', 180); $table->string('ip_address', 45)->nullable(); $table->text('user_agent')->nullable(); $table->timestamp('created_at')->nullable(); $table->index(['module', 'created_at']); });
        Schema::create('login_logs', function (Blueprint $table) { $table->id(); $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); $table->string('ip_address', 45)->nullable(); $table->text('user_agent')->nullable(); $table->timestamp('login_at')->nullable(); $table->timestamp('logout_at')->nullable(); $table->index(['user_id', 'login_at']); });
    }
    public function down(): void
    {
        Schema::dropIfExists('login_logs'); Schema::dropIfExists('activity_logs'); Schema::dropIfExists('notifications'); Schema::dropIfExists('media'); Schema::dropIfExists('comments'); Schema::dropIfExists('work_order_histories'); Schema::dropIfExists('work_order_progress'); Schema::dropIfExists('work_order_users'); Schema::dropIfExists('work_orders'); Schema::dropIfExists('incidents');
    }
};
