<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingEnrollment extends Model
{
    use HasFactory;

    protected $table = 'training_enrollments';

    protected $fillable = [
        'training_id',
        'candidate_id',
        'status',
        'current_progress',
        'payment_status'
    ];

    protected $casts = [
        'current_progress' => 'integer'
    ];

    // RELATION

    public function training()
    {
        return $this->belongsTo(Training::class);
    }

    public function candidate()
    {
        return $this->belongsTo(User::class, 'candidate_id');
    }
}
