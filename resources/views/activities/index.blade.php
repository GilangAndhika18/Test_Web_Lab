<x-app-layout>
    <x-slot name="title">Kegiatan & Event - Laboratorium IVSS</x-slot>

    {{-- HERO SECTION --}}
    <section class="bg-[#f9f9f6] pt-16 pb-20 border-b border-gray-200/60 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-start">
                <div class="max-w-2xl">
                    <div class="flex items-center space-x-2 mb-4">
                        <span class="w-8 h-[2px] bg-[#E5B800]"></span>
                        <span class="text-[#A38300] text-[11px] uppercase font-bold tracking-widest">AGENDA & EVENT</span>
                    </div>
                    <h1 class="text-4xl sm:text-5xl font-black text-gray-900 leading-tight mb-6">
                        Penelitian, <span class="text-[#A38300]">pengembangan</span> dan kolaborasi.
                    </h1>
                    <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                        Kegiatan laboratorium diarahkan pada penelitian, pengembangan teknologi, serta penerapan sistem cerdas untuk kebutuhan nyata di Jurusan Teknologi Informasi Politeknik Negeri Malang.
                    </p>
                </div>
                <!-- Angka Watermark 02 -->
                <div class="hidden lg:block text-8xl font-black text-gray-200/70 select-none">
                    02
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION: DAFTAR KEGIATAN --}}
    <section class="bg-white py-16 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
                <div>
                    <div class="flex items-center space-x-2 mb-3">
                        <span class="w-8 h-[2px] bg-[#E5B800]"></span>
                        <span class="text-[#A38300] text-[11px] uppercase font-bold tracking-widest">DAFTAR KEGIATAN</span>
                    </div>
                    <h2 class="text-3xl font-black text-gray-900">Dari penelitian menuju penerapan.</h2>
                </div>
                <p class="text-xs text-gray-500 max-w-md leading-relaxed">
                    Aktivitas dan event laboratorium mencakup publikasi, pelatihan, workshop, serta seminar yang diselenggarakan oleh Laboratorium Visi Cerdas dan Sistem Cerdas.
                </p>
            </div>

            <!-- List Kegiatan Horizontal -->
            <div class="space-y-4">
                @forelse ($activities as $activity)
                    <div class="bg-white border-b border-gray-100 hover:border-gray-300 p-4 transition-all duration-200 flex items-center justify-between gap-4 group">
                        <div class="flex items-center gap-6">
                            <!-- Thumbnail Banner Kecil -->
                            <div class="w-16 h-20 bg-gray-100 flex-shrink-0 overflow-hidden rounded-sm relative">
                                @if($activity->banner_image)
                                    <img src="{{ asset('storage/' . $activity->banner_image) }}" alt="{{ $activity->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400 text-[10px] text-center p-1">No Image</div>
                                @endif
                            </div>

                            <!-- Info Kegiatan -->
                            <div>
                                <span class="text-[9px] font-bold text-[#A38300] uppercase tracking-widest block mb-0.5">
                                    📅 {{ $activity->activity_date ? \Carbon\Carbon::parse($activity->activity_date)->translatedFormat('d M Y') : '-' }}
                                    @if($activity->location)
                                        • 📍 {{ $activity->location }}
                                    @endif
                                </span>
                                <a href="{{ route('activities.show', $activity->slug) }}" class="text-base sm:text-lg font-bold text-gray-900 hover:text-[#A38300] transition-colors line-clamp-1">
                                    {{ $activity->title }}
                                </a>
                                <p class="text-xs text-gray-500 line-clamp-1 mt-0.5">
                                    {{ $activity->summary ?? Str::limit(strip_tags($activity->content), 90) }}
                                </p>
                            </div>
                        </div>

                        <!-- Link Detail (Navigasi via Slug) -->
                        <div class="flex items-center gap-4 flex-shrink-0">
                            <a href="{{ route('activities.show', $activity->slug) }}" class="text-xs font-bold text-gray-900 group-hover:text-[#A38300] inline-flex items-center gap-2 transition-colors">
                                <span>Detail</span>
                                <span class="text-gray-300 group-hover:text-[#A38300] font-light text-xl transition-colors">&rarr;</span>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="py-12 text-center text-gray-500 text-sm bg-[#f9f9f6] rounded-sm">
                        Belum ada data kegiatan laboratorium.
                    </div>
                @endforelse
            </div>

            {{-- PAGINATION --}}
            <div class="mt-8">
                {{ $activities->links() }}
            </div>
        </div>
    </section>

    {{-- BOTTOM BANNER --}}
    <section class="bg-[#f9f9f6] py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border-l-4 border-[#E5B800] p-8 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <span class="text-[10px] font-bold text-[#A38300] uppercase tracking-widest block mb-1">INFORMASI & AKSES KEGIATAN</span>
                    <h3 class="text-2xl font-black text-gray-900">Ingin mengetahui lebih jauh tentang laboratorium?</h3>
                </div>
                <div class="flex flex-wrap gap-2">
                    <span class="px-3 py-1 bg-gray-100 text-xs text-gray-600 font-medium rounded-sm">Computer Vision</span>
                    <span class="px-3 py-1 bg-gray-100 text-xs text-gray-600 font-medium rounded-sm">Artificial Intelligence</span>
                    <span class="px-3 py-1 bg-gray-100 text-xs text-gray-600 font-medium rounded-sm">Machine Learning</span>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>