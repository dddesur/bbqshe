<x-app-layout>
    <div class="min-h-screen bg-[#F0F7FF] py-8 px-4 md:px-8">
        <div class="max-w-full mx-auto flex flex-col lg:flex-row gap-8">
            
            <div class="lg:w-[70%] w-full">
                {{-- HEADER FEED --}}
                <div class="flex flex-col mb-8 px-4 gap-6">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
                        <div>
                            <h2 class="text-2xl font-semibold text-slate-800 tracking-tighter uppercase leading-none">Feed <span class="text-blue-600 italic">Temuan</span></h2>
                            <p class="text-slate-400 text-[9px] font-medium uppercase tracking-[0.3em] mt-1">BBQSHE Activity Stream</p>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('feed', ['sort' => 'popular']) }}" class="px-3 py-1.5 {{ request('sort') == 'popular' ? 'bg-purple-600 text-white shadow-md' : 'bg-white text-purple-600 border border-purple-100' }} rounded-full text-[8px] font-semibold uppercase transition-all">🔥 Populer</a>
                            <a href="{{ route('feed') }}" class="px-3 py-1.5 {{ !request('status') && !request('sort') ? 'bg-blue-600 text-white shadow-md' : 'bg-white text-slate-600 border border-slate-100' }} rounded-full text-[8px] font-semibold uppercase transition-all">✨ Terbaru</a>
                            <a href="{{ route('feed', ['status' => 'open']) }}" class="px-3 py-1.5 {{ request('status') == 'open' ? 'bg-orange-500 text-white shadow-md' : 'bg-white text-orange-500 border border-orange-100' }} rounded-full text-[8px] font-semibold uppercase transition-all">🔴 Open</a>
                            <a href="{{ route('feed', ['status' => 'closed']) }}" class="px-3 py-1.5 {{ request('status') == 'closed' ? 'bg-green-600 text-white shadow-md' : 'bg-white text-green-600' }} rounded-full text-[8px] font-semibold uppercase transition-all">🟢 Closed</a>
                        </div>
                    </div>

                    <form action="{{ route('feed') }}" method="GET" class="bg-white/70 backdrop-blur-xl p-4 rounded-[1.5rem] border-2 border-white shadow-sm flex flex-wrap items-center gap-4">
                        <div class="flex items-center gap-3">
                            <div class="bg-blue-600 w-8 h-8 rounded-lg flex items-center justify-center text-white text-xs shadow-md"><i class="fas fa-calendar-alt"></i></div>
                            <div class="flex items-center gap-2">
                                <input type="date" name="start_date" value="{{ request('start_date') }}" class="bg-white border-none rounded-lg text-[9px] font-medium text-slate-600 focus:ring-1 focus:ring-blue-500 py-1 px-2 shadow-sm">
                                <span class="text-slate-300 font-medium">-</span>
                                <input type="date" name="end_date" value="{{ request('end_date') }}" class="bg-white border-none rounded-lg text-[9px] font-medium text-slate-600 focus:ring-1 focus:ring-blue-500 py-1 px-2 shadow-sm">
                            </div>
                        </div>
                        <button type="submit" class="bg-slate-800 text-white px-5 py-2 rounded-lg text-[8px] font-semibold uppercase hover:bg-blue-600 transition-all shadow-md active:scale-95">Filter 🔍</button>
                    </form>
                </div>

                <div class="space-y-4">
                    @foreach($reports as $report)
                    <div class="rounded-[1.6rem] shadow-sm border-2 border-white p-5 relative overflow-hidden transition-all hover:shadow-md group text-left
                        {{ $report->status == 'open' ? 'bg-orange-50/90' : ($report->status == 'closed' ? 'bg-green-50/90' : 'bg-blue-50/90') }}">
                        
                        <div class="absolute top-0 left-0 px-5 py-1 rounded-br-[1rem] font-bold text-[7px] uppercase tracking-widest text-white z-10
                            {{ $report->department == 'Quality' ? 'bg-blue-600' : ($report->department == 'Safety' ? 'bg-orange-500' : 'bg-green-600') }}">
                            {{ $report->department }}
                        </div>

                        <div class="flex flex-col md:flex-row gap-5">
                            <div class="flex-1 order-2 md:order-1">
                                <div class="flex items-center space-x-3 mb-3 mt-2">
                                    <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center shadow-sm border border-white overflow-hidden p-1">
                                        <img src="https://api.dicebear.com/7.x/bottts/svg?seed={{ $report->user->avatar ?? $report->user->anonymous_code }}" class="w-full h-full object-contain">
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-slate-800 text-[11px] uppercase leading-none">{{ optional($report->user)->anonymous_code ?? 'SAVORIAN-GUEST' }}</h4>
                                        <p class="text-[8px] font-medium text-slate-400 mt-1 uppercase tracking-tighter italic">
                                            {{ $report->created_at->format('d M Y • H:i') }} WIB
                                        </p>
                                    </div>
                                </div>

                                {{-- Judul Pakai Semibold (Lebih Mewah dari Black) --}}
                                <h3 class="text-lg font-semibold text-slate-900 leading-tight mb-2 tracking-tight truncate uppercase">{{ $report->title }}</h3>
                                
                                <div class="bg-white/40 p-4 rounded-2xl mb-4 border border-white/50 shadow-inner">
                                    {{-- Deskripsi Pakai font-normal agar tipis estetik --}}
                                    <p class="text-slate-600 text-sm font-normal leading-relaxed tracking-wide">
                                        {{ $report->description }}
                                    </p>
                                </div>
                                
                                <div class="flex flex-wrap gap-2 mb-4 text-[7px] font-semibold uppercase tracking-widest">
                                    <span class="bg-white/60 text-slate-400 px-3 py-1 rounded-lg border border-white">📍 {{ $report->location }}</span>
                                    <span class="bg-white/60 text-blue-600 px-3 py-1 rounded-lg border border-white">🏷️ {{ $report->category }}</span>
                                </div>

                                <div class="pt-3 border-t border-white/50 flex items-center gap-6">
                                    <button type="button" onclick="likeReport(this, {{ $report->id }})" class="flex items-center space-x-1.5 text-slate-400 hover:text-red-500 transition-all group/like">
                                        <svg class="w-5 h-5 transition-transform group-hover/like:scale-110 like-icon {{ ($report->likes_count ?? 0) > 0 ? 'fill-current text-red-500' : 'fill-none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                        </svg>
                                        <span class="text-[9px] font-bold uppercase like-count">{{ $report->likes_count ?? 0 }}</span>
                                    </button>

                                    <a href="{{ route('reports.show', $report->id) }}" class="flex items-center space-x-1.5 text-slate-400 hover:text-blue-600 transition-all">
                                        <i class="fas fa-comment-dots text-base"></i>
                                        <span class="text-[9px] font-bold uppercase">{{ $report->comments_count ?? 0 }} Diskusi</span>
                                    </a>
                                </div>
                            </div>

                            <div class="flex flex-row gap-3 shrink-0 order-1 md:order-2 self-center">
                                <div class="relative w-24 h-32 md:w-28 md:h-36 rounded-[1.2rem] overflow-hidden shadow-md border-2 border-white bg-slate-200 group/img transition-transform hover:scale-105">
                                    <a href="{{ asset('storage/' . $report->evidence_photo) }}" target="_blank" class="block w-full h-full cursor-zoom-in">
                                        <span class="absolute top-2 left-2 z-20 bg-red-600 text-white text-[6px] font-bold px-1.5 py-0.5 rounded-md uppercase shadow-sm">Before</span>
                                        <div class="absolute inset-0 bg-black/0 group-hover/img:bg-black/20 transition-all z-10 flex items-center justify-center">
                                            <i class="fas fa-search-plus text-white opacity-0 group-hover/img:opacity-100 scale-50 group-hover/img:scale-100 transition-all"></i>
                                        </div>
                                        <img src="{{ asset('storage/' . $report->evidence_photo) }}" class="w-full h-full object-cover">
                                    </a>
                                </div>

                                <div class="relative w-24 h-32 md:w-28 md:h-36 rounded-[1.2rem] overflow-hidden shadow-md border-2 border-white bg-slate-100 group/img transition-transform hover:scale-105">
                                    @if($report->status == 'waiting' || $report->status == 'closed')
                                        <span class="absolute top-2 left-2 z-20 bg-green-600 text-white text-[6px] font-bold px-1.5 py-0.5 rounded-md uppercase shadow-sm">After</span>
                                        @if($report->closing_image)
                                            <a href="{{ asset('storage/' . $report->closing_image) }}" target="_blank" class="block w-full h-full cursor-zoom-in">
                                                <div class="absolute inset-0 bg-black/0 group-hover/img:bg-black/20 transition-all z-10 flex items-center justify-center">
                                                    <i class="fas fa-search-plus text-white opacity-0 group-hover/img:opacity-100 scale-50 group-hover/img:scale-100 transition-all"></i>
                                                </div>
                                                <img src="{{ asset('storage/' . $report->closing_image) }}" class="w-full h-full object-cover">
                                            </a>
                                        @else
                                            <div class="w-full h-full flex items-center justify-center bg-slate-100 text-slate-300">
                                                <i class="fas fa-image text-2xl"></i>
                                            </div>
                                        @endif
                                    @else
                                        <div class="w-full h-full bg-white/40 flex flex-col items-center justify-center text-amber-600 border border-dashed border-amber-200 rounded-[1.2rem]">
                                            <i class="fas fa-clock text-xl mb-1 animate-pulse"></i>
                                            <span class="text-[7px] font-medium uppercase text-center px-2 leading-tight text-amber-500">Proses<br>Perbaikan</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- SIDEBAR --}}
            <div class="lg:w-[30%] w-full">
                <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] shadow-xl border-2 border-white p-6 sticky top-10">
                    <h3 class="text-lg font-semibold text-slate-800 uppercase tracking-tighter mb-6 border-b border-slate-50 pb-3">Top <span class="text-blue-600 italic">Savorian</span></h3>
                    <div class="space-y-4">
                        @foreach($topSavorians ?? [] as $rank => $savorian)
                        <div class="flex items-center justify-between group p-2 rounded-xl transition-all">
                            <div class="flex items-center space-x-3 text-left">
                                <div class="w-8 h-8 rounded-lg overflow-hidden bg-blue-600 border-2 border-white shadow-sm flex-shrink-0">
                                    <img src="https://api.dicebear.com/7.x/bottts/svg?seed={{ $savorian->avatar ?? $savorian->anonymous_code }}" class="w-full h-full object-contain p-1">
                                </div>
                                <div>
                                    <h4 class="text-[10px] font-semibold text-slate-700 uppercase leading-none">{{ $savorian->anonymous_code }}</h4>
                                    <p class="text-[8px] font-medium text-slate-400 mt-1 uppercase">{{ $savorian->reports_count ?? 0 }} Reports</p>
                                </div>
                            </div>
                            <div class="text-[9px] font-semibold text-blue-600 bg-blue-50 px-2 py-1 rounded-full border border-blue-100">{{ $savorian->points }} Pts</div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    function likeReport(button, reportId) {
        const icon = button.querySelector('.like-icon');
        const countSpan = button.querySelector('.like-count');
        
        fetch(`/reports/${reportId}/like`, {
            method: 'PATCH',
            headers: { 
                'X-CSRF-TOKEN': '{{ csrf_token() }}', 
                'Content-Type': 'application/json', 
                'Accept': 'application/json' 
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                countSpan.innerText = data.new_count;
                if (data.status === 'liked') { 
                    icon.classList.add('fill-current', 'text-red-500'); 
                    icon.classList.remove('fill-none'); 
                } else { 
                    icon.classList.remove('fill-current', 'text-red-500'); 
                    icon.classList.add('fill-none'); 
                }
            }
        })
        .catch(err => console.error('Error:', err));
    }
    </script>
</x-app-layout>