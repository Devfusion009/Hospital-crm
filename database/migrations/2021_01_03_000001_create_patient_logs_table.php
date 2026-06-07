<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePatientLogsTable extends Migration
{
    public function up()
    {
        Schema::create('patient_logs', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('P_ID', 30)->index();
            $table->string('Ap_Date', 20)->nullable();
            $table->string('Ap_Time', 20)->nullable();
            $table->string('D_ID', 20)->nullable()->index();
            $table->decimal('Basic_Fee', 10, 2)->default(0.00);
            $table->decimal('Discount', 10, 2)->default(0.00);
            $table->decimal('Received', 10, 2)->default(0.00);
            $table->decimal('Changes', 10, 2)->default(0.00)->comment('Change returned');
            $table->decimal('Final_Fee', 10, 2)->default(0.00);
            $table->tinyInteger('Payment_Status')->default(0);
            $table->tinyInteger('Treatment_Status')->default(0);
            $table->string('Token', 50)->nullable();
            $table->string('Random_code', 50)->nullable();
            $table->string('R_ID', 20)->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('patient_logs');
    }
}
