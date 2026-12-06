<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Table; // ✅ ADDED: Table Model Import

class QRController extends Controller
{
    /**
     * 1. Table Dine-In Logic
     * Jab user /table/{qr_code} scan karega (e.g., /table/AB12CD)
     */
    public function processQR($qrCode)
    {
        // ✅ UPDATED: Unique QR Code se Table dhoondo
        $table = Table::where('qr_code', $qrCode)->first();

        // Agar code galat hai to Home page bhej do
        if (!$table) {
            return redirect()->route('home')->with('error', 'Invalid QR Code or Table not found.');
        }

        // ✅ UPDATED: Session mein Table ID aur Table Number save karo
        // Ye order place karte waay kaam aayega
        session([
            'is_qr_scan' => true,
            'table_id'   => $table->id,        // Database ID
            'table_number' => $table->table_number // Display Number (1, 2, 5...)
        ]);

        // ---------------------------------------------------------
        // Data Fetch & Formatting Logic (Same as before)
        // ---------------------------------------------------------
        $categories = Category::all();

        $menuItems = MenuItem::all()->map(function ($item) {
            $baseUrl = asset('storage/menu_items');
            $placeholder = asset('images/placeholder.png');
            $fileName = $item->image;

            $imgThumb  = $fileName ? $baseUrl . '/small/' . $fileName : $placeholder;
            $imgMedium = $fileName ? $baseUrl . '/medium/' . $fileName : $placeholder;
            $imgLarge  = $fileName ? $baseUrl . '/large/' . $fileName : $placeholder;

            return [
                'id' => $item->id,
                'name' => $item->name,
                'slug' => $item->slug,
                'description' => $item->description,
                'price' => $item->price,
                'category_id' => $item->category_id,
                'is_special' => $item->is_special,
                'is_recommended' => $item->is_recommended,
                'is_top_selling' => $item->is_top_selling,
                
                'img_thumb'  => $imgThumb,
                'img_medium' => $imgMedium,
                'img_large'  => $imgLarge,
            ];
        });
        // ---------------------------------------------------------

        // View mein Table Number pass kar rahe hain taaki User ko dikhe ki wo Table 1 par hai
        return view('menu.index', compact('categories', 'menuItems', 'table'));
    }

    /**
     * 2. Generic Scan Logic
     * Jab user /scan URL use karega (Generic Scan / Take Away)
     */
    public function processScan()
    {
        // ✅ NOTE: Generic scan mein Table ID nahi hoti, session reset karo
        session()->forget(['table_id', 'table_number', 'is_qr_scan']);

        // ---------------------------------------------------------
        // Data Fetch & Formatting Logic
        // ---------------------------------------------------------
        $categories = Category::all();

        $menuItems = MenuItem::all()->map(function ($item) {
            $baseUrl = asset('storage/menu_items');
            $placeholder = asset('images/placeholder.png');
            $fileName = $item->image;

            $imgThumb  = $fileName ? $baseUrl . '/small/' . $fileName : $placeholder;
            $imgMedium = $fileName ? $baseUrl . '/medium/' . $fileName : $placeholder;
            $imgLarge  = $fileName ? $baseUrl . '/large/' . $fileName : $placeholder;

            return [
                'id' => $item->id,
                'name' => $item->name,
                'slug' => $item->slug,
                'description' => $item->description,
                'price' => $item->price,
                'category_id' => $item->category_id,
                'is_special' => $item->is_special,
                'is_recommended' => $item->is_recommended,
                'is_top_selling' => $item->is_top_selling,
                
                'img_thumb'  => $imgThumb,
                'img_medium' => $imgMedium,
                'img_large'  => $imgLarge,
            ];
        });
        // ---------------------------------------------------------

        // Generic scan mein table variable pass nahi kar rahe
        return view('menu.index', compact('categories', 'menuItems'));
    }
}