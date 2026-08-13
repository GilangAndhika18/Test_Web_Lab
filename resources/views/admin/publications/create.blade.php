<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Publikasi Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('admin.publications.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Judul Publikasi *</label>
                        <input type="text" name="title" value="{{ old('title') }}" required class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tipe Publikasi *</label>
                            <select name="publication_type" required class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <option value="">-- Pilih Tipe --</option>
                                <option value="Jurnal Nasional" {{ old('publication_type') == 'Jurnal Nasional' ? 'selected' : '' }}>Jurnal Nasional</option>
                                <option value="Jurnal Internasional" {{ old('publication_type') == 'Jurnal Internasional' ? 'selected' : '' }}>Jurnal Internasional</option>
                                <option value="Konferensi / Prosiding" {{ old('publication_type') == 'Konferensi / Prosiding' ? 'selected' : '' }}>Konferensi / Prosiding</option>
                                <option value="Buku / Book Chapter" {{ old('publication_type') == 'Buku / Book Chapter' ? 'selected' : '' }}>Buku / Book Chapter</option>
                            </select>
                            @error('publication_type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tahun *</label>
                            <input type="number" name="publication_year" value="{{ old('publication_year', date('Y')) }}" required class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            @error('publication_year') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Jurnal / Konferensi</label>
                            <input type="text" name="journal_or_conference_name" value="{{ old('journal_or_conference_name') }}" class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Penulis dari Anggota Lab</label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 max-h-48 overflow-y-auto p-3 border border-gray-200 rounded-md bg-gray-50">
                            @foreach($members as $member)
                                <label class="flex items-center space-x-2 text-sm text-gray-700 cursor-pointer">
                                    <input type="checkbox" name="members[]" value="{{ $member->id }}" {{ in_array($member->id, old('members', [])) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                    <span>{{ $member->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Abstrak</label>
                        <textarea name="abstract" rows="4" class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">{{ old('abstract') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">DOI</label>
                            <input type="text" name="doi" value="{{ old('doi') }}" placeholder="10.1000/182" class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">URL Eksternal</label>
                            <input type="url" name="paper_url" value="{{ old('paper_url') }}" placeholder="https://..." class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('admin.publications.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-sm font-medium hover:bg-gray-300">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-700">Simpan</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-admin-layout>