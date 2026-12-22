<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Course extends Model
{
    protected $fillable = [
        'title', 'slug', 'course_code', 'minimum_qualification',
        'short_description', 'description',
        'duration', 'fee', 'image', 'status', 'sort_order',
    ];

    protected $casts = [
        'status' => 'boolean',
        'fee' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::saving(function (Course $course) {
            if (empty($course->slug)) {
                $course->slug = Str::slug($course->title);
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
