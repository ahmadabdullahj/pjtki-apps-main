<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CandidateDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'resume_file',
        'skills',
        'preferred_countries',
        'documents_uploaded'
    ];

    protected $casts = [
        'skills' => 'array',
        'preferred_countries' => 'array',
        'documents_uploaded' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
