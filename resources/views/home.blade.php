@extends('layouts.app')
@section('title', 'Home')
@section('content')

<div class="text-center py-5">
    <h1 class="display-4 fw-bold text-primary">Student Management Portal</h1>
    <p class="lead text-muted mt-2">Saare students aur courses ek jagah manage karo</p>
    <div class="mt-4">
        <a href="{{ route('students.index') }}" class="btn btn-primary btn-lg me-2">👥 View Students</a>
        <a href="{{ route('courses.index') }}" class="btn btn-outline-primary btn-lg">📚 View Courses</a>
    </div>
</div>

<div class="row g-4 mt-2">
    <div class="col-md-4">
        <div class="card text-center p-4">
            <h2 class="display-5 fw-bold text-primary">4</h2>
            <p class="text-muted mb-0">Total Students</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center p-4">
            <h2 class="display-5 fw-bold text-success">4</h2>
            <p class="text-muted mb-0">Active Courses</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center p-4">
            <h2 class="display-5 fw-bold text-warning">10</h2>
            <p class="text-muted mb-0">Total Enrollments</p>
        </div>
    </div>
</div>

@endsection
