<?php

namespace App\Observers;

use App\Models\Student;
use App\Models\Enrollment;
use App\Models\Subjects;
use App\Models\Course;

class StudentObserver
{
    /**
     * Handle the Student "created" event.
     */
    public function created(Student $student): void
    {

        \Log::info('StudentObserver: created() triggered', [
            'student_id' => $student->id,
            'courses_id' => $student->courses_id
        ]);

        // If course_id is null, skip enrollment creation
        if (!$student->courses_id) {
            \Log::info('StudentObserver: courses_id is null, skipping enrollment creation');
            return;
        }

        \Log::info('StudentObserver: Creating enrollment for new student', [
            'student_id' => $student->id,
            'courses_id' => $student->courses_id
        ]);

        // Create enrollment
        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $student->courses_id,
            'year_level' => $student->year_level ?? 1,
            'school_year' => now()->year,
            'semester' => '1st Semester',
        ]);

        \Log::info('StudentObserver: Enrollment created', [
            'enrollment_id' => $enrollment->id,
            'student_id' => $student->id
        ]);

        // Get course subjects
        $course = Course::with(['subjects' => function ($query) use ($student, $enrollment) {
            $query->wherePivot('semester', $enrollment->semester)
                  ->wherePivot('year_level', $student->year_level);
        }])->find($student->courses_id);

        if ($course) {
            \Log::info('StudentObserver: Attaching subjects', [
                'course_id' => $course->id,
                'subject_count' => $course->subjects->count(),
                'year_level' => $student->year_level,
                'semester' => $enrollment->semester
            ]);

            foreach ($course->subjects as $subject) {
                $enrollment->subjects()->attach($subject->id, [
                    'remarks' => 'Pending',
                    'grade' => null,
                ]);
            }

            \Log::info('StudentObserver: Subjects attached successfully');
        } else {
            \Log::info('StudentObserver: No course found with ID: ' . $student->courses_id);
        }
    }

    /**
     * Handle the Student "updated" event.
     */
    public function updated(Student $student)
    {
        // \Log::info('StudentObserver: updated() triggered', [
        //     'student_id' => $student->id,
        //     'courses_id_changed' => $student->wasChanged('courses_id'),
        //     'old_courses_id' => $student->getOriginal('courses_id'),
        //     'new_courses_id' => $student->courses_id
        // ]);

        // // Check if course_id was newly assigned or changed
        // if ($student->wasChanged('courses_id') && $student->courses_id) {

        //     \Log::info('StudentObserver: Creating enrollment for course change', [
        //         'student_id' => $student->id,
        //         'courses_id' => $student->courses_id
        //     ]);

        //     // Create enrollment
        //     $enrollment = Enrollment::create([
        //         'student_id' => $student->id,
        //         'course_id' => $student->courses_id,
        //         'school_year' => now()->year,
        //         'semester' => '1st Semester',
        //     ]);

        //     \Log::info('StudentObserver: Enrollment created', [
        //         'enrollment_id' => $enrollment->id,
        //         'student_id' => $student->id
        //     ]);

        //     // Get course subjects
        //     $course = Course::with('subjects')->find($student->courses_id);

        //     if ($course) {
        //         \Log::info('StudentObserver: Attaching subjects', [
        //             'course_id' => $course->id,
        //             'subject_count' => $course->subjects->count()
        //         ]);

        //         foreach ($course->subjects as $subject) {
        //             $enrollment->subjects()->attach($subject->id, [
        //                 'remarks' => 'Pending',
        //                 'grade' => null,
        //             ]);
        //         }

        //         \Log::info('StudentObserver: Subjects attached successfully');
        //     } else {
        //         \Log::info('StudentObserver: No course found with ID: ' . $student->courses_id);
        //     }
        // } else {
        //     \Log::info('StudentObserver: No course change detected or courses_id is null');
        // }
    }

    /**
     * Handle the Student "deleted" event.
     */
    public function deleted(Student $student): void
    {
        //
    }

    /**
     * Handle the Student "restored" event.
     */
    public function restored(Student $student): void
    {
        //
    }

    /**
     * Handle the Student "force deleted" event.
     */
    public function forceDeleted(Student $student): void
    {
        //
    }
}
