<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Laboratorium Visi Cerdas dan Sistem Cerdas - IVSS' }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-white text-gray-900 antialiased flex flex-col min-h-screen">

    {{-- NAVBAR --}}
    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo -->
                <a href="/" class="flex items-center space-x-3">
                    <div class="flex items-center space-x-2">
                        <img src="images/Polinema_logo.webp" class="h-8 w-auto object-contain" />
                        <img src="images/owl_student.webp" class="h-8 w-auto object-contain" />
                    </div>
                    <div class="flex flex-col">
                        <span class="font-extrabold text-gray-900 text-sm leading-tight">Intelligent Vision</span>
                        <span class="text-[10px] text-gray-500 font-medium leading-none">& Smart Systems</span>
                    </div>
                </a>

                <!-- Navigation Links Dinamis -->
                <div class="hidden md:flex items-center space-x-8 text-xs font-semibold tracking-wide text-gray-700">
                    <a href="/" 
                       class="{{ request()->is('/') ? 'text-gray-900 border-b-2 border-[#E5B800] pb-1 font-bold' : 'hover:text-gray-900 transition-colors' }}">
                        Home
                    </a>
                    
                    <a href="/kegiatan" 
                       class="{{ request()->is('kegiatan*') ? 'text-gray-900 border-b-2 border-[#E5B800] pb-1 font-bold' : 'hover:text-gray-900 transition-colors' }}">
                        Kegiatan
                    </a>

                    <a href="/profileLab" 
                       class="{{ request()->is('profil*') ? 'text-gray-900 border-b-2 border-[#E5B800] pb-1 font-bold' : 'hover:text-gray-900 transition-colors' }}">
                        Profil
                    </a>

                    <a href="/member" 
                       class="{{ request()->is('member*') || request()->routeIs('member*') ? 'text-gray-900 border-b-2 border-[#E5B800] pb-1 font-bold' : 'hover:text-gray-900 transition-colors' }}">
                        Member
                    </a>

                    <a href="/publikasi" 
                       class="{{ request()->is('publikasi*') || request()->routeIs('publikasi*') ? 'text-gray-900 border-b-2 border-[#E5B800] pb-1 font-bold' : 'hover:text-gray-900 transition-colors' }}">
                        Publikasi
                    </a>

                </div>

                <!-- Action Button -->
                 <div class="flex items-center space-x-3 text-xs font-bold">
                    @if (Route::has('login'))
                        @auth
                            {{-- Jika User Sudah Login --}}
                            <a href="{{ route('dashboard') }}" class="bg-black hover:bg-gray-800 text-white px-5 py-2.5 transition-colors">
                                Dashboard
                            </a>
                        @else
                            {{-- Tombol Login --}}
                            <a href="{{ route('login') }}" class="text-gray-700 hover:text-black px-4 py-2.5 transition-colors">
                                Masuk
                            </a>

                            {{-- Tombol Register (opsional jika pendaftaran dibuka) --}}
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-black hover:bg-gray-800 text-white px-5 py-2.5 transition-colors">
                                    Daftar
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
                <!-- <div class="hidden md:flex items-center">
                    <a href="#" class="bg-black hover:bg-gray-800 text-white text-xs font-bold px-5 py-2.5 transition-colors">
                        Hubungi Kami
                    </a>
                </div> -->
            </div>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <main class="flex-grow">
        {{ $slot }}
    </main>

    {{-- BANNER CTA SEBELUM FOOTER --}}
    <!-- <section class="bg-[#E5B800] text-black py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-widest block text-black/80 mb-2">LABORATORIUM VISI CERDAS DAN SISTEM CERDAS</span>
                <h3 class="text-2xl md:text-3xl font-extrabold text-gray-900">Kenali lebih dekat kegiatan dan penelitian kami.</h3>
            </div>
            <a href="/profileLab" class="bg-black text-white hover:bg-gray-800 text-xs font-bold px-6 py-3.5 transition-colors shrink-0 flex items-center gap-2">
                Akses Profil <span>&rarr;</span>
            </a>
        </div>
    </section> -->

    {{-- FOOTER --}}
    <footer class="bg-gray-100 border-t border-gray-200 text-gray-600 text-xs py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="pt-8 border-t border-gray-200 flex flex-col md:flex-row justify-between items-center text-[11px] text-gray-500">
                <p>&copy; {{ date('Y') }} IVSS Laboratory. All rights reserved.</p>
                <p>JTI Polinema</p>
            </div>
        </div>
    </footer>

</body>
</html>