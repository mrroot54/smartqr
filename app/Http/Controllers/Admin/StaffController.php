<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Counter;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    /**
     * Display a listing of the staff.
     */
    public function index()
    {
        // Staff list with counter details
        // Note: $counters variable remove kar diya gaya hai kyunki ab modal nahi hai
        $staffs = User::where('role', 'staff')->with('counter')->latest()->get();
        
        return view('admin.staff.index', compact('staffs'));
    }

    /**
     * Show the form for creating a new staff member.
     */
    public function create()
    {
        $counters = Counter::all(); // Fetch counters for dropdown
        return view('admin.staff.create', compact('counters'));
    }

    /**
     * Store a newly created staff member.
     */
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|string|email|max:255|unique:users',
            'password'   => 'required|string|min:6',
            'counter_id' => 'nullable|exists:counters,id',
        ]);

        // Create Staff in Database
        User::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'role'       => 'staff', // Default role
            'counter_id' => $request->counter_id,
        ]);

        // Redirect back with success message
        return redirect()->route('admin.staff.index')
                         ->with('success', 'Staff Created Successfully.');
    }
    
    /**
     * Show the form for editing the specified staff member.
     */
    public function edit(User $staff)
    {
        // Security check
        if ($staff->role !== 'staff') {
            abort(403);
        }
        
        $counters = Counter::all();
        return view('admin.staff.edit', compact('staff', 'counters'));
    }

    /**
     * Update the specified staff member.
     */
    public function update(Request $request, User $staff)
    {
        // Security: Ensure we are updating a staff member only
        if ($staff->role !== 'staff') {
            abort(403, 'Unauthorized action.');
        }

        // Validation
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|string|email|max:255|unique:users,email,' . $staff->id,
            'counter_id' => 'nullable|exists:counters,id',
            'password'   => 'nullable|string|min:6', // Password optional on update
        ]);

        // Update Basic Info
        $staff->name       = $request->name;
        $staff->email      = $request->email;
        $staff->counter_id = $request->counter_id;

        // Update Password only if filled
        if ($request->filled('password')) {
            $staff->password = Hash::make($request->password);
        }

        $staff->save();

        return redirect()->route('admin.staff.index')
                         ->with('success', 'Staff Updated Successfully.');
    }

    /**
     * Remove the specified staff member.
     */
    public function destroy(User $staff)
    {
        // Security: Ensure we are deleting a staff member only
        if ($staff->role !== 'staff') {
            abort(403, 'Unauthorized action.');
        }

        $staff->delete();

        return redirect()->route('admin.staff.index')
                         ->with('success', 'Staff Deleted Successfully.');
    }
}