<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\User;
use App\Models\Counter; 
use App\Models\Order;   
use App\Models\OrderItem;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalCategories = Category::count();
        $totalMenuItems = MenuItem::count();
        $totalStaff = User::where('role', 'staff')->count();
        $totalCounters = Counter::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::sum('total_amount'); 

        $totalTopSelling = MenuItem::where('is_top_selling', 1)->count();
        $totalSpecial = MenuItem::where('is_special', 1)->count();
        $totalRecommended = MenuItem::where('is_recommended', 1)->count();

        return view('admin.dashboard', compact(
            'totalCategories', 'totalMenuItems', 'totalStaff', 'totalCounters',
            'totalOrders', 'totalRevenue', 'totalTopSelling', 'totalSpecial', 'totalRecommended'
        ));
    }

    public function orders()
    {
        $orders = Order::with(['customer', 'items.menuItem'])
            ->withCount('items')
            ->latest()
            ->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    public function analytics(Request $request)
    {
        $filter = $request->get('filter', 'all_time');
        $startDate = null;
        $endDate = null;

        if ($filter === 'today') {
            $startDate = now()->startOfDay();
            $endDate = now()->endOfDay();
        } elseif ($filter === 'last_7_days') {
            $startDate = now()->subDays(6)->startOfDay();
            $endDate = now()->endOfDay();
        } elseif ($filter === 'last_30_days') {
            $startDate = now()->subDays(29)->startOfDay();
            $endDate = now()->endOfDay();
        } elseif ($filter === 'this_month') {
            $startDate = now()->startOfMonth();
            $endDate = now()->endOfDay();
        } elseif ($filter === 'custom' && $request->filled('from_date') && $request->filled('to_date')) {
            $startDate = \Carbon\Carbon::parse($request->from_date)->startOfDay();
            $endDate = \Carbon\Carbon::parse($request->to_date)->endOfDay();
        }

        $todaySale = Order::where('payment_status', 'paid')->whereDate('created_at', today())->sum('total_amount');

        $revenueQuery = Order::where('payment_status', 'paid');
        if ($startDate && $endDate) { $revenueQuery->whereBetween('created_at', [$startDate, $endDate]); }
        $totalRevenue = $revenueQuery->sum('total_amount');

        $todayOrders = Order::whereDate('created_at', today())->count();
        $totalOrders = Order::count();

        $baseItemQuery = OrderItem::where('is_cancelled', false);
        if ($startDate && $endDate) {
            $baseItemQuery->whereHas('order', function($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            });
        }

        $starItem = (clone $baseItemQuery)->selectRaw('menu_item_id, SUM(quantity) as total_sold, SUM(total_price) as total_revenue')
            ->groupBy('menu_item_id')->orderByDesc('total_sold')->with('menuItem')->first();

        $totalItemsSold = (clone $baseItemQuery)->sum('quantity');
        $starItemPercentage = $starItem ? round(($starItem->total_sold / $totalItemsSold) * 100) : 0;

        $topItems = (clone $baseItemQuery)->selectRaw('menu_item_id, SUM(quantity) as total_sold, SUM(total_price) as total_revenue')
            ->groupBy('menu_item_id')->orderByDesc('total_sold')->with('menuItem')->limit(5)->get();

        $peakQuery = Order::query();
        if ($startDate && $endDate) { $peakQuery->whereBetween('created_at', [$startDate, $endDate]); }
        $peakHours = $peakQuery->selectRaw('HOUR(created_at) as hour, COUNT(*) as total_orders')
            ->groupBy('hour')->orderByDesc('total_orders')->get();

        $maxOrders = $peakHours->max('total_orders') ?? 0;
        $displayStart = $startDate ? $startDate->format('M d, Y') : 'Beginning';
        $displayEnd = $endDate ? $endDate->format('M d, Y') : 'Today';

        return view('admin.analytics', compact(
            'todaySale', 'totalRevenue', 'todayOrders', 'totalOrders',
            'starItem', 'starItemPercentage', 'topItems',
            'peakHours', 'maxOrders', 'filter', 'displayStart', 'displayEnd',
            'startDate', 'endDate'
        ));
    }

    public function highlights()
    {
        $topSelling = MenuItem::where('is_top_selling', true)->latest()->get();
        $specials = MenuItem::where('is_special', true)->latest()->get();
        $recommended = MenuItem::where('is_recommended', true)->latest()->get();
        $allItems = MenuItem::with('category')->orderBy('name')->get();
        $topSellingIds = $topSelling->pluck('id')->toArray();
        $specialIds = $specials->pluck('id')->toArray();
        $recommendedIds = $recommended->pluck('id')->toArray();
        return view('admin.highlights.index', compact('topSelling', 'specials', 'recommended', 'allItems', 'topSellingIds', 'specialIds', 'recommendedIds'));
    }

    public function addHighlight($type)
    {
        $allowedTypes = ['is_top_selling', 'is_special', 'is_recommended'];
        if (!in_array($type, $allowedTypes)) { return redirect()->back()->with('error', 'Invalid Highlight Type'); }
        session()->put('active_highlight_type', $type);
        $items = MenuItem::where($type, 0)->get();
        return view('admin.highlights.add', compact('type', 'items'));
    }

    public function editProfile() { return view('admin.profile'); }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:8|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->hasFile('profile_image')) {
            $image = $request->file('profile_image');
            $imageName = time() . '_' . rand(100, 999) . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('images/profiles');
            if (!file_exists($destinationPath)) { mkdir($destinationPath, 0755, true); }
            if ($user->profile_image && file_exists(public_path($user->profile_image))) { unlink(public_path($user->profile_image)); }
            $image->move($destinationPath, $imageName);
            $user->profile_image = 'images/profiles/' . $imageName;
        }

        if ($request->filled('current_password')) {
            if (Hash::check($request->current_password, $user->password)) {
                $user->password = Hash::make($request->new_password);
            } else {
                return back()->withErrors(['current_password' => 'The current password is incorrect.']);
            }
        }
        $user->save();
        return back()->with('success', 'Profile updated successfully!');
    }
}