<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdmissionApplication extends Model
{
    protected $fillable = [
        'name', 'father_name', 'mother_name', 'phone', 'email',
        'course_id', 'course_name', 'address', 'message', 'status',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
