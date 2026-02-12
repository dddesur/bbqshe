<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Menampilkan Feed dengan Fitur Filter & Sorting
     */
    public function index(Request $request): View
    {
        // 1. Mulai Query dengan relasi user agar anonymous_code muncul
        $query = Report::with('user');

        // 2. Filter berdasarkan Status (Open/Closed) dari tombol navigasi
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // 3. Logika Sorting (Terbaru, Terpopuler, Terlama)
        if ($request->sort == 'popular') {
            $query->orderBy('likes_count', 'desc'); // Menggunakan kolom likes_count di HeidiSQL
        } elseif ($request->sort == 'oldest') {
            $query->oldest();
        } else {
            $query->latest(); // Default: Tampilkan temuan terbaru
        }

        $reports = $query->get();
        return view('feed', compact('reports'));
    }

    public function create(): View
    {
        return view('create-report');
    }

    /**
     * Menyimpan Laporan Baru & Menambah Poin
     */
    public function store(Request $request)
    {
        $request->validate([
            'department' => 'required',
            'incident_date' => 'required|date',
            'incident_time' => 'required',
            'title' => 'required|string|max:255',
            'category' => 'required',
            'location' => 'required',
            'description' => 'required',
            'evidence_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        $path = null;
        if ($request->hasFile('evidence_photo')) {
            $path = $request->file('evidence_photo')->store('reports', 'public');
        }

        // Mengambil ID asli pelapor
        $currentUserId = Auth::id();

        if (!$currentUserId) {
            return redirect()->route('login')->with('error', 'Sesi habis, silakan login ulang.');
        }

        $report = new Report();
        $report->user_id = $currentUserId; 
        $report->department = $request->department;
        $report->incident_date = $request->incident_date;
        $report->incident_time = $request->incident_time;
        $report->title = $request->title;
        $report->category = $request->category;
        $report->location = $request->location;
        $report->description = $request->description;
        $report->evidence_photo = $path;
        $report->status = 'open'; // Default status saat input baru
        
        try {
            if ($report->save()) {
                $user = User::find($currentUserId);
                if ($user) {
                    $user->increment('points', 1); // Poin otomatis bertambah
                }
            }
            return redirect()->route('feed')->with('success', 'Laporan Terkirim & +1 Poin!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal Simpan: ' . $e->getMessage());
        }
    }

    /**
     * FITUR BARU: Menambah jumlah Like pada laporan
     */
    public function like($id) {
    $userId = Auth::id();
    
    // Cek apakah user ini sudah pernah like laporan ini?
    $alreadyLiked = \DB::table('likes')->where('report_id', $id)->where('user_id', $userId)->exists();

    if ($alreadyLiked) {
        // Jika sudah ada, kita hapus (Unlike)
        \DB::table('likes')->where('report_id', $id)->where('user_id', $userId)->delete();
        Report::find($id)->decrement('likes_count');
        return back()->with('info', 'Like dibatalkan');
    }

    // Jika belum, baru simpan ke tabel likes
    \DB::table('likes')->insert([
        'user_id' => $userId,
        'report_id' => $id,
        'created_at' => now(),
        'updated_at' => now()
    ]);
    
    Report::find($id)->increment('likes_count');
    return back()->with('success', 'Berhasil menyukai!');
}
/**
     * FITUR BARU: Menampilkan detail laporan & diskusi
     */
    public function show($id)
    {
        // Mengambil data laporan beserta komentar dan user yang berkomentar
        $report = Report::with(['user', 'comments.user'])->findOrFail($id);
        return view('report-detail', compact('report'));
    }

    /**
     * FITUR BARU: Menyimpan komentar/diskusi baru
     */
    public function storeComment(Request $request, $id)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        // Simpan ke tabel comments
        \DB::table('comments')->insert([
            'report_id' => $id,
            'user_id' => Auth::id(),
            'content' => $request->content,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return back()->with('success', 'Komentar berhasil dikirim!');
    }
}