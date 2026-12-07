<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('client_name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('project_type'); // e.g., E-commerce, Corporate, SaaS
            $table->decimal('estimated_budget', 10, 2)->default(0);
            $table->enum('status', ['New Inquiry', 'Proposal Sent', 'Negotiation', 'Won', 'Lost'])->default('New Inquiry');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};