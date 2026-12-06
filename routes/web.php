<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Str;

// Models
use App\Models\Category;
use App\Models\MenuItem;

// Controllers
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Staff\StaffController;
use App\Http\Controllers\Customer\QRController;
use App\Http\Controllers\Customer\MenuController;
use App\Http\Controllers\Customer\OrderController;

// Admin Resource Controllers
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\CounterController;
use App\Http\Controllers\Admin\StaffController as AdminStaffController;

// Counter Staff Mapping Controller
use App\Http\Controllers\Admin\CounterStaffController;

// ✅ NEW ADD: Table Controller Import
use App\Http\Controllers\Admin\TableController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ============================================================
// 1. PUBLIC ROUTES
// ============================================================

// Landing Page (Always loads Menu for public)
Route::get('/', function () {
    // 1. Categories Fetch Karo
    $categories = Category::all();

    // 2. Menu Items Fetch Karo aur Image URLs format karo
    $menuItems = MenuItem::all()->map(function ($item) {
        // Base URL for storage
        $baseUrl = asset('storage/menu_items');
        $placeholder = asset('images/placeholder.png');

        // Database mein ab sirf filename stored hai (e.g., abc.png)
        $fileName = $item->image;

        // ✅ LOGIC: 3 Alag Sizes generate karo
        $imgThumb  = $fileName ? $baseUrl . '/small/' . $fileName : $placeholder;
        $imgMedium = $fileName ? $baseUrl . '/medium/' . $fileName : $placeholder;
        $imgLarge  = $fileName ? $baseUrl . '/large/' . $fileName : $placeholder;

        // Mapping keys for JS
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
            
            // Frontend ko 3 alag keys bhejo
            'img_thumb'  => $imgThumb,   // For Menu List
            'img_medium' => $imgMedium,  // For Recommended Slider
            'img_large'  => $imgLarge,   // For Special & Top Selling
        ];
    });

    // Directly return view with data
    return view('menu.index', compact('categories', 'menuItems'));
})->name('home');

// ✅ UPDATED: Ab ye URL Unique QR Code accept karega (Format: /table/XYZ123)
Route::get('/table/{table?}', [QRController::class, 'processQR'])->name('table.scan');

// ✅ NEW ADD: Scan URL (Generic scan for Eat Here / Take Away)
Route::get('/scan', [QRController::class, 'processScan'])->name('scan.menu');

// Customer Menu (Direct Access without QR)
Route::get('/menu', [MenuController::class, 'customerIndex'])->name('customer.menu');

// ✅ NEW ADD: Single Food Item Detail Page Route
Route::get('/menu/{slug}', [MenuController::class, 'show'])->name('customer.menu.show');

// ✅ NEW ADD: Feedback AJAX Routes
Route::post('/submit-review', [MenuController::class, 'submitReview'])->name('customer.review.submit');
Route::post('/load-more-reviews', [MenuController::class, 'loadMoreReviews'])->name('customer.review.load-more');

// Cart & Order (Public access for customers)
Route::get('/cart', [OrderController::class, 'viewCart'])->name('cart.view');
Route::post('/cart/add', [OrderController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/remove', [OrderController::class, 'removeFromCart'])->name('cart.remove');

// ✅ FIXED: Added Checkout Route
Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');

Route::post('/order/place', [OrderController::class, 'placeOrder'])->name('order.place');

// ✅ NEW ADD: Order Success Page
Route::get('/order-success/{order}', [OrderController::class, 'orderSuccess'])->name('order.success');

// ✅ NEW ADD: Download Bill Route (Redirects to Print Page)
Route::get('/download-bill/{order}', [OrderController::class, 'downloadBill'])->name('bill.download');

// ✅ NEW ADD: Print Bill Page Route (New)
Route::get('/print-bill/{order}', [OrderController::class, 'printBill'])->name('bill.print');

// ============================================================
// 2. AUTH ROUTES (Login/Logout)
// ============================================================

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // --------------------------------------------------------
    // 3. ADMIN ROUTES (Protected by 'role:admin')
    // --------------------------------------------------------
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // Analytics Route
        Route::get('/analytics', [AdminController::class, 'analytics'])->name('analytics.index');

        // ✅ NEW ADD: Profile Routes
        Route::get('/profile', [AdminController::class, 'editProfile'])->name('profile.edit');
        Route::put('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');

        // ============================================================
        // MENU ITEMS CUSTOM ROUTE (Toggle Availability)
        // ============================================================
        Route::post('/menu-items/{id}/toggle-status', [MenuItemController::class, 'toggleStatus'])->name('menu-items.toggle-status');

        // Resource Routes
        Route::resource('categories', CategoryController::class);
        Route::delete('/menu-items/{menuItem}/image', [MenuItemController::class, 'destroyImage'])->name('menu-items.image.destroy');
        Route::resource('menu-items', MenuItemController::class);
        Route::resource('counters', CounterController::class);
        
        // ✅ NEW ADD: Tables Resource Route (Create, Read, Update, Delete)
        Route::resource('tables', TableController::class);
        
        // ============================================================
        // HIGHLIGHTS ROUTES (UPDATED)
        // ============================================================
        Route::get('/highlights', [AdminController::class, 'highlights'])->name('highlights.index');
        // ✅ NEW ADD: Route for Adding New Highlight Item
        Route::get('/highlights/add/{type}', [AdminController::class, 'addHighlight'])->name('highlights.add');
        
        // Staff route alias
        Route::resource('staff', AdminStaffController::class);
        
        Route::get('/orders', [AdminController::class, 'orders'])->name('orders.index');

        // ============================================================
        // COUNTER STAFF & FOOD MAPPING ROUTES
        // ============================================================
        Route::get('/mapping', [CounterStaffController::class, 'index'])->name('mapping.index');
        Route::post('/mapping/assign', [CounterStaffController::class, 'assign'])->name('mapping.assign');
        Route::post('/mapping/unassign', [CounterStaffController::class, 'unassign'])->name('mapping.unassign');
        
        // ✅ NEW ADD: Food Mapping Routes
        Route::post('/mapping/assign-food', [CounterStaffController::class, 'assignFood'])->name('mapping.assign-food');
        Route::post('/mapping/unassign-food', [CounterStaffController::class, 'unassignFood'])->name('mapping.unassign-food');
    });

    // --------------------------------------------------------
    // 4. STAFF ROUTES (Protected by 'role:staff')
    // --------------------------------------------------------
    Route::middleware('role:staff')->prefix('staff')->name('staff.')->group(function () {
        Route::get('/dashboard', [StaffController::class, 'dashboard'])->name('dashboard');
        
        // ✅ ADDED: Live Orders Route (AJAX Polling)
        Route::get('/dashboard/live', [StaffController::class, 'liveOrders'])->name('dashboard.live');

        Route::post('/order-item/update-status', [StaffController::class, 'updateItemStatus'])->name('order-item.updateStatus');
        
        // ✅ ADDED: Complete Order Route (Direct remove from live)
        Route::post('/complete-order', [StaffController::class, 'completeOrder'])->name('order.complete');
    });
});