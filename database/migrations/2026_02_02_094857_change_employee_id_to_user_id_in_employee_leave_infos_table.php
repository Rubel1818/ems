<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('employee_leave_infos', function (Blueprint $table) {

            // 1️⃣ foreign key drop
            $table->dropForeign(['employee_id']);

            // 2️⃣ employee_id column drop
            $table->dropColumn('employee_id');

            // 3️⃣ user_id column add + foreign key
            $table->foreignId('user_id')
                ->after('id')
                ->constrained('users')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('employee_leave_infos', function (Blueprint $table) {

            // rollback user_id
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');

            // restore employee_id
            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnDelete();
        });
    }
};
