<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LetterClassification extends Model
{
    protected $fillable = [
        'name',
        'code',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function incomingLetters()
    {
        return $this->hasMany(IncomingLetter::class, 'classification_id');
    }

    public function outgoingLetters()
    {
        return $this->hasMany(OutgoingLetter::class, 'classification_id');
    }
}
