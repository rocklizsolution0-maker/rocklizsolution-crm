<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('crm_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Kisko notification milega
            $table->foreignId('sender_id')->nullable()->constrained('users')->onDelete('set null'); // Kisne bheja
            $table->string('title');
            $table->text('message');
            $table->string('url')->nullable(); // Click karne par kahan open hoga
            $table->string('type')->default('info'); // task_assigned, project_assigned, task_submitted, completed
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crm_notifications');
    }
};