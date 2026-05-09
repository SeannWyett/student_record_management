<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UpdateRequest extends Model
{
    protected $fillable = [
        'student_id',
        'user_id',
        'requested_changes',
        'status',
        'approved_at',
    ];

    protected $casts = [
        'requested_changes' => 'array',
        'approved_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
