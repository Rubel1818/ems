<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::table('employee_job_infos', function (Blueprint $table) {

            /*
             |--------------------------------------------------------------------------
             | 1️⃣ Drop OLD columns safely
             |--------------------------------------------------------------------------
             */
            $columnsToDrop = [
                'first_post_name',
                'first_pay_scale',
                'current_post_name_bn',
                'current_pay_scale_en',
                'current_office_name',
                'current_post_name_en',
            ];

            foreach ($columnsToDrop as $column) {
                if (Schema::hasColumn('employee_job_infos', $column)) {
                    $table->dropColumn($column);
                }
            }

            /*
             |--------------------------------------------------------------------------
             | 2️⃣ Add NEW foreign key columns
             |--------------------------------------------------------------------------
             */

            if (!Schema::hasColumn('employee_job_infos', 'fr_stuff_designation_id')) {
                $table->foreignId('fr_stuff_designation_id')
                    ->nullable()
                    ->constrained('stuff_designations')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('employee_job_infos', 'fr_payscale_id')) {
                $table->foreignId('fr_payscale_id')
                    ->nullable()
                    ->constrained('pay_scales')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('employee_job_infos', 'cr_stuff_designation_id')) {
                $table->foreignId('cr_stuff_designation_id')
                    ->nullable()
                    ->constrained('stuff_designations')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('employee_job_infos', 'cr_payScale_id')) {
                $table->foreignId('cr_payScale_id')
                    ->nullable()
                    ->constrained('pay_scales')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('employee_job_infos', 'cr_sections_id')) {
                $table->foreignId('cr_sections_id')
                    ->nullable()
                    ->constrained('sections')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('employee_job_infos', function (Blueprint $table) {

            /*
             |--------------------------------------------------------------------------
             | 1️⃣ Drop new foreign keys + columns
             |--------------------------------------------------------------------------
             */
            $newColumns = [
                'fr_stuff_designation_id',
                'fr_payscale_id',
                'cr_stuff_designation_id',
                'cr_payScale_id',
                'cr_sections_id',
            ];

            foreach ($newColumns as $column) {
                if (Schema::hasColumn('employee_job_infos', $column)) {
                    $table->dropColumn($column);
                }
            }

            /*
             |--------------------------------------------------------------------------
             | 2️⃣ Restore old columns
             |--------------------------------------------------------------------------
             */
            $table->string('first_post_name')->nullable();
            $table->string('first_pay_scale')->nullable();
            $table->string('current_post_name_bn')->nullable();
            $table->string('current_pay_scale_en')->nullable();
            $table->string('current_office_name')->nullable();
            $table->string('current_post_name_en')->nullable();
        });
    }
};
