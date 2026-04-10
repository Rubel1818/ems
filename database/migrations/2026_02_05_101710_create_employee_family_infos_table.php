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
        Schema::create('employee_family_infos', function (Blueprint $table) {
            $table->id();

            // marital info
            $table->string('maritalStatus')->nullable();
            $table->string('spouse_name_bn')->nullable();
            $table->string('spouse_name_en')->nullable();
            $table->date('spouse_dob')->nullable();
            $table->string('marriage_certificate')->nullable();
            $table->string('spouse_nid_birth_reg')->nullable();

            // extra personal info
            $table->string('blood_group')->nullable();
            $table->string('alternate_mobile')->nullable();
            $table->string('etin_number')->nullable();

            // identity
            $table->string('religion')->nullable();
            $table->string('gender')->nullable();
            $table->string('email')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('employee_family_infos');
    }
    
};
