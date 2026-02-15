<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Ditutup | BBQSHE</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-900">
    <div class="min-h-screen flex flex-col items-center justify-center p-6">
        
        <div class="mb-10 text-center group">
            <div class="flex items-center justify-center gap-3 mb-2">
                <div class="bg-blue-600 p-2.5 rounded-xl shadow-lg shadow-blue-200 transition-transform group-hover:scale-110">
                    <i class="fas fa-shield-halved text-white text-xl"></i>
                </div>
                <h1 class="text-2xl font-black text-slate-800 uppercase tracking-tighter">
                    BBQSHE<span class="text-blue-600">Platform</span>
                </h1>
            </div>
        </div>

        <div class="w-full max-w-[850px] bg-white shadow-[0_20px_60px_rgba(0,0,0,0.08)] rounded-[45px] border border-white overflow-hidden flex flex-col md:flex-row min-h-[480px]">
            
            <div class="hidden md:flex w-[350px] bg-slate-900 items-center justify-center p-12 relative overflow-hidden">
                <div class="absolute inset-0 opacity-5">
                    <i class="fas fa-lock text-[250px] -rotate-12 translate-x-10 translate-y-10"></i>
                </div>
                
                <div class="relative text-center">
                    <div class="inline-flex p-7 bg-slate-800 rounded-[35px] mb-6 text-orange-400 shadow-2xl border border-slate-700">
                        <i class="fas fa-user-shield text-5xl"></i>
                    </div>
                    <div class="space-y-1">
                        <p class="text-[11px] text-white font-black uppercase tracking-[0.4em]">Access Restricted</p>
                    </div>
                </div>
            </div>

            <div class="flex-1 p-10 md:p-16 text-left flex flex-col justify-center bg-white">
                <div class="mb-8">
                    <h2 class="text-4xl md:text-5xl font-black text-slate-900 uppercase tracking-tight leading-[0.85] mb-4">
                        Pendaftaran <br> <span class="text-blue-600 italic">Ditutup.</span>
                    </h2>
                    <div class="h-1.5 w-20 bg-blue-600 rounded-full"></div>
                </div>

                <div class="space-y-6 mb-10">
                    <p class="text-slate-500 font-bold leading-relaxed text-base">
                        Sistem BBQSHE saat ini dalam mode privat. Pendaftaran akun baru hanya dapat dilakukan melalui jalur Administrator.
                    </p>
                    
                    <div class="p-7 bg-slate-50 border-l-[10px] border-blue-600 rounded-r-[30px] shadow-sm">
                        <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest mb-2">Instruksi:</p>
                        <p class="text-lg text-slate-800 font-black italic leading-tight">
                            "Silakan Hubungi Administrator BBQSHE untuk pendaftaran akun baru."
                        </p>
                    </div>
                </div>

                <div>
                    <a href="/" class="group inline-flex items-center justify-center w-full px-8 py-5 bg-slate-900 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] hover:bg-black transition-all border-b-4 border-slate-950 active:scale-95 shadow-xl">
                        <i class="fas fa-arrow-left mr-3 text-slate-500 group-hover:text-white transition-colors"></i> 
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>

        <p class="mt-12 text-[10px] text-slate-400 font-black uppercase tracking-[0.4em]">
            &copy; 2026 Digital Futami Ecosystem
        </p>
    </div>
</body>
</html>