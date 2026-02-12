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
     * Fungsi ini wajib ada agar form muncul di browser.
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
        // 1. Validasi Input (Menggunakan NIK, bukan Email)
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'max:20', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 2. Membuat Kode Anonim Otomatis (Contoh: Savorian-AB123)
        $randomCode = 'Savorian-' . strtoupper(Str::random(5));

        // 3. Simpan data ke Database
        $user = User::create([
            'name' => $request->name,
            'nik' => $request->nik,
            'anonymous_code' => $randomCode,
            'points' => 0, // Poin awal untuk karyawan baru
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        // 4. Otomatis Login setelah daftar
        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }
}