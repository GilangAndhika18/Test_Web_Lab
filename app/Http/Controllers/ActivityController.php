<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::latest('activity_date')->paginate(10);
        return view('admin.activities.index', compact('activities'));
    }

    public function create()
    {
        return view('admin.activities.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'summary'       => 'nullable|string|max:500',
            'content'       => 'required|string',
            'banner_image'  => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'activity_date' => 'required|date',
            'location'      => 'nullable|string|max:255',
        ]);

        $validated['slug'] = Str::slug($request->title) . '-' . Str::random(5);

        if ($request->hasFile('banner_image')) {
            $validated['banner_image'] = $request->file('banner_image')->store('activities', 'public');
        }

        Activity::create($validated);

        return redirect()->route('admin.activities.index')->with('success', 'Kegiatan berhasil ditambahkan!');
    }

    public function edit(Activity $activity)
    {
        return view('admin.activities.edit', compact('activity'));
    }

    public function update(Request $request, Activity $activity)
    {
        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'summary'       => 'nullable|string|max:500',
            'content'       => 'required|string',
            'banner_image'  => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'activity_date' => 'required|date',
            'location'      => 'nullable|string|max:255',
        ]);

        if ($request->title !== $activity->title) {
            $validated['slug'] = Str::slug($request->title) . '-' . Str::random(5);
        }

        if ($request->hasFile('banner_image')) {
            if ($activity->banner_image) {
                Storage::disk('public')->delete($activity->banner_image);
            }
            $validated['banner_image'] = $request->file('banner_image')->store('activities', 'public');
        }

        $activity->update($validated);

        return redirect()->route('admin.activities.index')->with('success', 'Kegiatan berhasil diperbarui!');
    }

    public function destroy(Activity $activity)
    {
        if ($activity->banner_image) {
            Storage::disk('public')->delete($activity->banner_image);
        }
        $activity->delete();

        return redirect()->route('admin.activities.index')->with('success', 'Kegiatan berhasil dihapus!');
    }
}
