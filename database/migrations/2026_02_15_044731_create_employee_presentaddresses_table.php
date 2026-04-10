<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('employee_presentaddresses', function (Blueprint $table) {

            $table->id();

            // Employee Relation
            $table->unsignedBigInteger('employee_id');

            // Address Fields
            $table->text('address_bn')->nullable();
            $table->text('address_en')->nullable();

            $table->string('district')->nullable();
            $table->string('upazila')->nullable();

            $table->timestamps();

            // Foreign Key
            $table->foreign('employee_id')
                ->references('id')
                ->on('employees')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('employee_presentaddresses');
    }
};
