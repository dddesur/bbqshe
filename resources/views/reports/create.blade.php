<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-[#F0F7FF] via-[#E6F0FF] to-[#FFF5F0] py-12 px-4 flex items-center justify-center">
        <div class="w-full max-w-4xl">
            
            <div class="text-center mb-12">
                <div class="inline-block px-4 py-1.5 bg-white/50 backdrop-blur-md rounded-full border border-white/20 mb-4 shadow-sm">
                    <p class="text-[9px] font-black text-slate-500 uppercase tracking-[0.3em]">BBQSHE Platform Reporting System</p>
                </div>
                <h2 class="text-5xl font-black text-slate-800 tracking-tighter uppercase leading-none">
                    Formulir <span class="text-hydro-blue drop-shadow-sm">Laporan</span><span class="text-hydro-orange italic">/  </span>Temuan
                </h2>
                <p class="text-slate-400 text-[10px] font-bold uppercase tracking-[0.5em] mt-3 opacity-80">Digital Quality, Safety & Environment</p>
            </div>

            <div class="bg-white/40 backdrop-blur-[20px] p-8 md:p-12 rounded-[4rem] shadow-[0_32px_64px_-16px_rgba(0,0,0,0.1)] border-2 border-white/60 relative overflow-hidden">
                
                <div class="absolute -top-24 -right-24 w-64 h-64 bg-hydro-blue/10 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-hydro-orange/10 rounded-full blur-3xl"></div>

                <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data" class="relative z-10">
                    @csrf

                    {{-- Langkah 1: Kategori --}}
                    <div class="mb-12">
                        <label class="block text-slate-500 font-black uppercase text-[10px] tracking-widest mb-6 text-center">
                            Langkah 1: Pilih Kategori Utama
                        </label>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <label class="relative group cursor-pointer">
                                <input type="radio" name="department" value="Quality" onclick="updateJenisLaporan('Quality')" class="sr-only" required>
                                <div class="p-8 bg-white/80 border-2 border-white rounded-[2.5rem] text-center transition-all duration-500 shadow-sm group-hover:shadow-xl group-hover:shadow-blue-200/50 group-hover:-translate-y-1 has-[:checked]:border-hydro-blue has-[:checked]:bg-white has-[:checked]:shadow-2xl">
                                    <div class="w-16 h-16 mx-auto mb-4 flex items-center justify-center bg-blue-50 rounded-3xl group-has-[:checked]:bg-hydro-blue group-has-[:checked]:rotate-6 transition-all duration-500">
                                        <svg class="w-8 h-8 text-hydro-blue group-has-[:checked]:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M9 12l2 2 4-4M7.835 4.697a.75.75 0 001.034-.13 5.44 5.44 0 014.261-2.067c1.613 0 3.082.7 4.103 1.82a.75.75 0 001.07.12 5.44 5.44 0 017.156.714.75.75 0 001.095.105 5.44 5.44 0 011.994 4.3c0 1.485-.59 2.828-1.54 3.81a.75.75 0 00-.115 1.066 5.44 5.44 0 01.763 7.15.75.75 0 00.118 1.09 5.44 5.44 0 01-4.28 2.017z" /></svg>
                                    </div>
                                    <span class="font-black text-slate-800 text-[11px] uppercase tracking-wider">Quality</span>
                                </div>
                            </label>
                            
                            <label class="relative group cursor-pointer">
                                <input type="radio" name="department" value="Safety" onclick="updateJenisLaporan('Safety')" class="sr-only">
                                <div class="p-8 bg-white/80 border-2 border-white rounded-[2.5rem] text-center transition-all duration-500 shadow-sm group-hover:shadow-xl group-hover:shadow-orange-200/50 group-hover:-translate-y-1 has-[:checked]:border-hydro-orange has-[:checked]:bg-white has-[:checked]:shadow-2xl">
                                    <div class="w-16 h-16 mx-auto mb-4 flex items-center justify-center bg-orange-50 rounded-3xl group-has-[:checked]:bg-hydro-orange group-has-[:checked]:-rotate-6 transition-all duration-500">
                                        <svg class="w-8 h-8 text-hydro-orange group-has-[:checked]:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                                    </div>
                                    <span class="font-black text-slate-800 text-[11px] uppercase tracking-wider">Safety</span>
                                </div>
                            </label>

                            <label class="relative group cursor-pointer">
                                <input type="radio" name="department" value="Environment" onclick="updateJenisLaporan('Environment')" class="sr-only">
                                <div class="p-8 bg-white/80 border-2 border-white rounded-[2.5rem] text-center transition-all duration-500 shadow-sm group-hover:shadow-xl group-hover:shadow-green-200/50 group-hover:-translate-y-1 has-[:checked]:border-green-500 has-[:checked]:bg-white has-[:checked]:shadow-2xl">
                                    <div class="w-16 h-16 mx-auto mb-4 flex items-center justify-center bg-green-50 rounded-3xl group-has-[:checked]:bg-green-500 group-has-[:checked]:scale-110 transition-all duration-500">
                                        <svg class="w-8 h-8 text-green-500 group-has-[:checked]:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                    </div>
                                    <span class="font-black text-slate-800 text-[11px] uppercase tracking-wider">Environment</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- Langkah 2: Detail Waktu --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                        <div class="group">
                            <label class="block text-slate-400 font-black uppercase text-[9px] tracking-[0.2em] mb-2.5 ml-3">Tanggal Temuan</label>
                            <input type="date" name="incident_date" value="{{ date('Y-m-d') }}" class="w-full px-7 py-5 bg-white/60 border-2 border-white rounded-3xl focus:bg-white focus:border-hydro-blue focus:ring-0 font-bold text-slate-700 shadow-sm transition-all duration-300" required>
                        </div>
                        <div class="group">
                            <label class="block text-slate-400 font-black uppercase text-[9px] tracking-[0.2em] mb-2.5 ml-3">Waktu (24 Jam)</label>
                            <input type="time" name="incident_time" value="{{ date('H:i') }}" class="w-full px-7 py-5 bg-white/60 border-2 border-white rounded-3xl focus:bg-white focus:border-hydro-blue focus:ring-0 font-bold text-slate-700 shadow-sm transition-all duration-300" required>
                        </div>
                    </div>

                    {{-- Langkah 3: Jenis & Lokasi --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                        <div class="group">
                            <label id="jenis_laporan_label" class="block text-slate-400 font-black uppercase text-[9px] tracking-[0.2em] mb-2.5 ml-3">Jenis Laporan</label>
                            <div class="relative">
                                <select id="category_select" name="category" class="w-full px-7 py-5 bg-white/60 border-2 border-white rounded-3xl focus:bg-white focus:border-hydro-blue focus:ring-0 font-bold text-slate-700 appearance-none shadow-sm transition-all duration-300" required>
                                    <option value="">Pilih Kategori Dahulu...</option>
                                </select>
                                <div class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none opacity-40">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </div>
                        </div>
                        <div class="group">
                            <label class="block text-slate-400 font-black uppercase text-[9px] tracking-[0.2em] mb-2.5 ml-3">Lokasi Spesifik</label>
                            <input type="text" name="location" placeholder="Misal: Area WWTP / Produksi" class="w-full px-7 py-5 bg-white/60 border-2 border-white rounded-3xl focus:bg-white focus:border-hydro-blue focus:ring-0 font-bold text-slate-700 shadow-sm transition-all duration-300" required>
                        </div>
                    </div>

                    {{-- Langkah 4: Judul & Lampiran --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
                        <div class="group">
                            <label class="block text-slate-400 font-black uppercase text-[9px] tracking-[0.2em] mb-2.5 ml-3">Judul Temuan</label>
                            <input type="text" name="title" placeholder="Singkat & Padat" class="w-full px-7 py-5 bg-white/60 border-2 border-white rounded-3xl focus:bg-white focus:border-hydro-blue focus:ring-0 font-bold text-slate-700 shadow-sm transition-all duration-300" required>
                        </div>
                        
                        {{-- INPUT FOTO DENGAN PREVIEW --}}
                        <div class="group">
                            <label class="block text-slate-400 font-black uppercase text-[9px] tracking-[0.2em] mb-2.5 ml-3">Lampiran Foto</label>
                            <div class="relative">
                                <input type="file" name="evidence_photo" id="evidence_photo" accept="image/*" onchange="previewImage()" class="w-full text-[10px] text-slate-500 bg-white/40 border-2 border-dashed border-white rounded-3xl p-3 shadow-sm hover:border-hydro-blue transition-all cursor-pointer">
                                
                                {{-- Container Preview --}}
                                <div id="image-preview-container" class="hidden mt-4 relative animate-fade-in">
                                    <img id="img-preview" src="#" class="w-full h-40 object-cover rounded-2xl border-4 border-white shadow-lg">
                                    <button type="button" onclick="removeImage()" class="absolute -top-2 -right-2 bg-red-500 text-white w-6 h-6 rounded-full flex items-center justify-center shadow-lg hover:bg-red-600 transition-all">
                                        <i class="fas fa-times text-[10px]"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Langkah 5: Deskripsi --}}
                    <div class="mb-12 group">
                        <label class="block text-slate-400 font-black uppercase text-[9px] tracking-[0.2em] mb-2.5 ml-3">Deskripsi Temuan</label>
                        <textarea name="description" rows="5" placeholder="Jelaskan apa yang terjadi secara detail..." class="w-full px-7 py-6 bg-white/60 border-2 border-white rounded-[2.5rem] focus:bg-white focus:border-hydro-blue focus:ring-0 font-bold text-slate-700 shadow-sm transition-all duration-300" required></textarea>
                    </div>

                    <button type="submit" class="w-full py-7 bg-hydro-orange text-white font-black rounded-[3rem] shadow-xl hover:-translate-y-1.5 active:scale-[0.98] transition-all duration-500 text-xl uppercase tracking-[0.3em] flex items-center justify-center space-x-4 group">
                        <span>Kirim Laporan</span>
                        <span class="text-3xl group-hover:translate-x-3 group-hover:-translate-y-3 transition-transform duration-500">🚀</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Fungsi Update Kategori (Sudah Ada)
        function updateJenisLaporan(kategori) {
            const select = document.getElementById('category_select');
            const label = document.getElementById('jenis_laporan_label');
            
            select.innerHTML = '';
            let options = [];

            if (kategori === 'Quality') {
                label.innerText = "Jenis Laporan (Quality)";
                label.className = "block text-hydro-blue font-black uppercase text-[9px] mb-2.5 ml-3";
                options = ['Kualitas Produk', 'Foreign Body', 'Hygiene', 'GMP', 'Food Safety', 'Pest Control'];
            } 
            else if (kategori === 'Safety') {
                label.innerText = "Jenis Laporan (Safety)";
                label.className = "block text-hydro-orange font-black uppercase text-[9px] mb-2.5 ml-3";
                options = ['Perilaku Positif', 'Perilaku Negatif', 'Kondisi Tidak Aman'];
            } 
            else if (kategori === 'Environment') {
                label.innerText = "Jenis Laporan (Environment)";
                label.className = "block text-green-600 font-black uppercase text-[9px] mb-2.5 ml-3";
                options = ['Perilaku Positif', 'Perilaku Negatif'];
            }

            options.forEach(opt => {
                let el = document.createElement("option");
                el.textContent = opt;
                el.value = opt;
                select.appendChild(el);
            });
        }

        // FUNGSI PREVIEW FOTO BARU
        function previewImage() {
            const file = document.getElementById('evidence_photo').files[0];
            const previewContainer = document.getElementById('image-preview-container');
            const previewImage = document.getElementById('img-preview');
            const reader = new FileReader();

            if (file) {
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            }
        }

        // FUNGSI HAPUS FOTO
        function removeImage() {
            const input = document.getElementById('evidence_photo');
            const previewContainer = document.getElementById('image-preview-container');
            
            input.value = ""; // Reset file
            previewContainer.classList.add('hidden'); // Sembunyikan
        }
    </script>

    <style>
        .animate-fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</x-app-layout>