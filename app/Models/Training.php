<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'training_center_id',
        'title',
        'category',
        'description',
        'duration',
        'fee',
        'start_date',
        'instructor',
        'is_active',
        'level',
        'method',
        'syllabus',
        'image',
        'link',
        'quota'
    ];

    protected $casts = [
        'start_date' => 'date',
        'fee' => 'decimal:2',
        'is_active' => 'boolean'
    ];

    public function trainingCenter()
    {
        return $this->belongsTo(TrainingCenter::class, 'training_center_id');
    }

    public function enrollments()
    {
        return $this->hasMany(TrainingEnrollment::class);
    }
}
