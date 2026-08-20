<x-app-layout>
    <x-slot name="title">Publikasi & Hasil Riset - Laboratorium IVSS</x-slot>

    {{-- HERO SECTION --}}
    <section class="bg-[#f9f9f6] pt-12 pb-16 border-b border-gray-200/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <nav class="flex items-center space-x-2 text-xs text-gray-400 mb-8">
                <a href="/" class="hover:text-gray-600">Home</a>
                <span>/</span>
                <span class="text-gray-600 font-medium">Publikasi</span>
            </nav>

            <div class="max-w-3xl">
                <span class="text-[#A38300] text-[11px] uppercase font-bold tracking-widest block mb-2">PUBLIKASI</span>
                <h1 class="text-4xl sm:text-5xl font-black text-gray-900 leading-tight mb-4">
                    Publikasi Ilmiah <br><span class="text-[#A38300]">Laboratorium</span>
                </h1>
                <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                    Kumpulan publikasi ilmiah, artikel penelitian, dan hasil riset yang dikembangkan oleh Laboratorium Visi Cerdas dan Sistem Cerdas.
                </p>
            </div>
        </div>
    </section>

    {{-- SUB-HERO / DESKRIPSI SECTION --}}
    <section class="bg-white py-12 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-5">
                    <span class="text-[#A38300] text-[10px] uppercase font-bold tracking-widest block mb-2">SOROTAN PUBLIKASI</span>
                    <h2 class="text-2xl sm:text-3xl font-black text-gray-900 leading-snug">
                        Penelitian dan karya ilmiah laboratorium
                    </h2>
                </div>
                <div class="lg:col-span-7 text-xs sm:text-sm text-gray-500 space-y-3 leading-relaxed">
                    <p>Halaman ini memuat daftar publikasi yang berkaitan dengan kegiatan penelitian Laboratorium Visi Cerdas dan Sistem Cerdas.</p>
                    <p>Informasi publikasi dapat mencakup judul penelitian, tahun publikasi, jurnal/prosedur, serta tautan menuju bacaan artikel.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION UTAMA: SOROTAN PUBLIKASI & LIST --}}
    <section class="bg-[#f9f9f6] py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            {{-- Header List & Total Count --}}
            <div class="flex items-center justify-between mb-8 pb-4 border-b border-gray-200">
                <div>
                    <span class="text-[#A38300] text-[10px] uppercase font-bold tracking-widest block mb-1">HASIL PENELITIAN</span>
                    <h2 class="text-3xl font-black text-gray-900">Sorotan Publikasi</h2>
                </div>
                <div class="text-right">
                    <span class="text-3xl font-black text-gray-900">{{ $publications->total() }}</span>
                    <span class="text-xs text-gray-500 font-medium block">Publikasi</span>
                </div>
            </div>

            {{-- Filter Tabs & Form Search --}}
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                <!-- Filter Tabs -->
                <!-- <div class="flex items-center space-x-6 text-xs font-bold border-b md:border-b-0 border-gray-200 pb-2 md:pb-0">
                    <a href="{{ route('publikasi') }}" class="{{ !request('type') ? 'text-gray-900 border-b-2 border-black pb-1' : 'text-gray-400 hover:text-gray-700' }}">Semua</a>
                    <a href="{{ route('publikasi', ['type' => 'Terbaru']) }}" class="{{ request('type') == 'Terbaru' ? 'text-gray-900 border-b-2 border-black pb-1' : 'text-gray-400 hover:text-gray-700' }}">Terbaru</a>
                    <a href="{{ route('publikasi', ['type' => 'Jurnal']) }}" class="{{ request('type') == 'Jurnal' ? 'text-gray-900 border-b-2 border-black pb-1' : 'text-gray-400 hover:text-gray-700' }}">Jurnal</a>
                </div> -->

                <!-- Input Search -->
                <form method="GET" action="{{ route('publikasi') }}" class="flex items-center gap-2">
                    @if(request('type'))
                        <input type="hidden" name="type" value="{{ request('type') }}">
                    @endif
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul, jurnal, penulis..." class="bg-white border border-gray-300 text-xs px-3 py-1.5 focus:outline-none focus:border-black w-64">
                    <button type="submit" class="bg-black text-white px-3 py-1.5 text-xs font-bold hover:bg-gray-800 transition-colors">
                        Cari
                    </button>
                </form>
            </div>

            {{-- LIST PUBLIKASI --}}
            <div class="divide-y divide-gray-200/80 bg-white border-y border-gray-200/80">
                @forelse ($publications as $item)
                    @php
                        // Menentukan URL Tautan (Prioritas DOI, lalu URL dari Model jika ada)
                        $linkUrl = '#';
                        if (!empty($item->doi)) {
                            $linkUrl = \Illuminate\Support\Str::startsWith($item->doi, ['http://', 'https://']) 
                                ? $item->doi 
                                : 'https://doi.org/' . ltrim($item->doi, '/');
                        } elseif (!empty($item->paper_url)) {
                            $linkUrl = $item->paper_url;
                        }
                    @endphp

                    <div class="p-6 md:p-8 hover:bg-[#fcfcf9] transition-colors flex flex-col md:flex-row md:items-center justify-between gap-6">
                        
                        <!-- Sisi Kiri: Tahun -->
                        <div class="md:w-24 shrink-0">
                            <span class="text-xl font-black text-gray-900 block">{{ $item->publication_year ?? '-' }}</span>
                            <span class="text-[10px] text-gray-400 uppercase font-semibold">Tahun</span>
                        </div>

                        <!-- Tengah: Kategori, Judul, Abstrak & Penulis -->
                        <div class="flex-1 space-y-2">
                            <span class="text-[10px] font-bold text-[#A38300] uppercase tracking-wider block">
                                {{ $item->publication_type ?? ($item->category ?? 'SISTEM INFORMASI') }}
                            </span>
                            
                            <h3 class="text-base sm:text-lg font-extrabold text-gray-900 leading-snug">
                                <a href="{{ $linkUrl }}" @if($linkUrl !== '#') target="_blank" @endif class="hover:text-[#A38300] transition-colors">
                                    {{ $item->title }}
                                </a>
                            </h3>

                            @if($item->abstract || $item->description)
                                <p class="text-xs text-gray-500 line-clamp-2 leading-relaxed">
                                    {{ $item->abstract ?? $item->description }}
                                </p>
                            @endif

                            <div class="pt-1 text-[11px] text-gray-400">
                                @if($item->members && $item->members->count() > 0)
                                    <span>Penulis: {{ $item->members->pluck('name')->implode(', ') }}</span>
                                @endif
                                @if($item->journal_or_conference_name)
                                    <span class="ml-2 italic">— {{ $item->journal_or_conference_name }}</span>
                                @endif
                            </div>
                        </div>

                        <!-- Sisi Kanan: Tombol Akses -->
                        <div class="shrink-0 md:text-right pt-2 md:pt-0">
                            <a href="{{ $linkUrl }}" @if($linkUrl !== '#') target="_blank" @endif class="text-xs font-bold text-gray-900 hover:text-[#A38300] inline-flex items-center gap-1 group">
                                Baca <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="py-16 text-center text-gray-500 text-sm">
                        Tidak ada data publikasi yang ditemukan.
                    </div>
                @endforelse
            </div>

            {{-- Footer List & Pagination --}}
            <div class="mt-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-xs text-gray-500">
                <p>Menampilkan publikasi yang tersedia.</p>
                <div>
                    {{ $publications->links() }}
                </div>
            </div>

        </div>
    </section>

    {{-- SECTION: AREA PENELITIAN --}}
    <section class="bg-white py-16 border-t border-gray-200/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-[#A38300] text-[10px] uppercase font-bold tracking-widest block mb-1">BIDANG RISET</span>
            <h2 class="text-3xl font-black text-gray-900 mb-3">Area penelitian</h2>
            <p class="text-xs text-gray-500 mb-10 max-w-xl">Publikasi laboratorium mencakup beberapa bidang teknologi dan pengembangan sistem cerdas.</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Card 1 -->
                <div class="border border-gray-200 p-6 rounded-sm space-y-3">
                    <span class="text-xs text-[#A38300] font-bold">01</span>
                    <h3 class="text-base font-bold text-gray-900">Computer Vision</h3>
                    <p class="text-xs text-gray-500 leading-relaxed">Pengolahan citra dan analisis informasi visual menggunakan teknologi komputer.</p>
                </div>

                <!-- Card 2 -->
                <div class="border border-gray-200 p-6 rounded-sm space-y-3">
                    <span class="text-xs text-[#A38300] font-bold">02</span>
                    <h3 class="text-base font-bold text-gray-900">Artificial Intelligence</h3>
                    <p class="text-xs text-gray-500 leading-relaxed">Pengembangan sistem terrekonsiliasi kecerdasan buatan untuk berbagai kebutuhan.</p>
                </div>

                <!-- Card 3 -->
                <div class="border border-gray-200 p-6 rounded-sm space-y-3">
                    <span class="text-xs text-[#A38300] font-bold">03</span>
                    <h3 class="text-base font-bold text-gray-900">Machine Learning</h3>
                    <p class="text-xs text-gray-500 leading-relaxed">Pengembangan model pembelajaran mesin untuk mendukung sistem cerdas.</p>
                </div>

                <!-- Card 4 -->
                <div class="border border-gray-200 p-6 rounded-sm space-y-3">
                    <span class="text-xs text-[#A38300] font-bold">04</span>
                    <h3 class="text-base font-bold text-gray-900">Smart Systems</h3>
                    <p class="text-xs text-gray-500 leading-relaxed">Integrasi teknologi untuk menghasilkan sistem yang adaptif dan aplikatif.</p>
                </div>
            </div>
        </div>
    </section>

</x-app-layout>