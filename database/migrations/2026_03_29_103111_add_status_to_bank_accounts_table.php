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
        // চেক করা হচ্ছে কলামটি আগে থেকে আছে কি না
        if (!Schema::hasColumn('bank_accounts', 'status')) {
            Schema::table('bank_accounts', function (Blueprint $table) {
                $table->integer('status')->default(1)->after('user_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('bank_accounts', 'status')) {
            Schema::table('bank_accounts', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};
