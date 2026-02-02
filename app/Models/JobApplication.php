<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'candidate_id',
        'status',
        'current_stage',
        'interview_date',
        'notes'
    ];

    protected $casts = [
        'interview_date' => 'datetime'
    ];

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function candidate()
    {
        return $this->belongsTo(User::class, 'candidate_id');
    }

    // Alias for compatibility with code expecting 'user'
    public function user()
    {
        return $this->belongsTo(User::class, 'candidate_id');
    }

    public function agencyProcess()
    {
        // Link to AgencyProcess based on job_id and candidate_id (user_id)
        return $this->hasOne(AgencyProcess::class, 'job_id', 'job_id')
                    ->where('user_id', $this->candidate_id);
    }

    public function logs()
    {
        return $this->hasMany(ProcessLog::class);
    }
}
