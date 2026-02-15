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
     * TETAP AMAN (Tidak Berubah)
     */
    public function export(Request $request) 
    {
        if (auth()->user()->nik !== '000') {
            abort(403, 'Hanya Super Admin yang diizinkan mengunduh data ini.');
        }

        $filters = [
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'category'   => $request->category,
            'status'     => $request->status,
        ];

        $fileName = 'REKAP_FINDING_BQSHE_' . date('d-m-Y') . '.xlsx';
        
        return Excel::download(new ReportsExport($filters), $fileName);
    }

    /**
     * Halaman Utama Manajemen Laporan (Admin & Dept)
     * TETAP AMAN (Tidak Berubah)
     */
    public function index(Request $request)
    {
        if (auth()->user()->nik !== '000' && auth()->user()->role !== 'department') {
            abort(403, 'Akses Ditolak');
        }

        $query = Report::with(['user', 'pic']);

        if (auth()->user()->role === 'department') {
            $query->where('pic_id', auth()->user()->id);
        }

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

    /**
     * Admin: Meneruskan laporan ke PIC Departemen
     * TETAP AMAN (Tidak Berubah)
     */
    public function assignPic(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        $report->update([
            'pic_id' => $request->pic_id, 
            'status' => 'process'
        ]);
        return back()->with('success', 'Laporan diteruskan ke Departemen.');
    }

    /**
     * Departemen: Upload atau Re-upload Bukti Closing
     * FIX: Penajaman logika simpan agar data tidak "mental"
     */
    public function uploadClosing(Request $request, $id)
    {
        // Validasi: Naikin max ke 5MB karena foto HP sekarang gede-gede
        $request->validate([
            'closing_image' => 'required|image|mimes:jpeg,png,jpg|max:5120', 
            'closing_note' => 'required|string'
        ]);

        $report = Report::findOrFail($id);

        if ($request->hasFile('closing_image')) {
            // 1. Hapus foto lama jika ada (Hemat Storage VPS)
            if ($report->closing_image) {
                Storage::disk('public')->delete($report->closing_image);
            }

            // 2. Simpan file baru
            $path = $request->file('closing_image')->store('closing_reports', 'public');
            
            // 3. Update data ke Database secara eksplisit
            $report->closing_image = $path;
            $report->closing_note = $request->closing_note;
            $report->status = 'waiting';
            
            // Simpan perubahan
            if($report->save()) {
                return back()->with('success', 'Bukti closing berhasil diperbarui.');
            }
        }
        
        return back()->with('error', 'Gagal mengunggah bukti. Silakan coba lagi.');
    }

    /**
     * Admin: Verifikasi Akhir Laporan
     * TETAP AMAN (Tidak Berubah)
     */
    public function verifyClosing($id)
    {
        $report = Report::findOrFail($id);

        if (!$report->closing_image) {
            return back()->with('error', 'Gagal Verifikasi: Departemen belum mengunggah bukti foto.');
        }

        $report->update(['status' => 'closed']);
        
        return back()->with('success', 'Laporan resmi diverifikasi dan ditutup (CLOSED).');
    }
}