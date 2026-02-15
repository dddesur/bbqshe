<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BBQSHE Platform | Savorian Connect</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-800 antialiased font-['Plus_Jakarta_Sans']">

    <nav class="fixed w-full z-50 top-4 px-4">
        <div class="max-w-6xl mx-auto bg-white/80 backdrop-blur-md rounded-[2rem] shadow-sm border border-white/50 px-8 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <div class="w-8 h-8 bg-blue-700 rounded-lg flex items-center justify-center text-white font-bold italic border border-white/20">B</div>
                <span class="text-xl font-extrabold tracking-tighter text-blue-700">BBQSHE<span class="text-amber-500">.</span></span>
            </div>
            <div class="flex items-center space-x-6">
                <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-blue-600 transition">Login</a>
                <a href="{{ route('register') }}" class="bg-blue-700 text-white px-6 py-2.5 rounded-2xl text-sm font-bold shadow-lg shadow-blue-200 hover:scale-105 transition active:scale-95">Daftar Sekarang</a>
            </div>
        </div>
    </nav>

    <main class="pt-32 pb-20 px-4">
        <div class="max-w-4xl mx-auto text-center mb-24">
            <h1 class="text-4xl md:text-6xl font-extrabold leading-[1.1] tracking-tight mb-8">
                <span class="block mb-3 text-slate-800">Ruang Kolaborasi</span>

                <span class="text-blue-700">
                    Kualitas Keamanan Pangan <br class="hidden md:block"> & Keselamatan Kerja.
                </span>
            </h1>
            <p class="text-lg text-slate-500 max-w-2xl mx-auto mb-10 leading-relaxed">
                Platform digital untuk seluruh Savarian untuk saling berbagi temuan, meningkatkan standar Quality, Safety</span>, dan menjaga lingkungan kerja.
            </p>

            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('login') }}" class="px-10 py-4 bg-amber-500 text-white font-bold rounded-2xl shadow-xl shadow-amber-100 hover:-translate-y-1 hover:bg-amber-600 transition duration-300">
                    Mulai Buat Laporan 🚀
                </a>
                <button class="px-10 py-4 bg-white text-slate-600 font-bold rounded-2xl border border-slate-200 hover:bg-slate-50 transition shadow-sm">
                    Lihat Leaderboard
                </button>
            </div>
        </div>

        <div class="max-w-6xl mx-auto">
            <h2 class="text-3xl font-extrabold text-slate-800 mb-12 text-center">Panduan Kategori Pelaporan</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                
                <div class="group bg-white p-8 rounded-[2.5rem] border-2 border-blue-500 shadow-xl hover:-translate-y-2 transition-all duration-300">
                    <div class="w-24 h-24 mx-auto mb-8 bg-blue-50 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform shadow-inner">
                        <i class="fas fa-microscope text-blue-500 text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800 mb-6 text-center">Quality & Food Safety</h3>
                    <ul class="space-y-4 text-sm text-slate-600">
                        <li class="flex items-start"><i class="fas fa-vial text-blue-500 mt-1 mr-3"></i> <span><b class="text-slate-800">Kualitas Produk:</b> Kemasan bocor, rasa berubah, atau expired.</span></li>
                        <li class="flex items-start"><i class="fas fa-magnifying-glass text-red-500 mt-1 mr-3"></i> <span><b class="text-slate-800">Foreign Body:</b> Temuan rambut, plastik, atau logam.</span></li>
                        <li class="flex items-start"><i class="fas fa-hands-bubbles text-cyan-500 mt-1 mr-3"></i> <span><b class="text-slate-800">Hygiene & GMP:</b> Personal hygiene atau pelanggaran standar GMP.</span></li>
                        <li class="flex items-start"><i class="fas fa-bug text-amber-600 mt-1 mr-3"></i> <span><b class="text-slate-800">Pest Control:</b> Temuan tikus, lalat, atau kecoa di area.</span></li>
                    </ul>
                </div>

                <div class="group bg-white p-8 rounded-[2.5rem] border-2 border-amber-500 shadow-xl hover:-translate-y-2 transition-all duration-300">
                    <div class="w-24 h-24 mx-auto mb-8 bg-amber-50 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform shadow-inner">
                        <i class="fas fa-helmet-safety text-amber-500 text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800 mb-6 text-center text-amber-600">Safety (K3)</h3>
                    <ul class="space-y-4 text-sm text-slate-600">
                        <li class="flex items-start"><i class="fas fa-triangle-exclamation text-amber-500 mt-1 mr-3"></i> <span><b class="text-slate-800">Kondisi Tidak Aman:</b> Lantai licin, kabel terkelupas, mesin tanpa cover.</span></li>
                        <li class="flex items-start"><i class="fas fa-user-xmark text-red-500 mt-1 mr-3"></i> <span><b class="text-slate-800">Perilaku Negatif:</b> Tidak pakai APD, bercanda saat bekerja.</span></li>
                        <li class="flex items-start"><i class="fas fa-user-check text-green-500 mt-1 mr-3"></i> <span><b class="text-slate-800">Perilaku Positif:</b> Saling mengingatkan bahaya di area kerja.</span></li>
                    </ul>
                </div>

                <div class="group bg-white p-8 rounded-[2.5rem] border-2 border-green-500 shadow-xl hover:-translate-y-2 transition-all duration-300">
                    <div class="w-24 h-24 mx-auto mb-8 bg-green-50 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform shadow-inner">
                        <i class="fas fa-leaf text-green-500 text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-green-600 mb-6 text-center">Lingkungan</h3>
                    <ul class="space-y-4 text-sm text-slate-600">
                        <li class="flex items-start"><i class="fas fa-trash-can text-green-600 mt-1 mr-3"></i> <span><b class="text-slate-800">Perilaku Negatif:</b> Buang sampah atau puntung rokok sembarangan.</span></li>
                        <li class="flex items-start"><i class="fas fa-seedling text-green-500 mt-1 mr-3"></i> <span><b class="text-slate-800">Perilaku Positif:</b> Menjaga taman dan kebersihan saluran air luar.</span></li>
                        <li class="flex items-start"><i class="fas fa-oil-can text-blue-600 mt-1 mr-3"></i> <span><b class="text-slate-800">Limbah:</b> Kebocoran oli ke selokan atau bau limbah menyengat.</span></li>
                    </ul>
                </div>

            </div>
        </div>
    </main>

    <footer class="py-10 text-center text-slate-400 text-[10px] font-bold uppercase tracking-[0.2em]">
        © 2026 BBQSHE PLATFORM - Futami Digital Ecosystem
    </footer>
</body>
</html>