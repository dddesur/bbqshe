<x-guest-layout>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-[#F8FAFC]">
        
        <div class="mb-8 text-center">
            <a href="/" class="flex flex-col items-center">
                <div class="w-16 h-16 bg-hydro-blue rounded-3xl shadow-xl shadow-blue-200 flex items-center justify-center text-white text-3xl font-black italic mb-4">B</div>
                <h1 class="text-2xl font-black text-slate-800 tracking-tighter">GABUNG <span class="text-hydro-blue uppercase">SAVORIAN</span></h1>
                <p class="text-slate-400 text-xs font-bold uppercase tracking-[0.2em] mt-1">Digital Safety Ecosystem</p>
            </a>
        </div>

        <div class="w-full sm:max-w-md mt-6 px-10 py-12 bg-white shadow-[0_20px_50px_rgba(0,0,0,0.05)] rounded-[3rem] border border-slate-50 relative overflow-hidden">
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-blue-50 rounded-full opacity-50"></div>
            
            <form method="POST" action="{{ route('register') }}" class="relative">
                @csrf

                <div class="mb-5">
                    <label class="block text-slate-500 font-bold text-xs uppercase mb-2 ml-1">Nama Lengkap</label>
                    <input id="name" class="block w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-hydro-blue transition duration-300 text-slate-700 font-semibold" type="text" name="name" :value="old('name')" required autofocus placeholder="Contoh: Dede Suryana" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div class="mb-5">
                    <label class="block text-slate-500 font-bold text-xs uppercase mb-2 ml-1">Nomor Induk Karyawan (NIK)</label>
                    <input id="nik" class="block w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-hydro-blue transition duration-300 text-slate-700 font-semibold" type="text" name="nik" :value="old('nik')" required placeholder="Masukkan 8 digit NIK" />
                    <x-input-error :messages="$errors->get('nik')" class="mt-2" />
                </div>

                <div class="mb-5">
                    <label class="block text-slate-500 font-bold text-xs uppercase mb-2 ml-1">Password Baru</label>
                    <input id="password" class="block w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-hydro-blue transition duration-300 text-slate-700 font-semibold" type="password" name="password" required placeholder="Minimal 8 karakter" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="mb-8">
                    <label class="block text-slate-500 font-bold text-xs uppercase mb-2 ml-1">Konfirmasi Password</label>
                    <input id="password_confirmation" class="block w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-hydro-blue transition duration-300 text-slate-700 font-semibold" type="password" name="password_confirmation" required placeholder="Ulangi password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <div class="flex flex-col items-center justify-end space-y-6">
                    <button class="w-full py-5 bg-hydro-blue text-white font-black rounded-[2rem] shadow-2xl shadow-blue-200 hover:-translate-y-1 hover:bg-blue-700 transition duration-300 text-lg uppercase tracking-widest">
                        Daftar Akun 🚀
                    </button>

                    <a class="text-sm font-bold text-slate-400 hover:text-hydro-blue transition decoration-none" href="{{ route('login') }}">
                        Sudah punya NIK terdaftar? <span class="text-hydro-blue">Login di sini</span>
                    </a>
                </div>
            </form>
        </div>
        
        <p class="mt-10 text-slate-400 text-[10px] font-bold uppercase tracking-widest">
            Handcrafted with Pride by Savorian Team
        </p>
    </div>
</x-guest-layout>