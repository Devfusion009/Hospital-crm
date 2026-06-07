<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOtNursesLogsTable extends Migration
{
    public function up()
    {
        Schema::create('ot_nurses_logs', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('N_ID', 20)->index();
            $table->string('O_ID', 30)->index();
            $table->string('Nurse_Name', 100)->nullable();
            $table->decimal('Nurse_Fee', 10, 2)->default(0.00);
        });
    }

    public function down()
    {
        Schema::dropIfExists('ot_nurses_logs');
    }
}
