<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Student::factory()->count(30)->create();

        $students = Student::all();

        foreach ($students as $student) {
            $courses = Course::inRandomOrder()->take(rand(1, 3))->pluck('id');
            $student->courses()->attach($courses);
        }
    }
}
