<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Customer;

class OrderController extends Controller
{
    /**
     * View Cart Page
     */
    public function viewCart()
    {
        return view('cart.index');
    }

    /**
     * Checkout Page
     */
    public function checkout()
    {
        $tableId = session('table_id');
        $tableNumber = session('table_number');
        
        $tableData = null;
        if ($tableId) {
            $tableData = [
                'id' => $tableId,
                'number' => $tableNumber,
                'qr_code' => session('qr_code')
            ];
        }

        return view('checkout.index', compact('tableData'));
    }

    /**
     * Remove Item from Cart
     */
    public function removeFromCart(Request $request)
    {
        $request->validate(['id' => 'required|exists:menu_items,id']);
        
        $cart = session()->get('cart', []);
        if(isset($cart[$request->id])) {
            unset($cart[$request->id]);
            session()->put('cart', $cart);
        }
        return response()->json(['success' => true]);
    }

    /**
     * Place Order
     */
    public function placeOrder(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|max:20',
            'order_type' => 'nullable|in:dine_in,takeaway,delivery',
            'table_number' => 'nullable|string',
            'address' => 'nullable|string|required_if:order_type,delivery',
            'pickup_time' => 'nullable|date_format:H:i',
            'cart' => 'required|string', 
        ]);

        $cart = json_decode($request->cart, true);
        if(!$cart || empty($cart)) {
            return response()->json(['success' => false, 'message' => 'Your cart is empty!']);
        }

        $isQrScan = session('is_qr_scan') === true;
        $orderType = $isQrScan ? 'dine_in' : $request->order_type;
        $tableNumber = $isQrScan ? session('table_number') : $request->table_number;

        $customer = Customer::firstOrCreate(
            ['mobile' => $request->mobile],
            ['name' => $request->name]
        );

        $isPaymentSuccess = true; 

        if (!$isPaymentSuccess) {
            return response()->json(['success' => false, 'message' => 'Payment failed. Please try again.']);
        }

        $order = Order::create([
            'customer_id' => $customer->id,
            'order_type' => $orderType,
            'table_number' => $tableNumber,
            'address' => $request->address,
            'pickup_time' => $request->pickup_time,
            'order_number' => 'ORD-' . strtoupper(uniqid()),
            'status' => 'confirmed',
            'payment_status' => 'paid',
            'notes' => $request->instructions,
            'subtotal' => 0,
            'tax' => 0,
            'total_amount' => 0,
        ]);

        $subtotal = 0;

        foreach($cart as $details) {
            $menuItemId = $details['id'] ?? null;
            if (!$menuItemId) continue;

            $itemTotal = $details['price'] * $details['quantity'];
            $subtotal += $itemTotal;

            OrderItem::create([
                'order_id' => $order->id,
                'menu_item_id' => $menuItemId,
                'counter_id' => null,
                'quantity' => $details['quantity'],
                'unit_price' => $details['price'],
                'total_price' => $itemTotal,
                'status' => 'pending',
            ]);
        }

        $tax = round(($subtotal * 5) / 100);
        $totalAmount = $subtotal + $tax;

        $order->subtotal = $subtotal;
        $order->tax = $tax;
        $order->total_amount = $totalAmount;
        $order->save();

        $request->session()->forget('cart');

        return response()->json([
            'success' => true, 
            'order_id' => $order->id,
            'order_number' => $order->order_number
        ]);
    }

    /**
     * Order Success Page
     */
    public function orderSuccess($order)
    {
        $order = Order::with(['customer', 'items.menuItem'])->findOrFail($order);
        $message = ($order->order_type === 'dine_in') 
            ? "Your food will be served shortly at Table $order->table_number." 
            : "Your order will be ready soon.";

        return view('order.success', compact('order', 'message'));
    }

    /**
     * Download Bill PDF (Fixed to use DomPDF explicitly)
     */
    public function downloadBill($id)
    {
        $order = Order::with(['items.menuItem', 'customer'])->findOrFail($id);

        // Using full class path to avoid Snappy conflict
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('customer.bill_pdf_download', compact('order'));

        return $pdf->download('Bill_' . $order->order_number . '.pdf');
    }
    
    public function printBill($id)
    {
        $order = Order::with(['items.menuItem', 'customer'])->findOrFail($id);
        return view('customer.bill_pdf_download', compact('order'));
    }
}