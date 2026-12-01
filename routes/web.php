
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;

Route::get('/', function () {
    return view('welcome');
});

// ===============================
// STUDENT CRUD ROUTES
// ===============================

// Display all students
Route::get('/students', [StudentController::class, 'index'])
    ->name('students.index');

// Show create student form
Route::get('/students/create', [StudentController::class, 'create'])
    ->name('students.create');

// Save new student
Route::post('/students', [StudentController::class, 'store'])
    ->name('students.store');

// Show individual student details
Route::get('/students/{student}', [StudentController::class, 'show'])
    ->name('students.show');

// Show edit student form
Route::get('/students/{student}/edit', [StudentController::class, 'edit'])
    ->name('students.edit');

// Update student
Route::put('/students/{student}', [StudentController::class, 'update'])
    ->name('students.update');

// Delete student
Route::delete('/students/{student}', [StudentController::class, 'destroy'])
    ->name('students.destroy');


// ===============================
// COURSE CRUD ROUTES
// ===============================

// Display all courses
Route::get('/courses', [CourseController::class, 'index'])
    ->name('courses.index');

// Show create course form
Route::get('/courses/create', [CourseController::class, 'create'])
    ->name('courses.create');

// Save new course
Route::post('/courses', [CourseController::class, 'store'])
    ->name('courses.store');

// Show individual course details
Route::get('/courses/{course}', [CourseController::class, 'show'])
    ->name('courses.show');

// Show edit course form
Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])
    ->name('courses.edit');

// Update course
Route::put('/courses/{course}', [CourseController::class, 'update'])
    ->name('courses.update');

// Delete course
Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
    ->name('courses.destroy');
