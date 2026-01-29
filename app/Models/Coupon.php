<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'creator_id',
        'type',
        'value',
        'valid_for',
        'max_usage'
    ];

    protected $casts = [
        'value' => 'decimal:2'
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }
}
