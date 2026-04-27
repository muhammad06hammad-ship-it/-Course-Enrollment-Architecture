@extends('layouts.app')
@section('title', 'All Students')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">All Students</h2>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-primary">
                <tr>
                    <th class="ps-4">Name</th>
                    <th>Roll No</th>
                    <th>Email</th>
                    <th>Grade</th>
                    <th>Courses</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                <tr>
                    <td class="ps-4 fw-medium">{{ $student->name }}</td>
                    <td>{{ $student->roll_number }}</td>
                    <td class="text-muted">{{ $student->email }}</td>
                    <td><span class="badge bg-success">{{ $student->grade }}</span></td>
                    <td><span class="badge bg-secondary">{{ $student->courses->count() }}</span></td>
                    <td>
                        <a href="{{ route('students.show', $student->id) }}"
                           class="btn btn-sm btn-outline-primary">View Profile</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
