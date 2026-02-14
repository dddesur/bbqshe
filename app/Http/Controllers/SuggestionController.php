<?php

namespace App\Http\Controllers;

use App\Models\Suggestion;
use Illuminate\Http\Request;
use App\Exports\SuggestionsExport; // Import class export
use Maatwebsite\Excel\Facades\Excel; // Import facade excel

class SuggestionController extends Controller
{
    /**
     * Halaman untuk Employee (Karyawan) mengisi saran
     */
    public function index()
    {
        if (auth()->user()->role !== 'employee') {
            return redirect('/dashboard')->with('error', 'Hanya karyawan yang bisa mengirim saran.');
        }
        return view('suggestions.index');
    }

    /**
     * Proses simpan saran
     */
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Suggestion::create([
            'user_id' => auth()->id(),
            'subject' => $request->subject,
            'message' => $request->message,
            'is_anonymous' => $request->has('is_anonymous'),
            'status' => 0, 
        ]);

        return back()->with('success', 'Saran Anda berhasil dikirim ke HRGS. Terima kasih Savorian!');
    }

    /**
     * Halaman Rekap khusus HRGS dengan Filter Tanggal
     */
    public function adminIndex(Request $request)
    {
        if (auth()->user()->role !== 'department' || auth()->user()->name !== 'PIC HRGS') {
            abort(403, 'Akses Ditolak!');
        }

        $query = Suggestion::with('user');

        // --- FITUR FILTER TANGGAL ---
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('created_at', [
                $request->from_date . ' 00:00:00', 
                $request->to_date . ' 23:59:59'
            ]);
        }

        // Pengecekan tab Aktif vs Arsip
        if ($request->query('view_archive') == '1') {
            $query->where('status', 2); 
        } else {
            $query->whereIn('status', [0, 1]); 
        }

        $suggestions = $query->latest()->get();

        return view('suggestions.admin', compact('suggestions'));
    }

    /**
     * FITUR EXPORT EXCEL
     */
    public function exportExcel(Request $request) 
    {
        // Validasi tanggal harus diisi sebelum download
        $request->validate([
            'from_date' => 'required|date',
            'to_date' => 'required|date',
        ]);

        $fileName = 'Laporan_Kotak_Saran_' . $request->from_date . '_to_' . $request->to_date . '.xlsx';
        
        return Excel::download(new SuggestionsExport($request->from_date, $request->to_date), $fileName);
    }

    /**
     * Update Status (Dibaca/Arsip)
     */
    public function updateStatus($id, $status)
    {
        if (auth()->user()->role !== 'department' || auth()->user()->name !== 'PIC HRGS') {
            abort(403);
        }

        $suggestion = Suggestion::findOrFail($id);
        
        $suggestion->update([
            'status' => (int)$status
        ]);

        $message = 'Status berhasil diperbarui.';
        if ($status == 1) $message = 'Saran ditandai sebagai sudah dibaca.';
        if ($status == 2) $message = 'Saran berhasil diarsipkan.';
        if ($status == 0) $message = 'Saran dikembalikan ke daftar aktif.';
        
        return back()->with('success', $message);
    }
}