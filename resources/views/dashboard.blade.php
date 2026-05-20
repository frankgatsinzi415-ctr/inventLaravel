@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h2 class="mb-4">Dashboard</h2>

<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title text-muted">Total Students</h6>
                <h2 class="card-text">{{ \App\Models\Student::count() }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title text-muted">Total Staff</h6>
                <h2 class="card-text">{{ \App\Models\StaffMember::count() }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title text-muted">Pending Permissions</h6>
                <h2 class="card-text">{{ \App\Models\Permission::where('status', 'pending')->count() }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title text-muted">Total Permissions</h6>
                <h2 class="card-text">{{ \App\Models\Permission::count() }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title">Recent Permissions</h6>
            </div>
            <div class="card-body">
                @php
                    $recentPermissions = \App\Models\Permission::with(['student.user', 'staff.user'])
                        ->orderBy('created_at', 'desc')
                        ->limit(5)
                        ->get();
                @endphp

                @if($recentPermissions->count() > 0)
                    <div class="list-group">
                        @foreach($recentPermissions as $permission)
                            <a href="{{ route('permissions.show', $permission) }}" class="list-group-item list-group-item-action">
                                <div class="d-flex justify-content-between">
                                    <span>{{ $permission->student->user->name }} - {{ $permission->staff->user->name }}</span>
                                    <span class="badge 
                                        @if($permission->status === 'pending') bg-warning
                                        @elseif($permission->status === 'approved') bg-success
                                        @else bg-danger
                                        @endif">
                                        {{ ucfirst($permission->status) }}
                                    </span>
                                </div>
                                <small class="text-muted">{{ $permission->created_at?->format('Y-m-d H:i') }}</small>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center py-3">No permissions yet</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title">Permission Status Summary</h6>
            </div>
            <div class="card-body">
                @php
                    $pending = \App\Models\Permission::where('status', 'pending')->count();
                    $approved = \App\Models\Permission::where('status', 'approved')->count();
                    $rejected = \App\Models\Permission::where('status', 'rejected')->count();
                @endphp

                <div class="mb-2">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Pending</span>
                        <span class="badge bg-warning">{{ $pending }}</span>
                    </div>
                </div>

                <div class="mb-2">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Approved</span>
                        <span class="badge bg-success">{{ $approved }}</span>
                    </div>
                </div>

                <div class="mb-2">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Rejected</span>
                        <span class="badge bg-danger">{{ $rejected }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
