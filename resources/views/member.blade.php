<x-app-layout>
    <x-slot name="title">Anggota & Tim Peneliti - Laboratorium IVSS</x-slot>

    {{-- HERO SECTION --}}
    <section class="bg-[#f9f9f6] pt-16 pb-20 border-b border-gray-200/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <div class="flex items-center space-x-2 mb-4">
                    <span class="w-8 h-[2px] bg-[#E5B800]"></span>
                    <span class="text-[#A38300] text-[11px] uppercase font-bold tracking-widest">TIM LABORATORIUM</span>
                </div>
                <h1 class="text-4xl sm:text-5xl font-black text-gray-900 leading-tight mb-6">
                    Mengenal Peneliti & Anggota IVSS
                </h1>
                <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                    Sinergi antara dosen pengajar, peneliti, dan mahasiswa dalam mengembangkan inovasi di bidang Visi Cerdas dan Sistem Cerdas.
                </p>
            </div>
        </div>
    </section>

    {{-- SECTION: DAFTAR MEMBER --}}
    <section class="bg-white py-20 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="text-[11px] font-bold text-[#A38300] uppercase tracking-widest block mb-3">01 — TIM PENELITI</span>
            <h2 class="text-3xl font-extrabold text-gray-900 mb-12">Anggota Laboratorium</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($members as $member)
                    <div class="bg-[#f9f9f6] border border-gray-200/80 p-6 flex flex-col justify-between hover:border-gray-300 transition-colors">
                        <div>
                            <!-- Foto Avatar -->
                            <div class="bg-gray-200 w-full h-64 mb-6 rounded-sm relative overflow-hidden flex items-center justify-center text-gray-500 text-xs font-semibold">
                                @if($member->avatar)
                                    <img src="{{ asset('storage/' . $member->avatar) }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-gray-400">Foto Tidak Tersedia</span>
                                @endif
                            </div>

                            <!-- Jabatan / Posisi -->
                            <span class="text-[10px] font-bold text-[#A38300] uppercase tracking-widest block mb-1">
                                {{ $member->position->name ?? 'Member' }}
                            </span>

                            <!-- Nama & NIP/NIM -->
                            <h3 class="text-xl font-bold text-gray-900 mb-1">{{ $member->name }}</h3>
                            @if($member->nip_nim)
                                <p class="text-xs text-gray-500 mb-4">NIP / NIM: {{ $member->nip_nim }}</p>
                            @endif
                            
                            <!-- Email & Bio -->
                            <div class="space-y-2 text-xs text-gray-600 mb-6">
                                @if($member->email)
                                    <p><strong class="text-gray-800">Email:</strong> {{ $member->email }}</p>
                                @endif
                                @if($member->bio)
                                    <p class="text-gray-600 line-clamp-3">{{ $member->bio }}</p>
                                @endif
                            </div>
                        </div>

                        <!-- Link Profil Akademik & Sosmed -->
                        <div class="pt-4 border-t border-gray-200/60 flex flex-wrap gap-3 text-xs font-bold text-gray-900">
                            @if($member->google_scholar_url)
                                <a href="{{ $member->google_scholar_url }}" target="_blank" class="hover:text-[#A38300] inline-flex items-center gap-0.5">
                                    Google Scholar <span>&nearr;</span>
                                </a>
                            @endif

                            @if($member->scopus_url)
                                <a href="{{ $member->scopus_url }}" target="_blank" class="hover:text-[#A38300] inline-flex items-center gap-0.5">
                                    Scopus <span>&nearr;</span>
                                </a>
                            @endif

                            @if($member->linkedin_url)
                                <a href="{{ $member->linkedin_url }}" target="_blank" class="hover:text-[#A38300] inline-flex items-center gap-0.5">
                                    LinkedIn <span>&nearr;</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center text-gray-500 text-sm">
                        Belum ada data member yang aktif.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</x-app-layout>