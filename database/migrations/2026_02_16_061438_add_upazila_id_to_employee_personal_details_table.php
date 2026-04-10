<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employee_personal_details', function (Blueprint $table) {
            // district_id এর পরে upazila_id কলামটি যোগ করা হচ্ছে
            // constrained('upazilas') নিশ্চিত করে যে এটি upazilas টেবিলের সাথে যুক্ত
            $table->foreignId('upazila_id')
                ->nullable()
                ->after('permanent_district_id') // district_id কলামের ঠিক পরে বসবে
                ->constrained('upazila')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('employee_personal_details', function (Blueprint $table) {
            // রোলব্যাক করার সময় ফরেন কি এবং কলাম দুটিই ডিলিট হবে
            $table->dropForeign(['upazila_id']);
            $table->dropColumn('upazila_id');
        });
    }
};
