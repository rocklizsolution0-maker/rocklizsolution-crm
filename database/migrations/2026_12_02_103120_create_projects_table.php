<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
            $table->enum('stage', ['UI/UX Design', 'Frontend Dev', 'Backend Dev', 'QA & Testing', 'Client Review', 'Completed'])->default('UI/UX Design');
            $table->decimal('budget', 10, 2)->default(0);
            $table->date('deadline')->nullable();
            $table->text('credentials')->nullable();
            $table->timestamps(); // <-- Yeh line zaroori hai
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};