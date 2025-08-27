<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\Course;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all students and courses
        $students = Student::all();
        $courses = Course::all();

        // For each student, enroll them in 1-3 random courses
        foreach ($students as $student) {
            // Get 1-3 random courses that the student is not already enrolled in
            $randomCourses = $courses->random(rand(1, 3));
            
            // Create enrollments with enrollment dates within the last year
            foreach ($randomCourses as $course) {
                $enrollmentDate = now()->subDays(rand(1, 365))->format('Y-m-d');
                
                // Use syncWithoutDetaching to avoid duplicate enrollments
                $student->courses()->syncWithoutDetaching([
                    $course->id => ['enrollment_date' => $enrollmentDate]
                ]);
            }
        }
    }
}