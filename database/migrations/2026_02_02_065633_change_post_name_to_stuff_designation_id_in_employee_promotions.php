<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employee_promotions', function (Blueprint $table) {
            // ১. যদি post_name আগে থেকেই ফরেন কি হয়ে থাকে, তবে সেটি ড্রপ করুন
            // $table->dropForeign(['post_name']); 

            // ২. পুরনো কলামটি মুছে ফেলুন (যদি ডাটা প্রয়োজন না হয়)
            $table->dropColumn('post_name');

            // ৩. নতুন stuff_designation_id কলাম তৈরি করুন
            $table->foreignId('stuff_designation_id')
                ->after('user_id') // অথবা যেখানে রাখতে চান
                ->constrained('stuff_designations') // টেবিলের নাম stuff_designations হলে
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('employee_promotions', function (Blueprint $table) {
            $table->dropForeign(['stuff_designation_id']);
            $table->dropColumn('stuff_designation_id');
            $table->string('post_name')->nullable();
        });
    }
};
