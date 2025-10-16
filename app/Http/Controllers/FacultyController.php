<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Faculty;
use App\Models\Department;

class FacultyController extends Controller
{
    public function index()
    {
        // Load all faculties with their department
        $faculties = Faculty::with('department')->get();
        $departments = Department::all();

        return view('faculty.index', compact('faculties', 'departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'faculty_id' => 'required|unique:faculty,faculty_id',
            'first_name' => 'required',
            'middle_name' => 'nullable',
            'last_name' => 'required',
            'email' => 'nullable|email|unique:faculty,email',
            'department_id' => 'required|exists:departments,id',
            'status' => 'required',
        ]);

        Faculty::create([
            'faculty_id' => $request->faculty_id,
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name' => $request->last_name,
            'email' => $request->email ?? '',
            'department_id' => $request->department_id,
            'status' => $request->status,
        ]);

        return redirect()->route('faculties.index')->with('success', 'Faculty added successfully.');
    }

    public function edit($id)
    {
        $faculty = Faculty::findOrFail($id);
        $departments = Department::all();

        return view('faculty.edit', compact('faculty', 'departments'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'faculty_id' => 'required',
            'first_name' => 'required',
            'last_name' => 'required',
            'department_id' => 'required|exists:departments,id',
            'status' => 'required',
        ]);

        $faculty = Faculty::findOrFail($id);
        $faculty->update([
            'faculty_id' => $request->faculty_id,
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name' => $request->last_name,
            'email' => $request->email ?? '',
            'department_id' => $request->department_id,
            'status' => $request->status,
        ]);

        return redirect()->route('faculties.index')->with('success', 'Faculty updated successfully.');
    }

    public function destroy($id)
    {
        $faculty = Faculty::findOrFail($id);
        $faculty->delete();

        return redirect()->route('faculties.index')->with('success', 'Faculty deleted successfully.');
    }
}
