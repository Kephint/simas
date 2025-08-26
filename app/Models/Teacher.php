<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = [
        'nip',
        'name',
        'email',
        'phone',
        'address',
        'place_of_birth',
        'date_of_birth',
        'gender',
        'religion',
        'education_level',
        'position',
        'join_date',
        'photo',
        'is_active',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'join_date' => 'date',
        'is_active' => 'boolean',
    ];
}
