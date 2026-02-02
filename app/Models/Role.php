<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permissions');
    }

    public function users()
    {
        // Assuming user has role_id or we match by code/name string
        // Since we used string 'role' in users table, this relation might be tricky unless we update users table to use role_id.
        // For now, the user requested "sesuaikan tabel aktor", but migration used string.
        // We can map string to this model or add role_id.
        // Given existing code relies on $user->role string, we might keep it or sync it.
        // Ideally, we should add role_id to users.
        return $this->hasMany(User::class, 'role', 'code'); 
    }
}
