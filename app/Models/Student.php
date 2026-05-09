<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'student_id',
        'gender',
        'date_of_birth',
        'address',
        'phone',
        'email',
        'courses_id',
        'year_level',
        'status',
        'guardian_name',
        'guardian_phone',
        'profile_picture',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function updateRequests()
    {
        return $this->hasMany(UpdateRequest::class);
    }
    
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
    
    public function course()
    {
        return $this->belongsTo(Course::class, 'courses_id');
    }
}
