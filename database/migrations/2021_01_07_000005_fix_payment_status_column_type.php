<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FixPaymentStatusColumnType extends Migration
{
    public function up()
    {
        // All three tables store 'Paid'/'Due' as strings, but were mistakenly
        // created as tinyInteger. Using raw SQL since doctrine/dbal is not installed.
        DB::statement("ALTER TABLE patient_logs MODIFY COLUMN Payment_Status VARCHAR(10) NOT NULL DEFAULT 'Due'");
        DB::statement("ALTER TABLE dental_log MODIFY COLUMN Payment_Status VARCHAR(10) NOT NULL DEFAULT 'Due'");
        DB::statement("ALTER TABLE pathology_log MODIFY COLUMN Payment_Status VARCHAR(10) NOT NULL DEFAULT 'Due'");
    }

    public function down()
    {
        DB::statement("ALTER TABLE patient_logs MODIFY COLUMN Payment_Status TINYINT NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE dental_log MODIFY COLUMN Payment_Status TINYINT NOT NULL DEFAULT 0");
        DB::statement("ALTER TABLE pathology_log MODIFY COLUMN Payment_Status TINYINT NOT NULL DEFAULT 0");
    }
}
