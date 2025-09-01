<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserFace extends Model
{
    protected $table = 'user_faces'; // pastikan nama tabel benar
    protected $fillable = ['name', 'email', 'photo'];
}