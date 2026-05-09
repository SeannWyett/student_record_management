<?php

use App\Http\Controllers\ProfileController;
use App\Models\Student;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\EnrollmentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('students', StudentController::class)->except(['show', 'edit', 'update']);
    Route::get('/subjects/editgrade/{student}', [SubjectController::class, 'editGrade'])->name('subjects.editgrade');
    Route::get('/subjects/addsemester/{student}', [SubjectController::class, 'addSemester'])->name('subjects.addsemester');
    Route::resource('subjects', SubjectController::class);
    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
    Route::post('/students/{student}/enrollments', [EnrollmentController::class, 'store'])->name('enrollments.store');
    Route::patch('/enrollments/{enrollment}/grades', [EnrollmentController::class, 'updateGrades'])->name('enrollments.updategrades');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');
    Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
    Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');
    Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects.index');

});




require __DIR__.'/auth.php';
