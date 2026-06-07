<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccountVariablesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('account_variables')->updateOrInsert(
            [],
            [
                'Vat'                           => 0,
                'Commission'                    => 0,
                'Invigilator_Fee'               => 200,
                'Emergency_Fee'                 => 500,
                'ER_Hospital_Percentage'        => 60,
                'Dental_Hospital_Percentage'    => 60,
                'Pathology_Hospital_Percentage' => 60,
                'Physio_Hospital_Percentage'    => 60,
                'Ligation'                      => 5000,
                'Third_Seizure'                 => 3000,
            ]
        );
    }
}
