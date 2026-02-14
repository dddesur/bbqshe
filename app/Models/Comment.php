<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    // Agar bisa input data via ReportController
    protected $fillable = ['report_id', 'user_id', 'content'];

    public function user() {
        return $this->belongsTo(User::class);
    }
}