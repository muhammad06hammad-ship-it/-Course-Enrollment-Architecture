<?php

namespace App\Http\Controllers;

use App\Models\Course;

class CourseController extends Controller
{
    public function index()
    {
        // Eager Loading — sirf 2 queries total, N+1 problem solve
        $courses = Course::with('students')->get();
        return view('courses.index', compact('courses'));
    }
}
