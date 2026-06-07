<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOtLogsTable extends Migration
{
    public function up()
    {
        Schema::create('ot_logs', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('O_ID', 30)->unique();
            $table->string('P_ID', 30)->index();
            $table->string('A_ID', 30)->nullable()->index()->comment('Admission log ID');
            $table->string('D_ID', 20)->nullable()->comment('Primary surgeon D_ID');
            $table->string('OTO_ID', 20)->nullable();
            $table->string('OT_No', 30)->nullable()->comment('Linked schedule OT_No');
            $table->string('O_Type', 100)->nullable()->comment('Operation type');
            $table->string('Anesthesia_Type', 50)->nullable();
            $table->string('O_Date', 20)->nullable();
            $table->string('O_Time', 20)->nullable();
            $table->string('O_Duration', 50)->nullable();
            $table->decimal('OT_Charge', 10, 2)->default(0.00);
            $table->decimal('OT_Charge_Discount', 10, 2)->default(0.00);
            $table->decimal('OT_Charge_Income', 10, 2)->default(0.00)->comment('OT_Charge - OT_Charge_Discount');
            $table->string('Others', 255)->nullable()->comment('Description of other charges');
            $table->decimal('Others_Charges', 10, 2)->default(0.00);
            $table->decimal('Total', 10, 2)->default(0.00);
            $table->timestamp('Timestamp')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ot_logs');
    }
}
