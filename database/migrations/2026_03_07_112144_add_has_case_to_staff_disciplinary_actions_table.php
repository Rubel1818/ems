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
        Schema::table('staff_disciplinary_actions', function (Blueprint $table) {
            $table->enum('has_case', ['yes', 'no'])->nullable()->after('user_id'); // user_id এর পরে যোগ করুন
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('staff_disciplinary_actions', function (Blueprint $table) {
            $table->dropColumn('has_case');
        });
    }
};
