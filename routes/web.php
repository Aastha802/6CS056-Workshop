
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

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
