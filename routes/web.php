<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;

// Homepage
Route::get('/', function () {
    return view('home');
})->name('home');

// Students list
Route::get('/students', [StudentController::class, 'index'])
    ->name('students.index');

// Student profile (dynamic ID)
Route::get('/students/{id}', [StudentController::class, 'show'])
    ->name('students.show');

// Courses with enrolled students
Route::get('/courses', [CourseController::class, 'index'])
    ->name('courses.index');
