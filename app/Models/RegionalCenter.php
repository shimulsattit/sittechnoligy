<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegionalCenter extends Model
{
    protected $fillable = [
        'director_name', 'name', 'address', 'rc_no', 'sort_order', 'status',
    ];

    protected $casts = [
        'status' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
