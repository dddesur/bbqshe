<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Menampilkan Feed Laporan & Leaderboard Khusus Employee
     */
    public function index(Request $request): View
    {
        // Pakai withCount agar jumlah komentar muncul di Feed
        $query = Report::with('user')->withCount('comments');

        // Filter Tanggal
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $start = $request->start_date . ' 00:00:00';
            $end = $request->end_date . ' 23:59:59';
            $query->whereBetween('created_at', [$start, $end]);
        }

        // Filter Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Sorting
        if ($request->sort == 'popular') {
            $query->orderBy('likes_count', 'desc');
        } else {
            $query->latest(); 
        }

        $reports = $query->get();
        
        /**
         * FIX LEADERBOARD:
         * Hanya menampilkan role 'employee'. Admin & Superadmin tidak ikut nimbrung.
         */
        $topSavorians = User::where('role', 'employee')
            ->withCount('reports')
            ->orderBy('points', 'desc')
            ->take(5)
            ->get();

        return view('feed', compact('reports', 'topSavorians'));
    }

    /**
     * Menampilkan Form Buat Laporan (Manual Mode - No AI)
     */
    public function create(): View
    {
        return view('reports.create');
    }

    /**
     * Menyimpan Laporan Baru ke Database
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
            'description' => 'required|min:10', // Minimal 10 karakter biar gak asal ngetik
            'evidence_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        $path = null;
        if ($request->hasFile('evidence_photo')) {
            $path = $request->file('evidence_photo')->store('reports', 'public');
        }

        $report = new Report();
        $report->user_id = Auth::id(); 
        $report->department = $request->department;
        $report->incident_date = $request->incident_date;
        $report->incident_time = $request->incident_time;
        $report->title = $request->title;
        $report->category = $request->category;
        $report->location = $request->location;
        $report->description = $request->description;
        $report->evidence_photo = $path;
        $report->status = 'open'; 
        
        try {
            if ($report->save()) {
                // Poin hanya bertambah jika laporan berhasil simpan
                User::where('id', Auth::id())->increment('points', 1);
            }
            return redirect()->route('feed')->with('success', 'Laporan Terkirim & +1 Poin!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal Simpan Laporan.');
        }
    }

    /**
     * Fitur Like Laporan (Ajax)
     */
    public function like($id) {
        $userId = Auth::id();
        $report = Report::findOrFail($id);
        
        $alreadyLiked = DB::table('likes')
            ->where('report_id', $id)
            ->where('user_id', $userId)
            ->exists();

        if ($alreadyLiked) {
            DB::table('likes')
                ->where('report_id', $id)
                ->where('user_id', $userId)
                ->delete();
            $report->decrement('likes_count');
            $status = 'unliked';
        } else {
            DB::table('likes')->insert([
                'user_id' => $userId,
                'report_id' => $id,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $report->increment('likes_count');
            $status = 'liked';
        }

        return response()->json([
            'success' => true,
            'status' => $status,
            'new_count' => $report->likes_count
        ]);
    }

    /**
     * Menampilkan Detail Laporan & Diskusi
     */
    public function show($id)
    {
        $report = Report::with(['user', 'comments.user'])->findOrFail($id);
        return view('report-detail', compact('report'));
    }

    /**
     * Menyimpan Komentar/Diskusi
     */
    public function storeComment(Request $request, $id)
    {
        $request->validate(['content' => 'required|string|max:1000']);

        DB::table('comments')->insert([
            'report_id' => $id,
            'user_id' => Auth::id(),
            'content' => $request->content,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return back()->with('success', 'Diskusi terkirim!');
    }
}