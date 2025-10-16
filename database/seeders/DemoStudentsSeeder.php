<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Courses;

class DemoStudentsSeeder extends Seeder
{
    public function run()
    {
        $courses = Courses::pluck('id')->toArray();

        // Format: [first_name, middle_name (nullable), last_name, student_id, year_level]
        $students = [
            ['Kirk', null, 'Jendare Antig', 'STU001', '3rd Year'],
            ['Esidore', 'O.', 'Ayaton', 'STU002', '3rd Year'],
            ['John Paul', 'O.', 'Boholst', 'STU003', '3rd Year'],
            ['Alhamed', 'B.', 'Cebrano', 'STU004', '2nd Year'],
            ['Carl', 'Vincent B.', 'Dumo', 'STU005', '2nd Year'],
            ['Jeffer', 'L.', 'Empasis', 'STU006', '1st Year'],
            ['James', 'Kenneth M.', 'Enriquez', 'STU007', '1st Year'],
        ];

        foreach ($students as $i => $s) {
            Student::create([
                'first_name' => $s[0],
                'middle_name' => $s[1],
                'last_name' => $s[2],
                'student_id' => $s[3],
                'year_level' => $s[4],
                'academic_year' => '2025-2026',
                'status' => 'active',
                'course_id' => $courses[$i % max(1, count($courses))] ?? null,
            ]);
        }
    }
}
