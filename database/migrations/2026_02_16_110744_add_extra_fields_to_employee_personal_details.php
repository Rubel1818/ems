<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employee_personal_details', function (Blueprint $table) {
            $table->string('gender', 20)->nullable()->after('birth_date');
            $table->string('blood_group', 10)->nullable()->after('gender');
            $table->string('religion', 50)->nullable()->after('blood_group');
            $table->string('email')->unique()->nullable()->after('religion');
            $table->string('alternate_mobile', 20)->nullable()->after('email');
            $table->string('etin_number', 50)->nullable()->after('alternate_mobile');
        });
    }

    public function down(): void
    {
        Schema::table('employee_personal_details', function (Blueprint $table) {
            $table->dropColumn([
                'gender',
                'blood_group',
                'religion',
                'email',
                'alternate_mobile',
                'etin_number'
            ]);
        });
    }
};
