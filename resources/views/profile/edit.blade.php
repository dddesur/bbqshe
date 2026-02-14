<x-app-layout>
    <div class="min-h-screen bg-[#F0F7FF] py-12 px-4">
        <div class="max-w-4xl mx-auto space-y-8">
            
            <div class="bg-white rounded-[2.5rem] p-8 shadow-xl border-2 border-white relative overflow-hidden group transition-all hover:shadow-2xl">
                <div class="absolute -top-10 -right-10 w-48 h-48 bg-blue-50 rounded-full opacity-50 group-hover:scale-110 transition-transform duration-700"></div>
                <div class="relative z-10 flex flex-col md:flex-row items-center gap-8">
                    
                    <div class="w-28 h-28 rounded-[2rem] bg-blue-600 flex items-center justify-center shadow-lg shadow-blue-200 ring-4 ring-blue-50 overflow-hidden p-2 transition-transform group-hover:rotate-3">
                        <img src="https://api.dicebear.com/7.x/bottts/svg?seed={{ $user->avatar ?? $user->anonymous_code }}" 
                             alt="Avatar" 
                             class="w-full h-full object-contain">
                    </div>

                    <div class="text-center md:text-left flex-1">
                        <p class="text-blue-600 font-black uppercase tracking-[0.3em] text-[10px] mb-1">Akun Savorian Terverifikasi</p>
                        <h2 class="text-3xl font-black text-slate-800 tracking-tighter uppercase">{{ $user->name }}</h2>
                        <div class="mt-3 flex flex-wrap justify-center md:justify-start gap-3">
                            <span class="bg-slate-100 text-slate-500 px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest border border-white shadow-sm italic">NIK: {{ $user->nik }}</span>
                            <span class="bg-blue-50 text-blue-600 px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest border border-blue-100 shadow-sm italic">KODE: {{ $user->anonymous_code }}</span>
                        </div>
                    </div>

                    <div class="bg-blue-600 p-6 rounded-[2rem] text-center min-w-[140px] shadow-xl shadow-blue-100">
                        <p class="text-blue-100 text-[9px] font-black uppercase tracking-widest mb-1">Total Poin</p>
                        <p class="text-3xl font-black text-white leading-none">{{ $user->points ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-1 space-y-4">
                    <div class="bg-white p-6 rounded-[2rem] shadow-lg border border-white sticky top-8">
                        <h4 class="text-xs font-black text-slate-800 uppercase tracking-widest mb-6 border-b border-slate-50 pb-4 text-center">Menu Profil</h4>
                        <div class="space-y-2">
                            <button onclick="scrollToElement('avatar-picker')" class="w-full text-left px-4 py-3 rounded-xl hover:bg-blue-50 hover:text-blue-600 text-[10px] font-black uppercase tracking-widest transition-all">Ubah Avatar Savorian</button>
                            <button onclick="scrollToElement('info')" class="w-full text-left px-4 py-3 rounded-xl hover:bg-blue-50 hover:text-blue-600 text-[10px] font-black uppercase tracking-widest transition-all">Informasi Dasar</button>
                            <button onclick="scrollToElement('password')" class="w-full text-left px-4 py-3 rounded-xl hover:bg-blue-50 hover:text-blue-600 text-[10px] font-black uppercase tracking-widest transition-all">Ubah Kata Sandi</button>
                            <button onclick="scrollToElement('danger')" class="w-full text-left px-4 py-3 rounded-xl hover:bg-red-50 text-red-400 text-[10px] font-black uppercase tracking-widest transition-all">Hapus Akun</button>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-2 space-y-8">
                    
                    <div id="avatar-picker" class="bg-white p-8 rounded-[2.5rem] shadow-lg border border-white transition-all">
                        <header class="mb-8">
                            <h2 class="text-xl font-black text-slate-800 uppercase tracking-tighter">Identitas Visual</h2>
                            <p class="mt-1 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Pilih robot avatar yang mewakili identitas anonim Anda.</p>
                        </header>

                        <form action="{{ route('profile.avatar.update') }}" method="POST">
                            @csrf
                            @method('patch')
                            
                            <div class="grid grid-cols-3 sm:grid-cols-4 gap-4">
                                <label class="relative cursor-pointer group">
                                    <input type="radio" name="avatar" value="" class="peer hidden" {{ is_null(Auth::user()->avatar) ? 'checked' : '' }}>
                                    <div class="aspect-square rounded-2xl bg-slate-100 border-2 border-transparent peer-checked:border-blue-600 peer-checked:bg-blue-50 transition-all flex items-center justify-center p-3 shadow-inner">
                                        <img src="https://api.dicebear.com/7.x/bottts/svg?seed={{ Auth::user()->anonymous_code }}" class="w-full h-full object-contain grayscale-[0.5] group-hover:grayscale-0 transition-all">
                                    </div>
                                    <span class="absolute bottom-1 w-full text-center text-[7px] font-black text-slate-400 uppercase">Default</span>
                                </label>

                                @foreach(['Robot-1', 'Robot-2', 'Robot-3', 'Robot-4', 'Robot-5', 'Robot-6', 'Robot-7'] as $seed)
                                <label class="relative cursor-pointer group">
                                    <input type="radio" name="avatar" value="{{ $seed }}" class="peer hidden" {{ Auth::user()->avatar == $seed ? 'checked' : '' }}>
                                    <div class="aspect-square rounded-2xl bg-slate-50 border-2 border-transparent peer-checked:border-blue-600 peer-checked:bg-blue-50 transition-all flex items-center justify-center p-3 shadow-inner">
                                        <img src="https://api.dicebear.com/7.x/bottts/svg?seed={{ $seed }}" class="w-full h-full object-contain group-hover:scale-110 transition-transform">
                                    </div>
                                    <div class="absolute -top-1 -right-1 bg-blue-600 text-white w-5 h-5 rounded-full flex items-center justify-center scale-0 peer-checked:scale-100 transition-all shadow-md text-[8px]">
                                        <i class="fas fa-check"></i>
                                    </div>
                                </label>
                                @endforeach
                            </div>

                            <div class="mt-8 flex items-center gap-4">
                                <button type="submit" class="px-8 py-3 bg-blue-600 text-white text-[10px] font-black rounded-xl hover:bg-slate-800 transition-all shadow-lg">
                                    Simpan Avatar
                                </button>
                                @if (session('success'))
                                    <p class="text-[9px] font-black text-green-600 uppercase italic animate-bounce italic">Update Berhasil! ✨</p>
                                @endif
                            </div>
                        </form>
                    </div>

                    <div id="info" class="bg-white p-8 rounded-[2.5rem] shadow-lg border border-white transition-all">
                        @include('profile.partials.update-profile-information-form')
                    </div>

                    <div id="password" class="bg-white p-8 rounded-[2.5rem] shadow-lg border border-white transition-all">
                        @include('profile.partials.update-password-form')
                    </div>

                    <div id="danger" class="bg-red-50/50 p-8 rounded-[2.5rem] border-2 border-dashed border-red-100 transition-all">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function scrollToElement(id) {
            const element = document.getElementById(id);
            if(element) {
                element.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    </script>
</x-app-layout>