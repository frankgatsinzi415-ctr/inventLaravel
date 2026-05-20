@extends('layouts.app')

@section('title', 'Edit Permission')

@section('content')
<h2 class="mb-4">Edit Permission</h2>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('permissions.update', $permission) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="student_id" class="form-label">Student</label>
                <select name="student_id" id="student_id" class="form-control @error('student_id') is-invalid @enderror" required>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}" @selected($permission->student_id == $student->id)>
                            {{ $student->user->name }} ({{ $student->roll_number }})
                        </option>
                    @endforeach
                </select>
                @error('student_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="staff_id" class="form-label">Staff Member</label>
                <select name="staff_id" id="staff_id" class="form-control @error('staff_id') is-invalid @enderror" required>
                    @foreach($staffMembers as $staff)
                        <option value="{{ $staff->id }}" @selected($permission->staff_id == $staff->id)>
                            {{ $staff->user->name }} ({{ $staff->department }})
                        </option>
                    @endforeach
                </select>
                @error('staff_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="reason" class="form-label">Reason</label>
                <textarea name="reason" id="reason" class="form-control @error('reason') is-invalid @enderror" rows="4" required>{{ $permission->reason }}</textarea>
                @error('reason')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                    <option value="pending" @selected($permission->status === 'pending')>Pending</option>
                    <option value="approved" @selected($permission->status === 'approved')>Approved</option>
                    <option value="rejected" @selected($permission->status === 'rejected')>Rejected</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="approval_notes" class="form-label">Approval Notes</label>
                <textarea name="approval_notes" id="approval_notes" class="form-control @error('approval_notes') is-invalid @enderror" rows="3">{{ $permission->approval_notes }}</textarea>
                @error('approval_notes')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update Permission</button>
                <a href="{{ route('permissions.show', $permission) }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
