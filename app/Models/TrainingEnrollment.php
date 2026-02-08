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
        'status', // daftar_pelatihan, proses, training, lolos, tidak_lolos, pending
        'current_progress',
        'payment_status',
        'schedule_date',
        'interview_date',
        'interview_location',
        'interview_result',
    ];

    protected $casts = [
        'current_progress' => 'integer',
        'schedule_date' => 'date',
        'interview_date' => 'datetime',
    ];

    // Status Constants
    const STATUS_REGISTERED = 'daftar_pelatihan';
    const STATUS_PROCESS = 'proses';
    const STATUS_TRAINING = 'training';
    const STATUS_PASSED = 'lolos';
    const STATUS_FAILED = 'tidak_lolos';
    const STATUS_PENDING = 'pending';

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
