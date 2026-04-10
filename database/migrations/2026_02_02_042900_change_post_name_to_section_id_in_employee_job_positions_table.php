<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('employee_job_positions', function (Blueprint $table) {

            // 1️⃣ Drop old column
            $table->dropColumn('post_name');

            // 2️⃣ Add new foreign key
            $table->foreignId('section_id')
                ->after('user_id')
                ->constrained('sections')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('employee_job_positions', function (Blueprint $table) {

            $table->dropForeign(['section_id']);
            $table->dropColumn('section_id');

            $table->string('post_name')->nullable();
        });
    }
};
