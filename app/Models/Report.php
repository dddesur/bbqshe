<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'department',
        'incident_date',
        'incident_time',
        'title',
        'category',
        'location',
        'description',
        'evidence_photo',
        'status',      // TAMBAHKAN INI agar status 'open' bisa tersimpan
        'likes_count', // TAMBAHKAN INI agar jumlah like bisa diupdate
    ];

    /**
     * Relasi ke User (Pemilik Laporan)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * FITUR BARU: Relasi ke Komentar (Diskusi)
     * Ini agar kita bisa memanggil $report->comments di file report-detail
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * FITUR BARU: Relasi ke Likes
     * Ini digunakan untuk mengecek apakah user tertentu sudah like atau belum
     */
    public function likes()
    {
        return $this->hasMany(Like::class);
    }
}