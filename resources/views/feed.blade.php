<x-app-layout>
    <div class="min-h-screen bg-[#F0F7FF] py-12 px-4">
        <div class="max-w-4xl mx-auto">
            
            <div class="flex justify-between items-end mb-10 px-4">
                <div>
                    <h2 class="text-3xl font-black text-slate-800 tracking-tighter uppercase">Feed <span class="text-hydro-blue italic">Temuan</span></h2>
                    <p class="text-slate-400 text-[10px] font-bold uppercase tracking-[0.3em]">BQSHE Activity Stream</p>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 mb-10 px-4">
                <a href="{{ route('feed') }}" 
                   class="px-5 py-2 {{ !request('status') && !request('sort') ? 'bg-hydro-blue text-white' : 'bg-white text-slate-600' }} rounded-full text-[9px] font-black uppercase shadow-sm border border-slate-100 transition-all hover:scale-105">
                   ✨ Terbaru
                </a>
                <a href="{{ route('feed', ['sort' => 'popular']) }}" 
                   class="px-5 py-2 {{ request('sort') == 'popular' ? 'bg-hydro-blue text-white' : 'bg-white text-slate-600' }} rounded-full text-[9px] font-black uppercase shadow-sm border border-slate-100 transition-all hover:scale-105">
                   🔥 Terpopuler
                </a>
                <a href="{{ route('feed', ['status' => 'open']) }}" 
                   class="px-5 py-2 {{ request('status') == 'open' ? 'bg-orange-500 text-white' : 'bg-white text-orange-500' }} rounded-full text-[9px] font-black uppercase shadow-sm border border-orange-100 transition-all hover:scale-105">
                   🔴 Masih Open
                </a>
                <a href="{{ route('feed', ['status' => 'closed']) }}" 
                   class="px-5 py-2 {{ request('status') == 'closed' ? 'bg-green-600 text-white' : 'bg-white text-green-600' }} rounded-full text-[9px] font-black uppercase shadow-sm border border-green-100 transition-all hover:scale-105">
                   🟢 Sudah Closed
                </a>
            </div>

            <div class="space-y-8">
                @foreach($reports as $report)
                <div class="bg-white/80 backdrop-blur-xl rounded-[2.5rem] shadow-xl border-2 border-white p-8 relative overflow-hidden transition-all hover:shadow-2xl">
                    
                    <div class="absolute top-0 right-0 px-8 py-2 rounded-bl-[1.5rem] font-black text-[9px] uppercase tracking-widest text-white 
                        {{ $report->department == 'Quality' ? 'bg-hydro-blue' : ($report->department == 'Safety' ? 'bg-hydro-orange' : 'bg-green-500') }}">
                        {{ $report->department }}
                    </div>

                    <div class="flex flex-col md:flex-row gap-6">
                        <div class="flex-1">
                            <div class="flex items-center space-x-3 mb-4">
                                <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-lg shadow-inner">👤</div>
                                <div>
                                    <h4 class="font-black text-slate-700 text-sm uppercase">
                                        {{ optional($report->user)->anonymous_code ?? 'Savorian-Guest' }}
                                    </h4>
                                    <p class="text-[9px] text-slate-400 font-bold uppercase tracking-tighter">
                                        {{ \Carbon\Carbon::parse($report->incident_date)->format('d M Y') }} • {{ $report->incident_time }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 mb-2">
                                <h3 class="text-xl font-black text-slate-800 leading-tight">{{ $report->title }}</h3>
                                <span class="px-2 py-0.5 rounded-md text-[8px] font-black uppercase {{ $report->status == 'open' ? 'bg-orange-100 text-orange-600' : 'bg-green-100 text-green-600' }}">
                                    {{ $report->status }}
                                </span>
                            </div>

                            <p class="text-slate-500 text-sm leading-relaxed mb-4">{{ $report->description }}</p>
                            
                            <div class="flex flex-wrap gap-3">
                                <span class="bg-slate-50 text-slate-400 px-4 py-1.5 rounded-xl text-[9px] font-black border border-slate-100 uppercase">📍 {{ $report->location }}</span>
                                <span class="bg-slate-50 text-slate-400 px-4 py-1.5 rounded-xl text-[9px] font-black border border-slate-100 uppercase">🏷️ {{ $report->category }}</span>
                            </div>

                            <div class="mt-8 pt-5 border-t border-slate-50 flex items-center gap-8">
                                <form action="{{ route('reports.like', $report->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="flex items-center space-x-2 text-slate-400 hover:text-hydro-blue transition-all group">
                                        <div class="p-2 rounded-xl group-hover:bg-blue-50">
                                            <svg class="w-5 h-5 {{ $report->likes_count > 0 ? 'fill-current text-red-500' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                            </svg>
                                        </div>
                                        <span class="text-[11px] font-black uppercase tracking-tighter">{{ $report->likes_count ?? 0 }} Likes</span>
                                    </button>
                                </form>

                                <button class="flex items-center space-x-2 text-slate-400 hover:text-slate-600 transition-all group">
                                    <div class="p-2 rounded-xl group-hover:bg-slate-100">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                        </svg>
                                    </div>
                                    <span class="text-[11px] font-black uppercase tracking-tighter">Diskusi</span>
                                </button>
                            </div>
                        </div>

                        @if($report->evidence_photo)
                        <div class="md:w-48 w-full h-48 rounded-[2.5rem] overflow-hidden shadow-lg border-4 border-white shrink-0">
                            <img src="{{ asset('storage/' . $report->evidence_photo) }}" class="w-full h-full object-cover transition-transform hover:scale-110" alt="Evidence">
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>