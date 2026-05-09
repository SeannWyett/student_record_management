<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subjects extends Model
{
    protected $fillable = [
        'code',
        'name',
        'units',
    ];

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_subjects')
                    ->withTimestamps();
    }

    public function enrollments()
    {
        return $this->belongsToMany(Enrollment::class, 'enrollment_subjects', 'subject_id', 'enrollment_id')
                    ->withTimestamps();
    }
}

