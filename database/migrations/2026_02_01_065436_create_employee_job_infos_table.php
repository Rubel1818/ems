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
        Schema::create('employee_job_infos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');

            $table->date('joining_date')->nullable();
            $table->string('first_post_name')->nullable();
            $table->string('first_pay_scale')->nullable();

            $table->string('current_post_name_bn')->nullable();
            $table->string('current_post_name_en')->nullable();
            $table->string('current_pay_scale')->nullable();
            $table->date('current_post_joining_date')->nullable();

            $table->string('current_office_name')->nullable();
            $table->date('current_office_posting_date')->nullable();

            $table->date('permanent_date')->nullable();
            $table->string('service_book_file')->nullable();

            $table->string('gpf_account_number')->nullable();
            $table->string('gpf_type')->nullable(); // increment / without increment

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_job_infos');
    }
};
