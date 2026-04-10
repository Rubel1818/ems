<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('employee_job_positions', function (Blueprint $table) {
            // নতুন ফিল্ড যোগ করা (Foreign Key হিসেবে হলে unsignedBigInteger ব্যবহার করা ভালো)
           $table->unsignedBigInteger('designation_id')->nullable()->after('id');

            // যদি অন্য টেবিলের সাথে সম্পর্ক (Relation) থাকে তবে নিচের লাইনটি যুক্ত করুন:
             $table->foreign('designation_id')->references('id')->on('stuff_designations')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('employee_job_positions', function (Blueprint $table) {
            // রোলব্যাক করলে কলামটি মুছে যাবে
            $table->dropColumn('designation_id');
        });
    }
};
