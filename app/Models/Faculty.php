<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    use HasFactory;

    protected $table = 'faculty'; // ✅ Use your actual table name

    protected $fillable = [
        'faculty_id',
        'first_name',
        'middle_name',
        'last_name',
        'email',
        'department_id',
        'status',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }
}
