<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Subjects;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index() {

        $totalStudents = Student::count();

        $totalSubjects = Subjects::count();



        $totalCourse = Enrollment::select(
            'course_id', 
            DB::raw('count(*) as total_students')
            )
            ->groupBy('course_id')
            ->with('course')
            ->get();


        return view('admin.dashboard', compact('totalStudents', 'totalSubjects', 'totalCourse'));
    }
}
