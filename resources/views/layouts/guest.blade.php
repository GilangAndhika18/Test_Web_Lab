<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laboratorium Visi & Sistem Cerdas') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 bg-[#F9F9F6] antialiased min-h-screen flex flex-col justify-between">
        
        <!-- HEADER / BRANDING BANNER -->
        <header class="w-full border-b border-gray-200/80 bg-[#F9F9F6]/80 backdrop-blur-sm sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                {{-- Logo & Lab Title --}}
                <a href="/" class="flex items-center space-x-3 group">
                    <div class="w-8 h-8 bg-[#E5B800] flex items-center justify-center font-black text-black text-xs tracking-wider">
                        IVSS
                    </div>
                    <div class="flex flex-col">
                        <span class="text-xs font-extrabold uppercase tracking-widest text-gray-900 leading-none">
                            Visi Cerdas
                        </span>
                        <span class="text-[10px] text-gray-500 font-medium tracking-wider leading-tight">
                            & Sistem Cerdas
                        </span>
                    </div>
                </a>

                {{-- Back to Home Link --}}
                <a href="/" class="text-xs font-bold text-gray-600 hover:text-black transition-colors flex items-center space-x-1">
                    <span>&larr;</span>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        </header>

        <!-- MAIN CONTAINER (FOR LOGIN / REGISTER CARDS) -->
        <main class="flex-1 flex flex-col sm:justify-center items-center px-4 py-12 sm:px-6 lg:px-8">
            
            {{-- Accent Indicator Top --}}
            <div class="flex items-center space-x-2 mb-4">
                <span class="w-6 h-[2px] bg-[#E5B800]"></span>
                <span class="text-[#A38300] text-[10px] uppercase font-bold tracking-widest">SISTEM OTENTIKASI</span>
                <span class="w-6 h-[2px] bg-[#E5B800]"></span>
            </div>

            {{-- Card Wrapper --}}
            <div class="w-full sm:max-w-md bg-white p-8 border border-gray-200/80 shadow-sm rounded-none">
                {{ $slot }}
            </div>

        </main>

        <!-- SIMPLE FOOTER -->
        <footer class="w-full border-t border-gray-200/80 py-6 bg-[#F9F9F6]">
            <div class="max-w-7xl mx-auto px-4 text-center">
                <p class="text-[11px] text-gray-500 font-medium tracking-wide">
                    &copy; {{ date('Y') }} Laboratorium Visi Cerdas dan Sistem Cerdas &bull; Jurusan Teknologi Informasi
                </p>
            </div>
        </footer>

    </body>
</html>