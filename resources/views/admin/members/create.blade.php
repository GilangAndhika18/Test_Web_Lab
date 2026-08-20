<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Member Lab Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow-sm">
                
                <form action="{{ route('admin.members.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Nama --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Lengkap *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        {{-- NIP / NIM --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">NIP / NIM</label>
                            <input type="text" name="nip_nim" value="{{ old('nip_nim') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            @error('nip_nim') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        {{-- Jabatan --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jabatan / Posisi</label>
                            <select name="position_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <option value="">-- Pilih Posisi --</option>
                                @foreach($positions as $position)
                                    <option value="{{ $position->id }}" {{ old('position_id') == $position->id ? 'selected' : '' }}>
                                        {{ $position->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('position_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        {{-- Tipe Penelitian --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tipe Penelitian</label>
                            <select name="research_type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <option value="">-- Pilih Tipe Penelitian --</option>
                                <option value="skripsi" {{ old('research_type') == 'skripsi' ? 'selected' : '' }}>Skripsi / Tugas Akhir</option>
                                <option value="hibah_dosen" {{ old('research_type') == 'hibah_dosen' ? 'selected' : '' }}>Riset Dosen</option>
                                <option value="mandiri" {{ old('research_type') == 'mandiri' ? 'selected' : '' }}>Penelitian Mandiri</option>
                            </select>
                            @error('research_type') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        {{-- Email --}}
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    {{-- Avatar --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Foto Profil (Avatar)</label>
                        <input type="file" name="avatar" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        @error('avatar') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    {{-- Bio --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Biografi Singkat</label>
                        <textarea name="bio" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">{{ old('bio') }}</textarea>
                        @error('bio') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    {{-- Tautan Akademik / Medsos --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-600">Google Scholar URL</label>
                            <input type="url" name="google_scholar_url" value="{{ old('google_scholar_url') }}" placeholder="https://scholar.google.com/..." class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600">Scopus URL</label>
                            <input type="url" name="scopus_url" value="{{ old('scopus_url') }}" placeholder="https://www.scopus.com/..." class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600">LinkedIn URL</label>
                            <input type="url" name="linkedin_url" value="{{ old('linkedin_url') }}" placeholder="https://linkedin.in/..." class="mt-1 block w-full rounded-md border-gray-300 text-sm">
                        </div>
                    </div>

                    {{-- Status Aktif --}}
                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <label for="is_active" class="ml-2 text-sm text-gray-700">Member Aktif</label>
                    </div>

                    {{-- Tombol --}}
                    <div class="flex justify-end gap-3 pt-4 border-t">
                        <a href="{{ route('admin.members.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-sm font-medium">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md text-sm font-medium">Simpan Member</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-admin-layout>