<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;

class DemoDepartmentsSeeder extends Seeder
{
    public function run()
    {
        $departments = ['Information Technology','Computer Science','Business Administration','Engineering','Hospitality Management'];
        foreach ($departments as $d) {
            Department::create(['name'=>$d]);
        }
    }
}
