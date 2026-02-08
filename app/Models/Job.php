<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_id',
        'country_id',
        'title',
        'country', // Keep backward compatibility or migration if needed, but we have country_id now
        'company',
        'description',
        'salary',
        'contract_type',
        'requirements',
        'deadline',
        'is_active',
        'flight_fee',
        'quota',
        'status',
        'image'
    ];

    protected $casts = [
        'deadline' => 'date',
        'salary' => 'decimal:2',
        'is_active' => 'boolean',
        'flight_fee' => 'decimal:2'
    ];

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }

    public function countryRef() // renamed to avoid conflict with 'country' string column if it exists
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }
}
