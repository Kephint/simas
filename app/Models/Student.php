<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'nis',
        'nisn',
        'name',
        'email',
        'phone',
        'address',
        'place_of_birth',
        'date_of_birth',
        'gender',
        'religion',
        'father_name',
        'mother_name',
        'parent_phone',
        'study_group_id',
        'photo',
        'is_active',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'is_active' => 'boolean',
    ];

    public function studyGroup()
    {
        return $this->belongsTo(StudyGroup::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function savings()
    {
        return $this->hasMany(StudentSaving::class);
    }
}
