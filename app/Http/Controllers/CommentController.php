<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Report;
use Illuminate\Support\Facades\DB; // Tambahkan ini untuk transaksi database

class CommentController extends Controller
{
    public function store(Request $request, $reportId)
    {
        $request->validate([
            'content' => 'required|string|max:500',
        ]);

        $badWords = config('toxic_words.list', []);
        $content = $request->content;

        $cleanContent = str_replace([' ', '.', ',', '-', '_', '*', '/', '1', '3', '4', '0'], '', strtolower($content));

        foreach ($badWords as $word) {
            if (stripos($content, $word) !== false || stripos($cleanContent, $word) !== false) {
                return back()->with('error', 'Waduh Savorian, bicaranya yang sopan ya! Kata-kata kasar tidak diperbolehkan di platform BQSHE.');
            }
        }

        Comment::create([
            'user_id' => auth()->id(),
            'report_id' => $reportId,
            'content' => $content,
            'reports_count' => 0,
        ]);

        return back()->with('success', 'Komentar berhasil dikirim!');
    }

    /**
     * Fitur Melaporkan Komentar (1 User = 1 Report)
     */
    public function report(Comment $comment)
    {
        $userId = auth()->id();

        // 1. Cek di tabel comment_reports apakah user ini sudah pernah lapor
        $hasReported = DB::table('comment_reports')
            ->where('user_id', $userId)
            ->where('comment_id', $comment->id)
            ->exists();

        if ($hasReported) {
            return back()->with('error', 'Savorian, Anda sudah melaporkan komentar ini sebelumnya.');
        }

        // 2. Jalankan transaksi database
        DB::transaction(function () use ($userId, $comment) {
            // Simpan log ke tabel comment_reports
            DB::table('comment_reports')->insert([
                'user_id' => $userId,
                'comment_id' => $comment->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Tambah jumlah laporan di tabel comments
            $comment->increment('reports_count');
        });

        return back()->with('success', 'Terima kasih, laporan Anda telah diterima dan akan ditinjau oleh sistem.');
    }
}