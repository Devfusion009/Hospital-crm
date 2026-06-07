<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDentalLogTable extends Migration
{
    public function up()
    {
        Schema::create('dental_log', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('P_ID', 30)->index();
            $table->string('R_ID', 20)->nullable();
            $table->string('D_ID', 20)->nullable()->comment('Dentist doctor ID');
            $table->string('Dental_Test_No', 30)->unique();
            $table->string('Reg_Date', 20)->nullable()->comment('dmY string');
            $table->decimal('Total_Amount', 10, 2)->default(0.00);
            $table->decimal('Payable_Amount', 10, 2)->default(0.00);
            $table->decimal('Discount', 10, 2)->default(0.00);
            $table->decimal('Paid', 10, 2)->default(0.00);
            $table->decimal('Received', 10, 2)->default(0.00);
            $table->decimal('Changes', 10, 2)->default(0.00);
            $table->decimal('Due_Amount', 10, 2)->default(0.00);
            $table->tinyInteger('Payment_Status')->default(0);
            $table->timestamp('Time_Stamp')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('dental_log');
    }
}
