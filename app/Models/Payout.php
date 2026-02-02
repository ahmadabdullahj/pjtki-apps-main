<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payout extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'amount',
        'status', // pending, approved, rejected, paid
        'payment_method',
        'account_details',
        'notes',
        'transaction_id'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'account_details' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
