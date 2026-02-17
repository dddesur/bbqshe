<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    /**
     * fillable: Kolom yang diizinkan untuk diisi secara massal.
     * Kita tambahkan 'reports_count' ke dalam list.
     */
    protected $fillable = [
        'report_id', 
        'user_id', 
        'content', 
        'reports_count'
    ];

    /**
     * Relasi ke User: Satu komentar dimiliki oleh satu User.
     */
    public function user() 
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Report: Satu komentar merujuk pada satu Laporan Temuan.
     */
    public function report()
    {
        return $this->belongsTo(Report::class);
    }
}