<x-app-layout>
    <div class="min-h-screen bg-[#F0F7FF] py-8 md:py-12 px-4" x-data="{ showRealID: false }">
        <div class="max-w-6xl mx-auto">
            
            <div class="mb-10 flex justify-between items-center px-2">
                <div>
                    <p class="text-blue-600 font-black uppercase tracking-[0.3em] text-[10px] mb-1">Workspace</p>
                    <h2 class="text-2xl md:text-3xl font-black text-slate-800 tracking-tighter uppercase leading-none">
                        Halo, <span class="text-blue-600 italic">
                            {{ (Auth::user()->role === 'user' || Auth::user()->role === 'employee') ? 'Savorian!' : 'Team Leader!' }}
                        </span>
                    </h2>
                </div>
                <div class="text-right hidden sm:block border-r-4 border-blue-600 pr-4">
                    <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest">{{ now()->format('d M Y') }}</p>
                    <p class="text-blue-600 font-black text-[11px] uppercase tracking-tighter italic">BBQSHE Digital Ecosystem</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                
                @if(Auth::user()->role === 'user' || Auth::user()->role === 'employee')
                <div class="relative group overflow-hidden bg-white/80 backdrop-blur-xl p-8 rounded-[3rem] shadow-xl border-2 border-white transition-all hover:shadow-2xl">
                    <div class="absolute -top-10 -right-10 w-32 h-32 bg-blue-50 rounded-full opacity-60 group-hover:scale-125 transition-transform duration-700"></div>
                    <div class="relative z-10 flex justify-between items-start">
                        <div>
                            <span class="bg-blue-600 text-white px-4 py-1.5 rounded-full text-[8px] font-black uppercase tracking-widest shadow-sm">Identity</span>
                            
                            <h3 class="text-3xl md:text-4xl font-black text-slate-800 mt-5 mb-1 tracking-tighter uppercase transition-all duration-300" 
                                x-text="showRealID ? '{{ Auth::user()->anonymous_code ?? 'SAVORIAN-USER' }}' : 'XXXXXXXX-XXXXX'">
                            </h3>
                            
                            <p class="text-[9px] font-bold italic text-slate-400 mt-1 uppercase tracking-wider">
                                <span x-show="!showRealID">*Klik ikon mata untuk melihat kode anonim anda.</span>
                                <span x-show="showRealID" class="text-blue-600 font-black text-[10px]">Kode Anonim Aktif (Identitas Asli Hidden)</span>
                            </p>
                        </div>
                        
                        <button @click="showRealID = !showRealID" class="w-14 h-14 bg-slate-50 rounded-2xl flex items-center justify-center text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-all shadow-inner border border-white">
                            <i class="fas" :class="showRealID ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                </div>
                @else
                <div class="relative group overflow-hidden bg-slate-800 p-8 rounded-[3rem] shadow-xl border-2 border-slate-700 transition-all hover:shadow-2xl text-white">
                    <div class="absolute -top-10 -right-10 w-32 h-32 bg-white/5 rounded-full opacity-60 group-hover:scale-125 transition-transform duration-700"></div>
                    <div class="relative z-10">
                        <span class="bg-red-600 text-white px-4 py-1.5 rounded-full text-[8px] font-black uppercase tracking-widest shadow-sm">Access Level</span>
                        <h3 class="text-3xl md:text-4xl font-black mt-5 mb-1 tracking-tighter uppercase italic">{{ strtoupper(Auth::user()->role) }}</h3>
                        <p class="text-slate-400 text-[9px] font-bold uppercase tracking-wider">Mode Manajemen & Monitoring Aktif</p>
                    </div>
                </div>
                @endif

                <div class="relative group overflow-hidden bg-white/80 backdrop-blur-xl p-8 rounded-[3rem] shadow-xl border-2 border-white transition-all hover:shadow-2xl">
                    <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-orange-50 rounded-full opacity-60 group-hover:scale-125 transition-transform duration-700"></div>
                    <div class="relative z-10">
                        <span class="bg-orange-500 text-white px-4 py-1.5 rounded-full text-[8px] font-black uppercase tracking-widest shadow-sm">
                            {{ (Auth::user()->role === 'user' || Auth::user()->role === 'employee') ? 'Laporan Anda' : 'Laporan Masuk' }}
                        </span>
                        <div class="flex items-baseline space-x-2 mt-4">
                            <h3 class="text-4xl md:text-5xl font-black text-slate-800 tracking-tighter">
                                {{ (Auth::user()->role === 'user' || Auth::user()->role === 'employee') ? ($myReports->count() ?? 0) : (\App\Models\Report::count()) }}
                            </h3>
                            <span class="text-sm font-black text-orange-500 uppercase italic">Laporan</span>
                        </div>
                        <p class="text-slate-400 text-[9px] font-bold mt-2 uppercase tracking-tight leading-relaxed italic">
                            {{ (Auth::user()->role === 'user' || Auth::user()->role === 'employee') ? 'SSatu kepedulian Anda hari ini adalah benteng bagi mutu produk dan pelindung bagi nyawa rekan kerja.' : 'Pantau dan verifikasi setiap temuan secara berkala.' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
                @if(Auth::user()->role === 'user' || Auth::user()->role === 'employee')
                    <a href="{{ route('reports.create') }}" class="group relative flex items-center p-8 bg-blue-600 rounded-[2.5rem] shadow-2xl shadow-blue-100 overflow-hidden transition-all hover:-translate-y-2 active:scale-95 border-b-8 border-blue-800">
                        <div class="flex items-center space-x-6 relative z-10">
                            <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center text-3xl group-hover:rotate-12 transition-transform shadow-inner animate-bounce">🚀</div>
                            <div>
                                <span class="block text-2xl font-black text-white uppercase tracking-tight leading-none">Buat Laporan</span>
                                <span class="text-[10px] text-blue-100 font-bold uppercase tracking-widest opacity-80 mt-2 block">Laporkan masalah di area kerja</span>
                            </div>
                        </div>
                    </a>
                @else
                    <a href="{{ route('admin.reports.index') }}" class="group relative flex items-center p-8 bg-red-600 rounded-[2.5rem] shadow-2xl shadow-red-100 overflow-hidden transition-all hover:-translate-y-2 active:scale-95 border-b-8 border-red-800">
                        <div class="flex items-center space-x-6 relative z-10">
                            <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center text-3xl group-hover:scale-110 transition-transform shadow-inner text-white font-black italic">!</div>
                            <div>
                                <span class="block text-2xl font-black text-white uppercase tracking-tight leading-none">Manajemen Laporan</span>
                                <span class="text-[10px] text-red-100 font-bold uppercase tracking-widest opacity-80 mt-2 block">Verifikasi & Assign PIC</span>
                            </div>
                        </div>
                    </a>
                @endif

                <a href="{{ route('feed') }}" class="group relative flex items-center p-8 bg-white border-2 border-slate-100 rounded-[2.5rem] shadow-xl shadow-slate-100/50 transition-all hover:-translate-y-2 active:scale-95 border-b-8 border-slate-200">
                    <div class="flex items-center space-x-6 relative z-10">
                        <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center text-3xl group-hover:scale-110 transition-transform border border-slate-100 shadow-sm">📱</div>
                        <div>
                            <span class="block text-2xl font-black text-slate-700 uppercase tracking-tight leading-none italic">Lihat Feed</span>
                            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-2 block">Pantau temuan Savorian lainnya</span>
                        </div>
                    </div>
                </a>
            </div>

            @if(Auth::user()->role === 'user' || Auth::user()->role === 'employee')
            <div class="px-2">
                <div class="flex items-center justify-between mb-8 border-b-2 border-slate-100 pb-4">
                    <h3 class="text-xl font-black text-slate-800 uppercase tracking-tighter italic">Riwayat <span class="text-blue-600">Laporan Saya</span></h3>
                    <span class="text-[10px] font-black text-slate-400 bg-white px-4 py-1.5 rounded-full shadow-sm border border-slate-100 uppercase tracking-widest">Recent Activity</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($myReports as $report)
                    <div class="bg-white/80 backdrop-blur-sm rounded-[2rem] p-7 shadow-sm border border-slate-50 hover:shadow-xl transition-all group relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-4">
                             <div class="w-2 h-2 rounded-full {{ $report->status == 'open' ? 'bg-orange-500 animate-pulse' : 'bg-green-500' }}"></div>
                        </div>
                        
                        <span class="text-[8px] font-black uppercase text-slate-400 tracking-widest mb-2 block">{{ $report->created_at->format('d M Y') }}</span>
                        <h4 class="font-black text-slate-800 uppercase text-sm mb-3 group-hover:text-blue-600 transition-colors truncate">{{ $report->title }}</h4>
                        <p class="text-[11px] text-slate-600 font-semibold leading-relaxed mb-6 line-clamp-2">"{{ $report->description }}"</p>
                        
                        <div class="flex items-center justify-between pt-5 border-t border-slate-50">
                            <span class="px-3 py-1 rounded-lg text-[8px] font-black uppercase {{ $report->status == 'open' ? 'bg-orange-50 text-orange-500' : 'bg-green-50 text-green-600' }}">
                                {{ $report->status }}
                            </span>
                            <a href="{{ route('reports.show', $report->id) }}" class="w-8 h-8 bg-slate-50 rounded-xl flex items-center justify-center text-blue-600 hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                                <i class="fas fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full py-20 text-center bg-white/40 rounded-[3rem] border-2 border-dashed border-slate-200 backdrop-blur-sm">
                        <i class="fas fa-folder-open text-5xl text-slate-200 mb-5"></i>
                        <p class="text-slate-400 font-black uppercase text-[10px] tracking-widest italic">Belum ada laporan yang Anda buat.</p>
                        <a href="{{ route('reports.create') }}" class="text-blue-600 text-[11px] font-black uppercase underline mt-4 inline-block tracking-widest">Mulai Lapor Sekarang</a>
                    </div>
                    @endforelse
                </div>
            </div>
            @endif

            <div class="mt-20 text-center">
                <p class="text-slate-300 text-[9px] font-black uppercase tracking-[0.5em] border-t border-slate-100 pt-8 inline-block italic">
                    Safety Starts With Me • Quality Zero Defect
                </p>
            </div>
        </div>
    </div>
</x-app-layout>