<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_children_details', function (Blueprint $table) {
            $table->id();
            // ইউজারের সাথে লিঙ্ক করার জন্য Foreign Key
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->string('name_bn')->nullable(); // নাম (বাংলা)
            $table->string('name_en')->nullable(); // নাম (ইংরেজি)
            $table->date('dob')->nullable(); // জন্ম তারিখ
            $table->string('nid_birth_reg')->nullable(); // NID বা জন্ম নিবন্ধন
            $table->text('remarks')->nullable(); // মন্তব্য

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_children_details');
    }
};
