<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSurgeonLogsTable extends Migration
{
    public function up()
    {
        Schema::create('surgeon_logs', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('D_ID', 20)->index()->comment('Surgeon doctor ID');
            $table->string('O_ID', 30)->index();
            $table->string('Surgeon_Name', 100)->nullable();
            $table->decimal('Surgeon_Fee', 10, 2)->default(0.00);
            $table->decimal('Surgeon_Discount', 10, 2)->default(0.00);
            $table->decimal('Surgeon_Income', 10, 2)->default(0.00);
        });
    }

    public function down()
    {
        Schema::dropIfExists('surgeon_logs');
    }
}
