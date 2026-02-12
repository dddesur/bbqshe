<x-guest-layout>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-[#F0F9FF]">
        
        <div class="mb-10 text-center animate-fade-in-down">
            <div class="inline-block p-4 bg-white rounded-[2.5rem] shadow-xl shadow-blue-100 mb-6">
                <div class="w-20 h-20 bg-hydro-blue rounded-[2rem] flex items-center justify-center text-white text-4xl font-black italic shadow-inner">B</div>
            </div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tighter uppercase">Selamat Datang <span class="text-hydro-blue">Savorian</span></h1>
            <p class="text-slate-400 text-xs font-bold uppercase tracking-[0.3em] mt-2">BQSHE Digital Platform</p>
        </div>

        <div class="w-full sm:max-w-md mt-2 px-10 py-12 bg-white/80 backdrop-blur-xl shadow-[0_32px_64px_-15px_rgba(0,0,0,0.05)] rounded-[3.5rem] border border-white relative">
            
            <div class="absolute -top-6 -left-6 w-20 h-20 bg-hydro-orange/10 rounded-full blur-2xl"></div>
            <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-hydro-blue/10 rounded-full blur-3xl"></div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-6">
                    <label class="block text-hydro-blue font-black uppercase text-[10px] tracking-widest mb-3 ml-2">Identitas Karyawan (NIK)</label>
                    <div class="relative group">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-xl group-focus-within:text-hydro-blue transition-colors">🆔</span>
                        <input id="nik" class="block w-full pl-12 pr-5 py-5 bg-slate-50 border-none rounded-[2rem] focus:ring-2 focus:ring-hydro-blue transition duration-300 text-slate-700 font-bold placeholder:text-slate-300 shadow-inner" 
                               type="text" name="nik" :value="old('nik')" required autofocus placeholder="Masukkan NIK Anda" />
                    </div>
                    <x-input-error :messages="$errors->get('nik')" class="mt-2 ml-4" />
                </div>

                <div class="mb-4">
                    <label class="block text-hydro-blue font-black uppercase text-[10px] tracking-widest mb-3 ml-2">Kata Sandi</label>
                    <div class="relative group">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-xl group-focus-within:text-hydro-blue transition-colors">🔑</span>
                        <input id="password" class="block w-full pl-12 pr-5 py-5 bg-slate-50 border-none rounded-[2rem] focus:ring-2 focus:ring-hydro-blue transition duration-300 text-slate-700 font-bold placeholder:text-slate-300 shadow-inner" 
                               type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2 ml-4" />
                </div>

                <div class="flex items-center justify-between mb-10 px-2">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                        <input id="remember_me" type="checkbox" class="rounded-lg border-slate-200 text-hydro-blue focus:ring-hydro-blue transition cursor-pointer" name="remember">
                        <span class="ml-2 text-xs font-bold text-slate-400 group-hover:text-slate-600 transition">Ingat Saya</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a class="text-xs font-bold text-hydro-blue hover:text-hydro-orange transition" href="{{ route('password.request') }}">Lupa Password?</a>
                    @endif
                </div>

                <div class="space-y-6">
                    <button class="w-full py-5 bg-hydro-blue text-white font-black rounded-[2rem] shadow-[0_20px_40px_rgba(0,114,206,0.3)] hover:-translate-y-1 hover:bg-blue-700 transition duration-300 text-lg uppercase tracking-widest flex items-center justify-center space-x-3">
                        <span>Masuk Sekarang</span>
                        <span class="text-2xl">⚡</span>
                    </button>

                    <div class="text-center">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Atau</p>
                        <a href="{{ route('register') }}" class="inline-block mt-4 text-sm font-black text-hydro-orange hover:scale-105 transition underline decoration-2 underline-offset-8">DAFTAR AKUN BARU 🚀</a>
                    </div>
                </div>
            </form>
        </div>

        <footer class="mt-12 text-center">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.4em]">Integrated Quality & Safety Management</p>
        </footer>
    </div>
</x-guest-layout>