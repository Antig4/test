<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'first_name',
        'middle_name',   // ✅ added
        'last_name',
        'year_level',
        'course_id',     // ✅ use course_id instead of course
        'academic_year',
        'status',
    ];

    // Relationship to Courses
    public function course()
    {
        return $this->belongsTo(Courses::class);
    }
}
