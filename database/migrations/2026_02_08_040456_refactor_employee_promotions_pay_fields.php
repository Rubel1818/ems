<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('employee_promotions', function (Blueprint $table) {

            if (!Schema::hasColumn('employee_promotions', 'pay_grade_id')) {
                $table->foreignId('pay_grade_id')
                    ->nullable()
                    ->after('pay_grade')
                    ->constrained('pay_scales')
                    ->cascadeOnUpdate()
                    ->restrictOnDelete();
            }

            if (!Schema::hasColumn('employee_promotions', 'pay_scale_id')) {
                $table->foreignId('pay_scale_id')
                    ->nullable()
                    ->after('pay_scale')
                    ->constrained('pay_scales')
                    ->cascadeOnUpdate()
                    ->restrictOnDelete();
            }
        });


        // 2️⃣ Old Data Copy (If Old Columns store ID)
        DB::statement("
          UPDATE employee_promotions 
            SET pay_grade_id = pay_grade
            WHERE pay_grade IS NOT NULL
        ");

        DB::statement("
          UPDATE employee_promotions 
          SET pay_scale_id = pay_scale
          WHERE pay_scale IS NOT NULL
        ");

        // 3️⃣ Old Columns Drop
        Schema::table('employee_promotions', function (Blueprint $table) {
            $table->dropColumn(['pay_grade', 'pay_scale']);
        });
    }

    public function down(): void
    {
        Schema::table('employee_promotions', function (Blueprint $table) {

            // Restore Old Columns
            $table->integer('pay_grade')->nullable();
            $table->integer('pay_scale')->nullable();
        });

        // Copy Back Data
        DB::statement("
            UPDATE employee_promotions 
            SET pay_grade = pay_grade_id
        ");

        DB::statement("
            UPDATE employee_promotions 
            SET pay_scale = pay_scale_id
        ");

        Schema::table('employee_promotions', function (Blueprint $table) {
            $table->dropForeign(['pay_grade_id']);
            $table->dropForeign(['pay_scale_id']);
            $table->dropColumn(['pay_grade_id', 'pay_scale_id']);
        });
    }
};
