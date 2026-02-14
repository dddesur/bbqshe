<section>
    <header class="mb-8">
        <h2 class="text-xl font-black text-slate-800 uppercase tracking-tighter">
            Keamanan Akun
        </h2>
        <p class="mt-1 text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-relaxed">
            Pastikan akun Anda menggunakan kata sandi yang panjang dan acak.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        <div>
            <label class="block text-blue-600 font-black uppercase text-[9px] tracking-[0.2em] mb-3 ml-4">Kata Sandi Saat Ini</label>
            <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password"
                class="block w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-600 transition font-bold text-slate-700 shadow-inner text-sm">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2 ml-4" />
        </div>

        <div>
            <label class="block text-blue-600 font-black uppercase text-[9px] tracking-[0.2em] mb-3 ml-4">Kata Sandi Baru</label>
            <input id="update_password_password" name="password" type="password" autocomplete="new-password"
                class="block w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-600 transition font-bold text-slate-700 shadow-inner text-sm">
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2 ml-4" />
        </div>

        <div>
            <label class="block text-blue-600 font-black uppercase text-[9px] tracking-[0.2em] mb-3 ml-4">Konfirmasi Kata Sandi</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                class="block w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-600 transition font-bold text-slate-700 shadow-inner text-sm">
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2 ml-4" />
        </div>

        <div class="flex items-center gap-4 pt-4">
            <button type="submit" class="px-10 py-4 bg-slate-800 text-white font-black rounded-2xl shadow-xl hover:bg-blue-600 transition-all uppercase text-[10px] tracking-[0.2em]">
                Perbarui Password
            </button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                   class="text-[10px] font-black text-green-600 uppercase tracking-widest italic">
                   Password Diganti! ✅
                </p>
            @endif
        </div>
    </form>
</section>