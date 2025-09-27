<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = [
        'name',
        'email',
        'gender',
        'track_id',
    ];

    public function track(){
        return $this->belongsTo(Track::class);
    }

    public function courses(){
        return $this->belongsToMany(Course::class);
    }
}
