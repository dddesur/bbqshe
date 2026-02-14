<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Mass Assignment: Daftar field yang boleh diisi secara massal.
     * Pastikan 'avatar' dan 'email' masuk ke sini.
     */
    protected $fillable = [
        'name',
        'nik',
        'email',           // Tambahkan ini agar sistem otentikasi lancar
        'anonymous_code', 
        'avatar',          // TAMBAHKAN INI agar fitur simpan robot tidak error
        'points', 
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Secara default Laravel menggunakan 'id' sebagai primary key.
     * Ini sudah benar agar relasi ke tabel Reports (user_id) tidak kacau.
     */
    public function getAuthIdentifierName()
    {
        return 'id';
    }

    /**
     * Relasi: Satu User bisa memiliki banyak Laporan.
     */
    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    /**
     * Relasi: Satu User bisa memberikan banyak Like.
     */
    public function likes()
    {
        return $this->hasMany(Like::class);
    }
}