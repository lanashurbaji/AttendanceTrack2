<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            [
                'course_name' => 'Database Systems',
                'course_code' => 'CS301',
                'credit_hours' => 3,
            ],
            [
                'course_name' => 'Web Programming',
                'course_code' => 'CS302',
                'credit_hours' => 3,
            ],
            [
                'course_name' => 'Programming Fundamentals',
                'course_code' => 'CS101',
                'credit_hours' => 4,
            ],
        ];

        foreach ($courses as $course) {
            Course::updateOrCreate(
                ['course_code' => $course['course_code']],
                $course
            );
        }
    }
}
