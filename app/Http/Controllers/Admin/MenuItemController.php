<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MenuItem;
use App\Models\Category;
use App\Models\Counter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
// ✅ v3 Imports
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class MenuItemController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('id', 'asc')->get();
        $menuItems = MenuItem::with('category', 'counter')
                              ->orderBy('category_id', 'asc')
                              ->get();
        return view('admin.menu_items.index', compact('menuItems', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        $counters = Counter::all(); 
        return view('admin.menu_items.create', compact('categories', 'counters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'counter_id' => 'nullable|exists:counters,id',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'nullable|integer|min:0', 
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $data = $request->except('image');
        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $fileName = uniqid() . '.' . $image->getClientOriginalExtension();

            $path_small  = public_path('storage/menu_items/small/' . $fileName);
            $path_medium = public_path('storage/menu_items/medium/' . $fileName);
            $path_large  = public_path('storage/menu_items/large/' . $fileName);

            // Create Directories
            if (!file_exists(public_path('storage/menu_items/small'))) {
                mkdir(public_path('storage/menu_items/small'), 0777, true);
            }
            if (!file_exists(public_path('storage/menu_items/medium'))) {
                mkdir(public_path('storage/menu_items/medium'), 0777, true);
            }
            if (!file_exists(public_path('storage/menu_items/large'))) {
                mkdir(public_path('storage/menu_items/large'), 0777, true);
            }

            // ✅ VERSION 3 WORKING LOGIC (FIXED ZOOM ISSUE)
            $manager = new ImageManager(new Driver());

            // 1. Small (80x80) - Center Crop (Compact List ke liye)
            $manager->read($image)->cover(80, 80, 'center')->save($path_small, 80);

            // 2. Medium (400x500) - CONTAIN (Zoom Nahi hoga, puri image dikhegi)
            $manager->read($image)->contain(400, 500, 'ffffff')->save($path_medium, 80);

            // 3. Large (800x450) - ScaleDown (Original size fit)
            $manager->read($image)->scaleDown(800, 450)->save($path_large, 80);

            $data['image'] = $fileName;
        }

        $data['is_available'] = $request->has('is_available') ? 1 : 0;
        $data['is_top_selling'] = $request->has('is_top_selling') ? 1 : 0;
        $data['is_special'] = $request->has('is_special') ? 1 : 0;
        $data['is_recommended'] = $request->has('is_recommended') ? 1 : 0;
        $data['stock_quantity'] = $request->input('stock_quantity', 0);

        MenuItem::create($data);

        return redirect()->route('admin.menu-items.index')->with('success', 'Menu Item added successfully.');
    }

    public function edit(MenuItem $menuItem)
    {
        $categories = Category::all();
        $counters = Counter::all();
        return view('admin.menu_items.edit', compact('menuItem', 'categories', 'counters'));
    }

    public function update(Request $request, MenuItem $menuItem)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $data = $request->except('image');
        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('image')) {
            if ($menuItem->image) {
                Storage::disk('public')->delete('menu_items/small/' . $menuItem->image);
                Storage::disk('public')->delete('menu_items/medium/' . $menuItem->image);
                Storage::disk('public')->delete('menu_items/large/' . $menuItem->image);
            }

            $image = $request->file('image');
            $fileName = uniqid() . '.' . $image->getClientOriginalExtension();

            $path_small  = public_path('storage/menu_items/small/' . $fileName);
            $path_medium = public_path('storage/menu_items/medium/' . $fileName);
            $path_large  = public_path('storage/menu_items/large/' . $fileName);

            // Ensure directories exist
            if (!file_exists(public_path('storage/menu_items/small'))) {
                mkdir(public_path('storage/menu_items/small'), 0777, true);
            }
            if (!file_exists(public_path('storage/menu_items/medium'))) {
                mkdir(public_path('storage/menu_items/medium'), 0777, true);
            }
            if (!file_exists(public_path('storage/menu_items/large'))) {
                mkdir(public_path('storage/menu_items/large'), 0777, true);
            }

            // ✅ VERSION 3 WORKING LOGIC (FIXED ZOOM ISSUE)
            $manager = new ImageManager(new Driver());
            
            // 1. Small (80x80) - Center Crop
            $manager->read($image)->cover(80, 80, 'center')->save($path_small, 80);

            // 2. Medium (400x500) - CONTAIN (Zoom Nahi hoga)
            $manager->read($image)->contain(400, 500, 'ffffff')->save($path_medium, 80);

            // 3. Large (800x450) - ScaleDown
            $manager->read($image)->scaleDown(800, 450)->save($path_large, 80);

            $data['image'] = $fileName;
        }

        $data['is_available'] = $request->has('is_available') ? 1 : 0;
        $data['is_top_selling'] = $request->has('is_top_selling') ? 1 : 0;
        $data['is_special'] = $request->has('is_special') ? 1 : 0;
        $data['is_recommended'] = $request->has('is_recommended') ? 1 : 0;

        $menuItem->update($data);

        return redirect()->route('admin.menu-items.index')->with('success', 'Menu Item updated successfully.');
    }

    public function destroy(MenuItem $menuItem)
    {
        if ($menuItem->image) {
            Storage::disk('public')->delete('menu_items/small/' . $menuItem->image);
            Storage::disk('public')->delete('menu_items/medium/' . $menuItem->image);
            Storage::disk('public')->delete('menu_items/large/' . $menuItem->image);
        }

        $menuItem->delete();

        return redirect()->route('admin.menu-items.index')->with('success', 'Menu Item deleted successfully.');
    }

    /**
     * ✅ UPDATED: Toggle Status with Redirect Logic
     * Used for both inline toggles and "Add to Highlights" form submission
     */
    public function toggleStatus(Request $request, $id)
    {
        // 1. Item Find karo (New Item ya Existing)
        if ($id == 0 && $request->has('item_id')) {
            $item = MenuItem::find($request->item_id);
        } else {
            $item = MenuItem::find($id);
        }

        if (!$item) {
            return back()->with('error', 'Item not found.');
        }

        // 2. Column Type lo (is_top_selling, is_special, etc.)
        $type = $request->type;

        // 3. Status Update karo
        if (in_array($type, ['is_top_selling', 'is_special', 'is_recommended', 'is_available'])) {
            if ($request->has('status')) {
                 $item->$type = $request->status; 
            } else {
                 $item->$type = !$item->$type; 
            }
            $item->save();

            // 4. ✅ REDIRECT LOGIC: Agar 'Add to List' form se aaya hai to wapas list par bhej do
            if ($request->has('redirect_to') && $request->redirect_to === 'highlights') {
                return redirect()->route('admin.highlights.index')->with('success', 'Item added to highlights successfully!');
            }

            // Default: Wahi page par raho
            return back()->with('success', 'Status updated successfully.');
        }

        return back()->with('error', 'Invalid action.');
    }

    public function destroyImage(MenuItem $menuItem)
    {
        if ($menuItem->image) {
            Storage::disk('public')->delete('menu_items/small/' . $menuItem->image);
            Storage::disk('public')->delete('menu_items/medium/' . $menuItem->image);
            Storage::disk('public')->delete('menu_items/large/' . $menuItem->image);

            $menuItem->update(['image' => null]);
        }

        return back()->with('success', 'Image deleted successfully.');
    }
}
