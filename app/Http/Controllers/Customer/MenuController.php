<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Review;

class MenuController extends Controller
{
    public function customerIndex()
    {
        $categories = Category::where('is_active', true)->orderBy('order')->get();
        
        $menuItems = MenuItem::with('category')
                    ->where('is_available', true)
                    ->get();

        return view('menu.index', compact('categories', 'menuItems'));
    }

    // ==========================================
    // SINGLE ITEM DETAIL PAGE METHOD
    // ==========================================
    public function show($slug)
    {
        $item = MenuItem::with('category')->where('slug', $slug)->firstOrFail();

        $ingredients = $item->ingredients ? json_decode($item->ingredients, true) : [];

        // ✅ CHANGE 1: Total count nikalo
        $totalReviews = Review::where('menu_item_id', $item->id)->where('is_approved', true)->count();

        // ✅ CHANGE 2: Sirf latest 3 reviews lo
        $reviews = Review::where('menu_item_id', $item->id)
                    ->where('is_approved', true)
                    ->orderBy('created_at', 'desc')
                    ->take(3)
                    ->get();

        // Average rating total reviews se nikalo
        $avgRating = $totalReviews > 0 ? number_format(Review::where('menu_item_id', $item->id)->where('is_approved', true)->avg('rating'), 1) : 0;

        $baseUrl = asset('storage/menu_items');
        $placeholder = asset('images/placeholder.png');
        $fileName = $item->image;

        $imageUrl = $fileName ? $baseUrl . '/large/' . $fileName : $placeholder;
        $thumbUrl = $fileName ? $baseUrl . '/small/' . $fileName : $placeholder;

        // ✅ CHANGE 3: $totalReviews ko view me bhejo
        return view('menu.show', compact('item', 'ingredients', 'reviews', 'totalReviews', 'avgRating', 'imageUrl', 'thumbUrl'));
    }

    // ==========================================
    // ✅ UPDATED: AJAX SUBMIT REVIEW
    // ==========================================
    public function submitReview(Request $request)
    {
        // Data validate karo
        $request->validate([
            'menu_item_id' => 'required|exists:menu_items,id',
            'customer_name' => 'required|string|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:500',
        ]);

        // Database me save karo
        $review = Review::create([
            'menu_item_id' => $request->menu_item_id,
            'customer_name' => $request->customer_name,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_approved' => true, // Agar chaaho toh false rakh kar admin approve karwa sakte ho
        ]);

        // ✅ FIX: diffForHumans() lagaya taaki "just now" aaye
        return response()->json([
            'success' => true,
            'review' => [
                'customer_name' => $review->customer_name,
                'rating' => $review->rating,
                'comment' => $review->comment,
                'created_at' => $review->created_at->diffForHumans(), 
            ]
        ]);
    }

    // ==========================================
    // ✅ UPDATED: AJAX LOAD MORE REVIEWS
    // ==========================================
    public function loadMoreReviews(Request $request)
    {
        $request->validate([
            'menu_item_id' => 'required|exists:menu_items,id',
            'skip' => 'required|integer|min:0', // Kitne reviews skip karne hain
        ]);

        // Skip aur Take (Next 3)
        $reviews = Review::where('menu_item_id', $request->menu_item_id)
                    ->where('is_approved', true)
                    ->orderBy('created_at', 'desc')
                    ->skip($request->skip)
                    ->take(3)
                    ->get();

        // ✅ FIX: Reviews ko map karke date ko "2 hours ago" format me bhejo
        $formattedReviews = $reviews->map(function ($review) {
            return [
                'customer_name' => $review->customer_name,
                'rating' => $review->rating,
                'comment' => $review->comment,
                'created_at' => $review->created_at->diffForHumans(), 
            ];
        });

        // Kitne reviews abhi bhi bache hain
        $remaining = Review::where('menu_item_id', $request->menu_item_id)
                    ->where('is_approved', true)
                    ->count() - ($request->skip + $reviews->count());

        return response()->json([
            'success' => true,
            'reviews' => $formattedReviews,
            'remaining' => $remaining,
        ]);
    }
}