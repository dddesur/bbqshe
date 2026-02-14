<section>
    <header class="mb-8">
        <h2 class="text-xl font-black text-slate-800 uppercase tracking-tighter">
            Informasi Pribadi
        </h2>
        <p class="mt-1 text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-relaxed">
            Perbarui nama atau alamat email akun Savorian Anda.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
        @csrf
        @method('patch')

        <div>
            <label class="block text-blue-600 font-black uppercase text-[9px] tracking-[0.2em] mb-3 ml-4">Nama Lengkap</label>
            <div class="relative">
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name"
                    class="block w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-600 transition font-bold text-slate-700 placeholder:text-slate-300 shadow-inner text-sm">
            </div>
            <x-input-error class="mt-2 ml-4" :messages="$errors->get('name')" />
        </div>

        <div>
            <label class="block text-blue-600 font-black uppercase text-[9px] tracking-[0.2em] mb-3 ml-4">Alamat Email</label>
            <div class="relative">
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username"
                    class="block w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-600 transition font-bold text-slate-700 placeholder:text-slate-300 shadow-inner text-sm">
            </div>
            <x-input-error class="mt-2 ml-4" :messages="$errors->get('email')" />
        </div>

        <div class="flex items-center gap-4 pt-4">
            <button type="submit" class="px-10 py-4 bg-blue-600 text-white font-black rounded-2xl shadow-xl shadow-blue-100 hover:bg-slate-800 transition-all uppercase text-[10px] tracking-[0.2em]">
                Simpan Perubahan
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                   class="text-[10px] font-black text-green-600 uppercase tracking-widest italic">
                   Berhasil Diperbarui! ✨
                </p>
            @endif
        </div>
    </form>
</section>