@extends('layouts.app')
@section('title', $student->name)
@section('content')

<a href="{{ route('students.index') }}" class="btn btn-outline-secondary mb-4">← Back</a>

<div class="card mx-auto" style="max-width:580px;">
    <div class="card-header bg-primary text-white text-center py-4">
        <div class="bg-white text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3 fw-bold"
             style="width:65px;height:65px;font-size:24px;">
            {{ strtoupper(substr($student->name, 0, 1)) }}
        </div>
        <h4 class="mb-1">{{ $student->name }}</h4>
        <small class="opacity-75">{{ $student->roll_number }}</small>
    </div>
    <div class="card-body p-4">
        <table class="table table-borderless mb-0">
            <tr><td class="text-muted">Email</td><td>{{ $student->email }}</td></tr>
            <tr><td class="text-muted">Grade</td><td><span class="badge bg-success fs-6">{{ $student->grade }}</span></td></tr>
        </table>
        <hr>
        <h6 class="fw-bold mb-3">Enrolled Courses</h6>
        @forelse($student->courses as $course)
            <div class="d-flex justify-content-between align-items-center border rounded p-3 mb-2">
                <div>
                    <span class="fw-medium">{{ $course->name }}</span>
                    <small class="text-muted ms-2">{{ $course->code }}</small>
                </div>
                <span class="badge bg-primary">{{ $course->credits }} cr</span>
            </div>
        @empty
            <p class="text-muted">Kisi course mein enrolled nahi.</p>
        @endforelse
    </div>
</div>

@endsection
