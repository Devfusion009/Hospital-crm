<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBedsTable extends Migration
{
    public function up()
    {
        Schema::create('beds', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('B_ID', 20)->unique();
            $table->string('Bed_No', 20)->nullable();
            $table->string('Bed_Type', 50)->nullable();
            $table->string('Quality', 50)->nullable();
            $table->string('Room_No', 20)->nullable();
            $table->string('Floor_No', 20)->nullable();
            $table->string('B_Location', 100)->nullable();
            $table->decimal('Admission_Fee', 10, 2)->default(0.00);
            $table->decimal('Normal_Pricing', 10, 2)->default(0.00);
            $table->decimal('Package_Pricing', 10, 2)->default(0.00);
            $table->integer('Day_Range')->default(0);
            $table->tinyInteger('Confirmation')->default(0);
        });
    }

    public function down()
    {
        Schema::dropIfExists('beds');
    }
}
