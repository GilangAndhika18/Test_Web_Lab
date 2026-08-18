<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Kegiatan Lab') }}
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
                
                {{-- Toolbar Utama: Search, Filter Tanggal, & Tombol Tambah Kegiatan --}}
                <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <form method="GET" action="{{ route('admin.activities.index') }}" class="flex flex-wrap md:flex-nowrap flex-1 gap-2">
                        
                        {{-- Keep Current Sorting when Submitting Filter --}}
                        <input type="hidden" name="sort_by" value="{{ request('sort_by', 'activity_date') }}">
                        <input type="hidden" name="sort_order" value="{{ request('sort_order', 'desc') }}">

                        {{-- Form Search --}}
                        <div class="relative w-full md:w-64">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul, lokasi..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm pl-9">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                        </div>

                        <button type="submit" class="px-4 py-2 bg-gray-800 hover:bg-gray-900 text-white rounded-md text-sm font-medium transition-colors">
                            Filter
                        </button>

                        @if(request('search') || request('sort_by'))
                            <a href="{{ route('admin.activities.index') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-md text-sm font-medium transition-colors">
                                Reset
                            </a>
                        @endif
                    </form>

                    {{-- Tombol Tambah Kegiatan --}}
                    <a href="{{ route('admin.activities.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white rounded-md text-sm font-medium shadow-sm transition-colors shrink-0">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Kegiatan
                    </a>
                </div>

                {{-- Table --}}
                <div class="overflow-x-auto border border-gray-200 rounded-lg">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b bg-gray-50 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                <th class="p-3 w-28">Banner</th>
                                
                                {{-- Header Judul --}}
                                <th class="p-3">Judul & Summary</th>

                                {{-- Header Tanggal dengan Sorting ASC / DESC --}}
                                <th class="p-3 whitespace-nowrap">
                                    @php
                                        $nextOrder = (request('sort_by') === 'activity_date' && request('sort_order') === 'asc') ? 'desc' : 'asc';
                                    @endphp
                                    <a href="{{ route('admin.activities.index', array_merge(request()->query(), ['sort_by' => 'activity_date', 'sort_order' => $nextOrder])) }}" class="flex items-center gap-1 hover:text-gray-900">
                                        Tanggal Kegiatan
                                        @if(request('sort_by') === 'activity_date' || !request('sort_by'))
                                            <span>{{ request('sort_order') === 'asc' ? '↑' : '↓' }}</span>
                                        @else
                                            <span class="text-gray-300">↕</span>
                                        @endif
                                    </a>
                                </th>

                                <th class="p-3">Lokasi</th>
                                <th class="p-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @forelse($activities as $item)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="p-3">
                                        @if($item->banner_image)
                                            <img src="{{ asset('storage/' . $item->banner_image) }}" class="w-20 h-14 object-cover rounded-md border border-gray-200">
                                        @else
                                            <div class="w-20 h-14 bg-gray-100 rounded-md border border-gray-200 flex items-center justify-center text-xs text-gray-400">
                                                No Image
                                            </div>
                                        @endif
                                    </td>
                                    <td class="p-3">
                                        <div class="font-medium text-gray-900">{{ $item->title }}</div>
                                        <div class="text-xs text-gray-500 line-clamp-1">{{ $item->summary ?? '-' }}</div>
                                    </td>
                                    <td class="p-3 whitespace-nowrap text-gray-700">
                                        {{ \Carbon\Carbon::parse($item->activity_date)->translatedFormat('d M Y') }}
                                    </td>
                                    <td class="p-3 text-gray-600 whitespace-nowrap">{{ $item->location ?? '-' }}</td>
                                    <td class="p-3 text-right space-x-2 whitespace-nowrap">
                                        <a href="{{ route('admin.activities.edit', $item->id) }}" class="text-indigo-600 hover:text-indigo-900 font-medium text-xs">Edit</a>
                                        <form action="{{ route('admin.activities.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-medium text-xs">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-8 text-center text-gray-500">
                                        Belum ada data kegiatan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination dengan Query String --}}
                <div class="mt-4">
                    {{ $activities->appends(request()->query())->links() }}
                </div>

            </div>
        </div>
    </div>
</x-admin-layout>