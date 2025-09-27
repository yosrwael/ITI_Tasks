<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Track extends Model implements HasMedia
{
    use InteractsWithMedia , HasFactory;
    use SoftDeletes;
    protected $fillable = ['name','description','image'];

    public function students(){
        return $this->hasMany(Student::class);
    }

    public function courses(){
        return $this->belongsToMany(Course::class);
    }

}
