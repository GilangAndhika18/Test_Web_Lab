<x-app-layout>
    <x-slot name="title">Publikasi & Hasil Riset - Laboratorium IVSS</x-slot>

    {{-- HERO SECTION --}}
    <section class="bg-[#f9f9f6] pt-16 pb-20 border-b border-gray-200/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <div class="flex items-center space-x-2 mb-4">
                    <span class="w-8 h-[2px] bg-[#E5B800]"></span>
                    <span class="text-[#A38300] text-[11px] uppercase font-bold tracking-widest">KARYA ILMIAH</span>
                </div>
                <h1 class="text-4xl sm:text-5xl font-black text-gray-900 leading-tight mb-6">
                    Publikasi & Hasil Penelitian
                </h1>
                <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                    Daftar jurnal ilmiah, prosiding konferensi, serta hasil riset yang diterbitkan oleh sivitas akademika Laboratorium IVSS.
                </p>
            </div>
        </div>
    </section>

    {{-- FILTER & LIST PUBLIKASI --}}
    <section class="bg-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!--Search -->
            <form method="GET" action="{{ route('publikasi') }}" class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-12 pb-8 border-b border-gray-200">

                <!-- Input Search -->
                <div class="relative max-w-xs w-full flex items-center gap-2">
                    @if(request('type'))
                        <input type="hidden" name="type" value="{{ request('type') }}">
                    @endif
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul, jurnal, penulis..." class="w-full bg-[#f9f9f6] border border-gray-300 text-xs px-4 py-2.5 focus:outline-none focus:border-black">
                    <button type="submit" class="bg-black text-white px-4 py-2.5 text-xs font-bold hover:bg-gray-800 transition-colors">
                        Cari
                    </button>
                </div>
            </form>

            <!-- List Item Publikasi -->
            <div class="space-y-6">
                @forelse ($publications as $item)
                    <div class="bg-[#f9f9f6] p-6 border-l-4 border-[#E5B800] border-y border-r border-gray-200/80 flex flex-col md:flex-row md:items-center justify-between gap-6 hover:shadow-sm transition-shadow">
                        <div class="space-y-2 max-w-4xl">
                            <!-- Badge Tipe & Tahun -->
                            <div class="flex items-center space-x-3 text-[11px]">
                                <span class="font-bold text-[#A38300] uppercase tracking-wider">
                                    {{ $item->publication_type ?? 'Publikasi' }}
                                </span>
                                <span class="text-gray-400">•</span>
                                <span class="text-gray-500 font-semibold">Tahun {{ $item->publication_year ?? '-' }}</span>
                            </div>

                            <!-- Judul Publikasi -->
                            <h3 class="text-lg font-bold text-gray-900 leading-snug">
                                {{ $item->title }}
                            </h3>

                            <!-- Nama Penulis (Ditarik dari relasi members) -->
                            <p class="text-xs text-gray-600">
                                <strong class="text-gray-800">Penulis:</strong> 
                                @if($item->members && $item->members->count() > 0)
                                    {{ $item->members->pluck('name')->implode(', ') }}
                                @else
                                    <span class="italic text-gray-400">Tidak dicantumkan</span>
                                @endif
                            </p>

                            <!-- Nama Jurnal / Konferensi -->
                            @if($item->journal_or_conference_name)
                                <p class="text-xs text-gray-500 italic">
                                    {{ $item->journal_or_conference_name }}
                                </p>
                            @endif
                        </div>

                        <!-- Tombol Akses (Paper URL / DOI) -->
                        <div class="shrink-0 flex md:flex-col items-start md:items-end justify-between gap-2 border-t md:border-t-0 pt-4 md:pt-0 border-gray-200">
                            {{-- DOI Link --}}
                            @if(!empty($item->doi))
                                @php
                                    $doiUrl = \Illuminate\Support\Str::startsWith($item->doi, ['http://', 'https://']) 
                                        ? $item->doi 
                                        : 'https://doi.org/' . ltrim($item->doi, '/');
                                @endphp
                                <a href="{{ $doiUrl }}" target="_blank" rel="noopener noreferrer" class="bg-black hover:bg-gray-800 text-white text-[11px] font-bold px-4 py-2 transition-colors inline-flex items-center gap-1">
                                    Lihat Paper <span>&nearr;</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-16 text-center text-gray-500 text-sm">
                        Tidak ada data publikasi yang ditemukan.
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $publications->links() }}
            </div>

        </div>
    </section>
</x-app-layout>