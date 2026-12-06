<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::orderBy('order')->get();
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // --- AUTO-FILL LOGIC ---
        // Database mein sabse bada 'order' value dhundo
        $maxOrder = Category::max('order');
        
        // Agar koi record nahi hai to 1 set karo, otherwise max + 1 karo
        // (Example: Agar max 5 hai, to $nextOrderNumber 6 hoga)
        $nextOrderNumber = $maxOrder ? $maxOrder + 1 : 1;
        
        // Is variable ko view file mein bhejo
        return view('admin.categories.create', compact('nextOrderNumber'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image',
            'order' => 'nullable|integer', 
        ]);

        $data = $request->all();
        
        // Handle Image Upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        // --- SAFETY LOGIC ---
        // Agar kisi wajah se order value empty ya null aaye to automatic next number set karo
        if (empty($data['order'])) {
            $maxOrder = Category::max('order');
            $data['order'] = $maxOrder ? $maxOrder + 1 : 1;
        }

        Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image',
            'order' => 'nullable|integer',
        ]);

        $data = $request->all();
        
        // Handle Image Upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Category deleted.');
    }
}