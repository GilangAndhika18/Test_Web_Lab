<x-app-layout>
    <x-slot name="title">{{ $activity->title }} - Laboratorium IVSS</x-slot>

    {{-- HEADER SECTION --}}
    <section class="bg-[#f9f9f6] pt-16 pb-12 border-b border-gray-200/60">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            {{-- META BADGES (Tanggal & Lokasi) --}}
            <div class="flex flex-wrap items-center gap-2 mb-4 pt-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-gray-200 text-[#A38300] text-xs font-bold rounded-sm shadow-2xs">
                    📅 {{ $activity->activity_date ? \Carbon\Carbon::parse($activity->activity_date)->translatedFormat('d F Y') : '-' }}
                </span>
                @if($activity->location)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-gray-200 text-gray-700 text-xs font-bold rounded-sm shadow-2xs">
                        📍 {{ $activity->location }}
                    </span>
                @endif
            </div>

            {{-- JUDUL UTAMA --}}
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-gray-900 leading-tight">
                {{ $activity->title }}
            </h1>
        </div>
    </section>

    {{-- MAIN CONTENT SECTION --}}
    <section class="bg-white py-12 border-b border-gray-100">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- BANNER GAMBAR --}}
            @if($activity->banner_image)
                <div class="w-full h-64 sm:h-96 bg-gray-100 overflow-hidden rounded-sm relative border border-gray-200">
                    <img src="{{ asset('storage/' . $activity->banner_image) }}" alt="{{ $activity->title }}" class="w-full h-full object-cover">
                </div>
            @endif

            {{-- HIGHLIGHT / RINGKASAN --}}
            @if($activity->summary)
                <div class="border-l-4 border-[#E5B800] p-5 bg-[#f9f9f6] text-gray-800 text-base sm:text-lg font-medium italic leading-relaxed">
                    "{{ $activity->summary }}"
                </div>
            @endif

            {{-- DESKRIPSI LENGKAP --}}
            <div class="text-gray-700 text-base sm:text-lg leading-relaxed space-y-4 pt-2 font-normal">
                {!! nl2br(e($activity->content)) !!}
            </div>

            {{-- SEKSI: KEGIATAN TERBARU LAINNYA --}}
            @if(isset($recentActivities) && $recentActivities->count() > 0)
                <div class="pt-10 mt-10 border-t border-gray-200 space-y-6">
                    <div class="flex items-center space-x-2">
                        <span class="w-6 h-[2px] bg-[#E5B800]"></span>
                        <h3 class="text-[#A38300] text-xs font-bold uppercase tracking-widest">KEGIATAN TERBARU LAINNYA</h3>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @foreach($recentActivities as $recent)
                            <a href="{{ route('activities.show', $recent->slug) }}" class="group bg-[#f9f9f6] border border-gray-200 p-4 rounded-sm hover:border-[#E5B800] transition-all duration-200 flex flex-col justify-between block">
                                <div>
                                    <span class="text-[10px] font-bold text-[#A38300] uppercase block mb-1">
                                        📅 {{ $recent->activity_date ? \Carbon\Carbon::parse($recent->activity_date)->translatedFormat('d M Y') : '-' }}
                                    </span>
                                    <h4 class="text-sm font-bold text-gray-900 group-hover:text-[#A38300] transition-colors line-clamp-2 leading-snug">
                                        {{ $recent->title }}
                                    </h4>
                                </div>
                                <div class="mt-4 text-xs font-bold text-gray-400 group-hover:text-[#A38300] flex items-center gap-1 transition-colors">
                                    <span>Baca detail</span>
                                    <span>&rarr;</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- TOMBOL KEMBALI DI BAGIAN BAWAH --}}
            <div class="pt-8 border-t border-gray-100 flex justify-start">
                <a href="{{ route('activities.index') }}" 
                   class="px-6 py-3 bg-[#f9f9f6] border border-gray-300 text-xs font-bold text-gray-800 hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-all duration-200 rounded-sm inline-flex items-center gap-2">
                    <span>&larr;</span>
                    <span>Kembali ke Semua Kegiatan</span>
                </a>
            </div>

        </div>
    </section>
</x-app-layout>