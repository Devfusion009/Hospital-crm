<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReleaseLogsTable extends Migration
{
    public function up()
    {
        Schema::create('release_logs', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('A_ID', 30)->index();
            $table->decimal('Ward_Bill', 10, 2)->default(0.00);
            $table->decimal('Cabin_Bill', 10, 2)->default(0.00);
            $table->decimal('Ligation_Bill', 10, 2)->default(0.00);
            $table->decimal('Third_Seizure_Bill', 10, 2)->default(0.00);
            $table->decimal('OT_Bill', 10, 2)->default(0.00);
            $table->decimal('Surgeon_Bill', 10, 2)->default(0.00);
            $table->decimal('Anesthesia_Bill', 10, 2)->default(0.00);
            $table->decimal('Nurses_Bill', 10, 2)->default(0.00);
            $table->decimal('Assistant_Bill', 10, 2)->default(0.00);
            $table->decimal('Other_Bill', 10, 2)->default(0.00);
            $table->decimal('Visiting_Bill', 10, 2)->default(0.00);
            $table->decimal('Total_Bill', 10, 2)->default(0.00);
            $table->decimal('Discount', 10, 2)->default(0.00);
            $table->decimal('Estimate', 10, 2)->default(0.00)->comment('Amount already paid at admission');
            $table->decimal('Received', 10, 2)->default(0.00);
            $table->decimal('Changes', 10, 2)->default(0.00);
        });
    }

    public function down()
    {
        Schema::dropIfExists('release_logs');
    }
}
