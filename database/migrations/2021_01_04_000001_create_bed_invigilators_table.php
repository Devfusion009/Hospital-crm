<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBedInvigilatorsTable extends Migration
{
    public function up()
    {
        Schema::create('bed_invigilators', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('A_ID', 30)->index()->comment('Admission log A_ID');
            $table->string('D_ID', 20)->nullable();
            $table->string('N_ID', 20)->nullable()->index()->comment('Recording nurse');
            $table->string('Duty_N_ID', 20)->nullable()->comment('Duty nurse performing visit');
            $table->string('B_ID', 20)->nullable();
            $table->string('Visit_Date', 20)->nullable();
            $table->decimal('Visit_Charge', 10, 2)->default(0.00);
            $table->string('Others', 255)->nullable()->comment('Description of other items used');
            $table->decimal('Others_Fee', 10, 2)->default(0.00);
            $table->integer('Others_Use_Count')->default(0);
            $table->string('Assistant_Name', 100)->nullable();
            $table->decimal('Assistant_Fee', 10, 2)->default(0.00);
            $table->tinyInteger('Creditor_Status')->default(0);
            $table->decimal('Debt_Payed', 10, 2)->default(0.00);
        });
    }

    public function down()
    {
        Schema::dropIfExists('bed_invigilators');
    }
}
