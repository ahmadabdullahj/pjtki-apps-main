<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'avatar',
        'phone',
        'google_id',
        'referred_by',
        'sales_partner_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function agency()
    {
        return $this->hasOne(Agency::class);
    }

    public function trainingCenter()
    {
        return $this->hasOne(TrainingCenter::class);
    }

    public function candidateDetail()
    {
        return $this->hasOne(CandidateDetail::class);
    }

    public function participant()
    {
        return $this->hasOne(Participant::class);
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function salesPartner()
    {
        return $this->hasOne(SalesPartner::class);
    }

    public function roleModel()
    {
        return $this->belongsTo(Role::class, 'role', 'code');
    }

    public function hasPermission($permissionSlug)
    {
        if ($this->role === 'admin') return true;
        
        $role = $this->roleModel;
        if (!$role) return false;
        
        return $role->permissions->contains('slug', $permissionSlug);
    }

    public function feeClaimsMade()
    {
        return $this->hasMany(FeeClaim::class, 'user_id');
    }

    public function feeClaimsTargeted()
    {
        return $this->hasMany(FeeClaim::class, 'source_user_id');
    }

    public function scopeCustom($query)
    {
        return $query->where('role', 'custom');
    }
}
