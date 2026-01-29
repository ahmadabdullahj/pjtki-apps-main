<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingCenter extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'institution_name',
        'accreditation',
        'description',
        'address',
        'status',
        'total_profit'
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function trainings()
    {
        return $this->hasMany(Training::class);
    }
}
