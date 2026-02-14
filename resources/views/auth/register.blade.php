<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gabung Futami | BBQSHE Platform</title>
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
                    Mari Bergabung <br> 
                    <span class="text-amber-400">Menjaga Mutu.</span>
                </h2>
                
                <div class="space-y-10 max-w-lg">
                    <div class="flex items-start space-x-6 group">
                        <div class="bg-white/10 p-4 rounded-2xl border border-white/20 group-hover:bg-amber-400 group-hover:text-blue-900 transition-all">
                            <i class="fas fa-user-check text-2xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-xl mb-2">Akses Personal</h4>
                            <p class="text-blue-100 text-sm leading-relaxed">Gunakan NIK Anda untuk mendapatkan akses penuh ke platform pelaporan digital kami.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-6 group">
                        <div class="bg-white/10 p-4 rounded-2xl border border-white/20 group-hover:bg-amber-400 group-hover:text-blue-900 transition-all">
                            <i class="fas fa-trophy text-2xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-xl mb-2">Kontribusi & Reward</h4>
                            <p class="text-blue-100 text-sm leading-relaxed">Setiap laporan yang valid akan memberikan poin kontribusi untuk peringkat Leaderboard Anda.</p>
                        </div>
                    </div>
                </div>
            </div>

            <p class="relative z-10 text-xs font-bold uppercase tracking-[0.4em] text-blue-300">© 2026 Integrated Management System</p>
        </div>

        <div class="w-full md:w-1/2 flex items-center justify-center p-8 lg:p-24 bg-white min-h-screen">
            <div class="w-full max-w-md">
                
                <div class="mb-10">
                    <h1 class="text-4xl font-black text-slate-800 tracking-tight">Gabung <span class="text-[#1d4ed8]">Futami</span></h1>
                    <p class="text-slate-400 font-bold text-sm mt-3 uppercase tracking-widest">Digital Quality Safety Ecosystem</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label class="block text-[#1d4ed8] font-black uppercase text-[10px] tracking-widest mb-2 ml-4">Nama Lengkap</label>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-6 text-slate-400 group-focus-within:text-[#1d4ed8] transition-colors">
                                <i class="fas fa-user text-lg"></i>
                            </span>
                            <input id="name" type="text" name="name" required autofocus placeholder="Contoh: Dede Suryana"
                                   class="block w-full pl-14 pr-6 py-4 bg-slate-50 border-none rounded-[1.5rem] focus:ring-2 focus:ring-[#1d4ed8] transition font-bold text-slate-700 placeholder:text-slate-300 shadow-inner">
                        </div>
                        <x-input-error :messages="$errors->get('name')" class="mt-1 ml-4" />
                    </div>

                    <div>
                        <label class="block text-[#1d4ed8] font-black uppercase text-[10px] tracking-widest mb-2 ml-4">Nomor Induk Karyawan (NIK)</label>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-6 text-slate-400 group-focus-within:text-[#1d4ed8] transition-colors">
                                <i class="fas fa-id-card text-lg"></i>
                            </span>
                            <input id="nik" type="text" name="nik" required placeholder="Masukkan 8 digit NIK"
                                   class="block w-full pl-14 pr-6 py-4 bg-slate-50 border-none rounded-[1.5rem] focus:ring-2 focus:ring-[#1d4ed8] transition font-bold text-slate-700 placeholder:text-slate-300 shadow-inner">
                        </div>
                        <x-input-error :messages="$errors->get('nik')" class="mt-1 ml-4" />
                    </div>

                    <div>
                        <label class="block text-[#1d4ed8] font-black uppercase text-[10px] tracking-widest mb-2 ml-4">Password Baru</label>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-6 text-slate-400 group-focus-within:text-[#1d4ed8] transition-colors">
                                <i class="fas fa-lock text-lg"></i>
                            </span>
                            <input id="password" type="password" name="password" required placeholder="Minimal 8 karakter"
                                   class="block w-full pl-14 pr-6 py-4 bg-slate-50 border-none rounded-[1.5rem] focus:ring-2 focus:ring-[#1d4ed8] transition font-bold text-slate-700 placeholder:text-slate-300 shadow-inner">
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1 ml-4" />
                    </div>

                    <div>
                        <label class="block text-[#1d4ed8] font-black uppercase text-[10px] tracking-widest mb-2 ml-4">Konfirmasi Password</label>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-6 text-slate-400 group-focus-within:text-[#1d4ed8] transition-colors">
                                <i class="fas fa-check-double text-lg"></i>
                            </span>
                            <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Ulangi password"
                                   class="block w-full pl-14 pr-6 py-4 bg-slate-50 border-none rounded-[1.5rem] focus:ring-2 focus:ring-[#1d4ed8] transition font-bold text-slate-700 placeholder:text-slate-300 shadow-inner">
                        </div>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 ml-4" />
                    </div>

                    <div class="pt-4">
                        <button class="w-full py-5 bg-[#1d4ed8] text-white font-black rounded-[2rem] shadow-xl shadow-blue-100 hover:bg-blue-800 hover:-translate-y-1 transition duration-300 uppercase tracking-widest flex items-center justify-center space-x-3">
                            <span>Daftar Akun</span>
                            <i class="fas fa-paper-plane text-amber-400"></i>
                        </button>
                    </div>

                    <div class="text-center pt-8">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Sudah punya NIK terdaftar?</p>
                        <a href="{{ route('login') }}" class="text-sm font-black text-[#1d4ed8] hover:underline decoration-2 underline-offset-4">
                            LOGIN DI SINI
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>