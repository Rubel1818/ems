<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employee_promotions', function (Blueprint $table) {
            // ১. পুরনো ফরেন কি কনস্ট্রেইন্ট ড্রপ করুন (যদি থাকে)
            // লারাভেলের ডিফল্ট ফরম্যাট: টেবিলনাম_কলামনাম_foreign
            $table->dropForeign(['employee_id']);

            // ২. কলামের নাম পরিবর্তন করুন
            $table->renameColumn('employee_id', 'user_id');

            // ৩. নতুন ফরেন কি কনস্ট্রেইন্ট যোগ করুন
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('employee_promotions', function (Blueprint $table) {
            // ১. নতুন ফরেন কি ড্রপ করুন
            $table->dropForeign(['user_id']);

            // ২. কলামের নাম আগের অবস্থায় ফিরিয়ে নিন
            $table->renameColumn('user_id', 'employee_id');

            // ৩. পুরনো ফরেন কি আবার যোগ করুন (প্রয়োজন হলে)
            $table->foreign('employee_id')->references('id')->on('users');
        });
    }
};
