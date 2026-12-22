<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentResult extends Model
{
    protected $fillable = [
        'registration_number', 'roll_no', 'student_name', 'father_name',
        'mother_name', 'cgpa', 'subject', 'course_duration',
        'passing_year', 'date_of_birth', 'address',
    ];

    protected $casts = [
        'date_of_birth' => 'date:Y-m-d',
    ];
}
