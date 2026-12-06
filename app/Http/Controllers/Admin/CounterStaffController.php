<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Counter;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Http\Request;

class CounterStaffController extends Controller
{
    /**
     * Display Counter-Staff Mapping Page.
     */
    public function index()
    {
        // 1. Sabhi Counters fetch karo unke Assigned Staff + Menu Items ke saath
        $counters = Counter::with(['staff', 'menuItems'])->latest()->get();

        // 2. Sirf wahi Staff jo kisi bhi Counter pe assign nahi hain (Dropdown ke liye)
        $availableStaff = User::where('role', 'staff')
                                ->whereNull('counter_id') 
                                ->get();

        // 3. Sirf wahi Food Items jo kisi counter pe assign nahi hain (Checkboxes ke liye)
        $availableFoodItems = MenuItem::whereNull('counter_id')->get();

        return view('admin.mapping.index', compact('counters', 'availableStaff', 'availableFoodItems'));
    }

    /**
     * Assign Staff to Counter.
     */
    public function assign(Request $request)
    {
        $request->validate([
            'counter_id' => 'required|exists:counters,id',
            'staff_id'   => 'required|exists:users,id',
        ]);

        $staff = User::find($request->staff_id);
        
        if ($staff->counter_id) {
            return back()->with('error', 'This staff member is already assigned to another counter.');
        }

        $staff->counter_id = $request->counter_id;
        $staff->save();

        return back()->with('success', 'Staff assigned successfully!');
    }

    /**
     * Unassign Staff from Counter.
     */
    public function unassign(Request $request)
    {
        $request->validate([
            'staff_id' => 'required|exists:users,id',
        ]);

        $staff = User::find($request->staff_id);
        
        if ($staff->counter_id) {
            $staff->counter_id = null;
            $staff->save();
            return back()->with('success', 'Staff unassigned successfully!');
        }

        return back()->with('error', 'Staff is not assigned to any counter.');
    }

    /**
     * ✅ NEW: Assign Food Items to Counter
     */
    public function assignFood(Request $request)
    {
        $request->validate([
            'counter_id' => 'required|exists:counters,id',
            'menu_item_ids' => 'required|array',
            'menu_item_ids.*' => 'exists:menu_items,id',
        ]);

        // Jo items select kiye hain unko counter_id update karo
        MenuItem::whereIn('id', $request->menu_item_ids)
                ->update(['counter_id' => $request->counter_id]);

        $count = count($request->menu_item_ids);
        return back()->with('success', $count . ' food item(s) assigned successfully!');
    }

    /**
     * ✅ NEW: Unassign Food Item from Counter
     */
    public function unassignFood(Request $request)
    {
        $request->validate([
            'menu_item_id' => 'required|exists:menu_items,id',
        ]);

        $menuItem = MenuItem::find($request->menu_item_id);
        
        if ($menuItem->counter_id) {
            $menuItem->counter_id = null;
            $menuItem->save();
            return back()->with('success', 'Food item unassigned successfully!');
        }

        return back()->with('error', 'This food item is not assigned to any counter.');
    }
}