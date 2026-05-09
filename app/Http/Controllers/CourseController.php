<?php

namespace App\Http\Controllers;

use App\Models\Course;

class CourseController extends Controller
{
    /**
     * Display a listing of all courses.
     */
    public function index()
    {
        $courses = Course::all();
        return view('courses.index', compact('courses'));
    }

    /**
     * Display the specified course.
     * TODO: Connect to backend to show course details and related subjects/students.
     */
    public function show(Course $course)
    {
        $course->load('subjects');

        return view('courses.show', compact('course'));
    }

    public function create()
    {
        
    }
}
