<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['title', 'description', 'details', 'duration_hours', 'trainer_id', 'image_path'];

    public function trainer()
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }

    public function videos()
    {
        return $this->hasMany(Video::class)->orderBy('sort_order', 'asc');
    }

    public function quiz()
    {
        return $this->hasOne(Quiz::class);
    }

    public function schools()
    {
        return $this->belongsToMany(School::class, 'school_course');
    }

    public function assignedUsers()
    {
        return $this->belongsToMany(User::class, 'course_user');
    }

    public function progress()
    {
        return $this->hasMany(CourseProgress::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }
}
