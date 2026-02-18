<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>BBQSHE Platform | {{ $header ?? 'Savoria' }}</title>

        <link rel="icon" type="image/png" href="{{ asset('images/logo-bbqshe.png') }}">

        {{-- Google Fonts: Kita ganti ke Poppins --}}
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            /* Reset body dengan font baru */
            body { 
                font-family: 'Poppins', sans-serif; 
                -webkit-font-smoothing: antialiased; /* Rahasia font kelihatan tajam dan tipis */
                -moz-osx-font-smoothing: grayscale;
                letter-spacing: -0.01em; /* Bikin teks lebih rapat dan elegan */
            }

            /* Helper class kalau lo mau teks yang bener-bener tipis */
            .font-thin-clean { font-weight: 300; }
            .font-regular-clean { font-weight: 400; }
        </style>
    </head>
    <body class="antialiased bg-[#F0F7FF] text-slate-900">
        <div class="min-h-screen">
            @include('layouts.navigation')

            @if (isset($header))
                <header class="bg-white/50 backdrop-blur-md border-b border-gray-100">
                    <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                        {{-- Header kita buat font-semibold (tidak seberat black) --}}
                        <div class="text-xs font-semibold text-slate-500 uppercase tracking-[0.3em]">
                            {{ $header }}
                        </div>
                    </div>
                </header>
            @endif

            <main>
                {{ $slot }}
            </main>
        </div>

        {{-- Toast Notifikasi Custom --}}
        @if(session('success'))
            <div id="toast" class="fixed bottom-8 right-8 bg-slate-900 text-white px-6 py-4 rounded-[2rem] shadow-2xl z-50 flex items-center gap-4 border border-white/10 transition-all duration-500">
                <div class="bg-green-500 w-6 h-6 rounded-full flex items-center justify-center shadow-lg">
                    <i class="fas fa-check text-[10px]"></i>
                </div>
                <div class="flex flex-col">
                    <span class="text-[10px] font-bold uppercase tracking-widest text-green-400">Success</span>
                    <span class="text-[11px] font-medium text-slate-200">{{ session('success') }}</span>
                </div>
            </div>
            <script>
                setTimeout(() => { 
                    const toast = document.getElementById('toast');
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateY(20px)';
                    setTimeout(() => toast.remove(), 500);
                }, 4000);
            </script>
        @endif
    </body>
</html>