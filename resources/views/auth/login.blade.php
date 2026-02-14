<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | BBQSHE Platform</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-white font-['Plus_Jakarta_Sans'] antialiased overflow-x-hidden">

    <div class="flex flex-col md:flex-row min-h-screen w-full">
        
        <div class="hidden md:flex md:w-1/2 bg-[#1d4ed8] p-12 lg:p-20 flex-col justify-between text-white relative min-h-screen">
            <div class="absolute -top-20 -left-20 w-96 h-96 bg-blue-500 rounded-full blur-[120px] opacity-30"></div>
            
            <div class="relative z-10">
                <div class="flex items-center space-x-4 mb-20">
                    <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-[#1d4ed8] text-2xl font-black italic shadow-lg">B</div>
                    <div>
                        <span class="text-2xl font-extrabold tracking-tighter block">BBQSHE<span class="text-amber-400">.</span></span>
                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-blue-200">Futami Connect</span>
                    </div>
                </div>

                <h2 class="text-5xl lg:text-6xl font-black leading-tight mb-12">
                    Wujud Area Kerja <br> 
                    <span class="text-amber-400">Aman & Bermutu.</span>
                </h2>
                
                <div class="space-y-10 max-w-lg">
                    <div class="flex items-start space-x-6 group">
                        <div class="bg-white/10 p-4 rounded-2xl border border-white/20 group-hover:bg-amber-400 group-hover:text-blue-900 transition-all">
                            <i class="fas fa-shield-virus text-2xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-xl mb-2">Quality & Food Safety</h4>
                            <p class="text-blue-100 text-sm leading-relaxed">Laporkan temuan kualitas produk, foreign body, dan standar hygiene demi kepuasan pelanggan.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-6 group">
                        <div class="bg-white/10 p-4 rounded-2xl border border-white/20 group-hover:bg-amber-400 group-hover:text-blue-900 transition-all">
                            <i class="fas fa-hard-hat text-2xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-xl mb-2">SHE Excellence</h4>
                            <p class="text-blue-100 text-sm leading-relaxed">Identifikasi bahaya perilaku dan kondisi tidak aman. Target kita: Zero Accident!</p>
                        </div>
                    </div>
                </div>
            </div>

            <p class="relative z-10 text-xs font-bold uppercase tracking-[0.4em] text-blue-300">© 2026 Integrated Management System</p>
        </div>

        <div class="w-full md:w-1/2 flex items-center justify-center p-8 lg:p-24 bg-white min-h-screen">
            <div class="w-full max-w-md">
                
                <div class="mb-10">
                    <h1 class="text-4xl font-black text-slate-800 tracking-tight">Login <span class="text-[#1d4ed8]">Futami</span></h1>
                    <p class="text-slate-400 font-bold text-sm mt-3 uppercase tracking-widest">Akses Portal BQSHE Digital</p>
                </div>

                @if (session('success'))
                    <div class="mb-6 p-4 rounded-2xl bg-green-50 border border-green-200 flex items-center gap-3 animate-fade-in-down">
                        <i class="fas fa-check-circle text-green-500 text-lg"></i>
                        <p class="text-[10px] font-black text-green-700 uppercase tracking-widest leading-tight">
                            {{ session('success') }}
                        </p>
                    </div>
                @endif

                @if (session('message'))
                    <div class="mb-6 p-4 rounded-2xl bg-amber-50 border border-amber-200 flex items-center gap-3 animate-pulse">
                        <i class="fas fa-clock text-amber-500 text-lg"></i>
                        <p class="text-[10px] font-black text-amber-700 uppercase tracking-widest leading-tight">
                            Sesi berakhir demi keamanan, silakan login kembali.
                        </p>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label class="block text-[#1d4ed8] font-black uppercase text-[10px] tracking-widest mb-3 ml-4">Identitas Karyawan (NIK)</label>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-6 text-slate-400 group-focus-within:text-[#1d4ed8] transition-colors">
                                <i class="fas fa-id-card text-xl"></i>
                            </span>
                            <input id="nik" type="text" name="nik" required autofocus placeholder="Masukkan NIK Anda"
                                    class="block w-full pl-14 pr-6 py-5 bg-slate-50 border-none rounded-[2rem] focus:ring-2 focus:ring-[#1d4ed8] transition font-bold text-slate-700 placeholder:text-slate-300 shadow-inner">
                        </div>
                        <x-input-error :messages="$errors->get('nik')" class="mt-2 ml-4" />
                    </div>

                    <div>
                        <div class="flex justify-between px-4">
                            <label class="block text-[#1d4ed8] font-black uppercase text-[10px] tracking-widest mb-3">Kata Sandi</label>
                        </div>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-6 text-slate-400 group-focus-within:text-[#1d4ed8] transition-colors">
                                <i class="fas fa-key text-xl"></i>
                            </span>
                            <input id="password" type="password" name="password" required placeholder="••••••••"
                                    class="block w-full pl-14 pr-6 py-5 bg-slate-50 border-none rounded-[2rem] focus:ring-2 focus:ring-[#1d4ed8] transition font-bold text-slate-700 placeholder:text-slate-300 shadow-inner">
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 ml-4" />
                    </div>

                    <div class="flex items-center justify-between px-6">
                        <div class="flex items-center">
                            <input id="remember_me" type="checkbox" name="remember" class="rounded-lg border-slate-200 text-[#1d4ed8] focus:ring-[#1d4ed8]">
                            <span class="ml-3 text-sm font-bold text-slate-400 italic">Ingat Saya</span>
                        </div>
                        <a class="text-[10px] font-black text-blue-400 hover:text-amber-500 uppercase tracking-widest transition" href="{{ route('password.request') }}">Lupa Password?</a>
                    </div>

                    <button class="w-full py-5 bg-[#1d4ed8] text-white font-black rounded-[2rem] shadow-xl shadow-blue-100 hover:bg-blue-800 hover:-translate-y-1 transition duration-300 uppercase tracking-widest flex items-center justify-center space-x-3 text-lg">
                        <span>Masuk Sekarang</span>
                        <i class="fas fa-bolt text-amber-400"></i>
                    </button>

                    <div class="text-center pt-8 border-t border-slate-100">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Belum memiliki akun?</p>
                        <a href="{{ route('register') }}" class="inline-block px-10 py-3 border-2 border-[#1d4ed8] text-[#1d4ed8] font-black rounded-[1.5rem] hover:bg-[#1d4ed8] hover:text-white transition duration-300 uppercase text-[10px] tracking-widest">
                            Daftar Akun Baru 🚀
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>