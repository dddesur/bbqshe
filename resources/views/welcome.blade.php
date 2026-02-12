<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BQSHE Platform | Savorian Connect</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased">

    <nav class="fixed w-full z-50 top-4 px-4">
        <div class="max-w-6xl mx-auto glass rounded-3xl shadow-sm border border-white/50 px-8 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <div class="w-8 h-8 bg-hydro-blue rounded-lg flex items-center justify-center text-white font-bold italic">B</div>
                <span class="text-xl font-extrabold tracking-tighter text-hydro-blue">BQSHE<span class="text-hydro-orange">.</span></span>
            </div>
            
            <div class="flex items-center space-x-6">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-hydro-blue hover:text-blue-700 transition">Beranda</a>
                        <a href="{{ url('/dashboard') }}" class="bg-hydro-blue text-white px-6 py-2.5 rounded-2xl text-sm font-bold shadow-lg shadow-blue-200 hover:scale-105 transition active:scale-95">Masuk Platform</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-hydro-blue transition">Login</a>
                        <a href="{{ route('register') }}" class="bg-hydro-blue text-white px-6 py-2.5 rounded-2xl text-sm font-bold shadow-lg shadow-blue-200 hover:scale-105 transition active:scale-95">Daftar Sekarang</a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <main class="pt-32 pb-20 px-4">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-4xl md:text-6xl font-extrabold leading-[1.1] tracking-tight mb-8">
                Ruang Kolaborasi <span class="text-transparent bg-clip-text bg-gradient-to-r from-hydro-blue to-blue-400">Keamanan Pangan</span> & Keselamatan Kerja.
            </h1>
            <p class="text-lg text-slate-500 max-w-2xl mx-auto mb-10 leading-relaxed">
                Platform digital untuk seluruh Savorian untuk saling berbagi temuan, meningkatkan standar <span class="font-bold text-slate-700">Quality (ISO 22000)</span>, dan menjaga lingkungan kerja tetap <span class="font-bold text-slate-700">SHE-Zero Accident</span>.
            </p>

            <div class="relative max-w-sm mx-auto mb-16 group">
                <div class="absolute -inset-1 bg-gradient-to-r from-hydro-blue to-hydro-orange rounded-[2.5rem] blur opacity-25 group-hover:opacity-50 transition duration-1000"></div>
                <div class="relative bg-white p-6 rounded-[2.5rem] shadow-2xl flex items-center space-x-4 border border-slate-100">
                    <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-2xl">📸</div>
                    <div class="text-left">
                        <p class="text-xs font-bold text-hydro-blue uppercase tracking-widest">Postingan Terbaru</p>
                        <p class="text-sm font-semibold text-slate-800">"Kabel sudah diperbaiki di Line 3!"</p>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('login') }}" class="px-10 py-4 bg-hydro-orange text-white font-bold rounded-2xl shadow-xl shadow-orange-200 hover:-translate-y-1 transition duration-300">
                    Mulai Buat Laporan 🚀
                </a>
                <button class="px-10 py-4 bg-white text-slate-600 font-bold rounded-2xl border border-slate-200 hover:bg-slate-50 transition">
                    Lihat Leaderboard
                </button>
            </div>
        </div>

        <div class="max-w-6xl mx-auto mt-32 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="p-8 rounded-[2.5rem] bg-white border border-slate-100 hover:shadow-2xl hover:shadow-slate-200/50 transition-all duration-500">
                <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-2xl mb-6 text-hydro-blue">💎</div>
                <h3 class="text-xl font-bold mb-3">Quality Control</h3>
                <p class="text-slate-500 text-sm leading-relaxed">Digitalisasi prosedur HACCP dan dokumentasi mutu dengan lebih rapi dan transparan.</p>
            </div>
            
            <div class="p-8 rounded-[2.5rem] bg-white border border-slate-100 hover:shadow-2xl hover:shadow-slate-200/50 transition-all duration-500">
                <div class="w-14 h-14 bg-orange-50 rounded-2xl flex items-center justify-center text-2xl mb-6 text-hydro-orange">🛡️</div>
                <h3 class="text-xl font-bold mb-3">SHE Excellence</h3>
                <p class="text-slate-500 text-sm leading-relaxed">Identifikasi bahaya (BBS & BBQ) lebih cepat sebelum menjadi insiden serius.</p>
            </div>

            <div class="p-8 rounded-[2.5rem] bg-white border border-slate-100 hover:shadow-2xl hover:shadow-slate-200/50 transition-all duration-500">
                <div class="w-14 h-14 bg-green-50 rounded-2xl flex items-center justify-center text-2xl mb-6 text-green-500">🏆</div>
                <h3 class="text-xl font-bold mb-3">Savorian Reward</h3>
                <p class="text-slate-500 text-sm leading-relaxed">Apresiasi otomatis berupa poin untuk setiap kontribusi laporan yang tervalidasi.</p>
            </div>
        </div>
    </main>

    <footer class="py-10 text-center text-slate-400 text-xs font-medium uppercase tracking-[0.2em]">
        © 2026 BQSHE PLATFORM - Savorian Digital Ecosystem
    </footer>

</body>
</html>