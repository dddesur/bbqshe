<?php

namespace App\Http\Controllers\Admin; // Harus ada folder Admin

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Imports\UsersImport;
use Maatwebsite\Excel\Facades\Excel;

class UserImportController extends Controller
{
    public function index()
    {
        return view('admin.import-users');
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        Excel::import(new UsersImport, $request->file('file'));

        return redirect()->route('feed')->with('success', 'Data Karyawan Futami Berhasil Diimport! 🚀');
    }
}