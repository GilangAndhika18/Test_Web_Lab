<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $members = Member::with('position')
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                             ->orWhere('nip_nim', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.members.index', compact('members', 'search'));
    }

    public function create()
    {
        $positions = Position::orderBy('level', 'asc')->get();
        return view('admin.members.create', compact('positions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'position_id'         => 'nullable|exists:positions,id',
            'name'                => 'required|string|max:255',
            'nip_nim'             => 'nullable|string|max:50',
            'email'               => 'nullable|email|max:255',
            'avatar'              => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'bio'                 => 'nullable|string',
            'google_scholar_url'  => 'nullable|url',
            'scopus_url'          => 'nullable|url',
            'linkedin_url'        => 'nullable|url',
            'is_active'           => 'boolean',
        ]);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $validated['is_active'] = $request->has('is_active');

        Member::create($validated);

        return redirect()->route('admin.members.index')->with('success', 'Data member berhasil ditambahkan.');
    }

    public function edit(Member $member)
    {
        $positions = Position::orderBy('level', 'asc')->get();
        return view('admin.members.edit', compact('member', 'positions'));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'position_id'         => 'nullable|exists:positions,id',
            'name'                => 'required|string|max:255',
            'nip_nim'             => 'nullable|string|max:50',
            'email'               => 'nullable|email|max:255',
            'avatar'              => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'bio'                 => 'nullable|string',
            'google_scholar_url'  => 'nullable|url',
            'scopus_url'          => 'nullable|url',
            'linkedin_url'        => 'nullable|url',
            'is_active'           => 'boolean',
        ]);

        if ($request->hasFile('avatar')) {
            if ($member->avatar && Storage::disk('public')->exists($member->avatar)) {
                Storage::disk('public')->delete($member->avatar);
            }
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $validated['is_active'] = $request->has('is_active');

        $member->update($validated);

        return redirect()->route('admin.members.index')->with('success', 'Data member berhasil diperbarui.');
    }

    public function destroy(Member $member)
    {
        if ($member->avatar && Storage::disk('public')->exists($member->avatar)) {
            Storage::disk('public')->delete($member->avatar);
        }

        $member->delete();

        return redirect()->route('admin.members.index')->with('success', 'Data member berhasil dihapus.');
    }
}