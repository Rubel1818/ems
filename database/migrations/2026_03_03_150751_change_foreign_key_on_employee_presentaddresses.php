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
        Schema::table('employee_presentaddresses', function (Blueprint $table) {
            // পুরানো ফরেন কি ড্রপ করা
          //  $table->dropForeign('employee_presentaddresses_user_id_foreign');
            $table->dropForeign('employee_presentaddresses_employee_id_foreign');

            // নতুন ফরেন কি 'users' টেবিলের সাথে যুক্ত করা
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
