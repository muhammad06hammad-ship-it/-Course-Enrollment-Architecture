@extends('layouts.app')
@section('title', 'Courses')
@section('content')

<div class="mb-4">
    <h2 class="fw-bold mb-1">All Courses</h2>
    <p class="text-muted">Har course ke enrolled students — Eager Loading se N+1 problem solve</p>
</div>

<div class="row g-4">
    @foreach($courses as $course)
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">

            {{-- Card Header: Course naam --}}
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h5 class="mb-1">{{ $course->name }}</h5>
                        <small class="opacity-75">{{ $course->code }}</small>
                    </div>
                    <span class="badge bg-light text-primary">{{ $course->credits }} cr</span>
                </div>
            </div>

            <div class="px-3 py-2 bg-light border-bottom">
                <small class="text-muted">👤 {{ $course->instructor }}</small>
            </div>

            {{-- List Group: Enrolled students --}}
            <ul class="list-group list-group-flush">
                @forelse($course->students as $student)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <a href="{{ route('students.show', $student->id) }}"
                               class="text-decoration-none fw-medium text-dark">
                                {{ $student->name }}
                            </a>
                            <br>
                            <small class="text-muted">{{ $student->roll_number }}</small>
                        </div>
                        <span class="badge bg-success">{{ $student->grade }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted text-center">Koi student enrolled nahi</li>
                @endforelse
            </ul>

            <div class="card-footer text-muted small">
                {{ $course->students->count() }} student(s) enrolled
            </div>

        </div>
    </div>
    @endforeach
</div>

@endsection
