<?php

namespace App\Http\Controllers\API;

use Error;
use App\Models\Track;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TrackController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $tracks = Track::with('courses')->get();
            return response()->json([
                "message" => "Tracks Data returned Successfully",
                'data' => $tracks
            ]);
        } catch (Error $e) {
            return response()->json([
                "message" => "No tracks",
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|min:3|unique:tracks,name',
            'description' => 'string'
        ]);
        $track = Track::create($data);
        return response()->json([
            "message" => "Track created successfully",
            'data' => $track
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Track $track)
    {
        try {
            $track->load('courses');
            return response()->json([
                "message" => "Track data",
                'data' => [
                    "id" => $track->id,
                    "name" => $track->name,
                    "courses" => $track->courses->pluck('name')
                ]
            ]);
        } catch (Error $e) {
            return response()->json([
                "message" => "Not Found",
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Track $track)
    {
        $data = $request->validate([
            'name' => 'sometimes|required|min:3|unique:tracks,name,' . $track->id,
            'description' => 'sometimes|string',
            'image' => 'sometimes|url'
        ]);

        $track->update($data);

        return response()->json([
            "message" => "Track updated successfully",
            'data' => $track->fresh()
        ]);
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Track $track)
    {
        $track->delete();
        return response()->json([
            "message" => "Track deleted successfully",
            'data' => $track
        ]);
    }
}
