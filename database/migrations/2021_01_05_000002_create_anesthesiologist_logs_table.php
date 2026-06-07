<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnesthesiologistLogsTable extends Migration
{
    public function up()
    {
        Schema::create('anesthesiologist_logs', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('Ans_ID', 20)->comment('D_ID of anesthesiologist');
            $table->string('O_ID', 30)->index();
            $table->string('Anesthesiologist_Name', 100)->nullable();
            $table->decimal('Anesthesiologist_Fee', 10, 2)->default(0.00);
            $table->decimal('Anesthesiologist_Discount', 10, 2)->default(0.00);
            $table->decimal('Anesthesiologist_Income', 10, 2)->default(0.00);
        });
    }

    public function down()
    {
        Schema::dropIfExists('anesthesiologist_logs');
    }
}
