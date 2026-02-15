<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-xl text-slate-800 leading-tight uppercase flex items-center">
            <div class="p-2 bg-blue-600 rounded-lg mr-3 shadow-lg shadow-blue-200">
                <i class="fas fa-tasks text-white text-sm"></i>
            </div>
            {{ __('Manajemen & Monitoring Laporan') }}
        </h2>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white p-6 rounded-3xl shadow-sm mb-8 border border-slate-100">
                <form method="GET" action="{{ route('admin.reports.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-6 items-end">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 tracking-widest">Dari Tanggal</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full text-xs rounded-xl border-slate-200 focus:ring-blue-500 focus:border-blue-500 bg-slate-50 font-bold text-slate-700">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 tracking-widest">Sampai Tanggal</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full text-xs rounded-xl border-slate-200 focus:ring-blue-500 focus:border-blue-500 bg-slate-50 font-bold text-slate-700">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 tracking-widest">Kategori</label>
                        <select name="category" class="w-full text-xs rounded-xl border-slate-200 focus:ring-blue-500 font-bold text-slate-700 bg-slate-50 cursor-pointer">
                            <option value="">SEMUA KATEGORI</option>
                            <option value="Quality" {{ request('category') == 'Quality' ? 'selected' : '' }}>QUALITY</option>
                            <option value="Safety" {{ request('category') == 'Safety' ? 'selected' : '' }}>SAFETY</option>
                            <option value="Lingkungan" {{ request('category') == 'Lingkungan' ? 'selected' : '' }}>LINGKUNGAN</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 tracking-widest">Status</label>
                        <select name="status" class="w-full text-xs rounded-xl border-slate-200 focus:ring-blue-500 font-bold text-slate-700 bg-slate-50 cursor-pointer">
                            <option value="">SEMUA STATUS</option>
                            <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>OPEN</option>
                            <option value="process" {{ request('status') == 'process' ? 'selected' : '' }}>PROCESS</option>
                            <option value="waiting" {{ request('status') == 'waiting' ? 'selected' : '' }}>WAITING VERIFICATION</option>
                            <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>CLOSED</option>
                        </select>
                    </div>
                    
                    <div class="flex flex-col gap-2">
                        <div class="flex gap-2">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-xl text-[10px] font-black transition-all flex-1 uppercase tracking-wider shadow-md shadow-blue-100">
                                <i class="fas fa-search mr-1"></i> CARI
                            </button>
                            <a href="{{ route('admin.reports.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 px-4 py-2.5 rounded-xl text-[10px] font-black transition-all flex-1 text-center uppercase tracking-wider border border-slate-200">
                                RESET
                            </a>
                        </div>
                        
                        @if(Auth::user()->nik === '000')
                            <a href="{{ route('admin.reports.export', request()->query()) }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-xl text-[10px] font-black transition-all text-center uppercase tracking-widest shadow-md shadow-emerald-100 border-b-4 border-emerald-800 active:scale-95">
                                <i class="fas fa-file-excel mr-1"></i> Download Excel
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-3xl border border-slate-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/50 border-b border-slate-100 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                <th class="p-5">Info Laporan</th>
                                <th class="p-5 text-center">Status Laporan</th>
                                <th class="p-5">PIC / Departemen</th>
                                <th class="p-5 text-center">Bukti Closing</th> 
                                <th class="p-5 text-right">Aksi Manajemen</th>
                            </tr>
                        </thead>
                        <tbody class="text-xs">
                            @forelse($reports as $report)
                            <tr class="border-b border-slate-50 hover:bg-blue-50/30 transition-all duration-200 group">
                                <td class="p-5">
                                    <div class="flex items-center gap-4">
                                        <div class="p-3 bg-white border border-blue-100 rounded-2xl text-blue-600 font-black shadow-sm group-hover:border-blue-300 transition-colors">
                                            #{{ $report->id }}
                                        </div>
                                        <div>
                                            <div class="font-black text-slate-800 uppercase tracking-tight text-sm mb-0.5">{{ $report->category }}</div>
                                            <div class="flex items-center text-[10px] text-slate-400 font-bold uppercase mb-1">
                                                <i class="far fa-calendar-alt mr-1"></i> {{ $report->created_at->format('d M Y') }}
                                            </div>
                                            <div class="text-[10px] font-black inline-flex items-center px-2 py-0.5 bg-blue-50 text-blue-600 rounded-md">
                                                <i class="fas fa-user-circle mr-1.5 opacity-70"></i>
                                                {{ $report->user->anonymous_code ?? 'ANON' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-5 text-center">
                                    @php
                                        $statusClass = [
                                            'open' => 'bg-red-50 text-red-600 border-red-100',
                                            'process' => 'bg-amber-50 text-amber-600 border-amber-100',
                                            'waiting' => 'bg-indigo-50 text-indigo-600 border-indigo-100',
                                            'closed' => 'bg-emerald-50 text-emerald-600 border-emerald-100'
                                        ][$report->status] ?? 'bg-slate-50 text-slate-400 border-slate-100';
                                    @endphp
                                    <span class="{{ $statusClass }} px-4 py-1.5 rounded-full font-black uppercase text-[9px] border shadow-sm">
                                        <i class="fas fa-circle text-[6px] mr-1.5 opacity-60"></i>{{ $report->status }}
                                    </span>
                                </td>
                                <td class="p-5">
                                    @if(Auth::user()->nik === '000' && $report->status === 'open')
                                        <form action="{{ route('admin.reports.assignPic', $report->id) }}" method="POST" class="flex items-center gap-2">
                                            @csrf @method('PATCH')
                                            <select name="pic_id" required class="text-[10px] font-black rounded-xl border-slate-200 py-1.5 pr-8 focus:ring-blue-500 focus:border-blue-500 bg-white">
                                                <option value="">PILIH DEPT...</option>
                                                @foreach($departmentUsers as $dept)
                                                    <option value="{{ $dept->id }}">{{ str_replace('PIC ', '', $dept->name) }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="bg-slate-800 hover:bg-black text-white px-3 py-1.5 rounded-lg text-[9px] font-black uppercase transition-all shadow-md">OK</button>
                                        </form>
                                    @else
                                        <span class="inline-flex items-center font-black text-slate-600 text-[10px] uppercase bg-slate-100 px-3 py-1 rounded-lg border border-slate-200">
                                            <i class="fas fa-building mr-2 text-slate-400"></i> {{ $report->pic->name ?? 'WAITING ADMIN' }}
                                        </span>
                                    @endif
                                </td>

                                <td class="p-5 text-center">
                                    @if($report->closing_image)
                                        <button onclick="Swal.fire({imageUrl: '{{ asset('storage/' . $report->closing_image) }}', imageAlt: 'Bukti Closing', title: 'BUKTI PERBAIKAN', text: 'Keterangan: {{ $report->closing_note }}', confirmButtonText: 'TUTUP', confirmButtonColor: '#2563eb'})" 
                                                class="group relative inline-flex flex-col items-center">
                                            <div class="w-10 h-10 rounded-lg border-2 border-blue-100 overflow-hidden group-hover:border-blue-500 transition-all shadow-sm">
                                                <img src="{{ asset('storage/' . $report->closing_image) }}" class="w-full h-full object-cover">
                                            </div>
                                            <span class="text-[8px] font-black text-blue-600 mt-1 uppercase tracking-tighter">Klik Preview</span>
                                        </button>
                                    @else
                                        <span class="text-[9px] font-black text-slate-300 uppercase italic">Kosong</span>
                                    @endif
                                </td>

                                <td class="p-5 text-right">
                                    <div class="flex justify-end items-center gap-2">
                                        @if(Auth::user()->role === 'department' && ($report->status === 'process' || $report->status === 'waiting'))
                                            <button onclick="openClosingModal('{{ $report->id }}', '{{ $report->closing_note ?? '' }}')" 
                                                    class="{{ $report->status === 'waiting' ? 'bg-orange-500 border-orange-700' : 'bg-blue-600 border-blue-800' }} hover:opacity-90 text-white px-4 py-2 rounded-xl font-black uppercase text-[9px] shadow-lg transition-all transform hover:-translate-y-0.5 border-b-4">
                                                {{ $report->status === 'waiting' ? 'GANTI BUKTI' : 'UPLOAD PERBAIKAN' }}
                                            </button>
                                        @endif

                                        @if(Auth::user()->nik === '000' && $report->status === 'waiting')
                                            <form id="form-verify-{{ $report->id }}" action="{{ route('admin.reports.verify', $report->id) }}" method="POST" class="inline">
                                                @csrf @method('PATCH')
                                                <button type="button" onclick="confirmVerification('{{ $report->id }}')" 
                                                        class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl font-black uppercase text-[9px] shadow-lg shadow-emerald-100 transition-all transform hover:-translate-y-0.5 border-b-4 border-emerald-800">
                                                    VERIFIKASI & CLOSE
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('reports.show', $report->id) }}" class="p-2 text-slate-300 hover:text-blue-600 transition-colors bg-white rounded-xl border border-transparent hover:border-blue-100">
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="p-16 text-center">
                                    <div class="flex flex-col items-center">
                                        <i class="fas fa-folder-open text-slate-200 text-5xl mb-4"></i>
                                        <p class="text-slate-400 font-bold italic tracking-wide">Belum ada laporan yang sesuai dengan filter.</p>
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

    <div id="closingModal" class="fixed inset-0 bg-slate-900/80 hidden items-center justify-center z-50 backdrop-blur-md transition-all duration-300">
        <div class="bg-white rounded-[32px] shadow-2xl w-full max-w-md p-8 m-4 transform animate-in fade-in zoom-in duration-300">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h3 id="modalTitle" class="text-xl font-black text-slate-800 uppercase tracking-tight leading-none mb-2">Input Bukti Closing</h3>
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Lengkapi data perbaikan anda</p>
                </div>
                <button onclick="closeClosingModal()" class="text-slate-300 hover:text-slate-500 transition-colors">
                    <i class="fas fa-times-circle text-2xl"></i>
                </button>
            </div>
            
            <form id="closingForm" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Foto Hasil Perbaikan (Maks 2MB)</label>
                    <div class="relative">
                        <input type="file" name="closing_image" accept="image/*" required class="w-full text-xs rounded-2xl border-2 border-dashed border-slate-200 p-4 focus:border-blue-500 focus:ring-0 cursor-pointer bg-slate-50 hover:bg-blue-50 transition-colors">
                    </div>
                    <p class="text-[9px] text-orange-500 font-bold uppercase">* Jika mengganti bukti, foto lama akan terhapus otomatis.</p>
                </div>
                
                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Keterangan Tindakan <span class="text-red-500">*</span></label>
                    <textarea id="modalNote" name="closing_note" required rows="4" class="w-full text-xs rounded-2xl border-slate-200 focus:ring-blue-500 focus:border-blue-500 font-bold placeholder-slate-300" placeholder="Contoh: Telah dilakukan pembersihan area..."></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4 mt-8 pt-4">
                    <button type="button" onclick="closeClosingModal()" class="px-6 py-3 bg-slate-100 text-slate-500 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-slate-200 transition-all border border-slate-200">
                        BATAL
                    </button>
                    <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 border-b-4 border-blue-800">
                        SIMPAN BUKTI
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openClosingModal(id, note) {
            const form = document.getElementById('closingForm');
            // Pastikan URL ini sesuai dengan route Laravel anda
            form.action = `/admin/management/${id}/upload-closing`;
            document.getElementById('modalNote').value = note;
            
            if(note !== '') {
                document.getElementById('modalTitle').innerText = "Ganti Bukti Closing";
            } else {
                document.getElementById('modalTitle').innerText = "Input Bukti Closing";
            }

            document.getElementById('closingModal').classList.remove('hidden');
            document.getElementById('closingModal').classList.add('flex');
        }

        function closeClosingModal() {
            document.getElementById('closingModal').classList.add('hidden');
            document.getElementById('closingModal').classList.remove('flex');
        }

        function confirmVerification(reportId) {
            Swal.fire({
                title: 'Konfirmasi Verifikasi?',
                text: "Pastikan Anda sudah mengecek foto bukti. Laporan yang diverifikasi akan berstatus CLOSED secara permanen!",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#059669',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'YA, VERIFIKASI SEKARANG!',
                cancelButtonText: 'CEK LAGI',
                customClass: {
                    popup: 'rounded-[32px]',
                    confirmButton: 'rounded-xl font-black text-[10px] uppercase tracking-widest px-6 py-3',
                    cancelButton: 'rounded-xl font-black text-[10px] uppercase tracking-widest px-6 py-3'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-verify-' + reportId).submit();
                }
            });
        }
    </script>
</x-app-layout>