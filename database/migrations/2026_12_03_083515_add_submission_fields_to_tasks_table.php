<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            if (!Schema::hasColumn('tasks', 'submission_note')) {
                $table->text('submission_note')->nullable()->after('status');
            }
            if (!Schema::hasColumn('tasks', 'submission_link')) {
                $table->string('submission_link')->nullable()->after('submission_note');
            }
            if (!Schema::hasColumn('tasks', 'submitted_at')) {
                $table->dateTime('submitted_at')->nullable()->after('submission_link');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['submission_note', 'submission_link', 'submitted_at']);
        });
    }
};