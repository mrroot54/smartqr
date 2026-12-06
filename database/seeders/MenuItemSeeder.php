<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Support\Str; // Str class import karein

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $starters   = Category::where('name','Starters')->first();
        $salads     = Category::where('name','Salads')->first();
        $fastFood   = Category::where('name','Fast Food')->first();
        $mainCourse = Category::where('name','Main Course')->first();
        $breads     = Category::where('name','Breads')->first();
        $rice       = Category::where('name','Rice & Biryani')->first();
        $drinks     = Category::where('name','Drinks')->first();
        $desserts   = Category::where('name','Desserts')->first();

        /* ---------- Starters (2 Items) ---------- */
        MenuItem::create([
            'category_id'=>$starters->id,
            'name'=>'Paneer Tikka',
            'slug'=>Str::slug('Paneer Tikka'), // Slug Added
            'description'=>'Paneer cubes grilled',
            'price'=>240, 
            'image'=>null, 
            'is_special'=>true, 
            'is_recommended'=>false, 
            'is_top_selling'=>true
        ]);
        
        MenuItem::create([
            'category_id'=>$starters->id,
            'name'=>'Chicken Tikka',
            'slug'=>Str::slug('Chicken Tikka'), // Slug Added
            'description'=>'Chicken grilled',
            'price'=>260, 
            'image'=>null, 
            'is_special'=>false, 
            'is_recommended'=>true, 
            'is_top_selling'=>false
        ]);

        /* ---------- Salads (2 Items) ---------- */
        MenuItem::create(['category_id'=>$salads->id,'name'=>'Green Salad','slug'=>Str::slug('Green Salad'), 'description'=>'Fresh salad','price'=>70, 'image'=>null]);
        MenuItem::create(['category_id'=>$salads->id,'name'=>'Onion Salad','slug'=>Str::slug('Onion Salad'), 'description'=>'Onion slices','price'=>60, 'image'=>null]);

        /* ---------- Fast Food (2 Items) ---------- */
        MenuItem::create(['category_id'=>$fastFood->id,'name'=>'Veg Burger','slug'=>Str::slug('Veg Burger'), 'description'=>'Veg patty burger','price'=>120, 'image'=>null, 'is_special'=>true, 'is_recommended'=>true, 'is_top_selling'=>true]);
        MenuItem::create(['category_id'=>$fastFood->id,'name'=>'Chicken Burger','slug'=>Str::slug('Chicken Burger'), 'description'=>'Chicken patty','price'=>150, 'image'=>null, 'is_top_selling'=>true]);

        /* ---------- Main Course (2 Items) ---------- */
        MenuItem::create(['category_id'=>$mainCourse->id,'name'=>'Paneer Butter Masala','slug'=>Str::slug('Paneer Butter Masala'), 'description'=>'Creamy paneer','price'=>300, 'image'=>null, 'is_special'=>true, 'is_recommended'=>true, 'is_top_selling'=>true]);
        MenuItem::create(['category_id'=>$mainCourse->id,'name'=>'Shahi Paneer','slug'=>Str::slug('Shahi Paneer'), 'description'=>'Rich curry','price'=>320, 'image'=>null]);

        /* ---------- Breads (2 Items) ---------- */
        MenuItem::create(['category_id'=>$breads->id,'name'=>'Tandoori Roti','slug'=>Str::slug('Tandoori Roti'), 'description'=>'Wheat roti','price'=>25, 'image'=>null, 'is_top_selling'=>true]);
        MenuItem::create(['category_id'=>$breads->id,'name'=>'Butter Naan','slug'=>Str::slug('Butter Naan'), 'description'=>'Butter naan','price'=>40, 'image'=>null, 'is_top_selling'=>true]);

        /* ---------- Rice & Biryani (2 Items) ---------- */
        MenuItem::create(['category_id'=>$rice->id,'name'=>'Steamed Rice','slug'=>Str::slug('Steamed Rice'), 'description'=>'Plain rice','price'=>120, 'image'=>null]);
        MenuItem::create(['category_id'=>$rice->id,'name'=>'Jeera Rice','slug'=>Str::slug('Jeera Rice'), 'description'=>'Cumin rice','price'=>140, 'image'=>null]);

        /* ---------- Drinks (2 Items) ---------- */
        MenuItem::create(['category_id'=>$drinks->id,'name'=>'Sweet Lassi','slug'=>Str::slug('Sweet Lassi'), 'description'=>'Yogurt drink','price'=>90, 'image'=>null, 'is_top_selling'=>true]);
        MenuItem::create(['category_id'=>$drinks->id,'name'=>'Salted Lassi','slug'=>Str::slug('Salted Lassi'), 'description'=>'Salty lassi','price'=>90, 'image'=>null]);

        /* ---------- Desserts (2 Items) ---------- */
        MenuItem::create(['category_id'=>$desserts->id,'name'=>'Gulab Jamun','slug'=>Str::slug('Gulab Jamun'), 'description'=>'Sweet balls','price'=>100, 'image'=>null, 'is_special'=>true, 'is_top_selling'=>true]);
        MenuItem::create(['category_id'=>$desserts->id,'name'=>'Rasgulla','slug'=>Str::slug('Rasgulla'), 'description'=>'Spongy sweet','price'=>90, 'image'=>null, 'is_recommended'=>true]);
    }
}