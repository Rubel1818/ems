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
        Schema::table('sections', function (Blueprint $table) {
            // বাংলা এবং ইংরেজি নামের কম্বিনেশনকে ইউনিক করা হচ্ছে
            $table->unique(['section_name_bn', 'section_name_en'], 'sections_bn_en_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sections', function (Blueprint $table) {
            // ইউনিক ইনডেক্সটি ড্রপ করার জন্য (রোলব্যাক করলে কাজে লাগবে)
            $table->dropUnique('sections_bn_en_unique');
        });
    }
};
