<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manajemen Kotak Saran - HRGS') }}
            </h2>
            <div class="flex space-x-2 bg-gray-100 p-1 rounded-lg">
                <a href="{{ route('suggestions.admin') }}" 
                   class="px-4 py-2 text-xs font-black uppercase rounded-md transition {{ request()->query('view_archive') != '1' ? 'bg-white shadow-sm text-indigo-600' : 'text-gray-500 hover:text-gray-700' }}">
                    <i class="fas fa-envelope-open-text mr-1"></i> Aktif
                </a>
                <a href="{{ route('suggestions.admin', ['view_archive' => 1]) }}" 
                   class="px-4 py-2 text-xs font-black uppercase rounded-md transition {{ request()->query('view_archive') == '1' ? 'bg-gray-800 text-white shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                    <i class="fas fa-archive mr-1"></i> Arsip
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- PANEL FILTER & EXPORT --}}
            <div class="bg-white p-6 rounded-lg shadow-sm mb-6 border border-gray-100">
                <form action="{{ route('suggestions.admin') }}" method="GET" class="flex flex-wrap items-end gap-4">
                    {{-- Tetap simpan status archive kalau lagi di tab arsip --}}
                    @if(request('view_archive'))
                        <input type="hidden" name="view_archive" value="1">
                    @endif
                    
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-[10px] font-black text-gray-400 uppercase mb-1 tracking-widest">Dari Tanggal</label>
                        <input type="date" name="from_date" value="{{ request('from_date') }}" class="w-full text-sm rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-[10px] font-black text-gray-400 uppercase mb-1 tracking-widest">Sampai Tanggal</label>
                        <input type="date" name="to_date" value="{{ request('to_date') }}" class="w-full text-sm rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div class="flex space-x-2">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-md text-[10px] font-black uppercase transition shadow-md active:scale-95">
                            <i class="fas fa-filter mr-1"></i> Filter
                        </button>
                        
                        <a href="{{ route('suggestions.admin', ['view_archive' => request('view_archive')]) }}" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-6 py-2 rounded-md text-[10px] font-black uppercase transition active:scale-95">
                            Reset
                        </a>

                        {{-- Tombol Export Muncul Hanya Jika Ada Filter Tanggal --}}
                        @if(request('from_date') && request('to_date'))
                            <a href="{{ route('suggestions.export', ['from_date' => request('from_date'), 'to_date' => request('to_date')]) }}" 
                               class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2 rounded-md text-[10px] font-black uppercase transition shadow-md active:scale-95 flex items-center">
                                <i class="fas fa-file-excel mr-2 text-sm"></i> Download Excel
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-50 text-green-700 rounded-lg shadow-sm border-l-4 border-green-500 font-bold flex items-center italic">
                    <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b-2 border-gray-200 uppercase text-[10px] font-black text-gray-400 tracking-widest">
                                <th class="p-4">Waktu</th>
                                <th class="p-4">Status</th>
                                <th class="p-4">Pengirim</th>
                                <th class="p-4">Subjek & Pesan</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($suggestions as $saran)
                            <tr class="hover:bg-gray-50 transition {{ $saran->status == 0 ? 'bg-blue-50/30' : '' }}">
                                <td class="p-4 text-xs text-gray-500 whitespace-nowrap">
                                    <span class="font-bold text-gray-700">{{ $saran->created_at->format('d/m/y') }}</span><br>
                                    <span class="text-[10px] opacity-60">{{ $saran->created_at->format('H:i') }} WIB</span>
                                </td>
                                <td class="p-4">
                                    @if($saran->status == 0)
                                        <span class="px-2 py-1 bg-red-100 text-red-600 text-[9px] rounded-full font-black uppercase ring-1 ring-red-200">Baru</span>
                                    @elseif($saran->status == 1)
                                        <span class="px-2 py-1 bg-blue-100 text-blue-600 text-[9px] rounded-full font-black uppercase ring-1 ring-blue-200">Dibaca</span>
                                    @else
                                        <span class="px-2 py-1 bg-gray-100 text-gray-500 text-[9px] rounded-full font-black uppercase ring-1 ring-gray-200">Arsip</span>
                                    @endif
                                </td>
                                <td class="p-4">
                                    @if($saran->is_anonymous)
                                        <span class="text-gray-400 text-xs italic font-medium"><i class="fas fa-user-secret mr-1"></i> Anonim</span>
                                    @else
                                        <div class="font-bold text-gray-800 text-sm leading-none">{{ $saran->user->name }}</div>
                                        <div class="text-[9px] text-indigo-500 font-bold uppercase mt-1">NIK: {{ $saran->user->nik }}</div>
                                    @endif
                                </td>
                                <td class="p-4">
                                    <div class="font-black text-indigo-900 text-sm mb-1 uppercase tracking-tight">{{ $saran->subject }}</div>
                                    <div class="text-xs text-gray-600 leading-relaxed max-w-md">{{ $saran->message }}</div>
                                </td>
                                <td class="p-4 text-center">
                                    <div class="flex flex-col space-y-2 items-center">
                                        @if($saran->status == 0)
                                            <form action="{{ route('suggestions.updateStatus', [$saran->id, 1]) }}" method="POST" class="w-full">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white text-[9px] font-black py-1.5 px-2 rounded uppercase shadow-sm transition-all active:scale-95">
                                                    ✔ Tandai Dibaca
                                                </button>
                                            </form>
                                        @endif

                                        @if($saran->status != 2)
                                            <form action="{{ route('suggestions.updateStatus', [$saran->id, 2]) }}" method="POST" class="w-full">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="w-full bg-white border border-gray-300 hover:bg-gray-50 text-gray-600 text-[9px] font-black py-1.5 px-2 rounded uppercase transition-all active:scale-95">
                                                    📦 Arsipkan
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('suggestions.updateStatus', [$saran->id, 1]) }}" method="POST" class="w-full">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="w-full bg-indigo-50 border border-indigo-200 text-indigo-600 text-[9px] font-black py-1.5 px-2 rounded uppercase transition-all hover:bg-indigo-100 active:scale-95">
                                                    ⏪ Aktifkan
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="p-20 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-4 ring-8 ring-gray-50/50">
                                            <i class="fas fa-inbox text-gray-200 text-3xl"></i>
                                        </div>
                                        <h3 class="text-gray-500 font-bold uppercase text-xs tracking-widest">Kosong Melompong</h3>
                                        <p class="text-gray-400 text-[10px] mt-1">Tidak ada data saran yang ditemukan.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>