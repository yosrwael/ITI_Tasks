<?php

namespace App\Http\Controllers\API;

use Error;
use App\Models\Student;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $students = Student::all();
            return response()->json([
                "message" => "Students Data returned Successfully",
                'data' => $students
            ]);
        } catch (Error $e) {
            return response()->json([
                "message" => "No students",
                'error' => $e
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
            'name' => 'required|min:3',
            'email' => 'unique:students,email,',
            'gender' => 'required',
            'track_id' => 'nullable|exists:tracks,id',
        ]);
        $student = Student::create($data);
        return response()->json([
            "message" => "student created successfully",
            'data' => $student
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        return response()->json([
            "id" => $student->id,
            "name" => $student->name,
            "track" => optional($student->track)->name,
            "courses" => $student->courses->map(function ($course) {
                return [
                    "course" => $course->name,
                    "grade" => $course->grade
                ];
            })
        ]);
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
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'gender' => 'nullable|string|in:male,female',
            'track_id' => 'nullable|integer|exists:tracks,id',
        ]);

        $student->update($validated);

        return response()->json([
            "message" => "Data updated successfully",
            "student" => $student
        ]);
    }




    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();
        return response()->json([
            "message" => "Student delete successfully",
            'deleted_student' => $student
        ]);
    }
}
