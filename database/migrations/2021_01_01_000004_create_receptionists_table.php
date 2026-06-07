<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReceptionistsTable extends Migration
{
    public function up()
    {
        Schema::create('receptionists', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('R_ID', 20)->unique();
            $table->string('R_Name', 100);
            $table->string('R_Gender', 10);
            $table->string('R_Email', 150)->nullable();
            $table->string('R_Phone', 20)->nullable();
            $table->string('R_Image', 255)->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('receptionists');
    }
}
