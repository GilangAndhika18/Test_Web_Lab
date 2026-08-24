<x-app-layout>
    <x-slot name="title">Beranda - Laboratorium Visi Cerdas dan Sistem Cerdas</x-slot>

    {{-- SECTION 1: HERO SECTION --}}
    <section class="bg-[#f9f9f6] pt-16 pb-24 border-b border-gray-200/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Left Text Content -->
                <div class="lg:col-span-6">
                    <div class="flex items-center space-x-2 mb-6">
                        <span class="w-8 h-[2px] bg-[#E5B800]"></span>
                        <span class="text-[#A38300] text-[11px] uppercase font-bold tracking-widest">LABORATORIUM DI JURUSAN TEKNOLOGI INFORMASI</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-gray-900 leading-tight mb-6 tracking-tight">
                        Laboratorium Visi Cerdas<br>
                        <span class="text-[#A38300]">dan Sistem Cerdas</span>
                    </h1>

                    <p class="text-gray-600 text-sm md:text-base leading-relaxed mb-8 max-w-xl">
                        Laboratorium yang berfokus pada pengembangan teknologi intelligent vision dan smart systems melalui kegiatan penelitian, pembelajaran, dan inovasi.
                    </p>

                    <div class="flex flex-wrap gap-4">
                        <a href="/profileLab" class="bg-black hover:bg-gray-800 text-white text-xs font-bold px-6 py-3.5 transition-colors">
                            Profil Laboratorium
                        </a>
                        <a href="/kegiatan" class="border border-gray-300 hover:bg-gray-100 text-gray-800 text-xs font-bold px-6 py-3.5 transition-colors">
                            Lihat Kegiatan
                        </a>
                    </div>
                </div>

                <!-- Right Hero Banner (AUTOPLAY CAROUSEL WITH PAUSE ON HOVER) -->
                <div class="lg:col-span-6 relative">
                    <div id="hero-carousel" class="w-full h-[360px] sm:h-[420px] rounded-sm relative overflow-hidden bg-gray-900 shadow-lg group">
                        
                        <!-- Slide Items -->
                        <div class="hero-slide absolute inset-0 w-full h-full transition-opacity duration-700 ease-in-out opacity-100">
                            <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1200&q=80" alt="Hero Lab 1" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-6">
                                <div class="bg-white p-4 shadow-md max-w-xs border-l-4 border-[#E5B800]">
                                    <p class="text-[10px] text-gray-500 font-bold uppercase tracking-wider mb-1">01</p>
                                    <p class="text-xs font-bold text-gray-900 leading-snug">Ruang pengembangan penelitian dan teknologi cerdas.</p>
                                </div>
                            </div>
                        </div>

                        <div class="hero-slide absolute inset-0 w-full h-full transition-opacity duration-700 ease-in-out opacity-0 pointer-events-none">
                            <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=80" alt="Hero Lab 2" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-6">
                                <div class="bg-white p-4 shadow-md max-w-xs border-l-4 border-[#E5B800]">
                                    <p class="text-[10px] text-gray-500 font-bold uppercase tracking-wider mb-1">02</p>
                                    <p class="text-xs font-bold text-gray-900 leading-snug">Pusat kolaborasi riset mahasiswa dan dosen.</p>
                                </div>
                            </div>
                        </div>

                        <div class="hero-slide absolute inset-0 w-full h-full transition-opacity duration-700 ease-in-out opacity-0 pointer-events-none">
                            <img src="https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1200&q=80" alt="Hero Lab 3" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-6">
                                <div class="bg-white p-4 shadow-md max-w-xs border-l-4 border-[#E5B800]">
                                    <p class="text-[10px] text-gray-500 font-bold uppercase tracking-wider mb-1">03</p>
                                    <p class="text-xs font-bold text-gray-900 leading-snug">Eksplorasi pemrosesan citra digital & sistem cerdas.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Dot Navigation Indicator -->
                        <div class="absolute top-4 right-4 flex space-x-1.5 z-10">
                            <button class="hero-dot w-5 h-1.5 bg-[#E5B800] rounded-full transition-all duration-300"></button>
                            <button class="hero-dot w-2 h-1.5 bg-white/50 rounded-full transition-all duration-300 hover:bg-white"></button>
                            <button class="hero-dot w-2 h-1.5 bg-white/50 rounded-full transition-all duration-300 hover:bg-white"></button>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- SECTION 2: TENTANG LABORATORIUM --}}
    <section class="bg-white py-24 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                
                <div class="lg:col-span-5">
                    <span class="text-[11px] font-bold text-[#A38300] uppercase tracking-widest block mb-4">01 — TENTANG LABORATORIUM</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 leading-tight">
                        Mengembangkan teknologi untuk kebutuhan nyata.
                    </h2>
                </div>

                <div class="lg:col-span-7 space-y-6">
                    <p class="text-gray-700 text-sm leading-relaxed">
                        Laboratorium Visi Cerdas dan Sistem Cerdas merupakan bagian dari Jurusan Teknologi Informasi Politeknik Negeri Malang.
                    </p>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Laboratorium menjadi tempat bagi dosen dan mahasiswa untuk melakukan penelitian, pengembangan, serta pembelajaran pada bidang teknologi pengolahan citra dan sistem cerdas.
                    </p>
                    <div class="pt-2">
                        <a href="/profileLab" class="inline-flex items-center text-xs font-bold text-gray-900 hover:text-[#A38300] transition-colors gap-2">
                            Selengkapnya tentang laboratorium <span>&rarr;</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- SECTION 3: FOKUS PENGEMBANGAN --}}
    <section class="bg-[#f9f9f6] py-24 border-b border-gray-200/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-[11px] font-bold text-[#A38300] uppercase tracking-widest block mb-12">02 — FOKUS PENGEMBANGAN</span>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Card 1 -->
                <div class="bg-white p-8 sm:p-10 border-t-4 border-[#E5B800] shadow-sm relative group hover:shadow-md transition-shadow">
                    <span class="text-xs font-bold text-gray-400 block mb-6">01</span>
                    <h3 class="text-2xl font-black text-gray-900 mb-4">Intelligent Vision</h3>
                    <p class="text-gray-600 text-xs sm:text-sm leading-relaxed mb-6">
                        Pengembangan teknologi pengolahan komputer dan pemrosesan gambar/video untuk mengenali serta memahami informasi visual.
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="bg-white p-8 sm:p-10 border-t-4 border-[#E5B800] shadow-sm relative group hover:shadow-md transition-shadow">
                    <span class="text-xs font-bold text-gray-400 block mb-6">02</span>
                    <h3 class="text-2xl font-black text-gray-900 mb-4">Smart Systems</h3>
                    <p class="text-gray-600 text-xs sm:text-sm leading-relaxed mb-6">
                        Pengembangan sistem berbasis kecerdasan yang dapat diterapkan untuk kebutuhan industri maupun masyarakat.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 4: KEGIATAN LABORATORIUM --}}
    <section class="bg-white py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-[11px] font-bold text-[#A38300] uppercase tracking-widest block mb-4">03 — KEGIATAN</span>
            
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
                <div>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-2">Kegiatan laboratorium</h2>
                    <p class="text-xs text-gray-500">Berbagai aktivitas penelitian, pembelajaran, dan pengembangan teknologi.</p>
                </div>
                <a href="{{ route('activities.index') }}" class="text-xs font-bold text-gray-900 hover:text-[#A38300] border-b-2 border-[#E5B800] pb-0.5 mt-4 md:mt-0 self-start md:self-auto">
                    Lihat semua kegiatan &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($activities as $activity)
                    <div class="bg-[#f9f9f6] p-6 flex flex-col justify-between border border-gray-200/80 hover:border-gray-300 transition-colors">
                        <div>
                            <!-- Gambar / Banner Placeholder -->
                            <div class="w-full h-48 mb-6 rounded-sm overflow-hidden bg-gray-200 flex items-center justify-center text-gray-500 text-xs">
                                @if($activity->banner_image)
                                    <img src="{{ asset('storage/' . $activity->banner_image) }}" alt="{{ $activity->title }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-gray-400">Tidak ada gambar</span>
                                @endif
                            </div>

                            <!-- Tanggal Kegiatan -->
                            <span class="text-[10px] font-bold text-[#A38300] uppercase tracking-widest block mb-2">
                                {{ $activity->activity_date ? $activity->activity_date->format('d M Y') : 'KEGIATAN' }}
                            </span>

                            <!-- Judul Kegiatan -->
                            <h3 class="font-bold text-lg text-gray-900 mb-6 leading-snug line-clamp-2">
                                {{ $activity->title }}
                            </h3>
                        </div>

                        <!-- Tombol Detail -->
                        <a href="{{ route('activities.show', $activity->slug) }}" class="text-xs font-bold text-gray-700 hover:text-black flex items-center gap-1 mt-auto">
                            Selengkapnya <span>&rarr;</span>
                        </a>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 text-gray-500 text-sm">
                        Belum ada kegiatan yang ditambahkan.
                    </div>
                @endforelse
            </div>

        </div>
    </section>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const carousel = document.getElementById("hero-carousel");
            const slides = carousel.querySelectorAll(".hero-slide");
            const dots = carousel.querySelectorAll(".hero-dot");
            let currentIndex = 0;
            let timer = null;

            function goToSlide(index) {
                slides.forEach((slide, i) => {
                    if (i === index) {
                        slide.classList.remove("opacity-0", "pointer-events-none");
                        slide.classList.add("opacity-100");
                    } else {
                        slide.classList.remove("opacity-100");
                        slide.classList.add("opacity-0", "pointer-events-none");
                    }
                });

                dots.forEach((dot, i) => {
                    if (i === index) {
                        dot.className = "hero-dot w-5 h-1.5 bg-[#E5B800] rounded-full transition-all duration-300";
                    } else {
                        dot.className = "hero-dot w-2 h-1.5 bg-white/50 rounded-full transition-all duration-300 hover:bg-white";
                    }
                });
                
                currentIndex = index;
            }

            function nextSlide() {
                const next = (currentIndex + 1) % slides.length;
                goToSlide(next);
            }

            function startAutoplay() {
                if (!timer) {
                    timer = setInterval(nextSlide, 4000); // Berganti setiap 4 detik
                }
            }

            function stopAutoplay() {
                clearInterval(timer);
                timer = null;
            }

            dots.forEach((dot, index) => {
                dot.addEventListener("click", () => goToSlide(index));
            });

            carousel.addEventListener("mouseenter", stopAutoplay);
            carousel.addEventListener("mouseleave", startAutoplay);

            startAutoplay();
        });
    </script>
</x-app-layout>