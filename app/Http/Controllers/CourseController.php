<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Courses;
use App\Models\Department;

class CourseController extends Controller
{
    public function index()
    {
        // Eager load departments to show the correct name per course
        $courses = Courses::with('department')->get();
        $departments = Department::all();

        return view('courses.index', compact('courses', 'departments'));
    }

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'department_id' => 'required|exists:departments,id',
        'status' => 'required',
    ]);

    $lastCourse = Courses::orderBy('id', 'desc')->first();
    $nextNumber = $lastCourse ? $lastCourse->id + 1 : 1;
    $code = $nextNumber; // plain numbers like 1, 2, 3

    Courses::create([
        'code' => $code,
        'name' => $request->name,
        'department_id' => $request->department_id,
        'status' => $request->status,
    ]);

    return redirect()->route('courses.index')->with('success', 'Course added successfully.');
}

public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required',
        'department_id' => 'required|exists:departments,id',
        'status' => 'required',
    ]);

    $course = Courses::findOrFail($id);
    $course->update([
        'name' => $request->name,
        'department_id' => $request->department_id,
        'status' => $request->status,
    ]);

    return redirect()->route('courses.index')->with('success', 'Course updated successfully.');
}

}
