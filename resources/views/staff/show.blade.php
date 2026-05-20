@extends('layouts.app')

@section('title', 'Staff Member Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>{{ $staffMember->user->name }} - Staff Details</h2>
    <div>
        <a href="{{ route('staff.edit', $staffMember) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('staff.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="text-muted">Name</h6>
                <p class="h5 mb-3">{{ $staffMember->user->name }}</p>

                <h6 class="text-muted">Email</h6>
                <p class="mb-3">{{ $staffMember->user->email }}</p>

                <h6 class="text-muted">Department</h6>
                <p class="mb-3">{{ $staffMember->department }}</p>

                <h6 class="text-muted">Role</h6>
                <p>{{ $staffMember->role }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title">Permission Requests</h6>
            </div>
            <div class="card-body">
                @if($staffMember->permissions->count() > 0)
                    <div class="list-group">
                        @foreach($staffMember->permissions as $permission)
                            <a href="{{ route('permissions.show', $permission) }}" class="list-group-item list-group-item-action">
                                <div class="d-flex justify-content-between">
                                    <span>{{ $permission->student->user->name }}</span>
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
