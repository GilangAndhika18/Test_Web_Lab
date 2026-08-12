<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\PublicationRequest;
use App\Models\Member;
use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PublicationController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $publications = Publication::with('members')
            ->when($search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                      ->orWhere('journal_name', 'like', "%{$search}%")
                      ->orWhere('publication_type', 'like', "%{$search}%")
                      ->orWhere('publication_year', 'like', "%{$search}%");
            })
            ->latest('publication_year')
            ->paginate(10)
            ->withQueryString();

        return view('admin.publications.index', compact('publications', 'search'));
    }

    public function create()
    {
        $members = Member::where('is_active', true)->orderBy('name')->get();
        return view('admin.publications.create', compact('members'));
    }

    public function store(PublicationRequest $request)
    {
        $data = $request->validated();

        // Simpan publikasi
        $publication = Publication::create($data);

        // Ambil array ID member yang dipilih
        if (!empty($data['members'])) {
            $syncData = [];
            foreach ($data['members'] as $index => $memberId) {
                // $index + 1 untuk urutan penulis: Penulis ke-1, Penulis ke-2, dst.
                $syncData[$memberId] = ['author_order' => $index + 1];
            }
            $publication->members()->sync($syncData);
        }

        return redirect()->route('admin.publications.index')
            ->with('success', 'Publikasi berhasil ditambahkan.');
    }

    public function edit(Publication $publication)
    {
        $members = Member::where('is_active', true)->orderBy('name')->get();
        $selectedMembers = $publication->members->pluck('id')->toArray();

        return view('admin.publications.edit', compact('publication', 'members', 'selectedMembers'));
    }

    public function update(PublicationRequest $request, Publication $publication)
    {
        $data = $request->validated();

        $publication->update($data);

        $syncData = [];
        if (!empty($data['members'])) {
            foreach ($data['members'] as $index => $memberId) {
                $syncData[$memberId] = ['author_order' => $index + 1];
            }
        }
        
        $publication->members()->sync($syncData);

        return redirect()->route('admin.publications.index')
            ->with('success', 'Data publikasi berhasil diperbarui.');
    }

    public function destroy(Publication $publication)
    {
        if ($publication->file_path && Storage::disk('public')->exists($publication->file_path)) {
            Storage::disk('public')->delete($publication->file_path);
        }

        $publication->delete();

        return redirect()->route('admin.publications.index')
            ->with('success', 'Publikasi berhasil dihapus.');
    }
}