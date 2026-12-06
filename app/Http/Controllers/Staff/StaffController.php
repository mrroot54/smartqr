<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OrderItem;
use App\Models\Order;
use App\Models\MenuItem;
use Auth;

class StaffController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        if (!$user->counter_id) {
            return view('staff.dashboard', [
                'activeOrders' => collect(),
                'totalOrders' => 0,
                'completedCount' => 0
            ])->with('error', 'No counter assigned.');
        }

        $orderItems = OrderItem::with(['order', 'menuItem'])
            ->join('menu_items', 'order_items.menu_item_id', '=', 'menu_items.id')
            ->where('menu_items.counter_id', $user->counter_id)
            ->where('order_items.is_cancelled', false)
            ->whereIn('order_items.status', ['pending', 'preparing', 'ready'])
            ->select('order_items.*')
            ->latest('order_items.created_at')
            ->get();

        $activeOrders = $this->groupOrders($orderItems);
        
        // Total active orders (jo abhi screen pe dikh rahe hain)
        $totalOrders = $activeOrders->count();

        $completedCount = OrderItem::join('menu_items', 'order_items.menu_item_id', '=', 'menu_items.id')
            ->where('menu_items.counter_id', $user->counter_id)
            ->where('order_items.status', 'served')
            ->whereDate('order_items.updated_at', today())
            ->count();

        return view('staff.dashboard', compact('activeOrders', 'totalOrders', 'completedCount'));
    }

    public function liveOrders()
    {
        $user = Auth::user();

        if (!$user->counter_id) {
            return response()->json([
                'html' => '<div class="empty-state">
                    <div style="font-size:48px;margin-bottom:10px;">⚠️</div>
                    <h3 style="color:#475569;">No Counter Assigned</h3>
                    <p>Please contact admin.</p>
                </div>',
                'totalOrders' => 0,
                'completedCount' => 0
            ]);
        }

        $orderItems = OrderItem::with(['order', 'menuItem'])
            ->join('menu_items', 'order_items.menu_item_id', '=', 'menu_items.id')
            ->where('menu_items.counter_id', $user->counter_id)
            ->where('order_items.is_cancelled', false)
            ->whereIn('order_items.status', ['pending', 'preparing', 'ready'])
            ->select('order_items.*')
            ->latest('order_items.created_at')
            ->get();

        $activeOrders = $this->groupOrders($orderItems);
        $totalOrders = $activeOrders->count();
        
        $completedCount = OrderItem::join('menu_items', 'order_items.menu_item_id', '=', 'menu_items.id')
            ->where('menu_items.counter_id', $user->counter_id)
            ->where('order_items.status', 'served')
            ->whereDate('order_items.updated_at', today())
            ->count();

        if ($activeOrders->count() == 0) {
            return response()->json([
                'html' => '<div class="empty-state">
                    <div style="font-size:48px;margin-bottom:10px;">🍽️</div>
                    <h3 style="color:#475569;">All Caught Up!</h3>
                    <p>No active orders right now.</p>
                </div>',
                'totalOrders' => 0,
                'completedCount' => $completedCount
            ]);
        }

        $html = '';
        foreach ($activeOrders as $order) {
            $html .= $this->buildOrderCard($order);
        }

        return response()->json([
            'html' => $html,
            'totalOrders' => $totalOrders,
            'completedCount' => $completedCount
        ]);
    }

    public function updateItemStatus(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:order_items,id',
            'status' => 'required|in:preparing,ready,served'
        ]);

        $item = OrderItem::find($request->item_id);
        if (!$item) {
            return response()->json(['success' => false, 'message' => 'Item not found']);
        }

        $menuItem = MenuItem::find($item->menu_item_id);
        if (!$menuItem || $menuItem->counter_id != Auth::user()->counter_id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized']);
        }

        $valid = [
            'pending' => ['preparing'],
            'preparing' => ['ready'],
            'ready' => ['served']
        ];

        if (!in_array($request->status, $valid[$item->status] ?? [])) {
            return response()->json(['success' => false, 'message' => 'Invalid transition']);
        }

        $item->status = $request->status;
        $item->save();

        $pendingCount = $item->order->items()
            ->where('is_cancelled', false)
            ->whereNotIn('status', ['served'])
            ->count();

        if ($pendingCount == 0) {
            $item->order->status = 'completed';
            $item->order->save();
        }

        return response()->json(['success' => true]);
    }

    private function groupOrders($orderItems)
    {
        $grouped = $orderItems->groupBy('order_id');
        $orders = collect();

        foreach ($grouped as $items) {
            $order = $items->first()->order;
            if ($order) {
                $order->items = $items;
                $orders->push($order);
            }
        }
        return $orders;
    }

    private function buildOrderCard($order)
    {
        $total = $order->items->sum('total_price');

        $statusMap = [
            'pending' => ['class' => 'st-pending', 'label' => 'Pending'],
            'preparing' => ['class' => 'st-preparing', 'label' => 'Cooking'],
            'ready' => ['class' => 'st-ready', 'label' => 'Ready'],
        ];

        $tableBadge = '';
        if ($order->order_type === 'dine_in' && $order->table_number) {
            $tableBadge = '<span class="table-badge">Table ' . e($order->table_number) . '</span>';
        } else {
            $tableBadge = '<span class="table-badge" style="background:#64748b">Take Away</span>';
        }

        $html = '<div class="order-card" data-order-id="' . $order->id . '">';
        $html .= '<div class="card-header">';
        $html .= '<span class="order-id">#' . $order->id . '</span>';
        $html .= $tableBadge;
        $html .= '</div>';

        $html .= '<div class="card-body">';
        foreach ($order->items as $item) {
            $s = $statusMap[$item->status] ?? $statusMap['pending'];
            $html .= '<div class="item-row">';
            $html .= '<div class="item-info">';
            $html .= '<span class="item-name">' . e($item->menuItem->name) . '</span>';
            $html .= '<span class="item-status ' . $s['class'] . '">' . $s['label'] . '</span>';
            $html .= '</div>';
            $html .= '<span class="item-qty">x' . e($item->quantity) . '</span>';
            $html .= '</div>';
        }
        $html .= '</div>';

        $html .= '<div class="card-footer">';
        $html .= '<div class="total-price"><span>Total Bill</span><span>Rs. ' . number_format($total) . '</span></div>';
        
        // ✅ DIRECT COMPLETE BUTTON
        $html .= '<button onclick="completeOrder(this, ' . $order->id . ')" class="action-btn btn-done">Completed ✔</button>';

        $html .= '</div></div>';
        return $html;
    }
}