@extends('layouts.app')

@section('title', 'Permissions')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Permissions</h2>
    <a href="{{ route('permissions.create') }}" class="btn btn-primary">Create Permission</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Student</th>
                    <th>Staff Member</th>
                    <th>Status</th>
                    <th>Requested At</th>
                    <th>Approved At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($permissions as $permission)
                    <tr>
                        <td>{{ $permission->student->user->name ?? 'N/A' }}</td>
                        <td>{{ $permission->staff->user->name ?? 'N/A' }}</td>
                        <td>
                            <span class="badge 
                                @if($permission->status === 'pending') bg-warning
                                @elseif($permission->status === 'approved') bg-success
                                @else bg-danger
                                @endif">
                                {{ ucfirst($permission->status) }}
                            </span>
                        </td>
                        <td>{{ $permission->requested_at?->format('Y-m-d H:i') ?? 'N/A' }}</td>
                        <td>{{ $permission->approved_at?->format('Y-m-d H:i') ?? 'N/A' }}</td>
                        <td>
                            <a href="{{ route('permissions.show', $permission) }}" class="btn btn-sm btn-info">View</a>
                            <a href="{{ route('permissions.edit', $permission) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('permissions.destroy', $permission) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No permissions found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-center mt-4">
    {{ $permissions->links() }}
</div>
@endsection
