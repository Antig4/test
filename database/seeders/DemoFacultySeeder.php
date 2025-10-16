<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Faculty;

class DemoFacultySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faculties = [
            [
                'faculty_id' => 'FAC001',
                'first_name' => 'John',
                'middle_name' => null,
                'last_name' => 'Doe',
                'email' => 'john@example.com',
                'department_id' => 1,
                'status' => 'active',
            ],
            [
                'faculty_id' => 'FAC002',
                'first_name' => 'Jane',
                'middle_name' => null,
                'last_name' => 'Smith',
                'email' => 'jane@example.com',
                'department_id' => 2,
                'status' => 'active',
            ],
            [
                'faculty_id' => 'FAC003',
                'first_name' => 'Mark',
                'middle_name' => null,
                'last_name' => 'Taylor',
                'email' => 'mark@example.com',
                'department_id' => 3,
                'status' => 'active',
            ],
            // Add more sample faculties if needed
        ];

        foreach ($faculties as $faculty) {
            Faculty::create($faculty);
        }
    }
}
