<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseInquiry extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'school_name',
        'course_id',
        'course_title',
        'status',
        'notes',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
