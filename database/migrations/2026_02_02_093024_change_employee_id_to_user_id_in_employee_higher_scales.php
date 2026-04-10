<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employee_higher_scales', function (Blueprint $table) {
            // ১. পুরনো ফরেন কি কনস্ট্রেইন্টটি ড্রপ করুন
            $table->dropForeign(['employee_id']);

            // ২. কলামের নাম পরিবর্তন করুন
            $table->renameColumn('employee_id', 'user_id');

            // ৩. নতুন ফরেন কি কনস্ট্রেইন্ট যোগ করুন (users টেবিলের সাথে)
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('employee_higher_scales', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->renameColumn('user_id', 'employee_id');
            $table->foreign('employee_id')->references('id')->on('employees'); // আগের টেবিল
        });
    }
};
