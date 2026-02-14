<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Comment;
use App\Models\Like;
use App\Models\User; // Tambahkan ini agar relasi User lancar

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'pic_id',       // Tambahkan ini (PENTING)
        'department',
        'incident_date',
        'incident_time',
        'title',
        'category',
        'location',
        'description',
        'evidence_photo',
        'status', 
        'closing_image', // Tambahkan ini (PENTING)
        'closing_note',  // Tambahkan ini (PENTING)
        'likes_count',
    ];

    /**
     * Relasi ke Pelapor (Karyawan)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * FITUR BARU: Relasi ke PIC (Departemen)
     * Mengatasi error "Undefined relationship [pic]"
     */
    public function pic()
    {
        return $this->belongsTo(User::class, 'pic_id');
    }

    /**
     * Relasi ke Komentar (Diskusi)
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Relasi ke Likes
     */
    public function likes()
    {
        return $this->hasMany(Like::class);
    }
}