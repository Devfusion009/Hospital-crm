<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDoctorSchedulesTable extends Migration
{
    public function up()
    {
        Schema::create('doctor_schedules', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('D_ID', 20)->index();
            $table->string('F', 10)->nullable()->comment('From time');
            $table->string('T', 10)->nullable()->comment('To time');
            $table->string('Sat', 10)->nullable();
            $table->string('Sun', 10)->nullable();
            $table->string('Mon', 10)->nullable();
            $table->string('Tue', 10)->nullable();
            $table->string('Wed', 10)->nullable();
            $table->string('Thu', 10)->nullable();
            $table->string('Fri', 10)->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('doctor_schedules');
    }
}
