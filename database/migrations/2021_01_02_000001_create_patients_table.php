<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePatientsTable extends Migration
{
    public function up()
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('P_ID', 30)->unique();
            $table->string('Patient_Name', 100);
            $table->string('Patient_Gender', 10);
            $table->string('Patient_Age', 20)->nullable();
            $table->string('Cell_Number', 20)->nullable();
            $table->string('NID', 50)->nullable();
            $table->string('NID_Type', 30)->nullable();
            $table->string('Ad_Date', 20)->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('patients');
    }
}
