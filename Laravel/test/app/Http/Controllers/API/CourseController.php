<?php

namespace App\Http\Controllers\API;

use Error;
use App\Models\Course;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $courses = Course::with('tracks')->get();
            return response()->json([
                "message" => "Courses Data returned Successfully",
                'data' => $courses
            ]);
        } catch (Error $e) {
            return response()->json([
                "message" => "No courses",
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|min:3|unique:courses,name',
            'description' => 'nullable|string',
            'grade' => 'nullable|string',
            'image' => 'required',
            'track_ids' => 'required|array',
            'track_ids.*' => 'exists:tracks,id'
        ]);

        $course = Course::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'grade' => $data['grade'] ?? null,
            'image' => $data['image'] ?? null,
        ]);

        $course->tracks()->attach($data['track_ids']);
        $course->load('tracks');

        return response()->json([
            "message" => "Course created successfully",
            'data' => $course
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        try {
            $course->load('tracks');
            return response()->json([
                "message" => "Course data",
                'data' => [
                    "id" => $course->id,
                    "name" => $course->name,
                    "tracks" => $course->tracks->pluck('name')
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
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {
        $data = $request->validate([
            'name' => 'sometimes|required|min:3|unique:courses,name,' . $course->id,
            'description' => 'sometimes|string',
            'grade' => 'sometimes|string',
            'image' => 'sometimes',
            'track_ids' => 'sometimes|array',
            'track_ids.*' => 'exists:tracks,id'
        ]);

        $course->update($data);

        if (isset($data['track_ids'])) {
            $course->tracks()->sync($data['track_ids']);
        }

        $course->load('tracks');

        return response()->json([
            "message" => "Course updated successfully",
            'data' => $course
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        $course->delete();
        return response()->json([
            "message" => "Course deleted successfully",
            'data' => $course
        ]);
    }
}
