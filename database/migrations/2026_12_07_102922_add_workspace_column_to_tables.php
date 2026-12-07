<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('projects') && !Schema::hasColumn('projects', 'workspace')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->string('workspace', 50)->default('web_dev')->after('id');
            });
        }

        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'workspace')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('workspace', 50)->nullable()->after('role');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('projects', 'workspace')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->dropColumn('workspace');
            });
        }
    }
};