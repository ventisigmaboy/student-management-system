<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = [
            [
                'course_code' => 'CS101',
                'course_name' => 'Introduction to Computer Science',
                'description' => 'Basic programming course covering fundamental concepts of computer science.',
                'credit_hours' => 3,
            ],
            [
                'course_code' => 'MATH201',
                'course_name' => 'Calculus 1',
                'description' => 'Introduction to differential and integral calculus.',
                'credit_hours' => 4,
            ],
            [
                'course_code' => 'CS201',
                'course_name' => 'Data Structures and Algorithms',
                'description' => 'Study of fundamental data structures and algorithms.',
                'credit_hours' => 4,
            ],
            [
                'course_code' => 'CS301',
                'course_name' => 'Web Development',
                'description' => 'Introduction to modern web development technologies.',
                'credit_hours' => 3,
            ],
            [
                'course_code' => 'CS401',
                'course_name' => 'Database Systems',
                'description' => 'Fundamentals of database design and implementation.',
                'credit_hours' => 3,
            ]
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }
    }
}
