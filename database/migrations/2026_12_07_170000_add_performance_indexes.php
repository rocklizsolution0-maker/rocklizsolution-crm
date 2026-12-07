<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->index(['workspace', 'status'], 'idx_projects_workspace_status');
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->index('status', 'idx_tasks_status');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->index(['status', 'paid_date'], 'idx_payments_status_paid_date');
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->index('status', 'idx_leads_status');
        });

        Schema::table('crm_notifications', function (Blueprint $table) {
            $table->index(['user_id', 'is_read', 'created_at'], 'idx_crm_notif_user_read_created');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index(['role', 'workspace'], 'idx_users_role_workspace');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropIndex('idx_projects_workspace_status');
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->dropIndex('idx_tasks_status');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex('idx_payments_status_paid_date');
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->dropIndex('idx_leads_status');
        });

        Schema::table('crm_notifications', function (Blueprint $table) {
            $table->dropIndex('idx_crm_notif_user_read_created');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('idx_users_role_workspace');
        });
    }
};
