<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $fillable = [
        'student_id',
        'course_id',
        'grade',
        'semester',
        'year_level',
        'school_year',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function subjects()
    {
        return $this->belongsToMany(Subjects::class, 'enrollment_subjects', 'enrollment_id', 'subject_id')
                    ->withPivot('grade', 'remarks')
                    ->withTimestamps();
    }
}
