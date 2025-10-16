<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Faculty;
use App\Models\Courses;
use App\Models\Department;

class DashboardController extends Controller
{
    public function index()
{
    $activeStudents = Student::where('status','active')->count();
    $facultyMembers  = Faculty::count();
    $activeCourses   = Courses::count();
    $departments     = Department::count();

    $recentStudents = Student::with('course')->orderBy('created_at','desc')->limit(15)->get();
    $coursesOverview = Courses::with('department')->get();

    return view('dashboard.index', compact(
        'activeStudents','facultyMembers','activeCourses','departments','recentStudents','coursesOverview'
    ));
}

}
