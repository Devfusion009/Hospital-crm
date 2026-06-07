<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHospitalIncomeLogTable extends Migration
{
    public function up()
    {
        Schema::create('hospital_income_log', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('Message', 255)->nullable()->comment('Human-readable description of event');
            $table->decimal('Debit', 12, 2)->default(0.00);
            $table->decimal('Credit', 12, 2)->default(0.00);
            $table->decimal('Vat', 10, 2)->default(0.00);
            $table->decimal('Service_Charge', 10, 2)->default(0.00);
            $table->decimal('Total_Income', 12, 2)->default(0.00);
            $table->string('Credit_Type', 50)->nullable();
            $table->string('Entry_Date', 10)->nullable()->index()->comment('Ymd formatted date string');
            $table->string('Entry_Time', 20)->nullable();
            $table->string('Entry_Year', 6)->nullable()->comment('YYYY string');
            $table->string('User_ID', 20)->nullable()->index()->comment('Emp_ID of the person creating the entry');
        });
    }

    public function down()
    {
        Schema::dropIfExists('hospital_income_log');
    }
}
