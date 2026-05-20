<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Student;
use App\Models\StaffMember;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function index()
    {
        $permissions = Permission::with(['student.user', 'staff.user'])->paginate(10);
        return view('permissions.index', compact('permissions'));
    }

    public function create()
    {
        $students = Student::with('user')->get();
        $staffMembers = StaffMember::with('user')->get();
        return view('permissions.create', compact('students', 'staffMembers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'staff_id' => 'required|exists:staff_members,id',
            'reason' => 'required|string',
        ]);

        $validated['requested_at'] = now();
        Permission::create($validated);

        return redirect()->route('permissions.index')->with('success', 'Permission request created successfully');
    }

    public function show(Permission $permission)
    {
        $permission->load(['student.user', 'staff.user']);
        return view('permissions.show', compact('permission'));
    }

    public function edit(Permission $permission)
    {
        $permission->load(['student', 'staff']);
        $students = Student::with('user')->get();
        $staffMembers = StaffMember::with('user')->get();
        return view('permissions.edit', compact('permission', 'students', 'staffMembers'));
    }

    public function update(Request $request, Permission $permission)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'staff_id' => 'required|exists:staff_members,id',
            'reason' => 'required|string',
            'status' => 'required|in:pending,approved,rejected',
            'approval_notes' => 'nullable|string',
        ]);

        if ($request->status !== $permission->status && in_array($request->status, ['approved', 'rejected'])) {
            $validated['approved_at'] = now();
        }

        $permission->update($validated);

        return redirect()->route('permissions.show', $permission)->with('success', 'Permission updated successfully');
    }

    public function destroy(Permission $permission)
    {
        $permission->delete();
        return redirect()->route('permissions.index')->with('success', 'Permission deleted successfully');
    }

    public function approve(Permission $permission)
    {
        $permission->update([
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Permission approved successfully');
    }

    public function reject(Request $request, Permission $permission)
    {
        $validated = $request->validate([
            'approval_notes' => 'nullable|string',
        ]);

        $permission->update([
            'status' => 'rejected',
            'approved_at' => now(),
            'approval_notes' => $validated['approval_notes'] ?? null,
        ]);

        return back()->with('success', 'Permission rejected successfully');
    }
}

