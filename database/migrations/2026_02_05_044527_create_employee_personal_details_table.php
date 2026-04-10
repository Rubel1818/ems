<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_personal_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // ইউজারের সাথে লিংক

            // ব্যক্তিগত তথ্য
            $table->string('father_name_bn')->nullable();
            $table->string('father_name_en')->nullable();
            $table->string('mother_name_bn')->nullable();
            $table->string('mother_name_en')->nullable();
            $table->date('birth_date');
            $table->string('photo')->nullable(); // ছবির পাথ সেভ করার জন্য

            // বর্তমান ঠিকানা
            $table->text('present_address_bn')->nullable();
            $table->text('present_address_en')->nullable();
            $table->unsignedBigInteger('present_district_id')->nullable();

            // স্থায়ী ঠিকানা
            $table->text('permanent_address_bn')->nullable();
            $table->text('permanent_address_en')->nullable();
            $table->unsignedBigInteger('permanent_district_id')->nullable();

            $table->timestamps();

            // ফরেন কি সেটআপ (যদি ডিস্ট্রিক্ট টেবিল থাকে)
            $table->foreign('present_district_id')->references('id')->on('districts');
            $table->foreign('permanent_district_id')->references('id')->on('districts');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_personal_details');
    }
};
