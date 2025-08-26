<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolFinance extends Model
{
    protected $fillable = [
        'transaction_type',
        'category',
        'amount',
        'transaction_date',
        'description',
        'receipt_number',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transaction_date' => 'date',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
