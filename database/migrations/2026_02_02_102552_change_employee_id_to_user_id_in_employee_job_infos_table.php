<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('employee_job_infos', function (Blueprint $table) {

            // ✅ Safely drop employee_id column (FK থাকুক বা না থাকুক)
            if (Schema::hasColumn('employee_job_infos', 'employee_id')) {
                 $table->dropForeign(['employee_id']);
                $table->dropColumn('employee_id');
            }

            // ✅ Add user_id + foreign key
            if (!Schema::hasColumn('employee_job_infos', 'user_id')) {
                $table->foreignId('user_id')
                    ->after('id')
                    ->constrained('users')
                    ->cascadeOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('employee_job_infos', function (Blueprint $table) {

            // rollback user_id
            if (Schema::hasColumn('employee_job_infos', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }

            // restore employee_id
            if (!Schema::hasColumn('employee_job_infos', 'employee_id')) {
                $table->foreignId('employee_id')
                    ->constrained('employees')
                    ->cascadeOnDelete();
            }
        });
    }
};
