<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\User;
use App\Exports\ReportsExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportManagementController extends Controller
{
    /**
     * Fitur Export Excel untuk Super Admin (Dinamis Sesuai Filter)
     */
    public function export(Request $request) 
    {
        // Proteksi Lapis 1: Cek NIK Super Admin
        if (auth()->user()->nik !== '000') {
            abort(403, 'Hanya Super Admin yang diizinkan mengunduh data ini.');
        }

        // Menangkap Parameter Filter dari URL
        $filters = [
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'category'   => $request->category,
            'status'     => $request->status,
        ];

        $fileName = 'REKAP_FINDING_BQSHE_' . date('d-m-Y') . '.xlsx';
        
        // Mengirimkan filter ke Class Export
        return Excel::download(new ReportsExport($filters), $fileName);
    }

    public function index(Request $request)
    {
        if (auth()->user()->nik !== '000' && auth()->user()->role !== 'department') {
            abort(403, 'Akses Ditolak');
        }

        $query = Report::with(['user', 'pic']);

        if (auth()->user()->role === 'department') {
            $query->where('pic_id', auth()->user()->id);
        }

        // Logic Filter yang sama untuk Dashboard dan Excel
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59']);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reports = $query->latest()->get();
        $departmentUsers = User::where('role', 'department')->get();

        return view('admin.reports.index', compact('reports', 'departmentUsers'));
    }

    // Fungsi lainnya (assignPic, uploadClosing, verifyClosing) tetap sama seperti sebelumnya
    public function assignPic(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        $report->update(['pic_id' => $request->pic_id, 'status' => 'process']);
        return back()->with('success', 'Laporan diteruskan ke Departemen.');
    }

    public function uploadClosing(Request $request, $id)
    {
        $request->validate(['closing_image' => 'required|image|mimes:jpeg,png,jpg|max:2048', 'closing_note' => 'required|string']);
        $report = Report::findOrFail($id);
        if ($request->hasFile('closing_image')) {
            $path = $request->file('closing_image')->store('closing_reports', 'public');
            $report->update(['closing_image' => $path, 'closing_note' => $request->closing_note, 'status' => 'waiting']);
        }
        return back()->with('success', 'Bukti closing berhasil diunggah.');
    }

    public function verifyClosing($id)
    {
        $report = Report::findOrFail($id);
        $report->update(['status' => 'closed']);
        return back()->with('success', 'Laporan resmi ditutup (CLOSED).');
    }
}