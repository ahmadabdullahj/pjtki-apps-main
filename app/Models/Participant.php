<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'birth_date' => 'date',
        'training_start_date' => 'date',
        'training_end_date' => 'date',
        'flight_date' => 'date',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'total_fee' => 'decimal:2',
        'paid_amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function agency()
    {
        return $this->belongsTo(User::class, 'agency_id');
    }

    public function trainingCenter()
    {
        return $this->belongsTo(TrainingCenter::class, 'training_center_id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    // Add other relationships as needed based on the migration
}
