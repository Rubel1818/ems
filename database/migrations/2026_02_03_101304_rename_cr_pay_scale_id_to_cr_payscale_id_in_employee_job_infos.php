<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::table('employee_job_infos', function (Blueprint $table) {

            // 1️⃣ Drop foreign key FIRST (safe way)
            if (Schema::hasColumn('employee_job_infos', 'cr_payScale_id')) {
                $table->dropForeign(['cr_payScale_id']);
                $table->dropColumn('cr_payScale_id');
            }

            // 2️⃣ Add new column with correct naming + FK
            if (!Schema::hasColumn('employee_job_infos', 'cr_payscale_id')) {
                $table->foreignId('cr_payscale_id')
                    ->nullable()
                    ->constrained('pay_scales')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('employee_job_infos', function (Blueprint $table) {

            if (Schema::hasColumn('employee_job_infos', 'cr_payscale_id')) {
                $table->dropForeign(['cr_payscale_id']);
                $table->dropColumn('cr_payscale_id');
            }

            if (!Schema::hasColumn('employee_job_infos', 'cr_payScale_id')) {
                $table->foreignId('cr_payScale_id')
                    ->nullable()
                    ->constrained('pay_scales')
                    ->nullOnDelete();
            }
        });
    }
};
