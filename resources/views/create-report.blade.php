<x-app-layout>
    <div class="min-h-screen bg-[#F0F7FF] py-12 px-4 flex items-center justify-center">
        <div class="w-full max-w-4xl">
            
            <div class="text-center mb-10">
                <h2 class="text-4xl font-black text-slate-800 tracking-tighter uppercase">
                    Laporan <span class="text-hydro-blue">Insiden</span><span class="text-hydro-orange">/</span>Temuan
                </h2>
                <p class="text-slate-400 text-xs font-bold uppercase tracking-[0.4em] mt-2">Digital Quality, Safety & Environment Report</p>
            </div>

            <div class="bg-white/80 backdrop-blur-2xl p-10 rounded-[3.5rem] shadow-2xl border-2 border-white/50 relative overflow-hidden">
                
                <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data" class="relative z-10">
                    @csrf

                    <div class="mb-10">
                        <label class="block text-hydro-blue font-black uppercase text-[10px] tracking-widest mb-4 ml-2 text-center md:text-left">Pilih Kategori Temuan</label>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <label class="relative flex flex-col items-center p-6 bg-white border-2 border-slate-100 rounded-[2rem] cursor-pointer hover:border-hydro-blue transition-all group has-[:checked]:border-hydro-blue has-[:checked]:bg-blue-50/30 shadow-sm">
                                <input type="radio" name="department" value="Quality" onclick="updateJenisLaporan('Quality')" class="sr-only" required>
                                <div class="w-14 h-14 mb-3 flex items-center justify-center bg-blue-50 rounded-2xl group-has-[:checked]:bg-hydro-blue transition-colors">
                                    <svg class="w-8 h-8 text-hydro-blue group-has-[:checked]:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4M7.835 4.697a.75.75 0 001.034-.13 5.44 5.44 0 014.261-2.067c1.613 0 3.082.7 4.103 1.82a.75.75 0 001.07.12 5.44 5.44 0 017.156.714.75.75 0 001.095.105 5.44 5.44 0 011.994 4.3c0 1.485-.59 2.828-1.54 3.81a.75.75 0 00-.115 1.066 5.44 5.44 0 01.763 7.15.75.75 0 00.118 1.09 5.44 5.44 0 01-4.28 2.017 5.44 5.44 0 01-4.062-1.812.75.75 0 00-1.054-.128 5.44 5.44 0 01-7.139-.724.75.75 0 00-1.104-.113 5.44 5.44 0 01-1.912-4.333c0-1.485.59-2.828 1.54-3.81a.75.75 0 00.115-1.066 5.44 5.44 0 01-.763-7.15.75.75 0 00-.118-1.09 5.44 5.44 0 014.28-2.017z" /></svg>
                                </div>
                                <span class="font-black text-slate-700 text-[10px] uppercase tracking-tighter">Quality</span>
                            </label>
                            
                            <label class="relative flex flex-col items-center p-6 bg-white border-2 border-slate-100 rounded-[2rem] cursor-pointer hover:border-hydro-orange transition-all group has-[:checked]:border-hydro-orange has-[:checked]:bg-orange-50/30 shadow-sm">
                                <input type="radio" name="department" value="Safety" onclick="updateJenisLaporan('Safety')" class="sr-only">
                                <div class="w-14 h-14 mb-3 flex items-center justify-center bg-orange-50 rounded-2xl group-has-[:checked]:bg-hydro-orange transition-colors">
                                    <svg class="w-8 h-8 text-hydro-orange group-has-[:checked]:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                                </div>
                                <span class="font-black text-slate-700 text-[10px] uppercase tracking-tighter">Safety</span>
                            </label>

                            <label class="relative flex flex-col items-center p-6 bg-white border-2 border-slate-100 rounded-[2rem] cursor-pointer hover:border-green-500 transition-all group has-[:checked]:border-green-500 has-[:checked]:bg-green-50/30 shadow-sm">
                                <input type="radio" name="department" value="Environment" onclick="updateJenisLaporan('Environment')" class="sr-only">
                                <div class="w-14 h-14 mb-3 flex items-center justify-center bg-green-50 rounded-2xl group-has-[:checked]:bg-green-500 transition-colors">
                                    <svg class="w-8 h-8 text-green-500 group-has-[:checked]:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                    </svg>
                                </div>
                                <span class="font-black text-slate-700 text-[10px] uppercase tracking-tighter">Environment</span>
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-slate-500 font-black uppercase text-[9px] tracking-widest mb-2 ml-2">Tanggal Temuan</label>
                            <input type="date" name="incident_date" value="{{ date('Y-m-d') }}" 
                                class="w-full px-6 py-4 bg-white border-2 border-slate-100 rounded-2xl focus:border-hydro-blue focus:ring-0 font-bold text-slate-700 shadow-sm transition duration-300" required>
                        </div>
                        <div>
                            <label class="block text-slate-500 font-black uppercase text-[9px] tracking-widest mb-2 ml-2"> Jam Temuan (24 Jam) </label>
                            <div class="relative">
                                <input type="text" id="time_input" name="incident_time" value="{{ date('H:i') }}" 
                                    onfocus="(this.type='time')" onblur="(this.type='text')"
                                    class="w-full px-6 py-4 bg-white border-2 border-slate-100 rounded-2xl focus:border-hydro-blue focus:ring-0 font-bold text-slate-700 shadow-sm transition duration-300" 
                                    required>
                                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-[10px] font-black text-slate-300 pointer-events-none">24H</span>
                            </div>
                            <p class="mt-1 ml-2 text-[8px] text-slate-400 font-bold uppercase tracking-widest italic">*Gunakan format 00:00 - 23:59</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label id="jenis_laporan_label" class="block text-slate-500 font-black uppercase text-[9px] tracking-widest mb-2 ml-2">Jenis Laporan</label>
                            <select id="category_select" name="category" class="w-full px-6 py-4 bg-white border-2 border-slate-100 rounded-2xl focus:border-hydro-blue focus:ring-0 font-bold text-slate-700 appearance-none shadow-sm">
                                <option value="">Pilih Kategori Dahulu...</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-slate-500 font-black uppercase text-[9px] tracking-widest mb-2 ml-2">Lokasi Spesifik</label>
                            <input type="text" name="location" placeholder="Area WWTP / Produksi" class="w-full px-6 py-4 bg-white border-2 border-slate-100 rounded-2xl focus:border-hydro-blue focus:ring-0 font-bold text-slate-700 shadow-sm" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-slate-500 font-black uppercase text-[9px] tracking-widest mb-2 ml-2">Judul Temuan</label>
                            <input type="text" name="title" placeholder="Contoh: Tumpahan Oli Mesin" class="w-full px-6 py-4 bg-white border-2 border-slate-100 rounded-2xl focus:border-hydro-blue focus:ring-0 font-bold text-slate-700 shadow-sm transition duration-300" required>
                        </div>
                        <div>
                            <label class="block text-slate-500 font-black uppercase text-[9px] tracking-widest mb-2 ml-2">Lampiran Foto (Opsional)</label>
                            <input type="file" name="evidence_photo" 
                                    class="w-full text-[10px] text-slate-400 border-2 border-dashed border-slate-200 rounded-2xl p-1 shadow-sm hover:border-hydro-blue transition-colors cursor-pointer">
                            <p class="mt-1 ml-2 text-[7px] text-slate-400 font-bold uppercase italic">*Boleh dikosongkan jika tidak ada foto</p>
                        </div>
                    </div>

                    <div class="mb-10">
                        <label class="block text-slate-500 font-black uppercase text-[9px] tracking-widest mb-2 ml-2">Detail Laporan</label>
                        <textarea name="description" rows="3" placeholder="Ceritakan detail temuannya..." class="w-full px-6 py-4 bg-white border-2 border-slate-100 rounded-[2rem] focus:border-hydro-blue focus:ring-0 font-bold text-slate-700 shadow-sm"></textarea>
                    </div>

                    <button type="submit" class="w-full py-6 bg-hydro-orange text-white font-black rounded-[2.5rem] shadow-xl shadow-orange-200 hover:shadow-orange-400 hover:-translate-y-1 transition-all duration-300 text-lg uppercase tracking-[0.2em] flex items-center justify-center space-x-3">
                        <span>Kirim Laporan</span>
                        <span class="text-2xl animate-pulse">🚀</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function updateJenisLaporan(kategori) {
            const select = document.getElementById('category_select');
            const label = document.getElementById('jenis_laporan_label');
            
            select.innerHTML = '';
            let options = [];

            if (kategori === 'Quality') {
                label.innerText = "Jenis Laporan (Quality)";
                label.className = "block text-hydro-blue font-black uppercase text-[9px] tracking-widest mb-2 ml-2 transition-all";
                options = ['Kualitas Produk', 'Foreign Body', 'Hygiene', 'GMP', 'Food Safety', 'Pest Control'];
            } 
            else if (kategori === 'Safety') {
                label.innerText = "Jenis Laporan (Safety)";
                label.className = "block text-hydro-orange font-black uppercase text-[9px] tracking-widest mb-2 ml-2 transition-all";
                options = ['Perilaku Positif', 'Perilaku Negatif', 'Kondisi Tidak Aman'];
            } 
            else if (kategori === 'Environment') {
                label.innerText = "Jenis Laporan (Environment)";
                label.className = "block text-green-600 font-black uppercase text-[9px] tracking-widest mb-2 ml-2 transition-all";
                options = ['Perilaku Positif', 'Perilaku Negatif'];
            }

            options.forEach(opt => {
                let el = document.createElement("option");
                el.textContent = opt;
                el.value = opt;
                select.appendChild(el);
            });
        }
    </script>
</x-app-layout>