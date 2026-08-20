<x-app-layout>
    <x-slot name="title">Anggota & Tim Peneliti - Laboratorium IVSS</x-slot>

    {{-- HERO SECTION --}}
    <section class="bg-[#f9f9f6] pt-16 pb-20 border-b border-gray-200/60 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-start">
                <div class="max-w-2xl">
                    <div class="flex items-center space-x-2 mb-4">
                        <span class="w-8 h-[2px] bg-[#E5B800]"></span>
                        <span class="text-[#A38300] text-[11px] uppercase font-bold tracking-widest">STRUKTUR LABORATORIUM</span>
                    </div>
                    <h1 class="text-4xl sm:text-5xl font-black text-gray-900 leading-tight mb-6">
                        Orang-orang di balik <span class="text-[#A38300]">riset kami.</span>
                    </h1>
                    <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                        Tim Laboratorium Visi Cerdas dan Sistem Cerdas yang terlibat dalam kegiatan penelitian, pengembangan, dan pembelajaran di Jurusan Teknologi Informasi Politeknik Negeri Malang.
                    </p>
                </div>
                <!-- Angka Watermark 04 -->
                <div class="hidden lg:block text-8xl font-black text-gray-200/70 select-none">
                    04
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION: KEPALA LABORATORIUM --}}
    @php
        // Mencari Kepala Lab dari koleksi member
        $headOfLab = $members->first(function($member) {
            return str_contains(strtolower($member->position->name ?? ''), 'kepala');
        });
        
        // Sisa member selain Kepala Lab
        $otherMembers = $headOfLab ? $members->where('id', '!=', $headOfLab->id) : $members;

        // Helper label untuk Research Type
        $researchTypeLabels = [
            'skripsi' => 'Skripsi / TA',
            'hibah_dosen' => 'Riset Dosen',
            'mandiri' => 'Penelitian Mandiri',
        ];
    @endphp

    @if($headOfLab)
    <section class="bg-[#f9f9f6] py-12 border-b border-gray-200/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center space-x-2 mb-6">
                <span class="w-8 h-[2px] bg-[#E5B800]"></span>
                <span class="text-[#A38300] text-[11px] uppercase font-bold tracking-widest">KEPALA LABORATORIUM</span>
            </div>

            <div class="bg-white border border-gray-200/80 p-8 sm:p-10 rounded-sm shadow-sm flex flex-col md:flex-row gap-8 items-center">
                <!-- Foto Kepala Lab -->
                <div class="w-full md:w-80 h-96 bg-gray-100 flex-shrink-0 overflow-hidden relative rounded-sm">
                    @if($headOfLab->avatar)
                        <img src="{{ asset('storage/' . $headOfLab->avatar) }}" alt="{{ $headOfLab->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs font-semibold">No Photo</div>
                    @endif
                </div>

                <!-- Info Kepala Lab -->
                <div class="flex-1 space-y-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-[10px] font-bold text-[#A38300] uppercase tracking-widest block">
                            {{ $headOfLab->position->name ?? 'KEPALA LABORATORIUM' }}
                        </span>

                        {{-- Display Tipe Penelitian Kepala Lab jika ada --}}
                        @if($headOfLab->research_type && isset($researchTypeLabels[$headOfLab->research_type]))
                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-xs bg-amber-50 text-[#A38300] border border-amber-200/60">
                                {{ $researchTypeLabels[$headOfLab->research_type] }}
                            </span>
                        @endif
                    </div>

                    <h2 class="text-3xl font-extrabold text-gray-900 leading-tight">
                        {{ $headOfLab->name }}
                    </h2>
                    @if($headOfLab->nip_nim)
                        <p class="text-xs text-gray-400 font-medium">NIP. {{ $headOfLab->nip_nim }}</p>
                    @endif
                    @if($headOfLab->bio)
                        <p class="text-gray-600 text-sm leading-relaxed max-w-2xl pt-2">
                            {{ $headOfLab->bio }}
                        </p>
                    @endif

                    {{-- Link Akademik --}}
                    <div class="pt-4 flex flex-wrap gap-4 text-xs font-bold text-gray-900">
                        @if($headOfLab->google_scholar_url)
                            <a href="{{ $headOfLab->google_scholar_url }}" target="_blank" class="hover:text-[#A38300] inline-flex items-center gap-1 border border-gray-200 px-3 py-1.5 rounded-sm bg-gray-50">
                                Profil Scholar <span>&nearr;</span>
                            </a>
                        @endif
                        @if($headOfLab->scopus_url)
                            <a href="{{ $headOfLab->scopus_url }}" target="_blank" class="hover:text-[#A38300] inline-flex items-center gap-1 border border-gray-200 px-3 py-1.5 rounded-sm bg-gray-50">
                                Scopus <span>&nearr;</span>
                            </a>
                        @endif
                        @if($headOfLab->linkedin_url)
                            <a href="{{ $headOfLab->linkedin_url }}" target="_blank" class="hover:text-[#A38300] inline-flex items-center gap-1 border border-gray-200 px-3 py-1.5 rounded-sm bg-gray-50">
                                LinkedIn <span>&nearr;</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- SECTION: ANGGOTA & TIM PENELITI (LIST HORIZONTAL COMPACT) --}}
    <section class="bg-white py-16 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
                <div>
                    <div class="flex items-center space-x-2 mb-3">
                        <span class="w-8 h-[2px] bg-[#E5B800]"></span>
                        <span class="text-[#A38300] text-[11px] uppercase font-bold tracking-widest">ANGGOTA & STAF LAB</span>
                    </div>
                    <h2 class="text-3xl font-black text-gray-900">Tim penelitian laboratorium.</h2>
                </div>
                <p class="text-xs text-gray-500 max-w-md leading-relaxed">
                    Dosen dan peneliti yang terlibat dalam kegiatan penelitian, pengembangan teknologi, dan pembelajaran di Laboratorium Visi Cerdas dan Sistem Cerdas.
                </p>
            </div>

            <!-- List Member Horizontal -->
            <div class="space-y-4">
                @forelse ($otherMembers as $member)
                    <div class="bg-white border-b border-gray-100 hover:border-gray-300 p-4 transition-all duration-200 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-6">
                            <!-- Avatar Kecil -->
                            <div class="w-16 h-20 bg-gray-100 flex-shrink-0 overflow-hidden rounded-sm relative">
                                @if($member->avatar)
                                    <img src="{{ asset('storage/' . $member->avatar) }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400 text-[10px] text-center">No Photo</div>
                                @endif
                            </div>

                            <!-- Info Member -->
                            <div>
                                <div class="flex flex-wrap items-center gap-2 mb-0.5">
                                    <span class="text-[9px] font-bold text-[#A38300] uppercase tracking-widest block">
                                        {{ $member->position->name ?? 'PENELITI' }}
                                    </span>

                                    {{-- Tipe Penelitian (Badge) --}}
                                    @if($member->research_type && isset($researchTypeLabels[$member->research_type]))
                                        <span class="text-[9px] font-medium px-2 py-0.5 rounded-xs bg-gray-100 text-gray-600 border border-gray-200">
                                            {{ $researchTypeLabels[$member->research_type] }}
                                        </span>
                                    @endif
                                </div>

                                <h3 class="text-base sm:text-lg font-bold text-gray-900">{{ $member->name }}</h3>
                                @if($member->nip_nim)
                                    <p class="text-xs text-gray-400">NIP/NIM. {{ $member->nip_nim }}</p>
                                @endif
                            </div>
                        </div>

                        <!-- Link & Aksi -->
                        <div class="flex items-center gap-4">
                            <div class="hidden sm:flex items-center gap-3 text-xs font-semibold text-gray-600">
                                @if($member->google_scholar_url)
                                    <a href="{{ $member->google_scholar_url }}" target="_blank" class="hover:text-[#A38300]">Scholar</a>
                                @endif
                                @if($member->scopus_url)
                                    <a href="{{ $member->scopus_url }}" target="_blank" class="hover:text-[#A38300]">Scopus</a>
                                @endif
                                @if($member->linkedin_url)
                                    <a href="{{ $member->linkedin_url }}" target="_blank" class="hover:text-[#A38300]">LinkedIn</a>
                                @endif
                            </div>
                            <span class="text-gray-300 font-light text-xl">&rarr;</span>
                        </div>
                    </div>
                @empty
                    <div class="py-12 text-center text-gray-500 text-sm bg-[#f9f9f6] rounded-sm">
                        Belum ada data member laboratorium.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- BOTTOM BANNER / BIDANG RISET --}}
    <section class="bg-[#f9f9f6] py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border-l-4 border-[#E5B800] p-8 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <span class="text-[10px] font-bold text-[#A38300] uppercase tracking-widest block mb-1">BIDANG RISET</span>
                    <h3 class="text-2xl font-black text-gray-900">Intelligent Vision & Smart Systems</h3>
                </div>
                <div class="flex flex-wrap gap-2">
                    <span class="px-3 py-1 bg-gray-100 text-xs text-gray-600 font-medium rounded-sm">Computer Vision</span>
                    <span class="px-3 py-1 bg-gray-100 text-xs text-gray-600 font-medium rounded-sm">Artificial Intelligence</span>
                    <span class="px-3 py-1 bg-gray-100 text-xs text-gray-600 font-medium rounded-sm">Machine Learning</span>
                    <span class="px-3 py-1 bg-gray-100 text-xs text-gray-600 font-medium rounded-sm">+2</span>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>