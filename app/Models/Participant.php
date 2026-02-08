<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    use HasFactory;

    public const STATUS_REGISTER = 'register';
    public const STATUS_VERIFICATION = 'verifikasi';
    public const STATUS_TRAINING = 'training';
    public const STATUS_PENDING = 'pending';
    public const STATUS_FLOWN = 'flown';

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'address',
        'gender',
        'photo',
        'agency_id',
        'training_center_id',
        'country_id',
        'birth_date',
        'birth_place',
        'training_start_date',
        'training_end_date',
        'flight_date',
        'approved_at',
        'rejected_at',
        'total_fee',
        'paid_amount',
        'status',
        'referred_by',
        'sales_partner_id',
        'voucher_code',
    ];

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

    public function salesPartner()
    {
        return $this->belongsTo(SalesPartner::class);
    }

    public function trainingEnrollments()
    {
        return $this->hasMany(TrainingEnrollment::class, 'candidate_id', 'id');
    }
}
