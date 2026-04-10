<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employee_presentaddresses', function (Blueprint $table) {
            // ১. কলামের নাম পরিবর্তন (Rename Columns)
            if (Schema::hasColumn('employee_presentaddresses', 'employee_id')) {
                $table->renameColumn('employee_id', 'user_id');
                $table->renameColumn('district', 'district_id');
                $table->renameColumn('upazila', 'upazila_id');
            }
            //  $table->renameColumn('employee_id', 'user_id');

        });

        Schema::table('employee_presentaddresses', function (Blueprint $table) {
            // ২. কলাম টাইপ পরিবর্তন এবং ফরেন কি যুক্ত করা (Adding Foreign Keys)
            // নোট: কলামগুলো আগে থেকেই unsigned integer হতে হবে ফরেন কি হওয়ার জন্য।



            //   $table->foreignId('user_id')->change()->constrained('users')->onDelete('cascade');
            // $table->foreignId('district_id')->change()->constrained('districts')->onDelete('cascade');
            //$table->foreignId('upazila_id')->change()->constrained('upazilas')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('employee_presentaddresses', function (Blueprint $table) {
            // ফরেন কি ড্রপ করা
            $table->dropForeign(['user_id']);
            $table->dropForeign(['district_id']);
            $table->dropForeign(['upazila_id']);

            // নামগুলো আগের অবস্থায় ফিরিয়ে নেওয়া
            $table->renameColumn('user_id', 'employee_id');
            $table->renameColumn('district_id', 'district');
            $table->renameColumn('upazila_id', 'upazila');
        });
    }
};
