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
        // চেক করা হচ্ছে কলামটি আগে থেকে আছে কি না
        if (!Schema::hasColumn('employee_family_infos', 'status')) {
            Schema::table('employee_family_infos', function (Blueprint $table) {
                // সাধারণত user_id এর পরে এটি রাখা ভালো
                $table->integer('status')->default(1)->after('user_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('employee_family_infos', 'status')) {
            Schema::table('employee_family_infos', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};
