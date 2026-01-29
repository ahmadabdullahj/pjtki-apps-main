<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProcessLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_application_id',
        'stage_name',
        'status',
        'processed_at',
        'notes'
    ];

    protected $casts = [
        'processed_at' => 'datetime'
    ];

    public function application()
    {
        return $this->belongsTo(JobApplication::class, 'job_application_id');
    }
}
