<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    protected $fillable = [
        'name',
        'npsn',
        'address',
        'phone',
        'email',
        'website',
        'principal_name',
        'principal_nip',
        'description',
        'logo',
        'stamp',
    ];
}
