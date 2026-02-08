<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingCenter extends Model
{
    use HasFactory;

    protected $table = 'training_centers';

    protected $fillable = [
        'user_id',
        'institution_name',
        'accreditation',
        'description',
        'address',
        'status',
        'total_profit',
        'logo',
        'documents',
        'code',
        'referred_by'
    ];

    protected $casts = [
        'total_profit' => 'decimal:2',
        'documents' => 'array'
    ];

    // RELATION

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function trainings()
    {
        return $this->hasMany(Training::class);
    }
}
