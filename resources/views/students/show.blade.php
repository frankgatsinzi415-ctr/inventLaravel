@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>{{ $student->user->name }} - Student Details</h2>
    <div>
        <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="text-muted">Name</h6>
                <p class="h5 mb-3">{{ $student->user->name }}</p>

                <h6 class="text-muted">Email</h6>
                <p class="mb-3">{{ $student->user->email }}</p>

                <h6 class="text-muted">Roll Number</h6>
                <p class="mb-3">{{ $student->roll_number }}</p>

                <h6 class="text-muted">Semester</h6>
                <p class="mb-3">{{ $student->semester }}</p>

                <h6 class="text-muted">Branch</h6>
                <p>{{ $student->branch }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title">Permission Requests</h6>
            </div>
            <div class="card-body">
                @if($student->permissions->count() > 0)
                    <div class="list-group">
                        @foreach($student->permissions as $permission)
                            <a href="{{ route('permissions.show', $permission) }}" class="list-group-item list-group-item-action">
                                <div class="d-flex justify-content-between">
                                    <span>{{ $permission->staff->user->name }}</span>
                                    <span class="badge 
                                        @if($permission->status === 'pending') bg-warning
                                        @elseif($permission->status === 'approved') bg-success
                                        @else bg-danger
                                        @endif">
                                        {{ ucfirst($permission->status) }}
                                    </span>
                                </div>
                                <small class="text-muted">{{ $permission->requested_at?->format('Y-m-d H:i') }}</small>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center py-3">No permission requests yet</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
