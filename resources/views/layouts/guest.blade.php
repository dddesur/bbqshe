<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>BBQSHE | Login & Access</title>

        <link rel="icon" type="image/png" href="{{ asset('images/logo-bbqshe.png') }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
        </style>
    </head>
    <body class="antialiased text-gray-900 bg-[#F0F7FF]">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div class="mb-4 transition-transform hover:scale-110 duration-500">
                <a href="/">
                    <x-application-logo class="w-28 h-28 drop-shadow-2xl" />
                </a>
            </div>

            <div class="text-center mb-8">
                <h1 class="text-2xl font-black text-slate-800 tracking-tighter uppercase">Platform <span class="text-blue-600">BBQSHE</span></h1>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1">Futami Food & Beverages</p>
            </div>

            <div class="w-full sm:max-w-md px-8 py-10 bg-white/80 backdrop-blur-lg shadow-[0_20px_50px_rgba(0,0,0,0.05)] overflow-hidden sm:rounded-[2.5rem] border-2 border-white">
                {{ $slot }}
            </div>

            <p class="mt-8 text-[10px] font-bold text-slate-400 uppercase tracking-[0.3em]">© 2026 Digital Transformation Futami</p>
        </div>
    </body>
</html>