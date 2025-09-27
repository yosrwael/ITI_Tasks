<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::paginate(10);
        return view('courses.index',compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('courses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data= request()->validate([
            'name'=>'required|string',
            'description'=>'required|string',
            'grade'=>'required|integer',
            'image' => 'image|mimes:jpg,jpeg,png,gif',
        ]);
        $course = Course::create($data);
        $course->addMediaFromRequest('image')->toMediaCollection('courses');
        return to_route('courses.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $course = Course::findOrFail($id);
        return view('courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $course = Course::findOrFail($id);
        return view('courses.edit', compact('course'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $course = Course::findOrFail($id);
        $data = $request->only(['name', 'description','grade']);
        $course->update($data);

        if ($request->hasFile('image')) {
            $course->clearMediaCollection('courses');
            $course->addMediaFromRequest('image')->toMediaCollection('courses');
        }

        return to_route('courses.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $course = Course::findOrFail($id);
        $course->delete();
        return to_route('courses.index');
    }
}
