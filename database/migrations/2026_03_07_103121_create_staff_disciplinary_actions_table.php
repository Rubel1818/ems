<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('staff_disciplinary_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // কর্মচারী আইডি
            $table->date('judgment_date'); // রায়ের তারিখ
            $table->string('punishment_type'); // লঘু দণ্ড / গুরু দণ্ড
            $table->text('punishment_details'); // শাস্তির বিস্তারিত
            $table->string('case_file')->nullable(); // রায়ের কপি (ঐচ্ছিক)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff_disciplinary_actions');
    }
};
