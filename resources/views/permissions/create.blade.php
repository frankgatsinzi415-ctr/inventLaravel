@extends('layouts.app')

@section('title', 'Create Permission')

@section('content')
<h2 class="mb-4">Create Permission Request</h2>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('permissions.store') }}">
            @csrf

            <div class="mb-3">
                <label for="student_id" class="form-label">Student</label>
                <select name="student_id" id="student_id" class="form-control @error('student_id') is-invalid @enderror" required>
                    <option value="">-- Select Student --</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}" @selected(old('student_id') == $student->id)>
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
                    <option value="">-- Select Staff Member --</option>
                    @foreach($staffMembers as $staff)
                        <option value="{{ $staff->id }}" @selected(old('staff_id') == $staff->id)>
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
                <textarea name="reason" id="reason" class="form-control @error('reason') is-invalid @enderror" rows="4" required>{{ old('reason') }}</textarea>
                @error('reason')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Create Permission</button>
                <a href="{{ route('permissions.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
