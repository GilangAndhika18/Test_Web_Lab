<?php

namespace App\Http\Controllers;

use App\Models\Activity;

class ActivityPublicController extends Controller
{
    public function index()
    {
        $activities = Activity::latest('activity_date')->paginate(9);
        return view('activities.index', compact('activities'));
    }

    public function home()
    {
        $activities = Activity::latest('activity_date')->take(3)->get();
        return view('welcome', compact('activities'));
    }
    
    public function show($slug)
    {
        $activity = Activity::where('slug', $slug)->firstOrFail();
        $recentActivities = Activity::where('id', '!=', $activity->id)
            ->latest('activity_date')
            ->take(3)
            ->get();

        return view('activities.show', compact('activity', 'recentActivities'));
    }
}