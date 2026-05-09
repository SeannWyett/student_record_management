<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'name',
    ];

    public function subjects()
    {
        return $this->belongsToMany(Subjects::class, 'course_subjects')->withPivot('semester', 'year_level')
                    ->withTimestamps();
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }


    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
}
