<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use Illuminate\Http\Request;

class GuestPublicationController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $type   = $request->query('type');

        $publications = Publication::with(['members' => function ($query) {
                // Pastikan nama pivot table sesuai dengan skema Anda
                $query->orderBy('publication_authors.author_order', 'asc');
            }])
            ->when($type, function ($query, $type) {
                return $query->where('publication_type', $type);
            })
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('journal_or_conference_name', 'like', "%{$search}%")
                      ->orWhere('publication_year', 'like', "%{$search}%")
                      ->orWhere('doi', 'like', "%{$search}%")
                      ->orWhereHas('members', function ($m) use ($search) {
                          $m->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->latest('publication_year')
            ->paginate(10)
            ->withQueryString();

        return view('publication', compact('publications', 'search', 'type'));
    }
}