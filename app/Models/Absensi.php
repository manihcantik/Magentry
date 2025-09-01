<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absensi extends Model
{
    use HasFactory;

    protected $table = 'absensi';

    protected $fillable = [
        'user_id',
        'nama',
        'tanggal',
        'jam_masuk',
        'jam_keluar',
        'foto_masuk',
        'foto_keluar',
        'lokasi_checkin',
        'lokasi_checkout',
        'tanggal_keluar',
        'checkin_at',
        'checkout_at',
        'latitude',
        'longitude',
        'latitude_keluar',
        'longitude_keluar',
    ];

    protected $dates = [
        'tanggal',
        'tanggal_keluar',
        'created_at',
        'updated_at',
        'checkin_at',
        'checkout_at',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}