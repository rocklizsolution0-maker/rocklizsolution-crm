<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Office Allowed IP Addresses
        Schema::create('office_ips', function (Blueprint $table) {
            $table->id();
            $table->string('label')->default('Main Office Wi-Fi');
            $table->string('ip_address', 64)->unique();
            $table->timestamps();
        });

        // 2. Work From Home / Remote Approval Requests
        Schema::create('wfh_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('date');
            $table->string('work_mode')->default('Work From Home'); // Work From Home, Client Site, Remote
            $table->text('reason');
            $table->enum('status', ['Pending', 'Approved', 'Rejected'])->default('Pending');
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->string('admin_remark')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'date']);
        });

        // 3. Add work_mode & ip_address to attendances table
        Schema::table('attendances', function (Blueprint $table) {
            if (!Schema::hasColumn('attendances', 'work_mode')) {
                $table->string('work_mode')->default('Office')->after('status');
            }
            if (!Schema::hasColumn('attendances', 'clock_in_ip')) {
                $table->string('clock_in_ip', 64)->nullable()->after('work_mode');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wfh_requests');
        Schema::dropIfExists('office_ips');
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['work_mode', 'clock_in_ip']);
        });
    }
};