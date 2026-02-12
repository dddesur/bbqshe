<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-[#F0F9FF] via-white to-[#FAF5FF] py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-12 flex justify-between items-end px-4">
                <div>
                    <p class="text-hydro-blue font-black uppercase tracking-[0.3em] text-xs mb-2">Workspace</p>
                    <h2 class="text-4xl font-black text-slate-800 tracking-tighter">Halo, <span class="text-hydro-blue italic">Savorian!</span></h2>
                </div>
                <div class="text-right hidden md:block">
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-widest">{{ now()->format('d F Y') }}</p>
                    <p class="text-hydro-blue font-black text-sm uppercase">BQSHE Digital Ecosystem</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                
                <div class="relative group overflow-hidden bg-white p-8 rounded-[3rem] shadow-[0_20px_50px_rgba(0,114,206,0.05)] border border-white transition-all duration-500 hover:shadow-2xl">
                    <div class="absolute -top-10 -right-10 w-40 h-40 bg-blue-50 rounded-full opacity-50 group-hover:scale-110 transition-transform duration-700"></div>
                    <div class="relative z-10">
                        <span class="bg-blue-100 text-hydro-blue px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest">Digital Identity</span>
                        <h3 class="text-5xl font-black text-hydro-blue mt-6 mb-2 tracking-tighter">{{ Auth::user()->anonymous_code ?? 'Savorian-User' }}</h3>
                        <p class="text-slate-400 text-xs font-bold italic">*Identitas asli Anda tetap tersembunyi demi kenyamanan melapor.</p>
                    </div>
                </div>

                <div class="relative group overflow-hidden bg-white p-8 rounded-[3rem] shadow-[0_20px_50px_rgba(255,140,0,0.05)] border border-white transition-all duration-500 hover:shadow-2xl">
                    <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-orange-50 rounded-full opacity-50 group-hover:scale-110 transition-transform duration-700"></div>
                    <div class="relative z-10 flex flex-col justify-between h-full">
                        <div>
                            <span class="bg-orange-100 text-hydro-orange px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest">Loyalty Points</span>
                            <div class="flex items-baseline space-x-2 mt-4">
                                <h3 class="text-6xl font-black text-slate-800 tracking-tighter">{{ Auth::user()->points ?? 0 }}</h3>
                                <span class="text-xl font-black text-hydro-orange uppercase">Poin</span>
                            </div>
                        </div>
                        <p class="mt-6 text-slate-500 text-xs font-bold leading-relaxed">Terus berkontribusi pada <span class="text-hydro-blue italic">Quality & SHE</span> untuk perbaikan berkelanjutan!</p>
                    </div>
                </div>
            </div>

            <div class="px-4 space-y-6">
                <a href="{{ route('reports.create') }}" class="group relative flex items-center justify-center w-full py-8 bg-hydro-blue rounded-[2.5rem] shadow-2xl shadow-blue-200 overflow-hidden transition-all duration-300 active:scale-[0.98]">
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/10 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
                    <div class="flex items-center space-x-6 relative z-10">
                        <span class="text-4xl group-hover:rotate-12 group-hover:scale-125 transition-transform duration-300">🚀</span>
                        <span class="text-2xl font-black text-white uppercase tracking-[0.2em]">Buat Laporan Baru</span>
                    </div>
                </a>

                <a href="{{ route('feed') }}" class="group relative flex items-center justify-center w-full py-6 bg-white border-2 border-slate-100 rounded-[2.5rem] shadow-xl shadow-slate-100/50 overflow-hidden transition-all duration-300 hover:border-hydro-orange active:scale-[0.98]">
                    <div class="flex items-center space-x-6 relative z-10">
                        <span class="text-3xl group-hover:animate-bounce transition-transform duration-300">📱</span>
                        <span class="text-xl font-black text-slate-600 group-hover:text-hydro-orange uppercase tracking-[0.2em]">Lihat Feed Temuan</span>
                    </div>
                </a>
            </div>

            <div class="mt-16 text-center">
                <p class="text-slate-400 text-[10px] font-black uppercase tracking-[0.5em]">Safety Starts With Me • Quality Zero Defect</p>
            </div>

        </div>
    </div>
</x-app-layout>