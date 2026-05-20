@extends('layouts.app')

@section('title', 'Staff Members')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Staff Members</h2>
    <a href="{{ route('staff.create') }}" class="btn btn-primary">Add Staff Member</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Department</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($staffMembers as $staff)
                    <tr>
                        <td>{{ $staff->user->name }}</td>
                        <td>{{ $staff->department }}</td>
                        <td>{{ $staff->role }}</td>
                        <td>
                            <a href="{{ route('staff.show', $staff) }}" class="btn btn-sm btn-info">View</a>
                            <a href="{{ route('staff.edit', $staff) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('staff.destroy', $staff) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">No staff members found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-center mt-4">
    {{ $staffMembers->links() }}
</div>
@endsection
