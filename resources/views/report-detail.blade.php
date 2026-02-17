<x-app-layout>
    <div class="min-h-screen bg-[#F0F7FF] py-12 px-4">
        <div class="max-w-3xl mx-auto">
            
            <a href="{{ route('feed') }}" class="inline-flex items-center space-x-2 text-slate-400 hover:text-blue-600 mb-8 font-black uppercase text-[10px] tracking-widest transition group">
                <svg class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Kembali ke Feed</span>
            </a>

            {{-- Card Detail Laporan --}}
            <div class="bg-white rounded-[2.5rem] shadow-xl border-2 border-white overflow-hidden mb-8">
                @if($report->evidence_photo)
                <div class="w-full h-80 overflow-hidden relative">
                    <img src="{{ asset('storage/' . $report->evidence_photo) }}" class="w-full h-full object-cover">
                    <div class="absolute top-4 left-4 bg-red-600 text-white text-[8px] font-black px-3 py-1 rounded-full uppercase tracking-widest shadow-lg">
                        Evidence Before
                    </div>
                </div>
                @endif

                <div class="p-8">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h1 class="text-3xl font-black text-slate-800 tracking-tighter leading-tight">{{ $report->title }}</h1>
                            <div class="mt-2 flex gap-2">
                                <span class="px-3 py-1 bg-slate-100 text-slate-500 rounded-lg text-[9px] font-black uppercase tracking-widest italic shadow-sm">📍 {{ $report->location }}</span>
                                <span class="px-3 py-1 {{ $report->status == 'open' ? 'bg-orange-100 text-orange-600' : 'bg-green-100 text-green-600' }} rounded-lg text-[9px] font-black uppercase tracking-widest border border-white shadow-sm italic">STATUS: {{ strtoupper($report->status) }}</span>
                            </div>
                        </div>
                        <div class="px-6 py-2 rounded-2xl font-black text-[10px] uppercase tracking-widest text-white shadow-md {{ $report->department == 'Quality' ? 'bg-blue-600' : ($report->department == 'Safety' ? 'bg-orange-500' : 'bg-green-600') }}">
                            {{ $report->department }}
                        </div>
                    </div>

                    <div class="flex items-center space-x-3 p-4 bg-slate-50 rounded-[1.5rem] mb-6 border border-slate-100">
                        <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-lg shadow-inner border border-slate-200">👤</div>
                        <div>
                            <h4 class="font-black text-slate-700 text-sm uppercase leading-none tracking-tight">{{ optional($report->user)->anonymous_code ?? 'SAVORIAN-GUEST' }}</h4>
                            <p class="text-[9px] text-slate-400 font-bold uppercase tracking-tighter mt-1 italic">DILAPORKAN: {{ $report->created_at->format('d M Y • H:i') }} WIB</p>
                        </div>
                    </div>

                    <div class="bg-blue-50/50 p-6 rounded-[1.5rem] border border-blue-100/50 italic">
                        <p class="text-slate-600 text-lg leading-relaxed">"{{ $report->description }}"</p>
                    </div>
                </div>
            </div>

            {{-- SEKSI DISKUSI --}}
            <div class="bg-white/80 backdrop-blur-xl rounded-[2.5rem] border-2 border-white p-8 shadow-xl">
                <h3 class="text-xl font-black text-slate-800 mb-8 flex items-center gap-3">
                    <span class="bg-blue-600 text-white p-2 rounded-xl shadow-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"></path></svg>
                    </span>
                    Diskusi <span class="text-blue-600 italic tracking-tighter uppercase">Savorian</span>
                </h3>

                <div class="space-y-6 mb-12">
                    @forelse($report->comments as $comment)
                        
                        {{-- CEK APAKAH KOMENTAR HARUS DI-HIDE (>= 3 Laporan) --}}
                        @if($comment->reports_count >= 3 && auth()->user()->role !== 'admin')
                            <div class="flex items-center gap-3 p-4 bg-slate-50 border border-dashed border-slate-200 rounded-[2rem]">
                                <i class="fas fa-eye-slash text-slate-300"></i>
                                <p class="text-[10px] text-slate-400 font-bold uppercase italic tracking-widest">Komentar disembunyikan karena melanggar aturan komunitas.</p>
                            </div>
                        @else
                            {{-- TAMPILAN KOMENTAR NORMAL --}}
                            <div class="flex gap-4 group">
                                <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-sm shrink-0 shadow-sm transition-colors group-hover:bg-blue-50">👤</div>
                                <div class="bg-white p-5 rounded-[2rem] rounded-tl-none shadow-sm flex-1 border border-slate-50 transition-all group-hover:border-blue-100 relative">
                                    <div class="flex justify-between items-center mb-3">
                                        <span class="font-black text-blue-700 text-[10px] uppercase tracking-widest bg-blue-50 px-3 py-1 rounded-lg">
                                            {{ $comment->user->anonymous_code ?? 'SAVORIAN-GUEST' }}
                                        </span>
                                        
                                        <div class="flex items-center gap-3">
                                            <span class="text-[9px] text-slate-400 font-bold uppercase tracking-tighter italic">
                                                {{ $comment->created_at->diffForHumans() }}
                                            </span>

                                            {{-- TOMBOL LAPORKAN (Muncul saat hover) --}}
                                            @if($comment->reports_count < 3)
                                            <form action="{{ route('comments.report', $comment) }}" method="POST" onsubmit="return confirm('Laporkan komentar ini?')">
                                                @csrf
                                                <button type="submit" class="text-[8px] text-slate-300 hover:text-red-500 font-black uppercase tracking-widest transition-opacity opacity-0 group-hover:opacity-100">
                                                    <i class="fas fa-flag"></i> Report
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                    </div>
                                    <p class="text-slate-600 text-sm leading-relaxed">{{ $comment->content }}</p>

                                    {{-- INFO KHUSUS ADMIN --}}
                                    @if(auth()->user()->role === 'admin' && $comment->reports_count >= 3)
                                        <div class="mt-3 pt-3 border-t border-red-50 border-dashed">
                                            <span class="text-[8px] font-black text-red-500 uppercase tracking-widest">
                                                <i class="fas fa-exclamation-triangle mr-1"></i> Hidden for Users (Reports: {{ $comment->reports_count }})
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif

                    @empty
                        <div class="text-center py-10 bg-slate-50 rounded-[2.5rem] border-2 border-dashed border-slate-200">
                            <p class="text-slate-400 text-[10px] font-black uppercase tracking-[0.3em]">Belum ada diskusi untuk temuan ini.</p>
                        </div>
                    @endforelse
                </div>

                <div class="pt-8 border-t border-slate-100">
                    <form action="{{ route('comments.store', $report->id) }}" method="POST">
                        @csrf
                        <div class="relative group">
                            <textarea name="content" rows="4" required 
                                class="w-full bg-white border-2 border-slate-100 rounded-[2rem] p-6 text-sm focus:border-blue-600 focus:ring-0 transition shadow-inner placeholder-slate-300" 
                                placeholder="Berikan saran perbaikan atau tanggapan profesional Anda di sini..."></textarea>
                            
                            <button type="submit" class="absolute bottom-4 right-4 bg-blue-600 text-white px-8 py-3 rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] hover:bg-slate-800 transition shadow-xl shadow-blue-100 hover:-translate-y-1 active:scale-95">
                                Kirim Diskusi
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>