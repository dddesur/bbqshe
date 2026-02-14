<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Mengambil laporan yang dibuat oleh user yang sedang login
        // Diurutkan dari yang paling baru (latest)
        $myReports = Report::where('user_id', $user->id)->latest()->get();

        return view('dashboard', compact('user', 'myReports'));
    }
}