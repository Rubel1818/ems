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
        if (!Schema::hasColumn('employee_children_details', 'status')) {
            Schema::table('employee_children_details', function (Blueprint $table) {
                // nid_birth_reg কলামের পরে status যোগ করা হচ্ছে
                $table->integer('status')->default(1)->after('nid_birth_reg');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('employee_children_details', 'status')) {
            Schema::table('employee_children_details', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};
