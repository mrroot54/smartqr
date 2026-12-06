<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 14px; color: #333; line-height: 1.6; width: 100%; max-width: 800px; margin: 0 auto; padding: 20px; }
        .header { text-align: center; border-bottom: 2px dashed #000; padding-bottom: 20px; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 24px; text-transform: uppercase; }
        .info-row { display: flex; justify-content: space-between; margin-bottom: 5px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table th { text-align: left; border-bottom: 1px solid #000; padding: 8px 0; }
        .table td { padding: 8px 0; border-bottom: 1px solid #eee; }
        .totals { margin-top: 20px; text-align: right; }
        .totals .row { display: flex; justify-content: flex-end; gap: 20px; margin-bottom: 5px; }
        .grand-total { font-size: 18px; font-weight: bold; border-top: 2px solid #000; padding-top: 10px; }
        .footer { text-align: center; margin-top: 40px; font-size: 12px; color: #777; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Green Leaf Kitchen</h1>
        <p>123, Food Street, City</p>
        <p>Phone: +91 9876543210</p>
    </div>

    <div>
        <div class="info-row"><strong>Order ID:</strong> {{ $order->order_number }}</div>
        <div class="info-row"><strong>Date:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</div>
        <div class="info-row"><strong>Customer:</strong> {{ $order->customer->name }} ({{ $order->customer->mobile }})</div>
        <div class="info-row"><strong>Type:</strong> {{ ucfirst($order->order_type) }}</div>
        @if($order->order_type == 'dine_in')
        <div class="info-row"><strong>Table:</strong> {{ $order->table_number }}</div>
        @endif
        @if($order->order_type == 'delivery')
        <div class="info-row"><strong>Address:</strong> {{ $order->address }}</div>
        @endif
    </div>

    <table class="table">
        <thead>
            <tr>
                <th style="width: 50%">Item</th>
                <th style="width: 15%">Qty</th>
                <th style="width: 15%" class="text-right">Price</th>
                <th style="width: 20%" class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->menuItem->name }}</td>
                <td>{{ $item->quantity }}</td>
                <td class="text-right">₹{{ number_format($item->unit_price) }}</td>
                <td class="text-right">₹{{ number_format($item->total_price) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <div class="row"><span>Subtotal:</span> <span>₹{{ number_format($order->subtotal) }}</span></div>
        <div class="row"><span>Tax (5%):</span> <span>₹{{ number_format($order->tax) }}</span></div>
        <div class="row grand-total"><span>Grand Total:</span> <span>₹{{ number_format($order->total_amount) }}</span></div>
        <div class="row" style="margin-top: 5px; color: green;"><span>Payment Status:</span> <span>{{ ucfirst($order->payment_status) }}</span></div>
    </div>

    <div class="footer">
        <p>Thank you for dining with us!</p>
        <p>Visit us again soon.</p>
    </div>
</body>
</html>