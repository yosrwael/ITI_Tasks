<?php

namespace Database\Seeders;

use App\Models\Track;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TrackSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Track::factory()->count(30)->create();

        $tracks = Track::all();

        foreach ($tracks as $track) {
            $courses = Course::inRandomOrder()->take(rand(2, 5))->pluck('id');
            $track->courses()->attach($courses);
        }
    }
}
