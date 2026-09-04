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
                    <div class="flex items-center space-x-2">
                        <img src="images/jti_polinema.webp" class="h-8 w-auto object-contain" />
                        <img src="images/owl_student.webp" class="h-8 w-auto object-contain" />
                    </div>
                    <div class="flex flex-col">
                        <span class="font-extrabold text-gray-900 text-sm leading-tight">Intelligent Vision</span>
                        <span class="text-[10px] text-gray-500 font-medium leading-none">& Smart Systems</span>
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

        {{-- LOADING OVERLAY --}}
        <div id="page-loader" class="fixed inset-0 bg-white/80 backdrop-blur-sm z-[9999] flex flex-col items-center justify-center transition-opacity duration-300 opacity-0 pointer-events-none">
            <div class="relative flex items-center justify-center">
                {{-- Spinner Outer Ring --}}
                <div class="w-16 h-16 border-4 border-gray-200 border-t-[#E5B800] rounded-full animate-spin"></div>
                
                {{-- Logo / Icon di tengah spinner (Opsional) --}}
                <img src="{{ asset('images/owl_student.webp') }}" class="w-8 h-8 object-contain absolute" alt="Loading...">
            </div>
            <p class="mt-4 text-xs font-bold text-gray-700 tracking-wider uppercase animate-pulse">Memuat...</p>
        </div>

        {{-- SCRIPT PENANGAN LOADING --}}
        <script>
            const loader = document.getElementById('page-loader');

            // Fungsi Tampilkan Loader
            function showLoader() {
                loader.classList.remove('opacity-0', 'pointer-events-none');
                loader.classList.add('opacity-100');
            }

            // Fungsi Sembunyikan Loader
            function hideLoader() {
                loader.classList.remove('opacity-100');
                loader.classList.add('opacity-0', 'pointer-events-none');
            }

            // 1. Trigger saat user pindah halaman (Klik Link)
            document.addEventListener('click', function (e) {
                const link = e.target.closest('a');
                
                // Cek jika yang diklik adalah link internal valid (bukan #, javascript:, atau target _blank)
                if (link && link.href && !link.href.includes('#') && !link.href.startsWith('javascript:') && link.target !== '_blank') {
                    // Pastikan domainnya sama (bukan link keluar)
                    if (link.origin === window.location.origin) {
                        showLoader();
                    }
                }
            });

            // 2. Trigger saat submit Form
            document.addEventListener('submit', function (e) {
                showLoader();
            });

            // 3. Sembunyikan loader saat halaman selesai dimuat atau ketika menekan tombol Back di browser
            window.addEventListener('pageshow', function (event) {
                hideLoader();
            });
        </script>
    </body>
</html>