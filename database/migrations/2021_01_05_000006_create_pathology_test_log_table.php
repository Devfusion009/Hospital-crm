<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePathologyTestLogTable extends Migration
{
    public function up()
    {
        Schema::create('pathology_test_log', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('Test_No', 30)->index()->comment('FK → pathology_log.Test_No');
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
        Schema::dropIfExists('pathology_test_log');
    }
}
