<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = ['course_id', 'title', 'video_path', 'duration_seconds', 'sort_order'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
