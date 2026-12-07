<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Direct SQL command to convert ENUM to VARCHAR so both Web Dev & Digital Marketing stages work
        DB::statement("ALTER TABLE projects MODIFY stage VARCHAR(100) NOT NULL DEFAULT 'UI/UX Design'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE projects MODIFY stage VARCHAR(100) NOT NULL");
    }
};