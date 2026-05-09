<?php

namespace App\Http\Controllers;

use App\Models\Subjects;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $studentId = null;
        $student = null;

        // If user is admin and student_id is provided, show that student's grades
        if ($user->role === 'admin' && $request->has('student_id')) {
            $studentId = $request->query('student_id');
            $student = Student::findOrFail($studentId);
        } 
        // If user is student, show their own grades
        elseif ($user->role === 'user') {
            $student = Student::where('user_id', $user->id)->firstOrFail();
            $studentId = $student->id;
        }

        // Get enrollments with subjects and grades
        if ($studentId) {
            $enrollments = Enrollment::where('student_id', $studentId)
                ->with('subjects')
                ->get();

            $semesterGroups = $enrollments->flatMap(function ($enrollment) {
                return $enrollment->subjects->map(function ($subject) use ($enrollment) {
                    return (object) [
                        'subject' => $subject,
                        'grade' => $subject->pivot->grade,
                        'remarks' => $subject->pivot->remarks ?? 'Pending',
                        'semester' => $enrollment->semester ?: 'Unknown Semester',
                        'school_year' => $enrollment->school_year ?: 'Unknown School Year',
                        'year_level' => $enrollment->year_level !== null ? $enrollment->year_level : 'Unknown',
                    ];
                });
            })->groupBy(function ($row) {
                return $row->semester . ' S.Y. ' . $row->school_year;
            });
        } else {
            $enrollments = collect();
            $semesterGroups = collect();
        }

        return view('subjects.index', compact('enrollments', 'student', 'user', 'semesterGroups'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('subjects.create');
    }

    /**
     * Show the form for editing grades for the selected student.
     */
    public function editGrade(Student $student)
    {
        // Load student with course and enrollments
        $student->load(['course.subjects', 'enrollments.subjects']);

        $enrollments = $student->enrollments;

        // Find enrollment with subjects, or the first one if none have subjects
        $enrollment = $enrollments->first(function ($enrollment) {
            return $enrollment->subjects->isNotEmpty();
        }) ?? $enrollments->first();

        // Debug logging
        \Log::info('EditGrade Debug', [
            'student_id' => $student->id,
            'student_course_id' => $student->courses_id,
            'enrollments_count' => $enrollments->count(),
            'selected_enrollment_id' => $enrollment ? $enrollment->id : null,
            'enrollment_subjects_count' => $enrollment ? $enrollment->subjects->count() : 0,
            'course_subjects_count' => $student->course ? $student->course->subjects->count() : 0,
        ]);

        // Force reload subjects relationship if enrollment exists
        if ($enrollment) {
            $enrollment->load('subjects');
        }

        // If enrollment exists but has no subjects, try to attach course subjects
        if ($enrollment && $enrollment->subjects->isEmpty() && $student->course && $student->course->subjects->isNotEmpty()) {
            $subjectIds = $student->course->subjects->pluck('id')->toArray();
            $syncData = array_fill_keys($subjectIds, ['grade' => null, 'remarks' => 'Pending']);
            $enrollment->subjects()->syncWithoutDetaching($syncData);
            $enrollment->load('subjects');
        }

        // If still no enrollment, create one
        if (! $enrollment && $student->course) {
            $enrollment = Enrollment::create([
                'student_id' => $student->id,
                'course_id' => $student->course->id,
            ]);

            $subjectIds = $student->course->subjects->pluck('id')->toArray();
            if (! empty($subjectIds)) {
                $syncData = array_fill_keys($subjectIds, ['grade' => null, 'remarks' => 'Pending']);
                $enrollment->subjects()->sync($syncData);
                $enrollment->load('subjects');
            }
        }

        return view('subjects.editgrade', compact('student', 'enrollments', 'enrollment'));
    }

    /**
     * Show the add semester page for a student.
     */
    public function addSemester(Student $student)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Only administrators can add semester records.');
        }

        $student->load('course');

        return view('subjects.addsemester', compact('student'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'units' => 'nullable|numeric|min:0',
        ]);

        $courseId = $request->input('redirect_course');

        // Check if subject with same code or name already exists
        $existingSubject = Subjects::where('code', $validated['code'])
            ->orWhere('name', $validated['name'])
            ->first();

        if ($existingSubject) {
            // Subject exists, check if it's already attached to this course
            if ($courseId) {
                $course = \App\Models\Course::find($courseId);
                if ($course && $course->subjects()->where('subjects.id', $existingSubject->id)->exists()) {
                    return redirect()->back()->withErrors(['subject' => 'This subject is already assigned to this course.'])->withInput();
                }

                // Attach existing subject to course
                $course->subjects()->attach($existingSubject->id);
                return redirect()->route('courses.show', $courseId)->with('success', 'Existing subject added to course successfully.');
            }

            return redirect()->back()->withErrors(['subject' => 'A subject with this code or name already exists.'])->withInput();
        }

        // Create new subject
        $subject = Subjects::create($validated);

        // Attach to course if course_id provided
        if ($courseId) {
            $course = \App\Models\Course::find($courseId);
            if ($course) {
                $course->subjects()->attach($subject->id);
            }
        }

        if ($courseId) {
            return redirect()->route('courses.show', $courseId)->with('success', 'Subject created and added to course successfully.');
        }

        return redirect()->route('subjects.index')->with('success', 'Subject created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Subjects $subject)
    {
        return view('subjects.show', compact('subject'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Subjects $subject)
    {
        return view('subjects.edit', compact('subject'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Subjects $subject)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:255|unique:subjects,code,' . $subject->id,
            'name' => 'required|string|max:255',
            'units' => 'nullable|numeric|min:0',
        ]);

        $subject->update($validated);
        
        $courseId = $request->input('redirect_course');

        if ($courseId) {
            return redirect()->route('courses.show', $courseId)->with('success', 'Subject updated successfully.');
        }

        return redirect()->route('subjects.index')->with('success', 'Subject updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Subjects $subject)
    {
        $subject->delete();

        return redirect()->route('courses.show', $subject->course_id)->with('success', 'Subject deleted successfully.');
    }
}
