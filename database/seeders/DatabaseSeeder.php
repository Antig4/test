<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            DemoDepartmentsSeeder::class,
            DemoCoursesSeeder::class,
            DemoFacultySeeder::class,
            DemoStudentsSeeder::class,
            DemoAdminUserSeeder::class,
        ]);
    }
}
