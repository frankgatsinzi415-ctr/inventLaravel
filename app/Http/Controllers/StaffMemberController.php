<?php

namespace App\Http\Controllers;

use App\Models\StaffMember;
use App\Models\User;
use Illuminate\Http\Request;

class StaffMemberController extends Controller
{
    public function index()
    {
        $staffMembers = StaffMember::with('user')->paginate(10);
        return view('staff.index', compact('staffMembers'));
    }

    public function create()
    {
        $users = User::whereDoesntHave('staffMember')->get();
        return view('staff.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id|unique:staff_members',
            'department' => 'required|string',
            'role' => 'required|string',
        ]);

        StaffMember::create($validated);

        return redirect()->route('staff.index')->with('success', 'Staff member created successfully');
    }

    public function show(StaffMember $staffMember)
    {
        $staffMember->load('user', 'permissions');
        return view('staff.show', compact('staffMember'));
    }

    public function edit(StaffMember $staffMember)
    {
        $staffMember->load('user');
        $users = User::whereDoesntHave('staffMember')->orWhere('id', $staffMember->user_id)->get();
        return view('staff.edit', compact('staffMember', 'users'));
    }

    public function update(Request $request, StaffMember $staffMember)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id|unique:staff_members,user_id,' . $staffMember->id,
            'department' => 'required|string',
            'role' => 'required|string',
        ]);

        $staffMember->update($validated);

        return redirect()->route('staff.show', $staffMember)->with('success', 'Staff member updated successfully');
    }

    public function destroy(StaffMember $staffMember)
    {
        $staffMember->delete();
        return redirect()->route('staff.index')->with('success', 'Staff member deleted successfully');
    }
}
