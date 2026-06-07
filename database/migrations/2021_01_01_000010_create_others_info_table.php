<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOthersInfoTable extends Migration
{
    public function up()
    {
        Schema::create('others_info', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('Other_Name', 150);
            $table->string('Unit', 30)->nullable();
            $table->decimal('Hospital', 10, 2)->default(0.00);
            $table->decimal('DMO', 10, 2)->default(0.00);
            $table->decimal('Nurse', 10, 2)->default(0.00);
            $table->decimal('Assistant', 10, 2)->default(0.00);
            $table->decimal('Total', 10, 2)->default(0.00);
        });
    }

    public function down()
    {
        Schema::dropIfExists('others_info');
    }
}
