@extends('layouts.app')

@section('title', 'Edit Staff Member')

@section('content')
<h2 class="mb-4">Edit Staff Member</h2>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('staff.update', $staffMember) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="user_id" class="form-label">User</label>
                <select name="user_id" id="user_id" class="form-control @error('user_id') is-invalid @enderror" required>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" @selected($staffMember->user_id == $user->id)>{{ $user->name }}</option>
                    @endforeach
                </select>
                @error('user_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="department" class="form-label">Department</label>
                <input type="text" name="department" id="department" class="form-control @error('department') is-invalid @enderror" value="{{ $staffMember->department }}" required>
                @error('department')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="role" class="form-label">Role</label>
                <input type="text" name="role" id="role" class="form-control @error('role') is-invalid @enderror" value="{{ $staffMember->role }}" required>
                @error('role')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update Staff Member</button>
                <a href="{{ route('staff.show', $staffMember) }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
