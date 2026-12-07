<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Department;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $informatics = Department::where(
            'department_name',
            'Informatics Engineering'
        )->first();

        $civil = Department::where(
            'department_name',
            'Civil Engineering'
        )->first();

        $architecture = Department::where(
            'department_name',
            'Architecture'
        )->first();

        if (!$informatics || !$civil || !$architecture) {
            return;
        }

        $students = [
            [
                'full_name' => 'Ahmad Ahmad',
                'university_id' => '2023111',
                'national_id' => '1234567890',
                'birth_date' => '2005-05-12',
                'phone' => '0912345678',
                'email' => 'ahmad@example.com',
                'department_id' => $informatics->id,
                'academic_year' => '4',
                'status' => 'active',
            ],
            [
                'full_name' => 'Lina jamal',
                'university_id' => '2026002',
                'national_id' => '12345678902',
                'birth_date' => '2008-08-20',
                'phone' => '0923456789',
                'email' => 'sara@example.com',
                'department_id' => $informatics->id,
                'academic_year' => '1',
                'status' => 'active',
            ],
            [
                'full_name' => 'Salem Khaled',
                'university_id' => '2023003',
                'national_id' => '12345678903',
                'birth_date' => '2005-11-15',
                'phone' => '0934567890',
                'email' => 'omar@example.com',
                'department_id' => $civil->id,
                'academic_year' => '4',
                'status' => 'active',
            ],
            [
                'full_name' => 'Samia mohammed',
                'university_id' => '2026004',
                'national_id' => '12345678904',
                'birth_date' => '2005-02-10',
                'phone' => '0945678901',
                'email' => 'lina@example.com',
                'department_id' => $architecture->id,
                'academic_year' => '2',
                'status' => 'active',
            ],
            [
                'full_name' => 'Dania Jaber',
                'university_id' => '2026005',
                'national_id' => '12345678905',
                'birth_date' => '2003-09-25',
                'phone' => '0956789012',
                'email' => 'khaled@example.com',
                'department_id' => $civil->id,
                'academic_year' => '3',
                'status' => 'active',
            ],
        ];

        foreach ($students as $student) {
            Student::updateOrCreate(
                ['university_id' => $student['university_id']],
                $student
            );
        }
    }
}
