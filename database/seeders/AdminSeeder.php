<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('admin')->updateOrInsert(
            ['Ad_ID' => 'AD-M-001'],
            [
                'Ad_Name'   => 'Admin',
                'Ad_Gender' => 'Male',
                'Ad_Email'  => 'admin@hospital.com',
                'Ad_Phone'  => null,
                'Ad_Image'  => null,
            ]
        );

        DB::table('logins')->updateOrInsert(
            ['Emp_ID' => 'AD-M-001'],
            [
                'Log_Password' => Hash::make('admin123'),
                'status'       => 1,
            ]
        );
    }
}
