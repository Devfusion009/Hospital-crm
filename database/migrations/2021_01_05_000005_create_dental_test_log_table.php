<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDentalTestLogTable extends Migration
{
    public function up()
    {
        Schema::create('dental_test_log', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('Dental_Test_No', 30)->index()->comment('FK → dental_log.Dental_Test_No');
            $table->string('Test_Name', 150)->nullable();
            $table->decimal('Price', 10, 2)->default(0.00);
            $table->decimal('Hospital', 10, 2)->default(0.00);
            $table->decimal('DMO', 10, 2)->default(0.00);
            $table->decimal('Nurse', 10, 2)->default(0.00);
            $table->decimal('Assistant', 10, 2)->default(0.00);
        });
    }

    public function down()
    {
        Schema::dropIfExists('dental_test_log');
    }
}
