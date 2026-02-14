<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Suggestion extends Model {
    use HasFactory;

    // Tambahkan 'status' ke dalam list ini agar bisa di-update
    protected $fillable = ['user_id', 'subject', 'message', 'is_anonymous', 'status'];

    public function user() {
        return $this->belongsTo(User::class);
    }
}