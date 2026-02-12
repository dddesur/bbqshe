<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'nik',            
        'anonymous_code', 
        'points', 
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * PERBAIKAN: Laravel secara default menggunakan 'id'. 
     * Jika kamu ingin login menggunakan NIK, itu diatur di Auth Controller, 
     * BUKAN di identifier name model ini.
     */
    public function getAuthIdentifierName()
    {
        return 'id'; // Kembalikan ke 'id' agar user_id di laporan bernilai 1, 2, dst.
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }
}