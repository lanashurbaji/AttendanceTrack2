<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SemesterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
{
    $semesters = [
        ['semester_name' => 'أول',   'start_date' => '2026-10-01', 'end_date' => '2027-01-31'],
        ['semester_name' => 'ثاني',  'start_date' => '2027-02-15', 'end_date' => '2027-06-15'],
        ['semester_name' => 'صيفي', 'start_date' => '2027-07-01', 'end_date' => '2027-08-31'],
    ];

    foreach ($semesters as $s) {
        \App\Models\Semester::create($s);
    }
}
}
