<x-app-layout>
    <div class="min-h-screen bg-[#F0F7FF] py-12 px-4">
        <div class="max-w-3xl mx-auto">
            
            <a href="{{ route('feed') }}" class="inline-flex items-center space-x-2 text-slate-400 hover:text-hydro-blue mb-8 font-black uppercase text-[10px] tracking-widest transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                <span>Kembali ke Feed</span>
            </a>

            <div class="bg-white rounded-[2.5rem] shadow-xl border-2 border-white overflow-hidden mb-8">
                @if($report->evidence_photo)
                <div class="w-full h-80 overflow-hidden">
                    <img src="{{ asset('storage/' . $report->evidence_photo) }}" class="w-full h-full object-cover">
                </div>
                @endif

                <div class="p-8">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h1 class="text-3xl font-black text-slate-800 tracking-tighter leading-none">{{ $report->title }}</h1>
                            <div class="mt-2 flex gap-2">
                                <span class="px-3 py-1 bg-slate-100 text-slate-500 rounded-lg text-[9px] font-black uppercase">📍 {{ $report->location }}</span>
                                <span class="px-3 py-1 {{ $report->status == 'open' ? 'bg-orange-100 text-orange-600' : 'bg-green-100 text-green-600' }} rounded-lg text-[9px] font-black uppercase">Status: {{ $report->status }}</span>
                            </div>
                        </div>
                        <div class="px-6 py-2 rounded-2xl font-black text-[10px] uppercase tracking-widest text-white {{ $report->department == 'Quality' ? 'bg-hydro-blue' : 'bg-hydro-orange' }}">
                            {{ $report->department }}
                        </div>
                    </div>

                    <div class="flex items-center space-x-3 p-4 bg-slate-50 rounded-2xl mb-6">
                        <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center text-lg shadow-sm">👤</div>
                        <div>
                            <h4 class="font-black text-slate-700 text-sm uppercase">{{ optional($report->user)->anonymous_code ?? 'Savorian-Guest' }}</h4>
                            <p class="text-[9px] text-slate-400 font-bold uppercase tracking-tighter">{{ \Carbon\Carbon::parse($report->incident_date)->format('d F Y') }}</p>
                        </div>
                    </div>

                    <p class="text-slate-600 text-lg leading-relaxed mb-8 italic">"{{ $report->description }}"</p>
                </div>
            </div>

            <div class="bg-white/50 backdrop-blur-xl rounded-[2.5rem] border-2 border-white p-8">
                <h3 class="text-xl font-black text-slate-800 mb-6 flex items-center gap-2">
                    💬 Diskusi <span class="text-hydro-blue italic">Savorian</span>
                </h3>

                <form action="#" method="POST" class="mb-10">
                    @csrf
                    <div class="relative">
                        <textarea name="content" rows="3" class="w-full bg-white border-2 border-slate-100 rounded-[1.5rem] p-5 text-sm focus:border-hydro-blue focus:ring-0 transition shadow-inner" placeholder="Tuliskan saran perbaikan atau tanggapan..."></textarea>
                        <button type="submit" class="absolute bottom-3 right-3 bg-hydro-blue text-white px-6 py-2 rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-slate-800 transition">Kirim</button>
                    </div>
                </form>

                <div class="space-y-6">
                    @forelse($report->comments ?? [] as $comment)
                    <div class="flex gap-4">
                        <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-xs shrink-0">👤</div>
                        <div class="bg-white p-4 rounded-2xl rounded-tl-none shadow-sm flex-1">
                            <div class="flex justify-between mb-1">
                                <span class="font-black text-slate-700 text-[10px] uppercase">{{ $comment->user->anonymous_code }}</span>
                                <span class="text-[8px] text-slate-400 font-bold">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-slate-500 text-xs leading-relaxed">{{ $comment->content }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-10">
                        <p class="text-slate-400 text-xs font-bold uppercase tracking-widest italic">Belum ada diskusi untuk temuan ini.</p>
                    </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>