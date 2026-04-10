<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employee_personal_details', function (Blueprint $table) {
            // ১. ফরেন কি ড্রপ করা (এটি আগে করতে হবে নাহলে কলাম ডিলিট হবে না)
            $table->dropForeign(['present_district_id']);

            // ২. কলামগুলো ডিলিট করা
            $table->dropColumn([
                'present_address_bn',
                'present_address_en',
                'present_district_id'
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('employee_personal_details', function (Blueprint $table) {
            // রোলব্যাক করলে কলামগুলো আবার তৈরি হবে
            $table->text('present_address_bn')->nullable();
            $table->text('present_address_en')->nullable();
            $table->foreignId('present_district_id')->nullable()->constrained('districts');
        });
    }
};
