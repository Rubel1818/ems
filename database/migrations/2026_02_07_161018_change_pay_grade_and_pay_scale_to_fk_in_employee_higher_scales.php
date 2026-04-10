<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::table('employee_higher_scales', function (Blueprint $table) {

            // যদি old column এ FK থাকে তাহলে আগে drop করো (না থাকলে ignore হবে)
            // $table->dropForeign(['pay_grade']);
            // $table->dropForeign(['pay_scale']);

            // old column drop
            if (Schema::hasColumn('employee_higher_scales', 'pay_grade')) {
                $table->dropColumn('pay_grade');
            }

            if (Schema::hasColumn('employee_higher_scales', 'pay_scale')) {
                $table->dropColumn('pay_scale');
            }

            // new FK column add
            $table->foreignId('pay_grade_id')
                ->nullable()
                ->constrained('pay_scales')
                ->cascadeOnDelete();

            $table->foreignId('pay_scale_id')
                ->nullable()
                ->constrained('pay_scales')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('employee_higher_scales', function (Blueprint $table) {

            // drop FK first
            $table->dropForeign(['pay_grade_id']);
            $table->dropForeign(['pay_scale_id']);

            // drop new column
            $table->dropColumn(['pay_grade_id', 'pay_scale_id']);

            // restore old column
            $table->string('pay_grade')->nullable();
            $table->string('pay_scale')->nullable();
        });
    }
};
