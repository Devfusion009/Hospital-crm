<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccountVariablesTable extends Migration
{
    public function up()
    {
        Schema::create('account_variables', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->decimal('Vat', 5, 2)->default(0.00);
            $table->decimal('Commission', 5, 2)->default(0.00);
            $table->decimal('Invigilator_Fee', 10, 2)->default(0.00);
            $table->decimal('Emergency_Fee', 10, 2)->default(0.00);
            $table->decimal('ER_Hospital_Percentage', 5, 2)->default(0.00);
            $table->decimal('Dental_Hospital_Percentage', 5, 2)->default(0.00);
            $table->decimal('Pathology_Hospital_Percentage', 5, 2)->default(0.00);
            $table->decimal('Physio_Hospital_Percentage', 5, 2)->default(0.00);
            $table->decimal('Ligation', 10, 2)->default(0.00);
            $table->decimal('Third_Seizure', 10, 2)->default(0.00);
            $table->string('Updater', 20)->nullable();
            $table->string('Update_Date', 20)->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('account_variables');
    }
}
