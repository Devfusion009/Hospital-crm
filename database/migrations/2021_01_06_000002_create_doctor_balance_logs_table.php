<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDoctorBalanceLogsTable extends Migration
{
    public function up()
    {
        Schema::create('doctor_balance_logs', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('D_ID', 20)->index();
            $table->string('B_Date', 20)->nullable();
            $table->decimal('Credit', 12, 2)->default(0.00);
            $table->decimal('Debit', 12, 2)->default(0.00);
            $table->decimal('Commission', 10, 2)->default(0.00);
            $table->decimal('Income', 12, 2)->default(0.00)->comment('Net amount after commission');
            $table->decimal('Current_Balance', 12, 2)->default(0.00);
            $table->string('Acc_ID', 20)->nullable()->comment('Accountant who processed withdrawal');
            $table->string('O_ID', 30)->nullable()->comment('transaction_logs reference');
        });
    }

    public function down()
    {
        Schema::dropIfExists('doctor_balance_logs');
    }
}
