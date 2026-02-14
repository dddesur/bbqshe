<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Str;

class RegisteredUserController extends Controller
{
    /**
     * Menampilkan halaman registrasi.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Memproses data pendaftaran karyawan.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi Input
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'max:20', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 2. Membuat Kode Anonim Otomatis
        $randomCode = 'Savorian-' . strtoupper(Str::random(5));

        // 3. Simpan data ke Database
        $user = User::create([
            'name' => $request->name,
            'nik' => $request->nik,
            'email' => $request->nik . '@savoria.com', // Opsional: Tambahkan email default agar tidak error jika kolom email 'required'
            'anonymous_code' => $randomCode,
            'points' => 0,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        /** * 4. PERBAIKAN: 
         * Bagian Auth::login($user) dihapus agar karyawan tidak langsung masuk.
         * Diarahkan ke halaman login dengan pesan sukses (Session Flash).
         */
        return redirect()->route('login')->with('success', 'Akun berhasil dibuat! Silakan login menggunakan NIK Anda.');
    }
}