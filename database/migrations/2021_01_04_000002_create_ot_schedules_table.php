<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOtSchedulesTable extends Migration
{
    public function up()
    {
        Schema::create('ot_schedules', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('P_ID', 30)->index();
            $table->string('OT_No', 30)->unique()->comment('Unique operation reference number');
            $table->string('Operation_Date', 20)->nullable();
            $table->string('Operation_Start_Time', 20)->nullable();
            $table->string('Operation_Type', 100)->nullable();
            $table->string('Estimated_Duration', 50)->nullable();
            $table->string('Surgeon_ID', 20)->nullable()->comment('D_ID of primary surgeon');
            $table->string('Surgeon_Name', 100)->nullable();
            $table->string('OTO_ID', 20)->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ot_schedules');
    }
}
