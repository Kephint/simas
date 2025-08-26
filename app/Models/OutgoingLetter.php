<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OutgoingLetter extends Model
{
    protected $fillable = [
        'letter_number',
        'letter_date',
        'recipient_name',
        'recipient_address',
        'subject',
        'description',
        'classification_id',
        'file_path',
        'created_by',
    ];

    protected $casts = [
        'letter_date' => 'date',
    ];

    public function classification()
    {
        return $this->belongsTo(LetterClassification::class, 'classification_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
