<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Report;

class CommentController extends Controller
{
    public function store(Request $request, $reportId)
    {
        $request->validate([
            'content' => 'required|string|max:500',
        ]);

        // Ambil daftar kata toxic dari config
        $badWords = config('toxic_words.list', []);
        $content = $request->content;

        // Bersihkan teks untuk deteksi plesetan (spasi dihilangkan, huruf kecil semua)
        $cleanContent = str_replace([' ', '.', ',', '-', '_', '*', '/', '1', '3', '4', '0'], '', strtolower($content));

        foreach ($badWords as $word) {
            if (stripos($content, $word) !== false || stripos($cleanContent, $word) !== false) {
                return back()->with('error', 'Waduh Savorian, bicaranya yang sopan ya! Kata-kata kasar tidak diperbolehkan di platform BQSHE.');
            }
        }

        // Simpan komentar jika lolos filter
        Comment::create([
            'user_id' => auth()->id(),
            'report_id' => $reportId,
            'content' => $content,
        ]);

        return back()->with('success', 'Komentar berhasil dikirim!');
    }
}