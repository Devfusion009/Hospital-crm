<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNursesTable extends Migration
{
    public function up()
    {
        Schema::create('nurses', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('N_ID', 20)->unique();
            $table->string('N_Name', 100);
            $table->string('N_Gender', 10);
            $table->decimal('Wallet', 12, 2)->default(0.00);
        });
    }

    public function down()
    {
        Schema::dropIfExists('nurses');
    }
}
