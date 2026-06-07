<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMissingColumnsToTestTables extends Migration
{
    public function up()
    {
        // pathology_info is used for Pathology/Hormone/USG/X-Ray/Others tests.
        // Groups  : which test category the row belongs to
        // Test_Fee: the test price (controller uses Test_Fee, not the wrong 'Price' column)
        // Room_No : lab/room identifier
        // State   : 1=active, 0=blocked
        Schema::table('pathology_info', function (Blueprint $table) {
            if (!Schema::hasColumn('pathology_info', 'Groups')) {
                $table->string('Groups', 50)->nullable()->after('Test_Name');
            }
            if (!Schema::hasColumn('pathology_info', 'Test_Fee')) {
                $table->decimal('Test_Fee', 10, 2)->default(0.00)->after('Groups');
            }
            if (!Schema::hasColumn('pathology_info', 'Room_No')) {
                $table->string('Room_No', 20)->nullable()->after('Test_Fee');
            }
            if (!Schema::hasColumn('pathology_info', 'State')) {
                $table->tinyInteger('State')->default(1)->after('Room_No');
            }
        });

        // dental_info is used for Dental tests.
        // Rate : the dental test rate (controller uses Rate, not the wrong 'Price' column)
        // State: 1=active, 0=blocked
        Schema::table('dental_info', function (Blueprint $table) {
            if (!Schema::hasColumn('dental_info', 'Rate')) {
                $table->decimal('Rate', 10, 2)->default(0.00)->after('Test_Name');
            }
            if (!Schema::hasColumn('dental_info', 'State')) {
                $table->tinyInteger('State')->default(1)->after('Rate');
            }
        });
    }

    public function down()
    {
        Schema::table('pathology_info', function (Blueprint $table) {
            $table->dropColumn(['Groups', 'Test_Fee', 'Room_No', 'State']);
        });

        Schema::table('dental_info', function (Blueprint $table) {
            $table->dropColumn(['Rate', 'State']);
        });
    }
}
