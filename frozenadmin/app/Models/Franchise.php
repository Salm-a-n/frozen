<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Franchise extends Model
{
    use SoftDeletes;

    protected $table = 'franchises';

    protected $fillable = [
        'full_name',
        'phone',
        'email',
        'city',
        'country',
        'has_capital',
        'budget',
        'ownership_type',
        'preferred_location',
        'has_location',
        'location_description',
        'store_size',
        'has_experience',
        'experience_description',
        'owned_business',
        'reason',
        'timeline',
        'linkedin',
        'comments',
        // NO status
        // NO admin_notes
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];
}