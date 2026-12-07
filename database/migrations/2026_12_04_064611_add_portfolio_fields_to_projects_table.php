<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (!Schema::hasColumn('projects', 'live_url')) {
                $table->string('live_url')->nullable()->after('credentials');
            }
            if (!Schema::hasColumn('projects', 'repo_or_report_url')) {
                $table->string('repo_or_report_url')->nullable()->after('live_url');
            }
            if (!Schema::hasColumn('projects', 'tech_or_channels')) {
                $table->string('tech_or_channels')->nullable()->after('repo_or_report_url');
            }
            if (!Schema::hasColumn('projects', 'delivery_summary')) {
                $table->text('delivery_summary')->nullable()->after('tech_or_channels');
            }
            if (!Schema::hasColumn('projects', 'completed_at')) {
                $table->date('completed_at')->nullable()->after('delivery_summary');
            }
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn([
                'live_url',
                'repo_or_report_url',
                'tech_or_channels',
                'delivery_summary',
                'completed_at',
            ]);
        });
    }
};