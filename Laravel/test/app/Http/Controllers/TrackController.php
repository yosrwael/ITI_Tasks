<?php

namespace App\Http\Controllers;

use App\Models\Track;
use App\Models\Course;
use Illuminate\Http\Request;

class TrackController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
    {
        $tracks = Track::paginate(10);
        return view('tracks.index', compact('tracks'));
    }

    /**
     * Show the form for creating a new resource.
     */
     public function create()
    {
        $courses = Course::all();
        return view('tracks.create', compact('courses')); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = request()->validate([
            'name'=>'required|string',
            'description'=>'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif',
            'course_id'=>'required'
        ]);
        $track=Track::create($data);
        $track->addMediaFromRequest('image')->toMediaCollection('images');
        return to_route('tracks.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $track = Track::findOrFail($id);
        return view('tracks.show', compact('track'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $track = Track::findOrFail($id);
        return view('tracks.edit', compact('track'));
    }

    /**
     * Update the specified resource in storage.
     */
    
    public function update(Request $request, string $id)
    {
       $track = Track::findOrFail($id);
        $data = $request->only(['name', 'description']);
        $track->update($data);

        if ($request->hasFile('image')) {
            $track->clearMediaCollection('images');
            $track->addMediaFromRequest('image')->toMediaCollection('images');
        }

        return to_route('tracks.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $track = Track::findOrFail($id);
        $track->delete();
        return to_route('tracks.index');
    }
}
