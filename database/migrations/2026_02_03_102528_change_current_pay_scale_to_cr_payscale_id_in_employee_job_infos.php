<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::table('employee_job_infos', function (Blueprint $table) {

            // 1️⃣ Drop old column safely
            if (Schema::hasColumn('employee_job_infos', 'current_pay_scale')) {
                $table->dropColumn('current_pay_scale');
            }

            // 2️⃣ Add new FK column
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

            // rollback new FK
            if (Schema::hasColumn('employee_job_infos', 'cr_payscale_id')) {
                $table->dropForeign(['cr_payscale_id']);
                $table->dropColumn('cr_payscale_id');
            }

            // restore old column
            if (!Schema::hasColumn('employee_job_infos', 'current_pay_scale')) {
                $table->string('current_pay_scale')->nullable();
            }
        });
    }
};
