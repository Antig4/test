<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Courses;
use App\Models\Department;

class DemoCoursesSeeder extends Seeder
{
    public function run()
    {
        $dept = Department::first();
        Courses::create(['code'=>'1','name'=>'Bachelor of Science in Information Technology','department_id'=>$dept->id]);
        Courses::create(['code'=>'2','name'=>'Bachelor of Science in Computer Science','department_id'=>$dept->id]);
        Courses::create(['code'=>'3','name'=>'Bachelor of Science in Business Administration','department_id'=>$dept->id]);
        Courses::create(['code'=>'4','name'=>'Bachelor of Science in Engineering','department_id'=>$dept->id]);
        Courses::create(['code'=>'5','name'=>'Bachelor of Science in Hospitality Management','department_id'=>$dept->id]);
    }
}
