<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Publikasi Lab') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-md flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-green-700 hover:text-green-900 font-bold">&times;</button>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                {{-- Toolbar Utama --}}
                <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <form method="GET" action="{{ route('admin.publications.index') }}" class="flex flex-1 gap-2">
                        <div class="relative w-full md:w-80">
                            <input type="text" name="search" value="{{ $search }}" placeholder="Cari judul, jurnal, atau tahun..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm pl-9">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                        </div>
                        <button type="submit" class="px-4 py-2 bg-gray-800 hover:bg-gray-900 text-white rounded-md text-sm font-medium transition-colors">Cari</button>
                        @if($search)
                            <a href="{{ route('admin.publications.index') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-md text-sm font-medium transition-colors">Reset</a>
                        @endif
                    </form>

                    <a href="{{ route('admin.publications.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white rounded-md text-sm font-medium shadow-sm transition-colors shrink-0">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Tambah Publikasi
                    </a>
                </div>

                {{-- Table --}}
                <div class="overflow-x-auto border border-gray-200 rounded-lg">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b bg-gray-50 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                <th class="p-3">Judul & Jurnal</th>
                                <th class="p-3">Tipe</th>
                                <th class="p-3">Tahun</th>
                                <th class="p-3">Penulis (Member)</th>
                                <th class="p-3">Link</th>
                                <th class="p-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @forelse($publications as $pub)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="p-3 max-w-xs">
                                        <div class="font-medium text-gray-900 line-clamp-2">{{ $pub->title }}</div>
                                        <div class="text-xs text-gray-500 italic mt-0.5">{{ $pub->journal_or_conference_name ?? '-' }}</div>
                                    </td>
                                    <td class="p-3">
                                        <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 text-xs rounded-full font-medium">
                                            {{ $pub->publication_type }}
                                        </span>
                                    </td>
                                    <td class="p-3 text-gray-700 font-medium">{{ $pub->publication_year }}</td>
                                    <td class="p-3">
                                        <div class="flex flex-wrap gap-1">
                                            @forelse($pub->members as $member)
                                                <span class="px-2 py-0.5 bg-gray-100 text-gray-700 text-xs rounded">
                                                    {{ $member->name }}
                                                </span>
                                            @empty
                                                <span class="text-xs text-gray-400 italic">Tidak ada</span>
                                            @endforelse
                                        </div>
                                    </td>
                                    <td class="p-3 space-x-2">
                                        @if($pub->doi)
                                            <a href="{{ Str::startsWith($pub->doi, 'http') ? $pub->doi : 'https://doi.org/' . $pub->doi }}" target="_blank" class="text-xs text-blue-600 hover:underline">
                                                Link
                                            </a>
                                        @elseif($pub->paper_url)
                                            <a href="{{ $pub->paper_url }}" target="_blank" class="text-xs text-blue-600 hover:underline">
                                                Link
                                            </a>
                                        @else
                                            <span class="text-xs text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="p-3 text-right space-x-2">
                                        <a href="{{ route('admin.publications.edit', $pub->id) }}" class="text-indigo-600 hover:text-indigo-900 font-medium text-xs">Edit</a>
                                        <form action="{{ route('admin.publications.destroy', $pub->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus publikasi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-medium text-xs">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-8 text-center text-gray-500">Belum ada data publikasi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $publications->links() }}
                </div>

            </div>
        </div>
    </div>
</x-admin-layout>