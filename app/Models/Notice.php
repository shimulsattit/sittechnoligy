<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Notice extends Model
{
    protected $fillable = ['title', 'slug', 'body', 'notice_date', 'status'];

    protected $casts = [
        'status' => 'boolean',
        'notice_date' => 'date:Y-m-d',
    ];

    protected static function booted(): void
    {
        static::saving(function (Notice $notice) {
            if (empty($notice->slug)) {
                $notice->slug = Str::slug($notice->title) . '-' . now()->format('YmdHis');
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
