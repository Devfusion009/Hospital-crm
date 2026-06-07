<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNurseBalanceLogsTable extends Migration
{
    public function up()
    {
        Schema::create('nurse_balance_logs', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('N_ID', 20)->index();
            $table->string('B_Date', 20)->nullable();
            $table->decimal('Credit', 12, 2)->default(0.00);
            $table->decimal('Debit', 12, 2)->default(0.00);
            $table->decimal('Current_Balance', 12, 2)->default(0.00);
            $table->string('Acc_ID', 20)->nullable();
            $table->string('O_ID', 30)->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('nurse_balance_logs');
    }
}
