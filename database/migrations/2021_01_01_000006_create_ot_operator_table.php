<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOtOperatorTable extends Migration
{
    public function up()
    {
        Schema::create('ot_operator', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('OTO_ID', 20)->unique();
            $table->string('OTO_Name', 100);
            $table->string('OTO_Gender', 10);
        });
    }

    public function down()
    {
        Schema::dropIfExists('ot_operator');
    }
}
