<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdminActivityLogTable extends Migration
{
    public function up()
    {
        Schema::create('admin_activity_log', function (Blueprint $table) {
            $table->id('AI_ID');
            $table->string('Ad_ID', 20)->index();
            $table->text('Log')->nullable();
            $table->timestamp('Time_Stamp')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('admin_activity_log');
    }
}
