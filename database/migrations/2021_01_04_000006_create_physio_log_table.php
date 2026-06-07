<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePhysioLogTable extends Migration
{
    public function up()
    {
        Schema::create('physio_log', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('P_ID', 30)->index();
            $table->string('R_ID', 20)->nullable();
            $table->string('D_ID', 20)->nullable()->comment('Referring / treating doctor');
            $table->decimal('Fee', 10, 2)->default(0.00);
            $table->decimal('Received', 10, 2)->default(0.00);
            $table->decimal('Changes', 10, 2)->default(0.00);
            $table->string('Reg_Date', 20)->nullable();
            $table->timestamp('Time_Stamp')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('physio_log');
    }
}
