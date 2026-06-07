<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDoctorsTable extends Migration
{
    public function up()
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('D_ID', 20)->unique();
            $table->string('Dr_Name', 100);
            $table->string('Dr_Gender', 10);
            $table->string('Specialty', 100)->nullable();
            $table->string('Department', 100)->nullable();
            $table->decimal('Basic_Fee', 10, 2)->default(0.00);
            $table->decimal('Second_Visit_Discount', 10, 2)->default(0.00);
            $table->string('Dr_Image', 255)->nullable();
            $table->integer('Patient_Cap')->default(0);
            $table->decimal('Wallet', 12, 2)->default(0.00);
        });
    }

    public function down()
    {
        Schema::dropIfExists('doctors');
    }
}
