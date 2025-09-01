<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    protected $fillable = [
        'user_id',
        'nama',
        'tanggal_lahir',
        'divisi',
        'email',
        'no_hp',
        'password',
        'password_baru',
        'is_profile_complete',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Relasi: User memiliki banyak data absensi
     */
    public function absensi(): HasMany
    {
        return $this->hasMany(\App\Models\Absensi::class, 'user_id');
    }

    /**
     * Relasi: User memiliki banyak pengajuan izin
     */
    

    public function izin()
    {
        return $this->hasMany(Izin::class, 'user_id', 'id');
    }

    
}