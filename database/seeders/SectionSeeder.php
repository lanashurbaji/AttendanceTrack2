<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Section;
use App\Models\Course;
use App\Models\User;
use App\Models\Semester;

class SectionSeeder extends Seeder
{
    public function run(): void
    {
        $course = Course::first();
        $instructor = User::first();
        $semester = Semester::first();

        if (!$course || !$instructor || !$semester) {
            return;
        }

        $sections = [
            [
                'section_name' => 'Section A',
                'course_id' => $course->id,
                'instructor_id' => $instructor->id,
                'semester_id' => $semester->id,
                'capacity' => 30,
            ],
            [
                'section_name' => 'Section B',
                'course_id' => $course->id,
                'instructor_id' => $instructor->id,
                'semester_id' => $semester->id,
                'capacity' => 25,
            ],
        ];

        foreach ($sections as $section) {
           Section::updateOrCreate(
    [
        'section_name' => $section['section_name'],
        'course_id' => $section['course_id'],
        'semester_id' => $section['semester_id'],
    ],
    $section
);
        }
    }
}