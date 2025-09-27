<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Course extends Model implements HasMedia
{
    use InteractsWithMedia, HasFactory, SoftDeletes;

    protected $fillable = ['name', 'description', 'grade', 'image', 'track_id'];

    public function students(){
        return $this->belongsToMany(Student::class)->withPivot('grade');
    }

    public function tracks(){
        return $this->belongsToMany(Track::class);
    }
}
