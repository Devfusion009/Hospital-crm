<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccountsTable extends Migration
{
    public function up()
    {
        Schema::create('accounts', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('Acc_ID', 20)->unique();
            $table->string('Acc_Name', 100);
            $table->string('Acc_Gender', 10);
            $table->string('Acc_Email', 150)->nullable();
            $table->string('Acc_Phone', 20)->nullable();
            $table->string('Acc_Image', 255)->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('accounts');
    }
}
