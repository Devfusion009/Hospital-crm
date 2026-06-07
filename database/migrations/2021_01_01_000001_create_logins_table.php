<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLoginsTable extends Migration
{
    public function up()
    {
        Schema::create('logins', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('Emp_ID', 20)->unique();
            $table->string('Log_Password', 255);
            $table->tinyInteger('status')->default(0);
        });
    }

    public function down()
    {
        Schema::dropIfExists('logins');
    }
}
