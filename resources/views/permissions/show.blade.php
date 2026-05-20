@extends('layouts.app')

@section('title', 'Permission Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Permission Details</h2>
    <div>
        <a href="{{ route('permissions.edit', $permission) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('permissions.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Student</h6>
                        <p class="h5">{{ $permission->student->user->name }}</p>
                        <small class="text-muted">Roll: {{ $permission->student->roll_number }}</small>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Staff Member</h6>
                        <p class="h5">{{ $permission->staff->user->name }}</p>
                        <small class="text-muted">{{ $permission->staff->department }}</small>
                    </div>
                </div>

                <hr>

                <div class="mb-3">
                    <h6 class="text-muted">Status</h6>
                    <span class="badge 
                        @if($permission->status === 'pending') bg-warning
                        @elseif($permission->status === 'approved') bg-success
                        @else bg-danger
                        @endif">
                        {{ ucfirst($permission->status) }}
                    </span>
                </div>

                <div class="mb-3">
                    <h6 class="text-muted">Reason</h6>
                    <p>{{ $permission->reason ?? 'N/A' }}</p>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-muted">Requested At</h6>
                        <p>{{ $permission->requested_at?->format('Y-m-d H:i') ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Approved At</h6>
                        <p>{{ $permission->approved_at?->format('Y-m-d H:i') ?? 'N/A' }}</p>
                    </div>
                </div>

                @if($permission->approval_notes)
                    <div class="mb-3">
                        <h6 class="text-muted">Approval Notes</h6>
                        <p>{{ $permission->approval_notes }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if($permission->status === 'pending')
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title">Actions</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('permissions.approve', $permission) }}" class="mb-2">
                        @csrf
                        <button type="submit" class="btn btn-success w-100">Approve</button>
                    </form>

                    <button type="button" class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#rejectModal">
                        Reject
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reject Permission</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('permissions.reject', $permission) }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="approval_notes" class="form-label">Rejection Reason</label>
                        <textarea name="approval_notes" id="approval_notes" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
