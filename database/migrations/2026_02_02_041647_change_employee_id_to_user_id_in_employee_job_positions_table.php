<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('employee_job_positions', function (Blueprint $table) {

            // 1️⃣ Drop foreign key constraint
            $table->dropForeign(['employee_id']);

            // 2️⃣ Drop old column
            $table->dropColumn('employee_id');

            // 3️⃣ Add new user_id column
            $table->foreignId('user_id')
                ->after('id')
                ->constrained('users')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('employee_job_positions', function (Blueprint $table) {

            // rollback: remove user_id
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');

            // restore employee_id
            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnDelete();
        });
    }
};
