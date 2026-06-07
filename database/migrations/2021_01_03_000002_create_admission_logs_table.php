<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdmissionLogsTable extends Migration
{
    public function up()
    {
        Schema::create('admission_logs', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('A_ID', 30)->unique();
            $table->string('P_ID', 30)->index();
            $table->string('R_ID', 20)->nullable();
            $table->string('B_ID', 20)->nullable()->index();
            $table->string('D_ID', 20)->nullable();
            // Present address
            $table->string('Pre_Vill', 100)->nullable();
            $table->string('Pre_PO', 100)->nullable();
            $table->string('Pre_Upa', 100)->nullable();
            $table->string('Pre_Dist', 100)->nullable();
            // Permanent address
            $table->string('Per_Vill', 100)->nullable();
            $table->string('Per_PO', 100)->nullable();
            $table->string('Per_Upa', 100)->nullable();
            $table->string('Per_Dist', 100)->nullable();
            // Admission info
            $table->string('Admission_Date', 20)->nullable();
            $table->timestamp('Admission_Timestamp')->nullable();
            $table->string('Religion', 30)->nullable();
            $table->string('Consultant', 100)->nullable();
            $table->string('Emergency_Rel_Add', 200)->nullable();
            $table->string('Emergency_Number', 20)->nullable();
            // Billing flags
            $table->tinyInteger('Package_Confirmation')->default(0);
            $table->tinyInteger('Ligation')->default(0);
            $table->tinyInteger('Third_Seizure')->default(0);
            $table->decimal('Admission_Fee', 10, 2)->default(0.00);
            $table->decimal('Paid_Amount', 10, 2)->default(0.00);
            $table->decimal('Changes', 10, 2)->default(0.00);
            // Updated by accountant on discharge
            $table->string('Update_date', 20)->nullable();
            $table->timestamp('Update_Timestamp')->nullable();
            $table->integer('Ward_Days')->nullable();
            $table->integer('Cabin_Days')->nullable();
            $table->string('Previous_Ward', 20)->nullable();
            $table->string('Previous_Cabin', 20)->nullable();
            $table->tinyInteger('OT_Confirmation')->default(0);
            $table->tinyInteger('Payment_Confirmation')->default(0);
            $table->decimal('Bed_Bill', 10, 2)->nullable();
            $table->decimal('Discount', 10, 2)->nullable();
            $table->string('Discharge_Date', 20)->nullable();
            $table->timestamp('Discharge_Timestamp')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('admission_logs');
    }
}
