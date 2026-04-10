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
        if (!Schema::hasColumn('employee_higher_scales', 'status')) {
            Schema::table('employee_higher_scales', function (Blueprint $table) {
                // user_id কলামের পরে status যোগ করা হচ্ছে
                $table->integer('status')->default(1)->after('user_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('employee_higher_scales', 'status')) {
            Schema::table('employee_higher_scales', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};
