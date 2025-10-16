<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    // Fetch all departments
    public function index()
    {
        return response()->json(Department::all());
    }
}
