<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOtAssistantLogsTable extends Migration
{
    public function up()
    {
        Schema::create('ot_assistant_logs', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('O_ID', 30)->index();
            $table->string('Assistant_Name', 100)->nullable();
            $table->decimal('Assistant_Fee', 10, 2)->default(0.00);
            $table->tinyInteger('Creditor_Status')->default(0)->comment('0=unpaid,1=paid');
            $table->decimal('Debt_Payed', 10, 2)->default(0.00);
        });
    }

    public function down()
    {
        Schema::dropIfExists('ot_assistant_logs');
    }
}
