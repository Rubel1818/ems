<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('employee_job_positions', 'status')) {
            Schema::table('employee_job_positions', function (Blueprint $table) {
                // user_id এর পরে status যোগ করা হচ্ছে এবং ডিফল্ট মান ১ রাখা হয়েছে
                $table->integer('status')->default(1)->after('user_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('employee_job_positions', 'status')) {
            Schema::table('employee_job_positions', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};
