<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Section;

class StudentSectionSeeder extends Seeder
{
    public function run(): void
    {
        $student = Student::first();
        $section = Section::first();

        if (!$student || !$section) {
            return;
        }

        // Add registration only if it does not already exist
        $student->sections()->syncWithoutDetaching([
            $section->id => [
                'registration_date' => '2026-11-01',
            ],
        ]);
    }
}