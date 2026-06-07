<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpecialtyDepartmentSeeder extends Seeder
{
    public function run()
    {
        $specialties = [
            'Anesthesiology',
            'Cardiology',
            'Cardiac Surgery',
            'Colorectal Surgery',
            'Dental & Oral Surgery',
            'Dermatology',
            'Emergency Medicine',
            'Endocrinology',
            'ENT (Otolaryngology)',
            'Gastroenterology',
            'General Medicine',
            'General Surgery',
            'Geriatrics',
            'Gynecology & Obstetrics',
            'Hematology',
            'Hepatology',
            'Infectious Disease',
            'Neonatology',
            'Nephrology',
            'Neurology',
            'Neurosurgery',
            'Nutrition & Dietetics',
            'Oncology',
            'Ophthalmology',
            'Orthopedic Surgery',
            'Pathology',
            'Pediatrics',
            'Physical Medicine & Rehabilitation',
            'Plastic & Reconstructive Surgery',
            'Psychiatry',
            'Pulmonology',
            'Radiology',
            'Rheumatology',
            'Thoracic Surgery',
            'Urology',
            'Vascular Surgery',
        ];

        foreach ($specialties as $s) {
            DB::table('specialties')->updateOrInsert(['Specialty' => $s], ['Specialty' => $s]);
        }

        // Map department name → parent specialty name
        $departmentMap = [
            'Cardiology'        => 'Cardiology',
            'Dental'            => 'Dental & Oral Surgery',
            'Dermatology'       => 'Dermatology',
            'Emergency'         => 'Emergency Medicine',
            'ENT'               => 'ENT (Otolaryngology)',
            'Gastroenterology'  => 'Gastroenterology',
            'General Medicine'  => 'General Medicine',
            'General Surgery'   => 'General Surgery',
            'Gynecology'        => 'Gynecology & Obstetrics',
            'ICU'               => 'General Medicine',
            'Maternity'         => 'Gynecology & Obstetrics',
            'Medicine'          => 'General Medicine',
            'Neonatology'       => 'Neonatology',
            'Nephrology'        => 'Nephrology',
            'Neurology'         => 'Neurology',
            'Neurosurgery'      => 'Neurosurgery',
            'Oncology'          => 'Oncology',
            'Ophthalmology'     => 'Ophthalmology',
            'Orthopedics'       => 'Orthopedic Surgery',
            'Pathology'         => 'Pathology',
            'Pediatrics'        => 'Pediatrics',
            'Physiotherapy'     => 'Physical Medicine & Rehabilitation',
            'Psychiatry'        => 'Psychiatry',
            'Pulmonology'       => 'Pulmonology',
            'Radiology'         => 'Radiology',
            'Surgery'           => 'General Surgery',
            'Urology'           => 'Urology',
        ];

        foreach ($departmentMap as $dept => $specialtyName) {
            $specialty = DB::table('specialties')->where('Specialty', $specialtyName)->first();
            $specialtyId = $specialty ? $specialty->id : null;
            DB::table('departments')->updateOrInsert(
                ['Department' => $dept],
                ['Department' => $dept, 'specialty_id' => $specialtyId]
            );
        }
    }
}
