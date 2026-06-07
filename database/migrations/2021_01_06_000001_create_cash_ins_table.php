<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCashInsTable extends Migration
{
    public function up()
    {
        Schema::create('cash_ins', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('R_ID', 20)->index();
            $table->string('Cash_In_Date', 20)->nullable();
            $table->decimal('Cash_In_Amount', 12, 2)->default(0.00);
            $table->decimal('Amount_Received', 12, 2)->default(0.00);
        });
    }

    public function down()
    {
        Schema::dropIfExists('cash_ins');
    }
}
