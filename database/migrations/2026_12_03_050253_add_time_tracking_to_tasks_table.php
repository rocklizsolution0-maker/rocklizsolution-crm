<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->string('work_type')->default('Backend')->after('title'); // Frontend, Backend, UI/UX, Testing
            $table->decimal('estimated_hours', 5, 1)->default(0)->after('priority'); // Kitna time lagega
            $table->decimal('logged_hours', 5, 1)->default(0)->after('estimated_hours'); // Kitna kaam ho chuka hai
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['work_type', 'estimated_hours', 'logged_hours']);
        });
    }
};