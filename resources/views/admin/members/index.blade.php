<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Member Lab') }}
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
                
                {{-- Toolbar Utama: Form Search, Filter Jabatan, Filter Tipe Penelitian, & Tombol Tambah Member --}}
                <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <form method="GET" action="{{ route('admin.members.index') }}" class="flex flex-wrap md:flex-nowrap flex-1 gap-2">
                        
                        {{-- Keep Current Sorting when Submitting Filter --}}
                        <input type="hidden" name="sort_by" value="{{ request('sort_by', 'name') }}">
                        <input type="hidden" name="sort_order" value="{{ request('sort_order', 'asc') }}">

                        {{-- Form Search --}}
                        <div class="relative w-full md:w-64">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, NIP/NIM..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm pl-9">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                        </div>

                        {{-- Dropdown Filter Jabatan --}}
                        <select name="position_id" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <option value="">-- Semua Jabatan --</option>
                            @foreach($positions as $position)
                                <option value="{{ $position->id }}" {{ request('position_id') == $position->id ? 'selected' : '' }}>
                                    {{ $position->name }}
                                </option>
                            @endforeach
                        </select>

                        {{-- Dropdown Filter Tipe Penelitian --}}
                        <select name="research_type" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <option value="">-- Semua Penelitian --</option>
                            <option value="skripsi" {{ request('research_type') == 'skripsi' ? 'selected' : '' }}>Skripsi / Tugas Akhir</option>
                            <option value="hibah_dosen" {{ request('research_type') == 'hibah_dosen' ? 'selected' : '' }}>Riset Dosen</option>
                            <option value="mandiri" {{ request('research_type') == 'mandiri' ? 'selected' : '' }}>Penelitian Mandiri</option>
                        </select>

                        <button type="submit" class="px-4 py-2 bg-gray-800 hover:bg-gray-900 text-white rounded-md text-sm font-medium transition-colors">
                            Filter
                        </button>

                        @if(request('search') || request('position_id') || request('research_type') || request('sort_by'))
                            <a href="{{ route('admin.members.index') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-md text-sm font-medium transition-colors">
                                Reset
                            </a>
                        @endif
                    </form>

                    {{-- Tombol Tambah Member --}}
                    <a href="{{ route('admin.members.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white rounded-md text-sm font-medium shadow-sm transition-colors shrink-0">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Member
                    </a>
                </div>

                {{-- Table --}}
                <div class="overflow-x-auto border border-gray-200 rounded-lg">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b bg-gray-50 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                <th class="p-3">Avatar</th>
                                
                                {{-- Header Nama dengan Sorting ASC / DESC --}}
                                <th class="p-3">
                                    @php
                                        $nextOrder = (request('sort_by') === 'name' && request('sort_order') === 'asc') ? 'desc' : 'asc';
                                    @endphp
                                    <a href="{{ route('admin.members.index', array_merge(request()->query(), ['sort_by' => 'name', 'sort_order' => $nextOrder])) }}" class="flex items-center gap-1 hover:text-gray-900">
                                        Nama / NIP NIM
                                        @if(request('sort_by') === 'name' || !request('sort_by'))
                                            <span>{{ request('sort_order') === 'desc' ? '↓' : '↑' }}</span>
                                        @else
                                            <span class="text-gray-300">↕</span>
                                        @endif
                                    </a>
                                </th>

                                <th class="p-3">Jabatan</th>
                                <th class="p-3">Tipe Penelitian</th>
                                <th class="p-3">Email</th>
                                <th class="p-3">Status</th>
                                <th class="p-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @forelse($members as $member)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="p-3">
                                        @if($member->avatar)
                                            <img src="{{ asset('storage/' . $member->avatar) }}" class="w-10 h-10 rounded-full object-cover border border-gray-200">
                                        @else
                                            <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center text-sm">
                                                {{ strtoupper(substr($member->name, 0, 1)) }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="p-3">
                                        <div class="font-medium text-gray-900">{{ $member->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $member->nip_nim ?? '-' }}</div>
                                    </td>
                                    <td class="p-3">
                                        <span class="px-2.5 py-1 bg-gray-100 text-gray-700 text-xs rounded-full font-medium inline-block">
                                            {{ $member->position->name ?? 'Belum Diatur' }}
                                        </span>
                                    </td>
                                    <td class="p-3">
                                        @if($member->research_type === 'skripsi')
                                            <span class="px-2.5 py-1 bg-blue-50 text-blue-700 border border-blue-200 text-xs rounded-full font-medium inline-block">
                                                Skripsi
                                            </span>
                                        @elseif($member->research_type === 'hibah_dosen')
                                            <span class="px-2.5 py-1 bg-amber-50 text-amber-700 border border-amber-200 text-xs rounded-full font-medium inline-block">
                                                Riset Dosen
                                            </span>
                                        @elseif($member->research_type === 'mandiri')
                                            <span class="px-2.5 py-1 bg-purple-50 text-purple-700 border border-purple-200 text-xs rounded-full font-medium inline-block">
                                                Mandiri
                                            </span>
                                        @else
                                            <span class="text-xs text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="p-3 text-gray-600">{{ $member->email ?? '-' }}</td>
                                    <td class="p-3">
                                        @if($member->is_active)
                                            <span class="px-2.5 py-1 bg-green-100 text-green-800 text-xs rounded-full font-medium">Aktif</span>
                                        @else
                                            <span class="px-2.5 py-1 bg-red-100 text-red-800 text-xs rounded-full font-medium">Non-Aktif</span>
                                        @endif
                                    </td>
                                    <td class="p-3 text-right space-x-2">
                                        <a href="{{ route('admin.members.edit', $member->id) }}" class="text-indigo-600 hover:text-indigo-900 font-medium text-xs">Edit</a>
                                        <form action="{{ route('admin.members.destroy', $member->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus member ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-medium text-xs">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-8 text-center text-gray-500">
                                        Belum ada data member.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-4">
                    {{ $members->appends(request()->query())->links() }}
                </div>

            </div>
        </div>
    </div>
</x-admin-layout>