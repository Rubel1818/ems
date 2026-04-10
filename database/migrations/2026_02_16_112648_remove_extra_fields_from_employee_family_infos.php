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
        Schema::table('employee_family_infos', function (Blueprint $table) {
            // ফিল্ডগুলো মুছে ফেলা হচ্ছে
            $table->dropColumn([
                'blood_group',
                'alternate_mobile', // আপনার বানান অনুযায়ী 'alternae' রাখা হয়েছে
                'etin_number',
                'religion',
                'gender',
                'email'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employee_family_infos', function (Blueprint $table) {
            // রোলব্যাক করলে যাতে ফিল্ডগুলো আবার ফিরে আসে
            $table->string('blood_group', 10)->nullable();
            $table->string('alternate_mobile', 20)->nullable();
            $table->string('etin_number', 50)->nullable();
            $table->string('religion', 50)->nullable();
            $table->string('gender', 20)->nullable();
            $table->string('email')->nullable();
        });
    }
};
