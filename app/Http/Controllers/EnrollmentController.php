<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class EnrollmentController extends Controller
{
    /**
     * Store a new semester enrollment record.
     */
    public function store(Request $request, Student $student)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Only administrators can create semester records.');
        }

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'semester' => 'required|in:1st Semester,2nd Semester,Summer',
            'year_level' => 'required|integer|between:1,4',
            'school_year' => 'required|string|max:20',
        ]);

        if ($student->id != $validated['student_id']) {
            return redirect()->back()->withErrors(['student_id' => 'Student information does not match.']);
        }

        if ($student->courses_id != $validated['course_id']) {
            return redirect()->back()->withErrors(['course_id' => 'The selected course must match the student record.']);
        }

        $duplicate = Enrollment::where('student_id', $student->id)
            ->where('semester', $validated['semester'])
            ->where('year_level', $validated['year_level'])
            ->where('school_year', $validated['school_year'])
            ->exists();

        if ($duplicate) {
            return redirect()->back()->withErrors(['semester' => 'This semester enrollment already exists for the selected student.']);
        }

        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $validated['course_id'],
            'semester' => $validated['semester'],
            'year_level' => $validated['year_level'],
            'school_year' => $validated['school_year'],
        ]);

        $course = Course::find($validated['course_id']);
        $subjectIds = $course->subjects()
            ->wherePivot('semester', $validated['semester'])
            ->wherePivot('year_level', $validated['year_level'])
            ->pluck('subjects.id');

        if ($subjectIds->isNotEmpty()) {
            $attachData = $subjectIds->mapWithKeys(function ($id) {
                return [$id => ['grade' => null, 'remarks' => 'Pending']];
            })->toArray();

            $enrollment->subjects()->attach($attachData);
        }

        return redirect()->route('students.show', $student)->with('success', 'Semester enrollment record created successfully.');
    }

    /**
     * Update grades and remarks for an enrollment's subjects.
     */
    public function updateGrades(Request $request, Enrollment $enrollment)
    {
        // Check if user is admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Only administrators can update grades.');
        }

        // Validate that the student_id matches the enrollment's student
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'grades' => 'required|array',
            'grades.*.grade' => 'nullable|numeric|min:0|max:100',
            'grades.*.remarks' => 'nullable|in:Pending,Passed,Failed,Conditional',
        ]);

        // Verify the student_id matches the enrollment's student
        if ($request->student_id != $enrollment->student_id) {
            return redirect()->back()->withErrors(['student' => 'Invalid student for this enrollment.']);
        }

        // Update grades and remarks for each subject
        foreach ($request->grades as $subjectId => $gradeData) {
            if ($enrollment->subjects()->where('subjects.id', $subjectId)->exists()) {
                $enrollment->subjects()
                    ->updateExistingPivot($subjectId, [
                        'grade' => $gradeData['grade'] ?? null,
                        'remarks' => $gradeData['remarks'] ?? 'Pending',
                    ]);
            } else {
                $enrollment->subjects()->attach($subjectId, [
                    'grade' => $gradeData['grade'] ?? null,
                    'remarks' => $gradeData['remarks'] ?? 'Pending',
                ]);
            }
        }

        $student = Student::find($request->student_id);

        return redirect()->back()->with('success', 'Grades updated successfully for ' . $student->name);
    }
}
