<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmergencyLogTable extends Migration
{
    public function up()
    {
        Schema::create('emergency_log', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('Name', 100)->comment('Patient name (may not be registered)');
            $table->string('Ref_Name', 100)->nullable()->comment('Referred by name');
            $table->string('Ref_Cell_Number', 20)->nullable();
            $table->string('D_ID', 20)->nullable();
            $table->string('R_ID', 20)->nullable();
            $table->decimal('Bill', 10, 2)->default(0.00);
            $table->decimal('Received', 10, 2)->default(0.00);
            $table->decimal('Changes', 10, 2)->default(0.00);
            $table->string('Reg_Date', 20)->nullable();
            $table->timestamp('Time_Stamp')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('emergency_log');
    }
}
