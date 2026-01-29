<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'recipient_id',
        'amount',
        'type',
        'status',
        'reference_type',
        'reference_id',
        'admin_fee',
        'tax'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'admin_fee' => 'decimal:2',
        'tax' => 'decimal:2'
    ];

    public function payer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function recipient()
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    public function reference()
    {
        return $this->morphTo();
    }
}
