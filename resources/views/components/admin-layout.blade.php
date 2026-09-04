<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - Admin Dashboard</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-100">
        <div class="min-h-screen flex">

            <!-- SIDEBAR -->
            <aside class="w-64 bg-slate-900 text-slate-100 flex flex-col shrink-0 min-h-screen shadow-lg">
                <!-- Brand / Logo -->
                <div class="h-16 flex items-center px-6 border-b border-slate-800 font-bold text-lg tracking-wide text-indigo-400">
                    <span>LAB MANAGEMENT</span>
                </div>

                <!-- Navigation Links -->
                <nav class="flex-1 px-4 py-6 space-y-1">
                    {{-- Dashboard Link --}}
                    <a href="{{ route('dashboard') }}" 
                       class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 00-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 00-1 1m-6 0h6"/>
                        </svg>
                        Dashboard
                    </a>

                    <div class="pt-4 pb-1 text-xs font-semibold text-slate-500 uppercase tracking-wider px-4">
                        Master Data
                    </div>

                    {{-- Members Link --}}
                    <a href="{{ route('admin.members.index') }}" 
                       class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('admin.members.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        Members Lab
                    </a>

                    {{-- Publications Link --}}
                    <a href="{{ route('admin.publications.index') }}" 
                    class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('admin.publications.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        Publikasi
                    </a>

                    {{-- Activity Lab --}}
                    <a href="{{ route('admin.activities.index') }}" 
                    class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('admin.activities.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Kegiatan Lab
                    </a>
                </nav>

                <!-- User Info & Logout -->
                <div class="p-4 border-t border-slate-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-sm font-medium text-white">{{ Auth::user()->name }}</div>
                            <div class="text-xs text-slate-400 capitalize">{{ Auth::user()->role }}</div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="p-2 text-slate-400 hover:text-red-400 transition-colors" title="Logout">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <!-- KONTEN UTAMA (RIGHT AREA) -->
            <div class="flex-1 flex flex-col min-w-0">
                
                <!-- Top Navbar Header -->
                @if (isset($header))
                    <header class="bg-white shadow-sm border-b border-gray-200 py-4 px-6 sm:px-8 w-full">
                        <div class="max-w-7xl mx-auto">
                            {{ $header }}
                        </div>
                    </header>
                @endif

                <!-- Main Content Slot -->
                <main class="flex-1 p-8">
                    {{ $slot }}
                </main>
            </div>

        </div>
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