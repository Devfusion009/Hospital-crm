<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdminTable extends Migration
{
    public function up()
    {
        Schema::create('admin', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('Ad_ID', 20)->unique();
            $table->string('Ad_Name', 100);
            $table->string('Ad_Gender', 10);
            $table->string('Ad_Email', 150)->nullable();
            $table->string('Ad_Phone', 20)->nullable();
            $table->string('Ad_Image', 255)->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('admin');
    }
}
