<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pay_scales', function (Blueprint $table) {
            // 'grade' ফিল্ডের পরে 'basic' ফিল্ডটি যোগ করা হচ্ছে
            $table->decimal('basic', 12, 2)->nullable()->after('grade');
        });
    }

    public function down(): void
    {
        Schema::table('pay_scales', function (Blueprint $table) {
            $table->dropColumn('basic');
        });
    }
};
