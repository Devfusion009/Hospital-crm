<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransactionLogsTable extends Migration
{
    public function up()
    {
        Schema::create('transaction_logs', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('Acc_ID', 20)->index()->comment('Accountant performing the transaction');
            $table->string('Emp_ID', 20)->index()->comment('Employee being paid');
            $table->string('Log_Type', 20)->nullable();
            $table->string('Log_Message', 255)->nullable();
            $table->string('Log_Year', 6)->nullable();
            $table->decimal('Log_Amount', 12, 2)->default(0.00);
            $table->string('Log_Genre', 50)->nullable();
            $table->string('Log_Date', 20)->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('transaction_logs');
    }
}
