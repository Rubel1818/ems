<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('bank_accounts', function (Blueprint $table) {

           // ✅ 1️⃣ Drop employee_id column safely
            if (Schema::hasColumn('bank_accounts', 'employee_id')) {
             $table->dropForeign(['employee_id']);
                $table->dropColumn('employee_id');
            }

            // ✅ 2️⃣ Add user_id foreign key
            if (!Schema::hasColumn('bank_accounts', 'user_id')) {
                $table->foreignId('user_id')
                    ->after('id')
                    ->constrained('users')
                    ->cascadeOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('bank_accounts', function (Blueprint $table) {

            // rollback user_id
            if (Schema::hasColumn('bank_accounts', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }

            // restore employee_id
            if (!Schema::hasColumn('bank_accounts', 'employee_id')) {
                $table->foreignId('employee_id')
                    ->constrained('employees')
                    ->cascadeOnDelete();
            }
        });
    }
};
