<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bill - {{ $order->order_number }}</title>
    <!-- Inline CSS agar Controller ki CSS fail ho to backup ke liye -->
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 13px; color: #333; background: #f4f4f4; padding: 20px; margin: 0; }
        .bill-container { max-width: 800px; margin: 0 auto; background: #fff; padding: 40px; border: 1px solid #ddd; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { margin: 0; font-size: 28px; text-transform: uppercase; color: #000; letter-spacing: 2px; }
        .header p { margin: 5px 0 0; color: #666; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; }
        
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 30px; }
        .info-item { padding: 10px 0; border-bottom: 1px dashed #eee; }
        .label { color: #777; font-size: 12px; text-transform: uppercase; display: block; margin-bottom: 4px; }
        .value { color: #000; font-weight: 600; font-size: 15px; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th { background-color: #1a1a1a; color: #fff; padding: 12px; text-align: left; text-transform: uppercase; font-size: 12px; letter-spacing: 1px; }
        td { padding: 12px; border-bottom: 1px solid #eee; vertical-align: middle; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        
        .total-section { margin-top: 20px; background: #f9f9f9; padding: 20px; border-radius: 4px; }
        .total-row { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 14px; color: #555; }
        .grand-total-row { display: flex; justify-content: space-between; margin-top: 15px; padding-top: 15px; border-top: 2px solid #000; font-weight: bold; font-size: 18px; color: #000; }
        
        .footer { margin-top: 40px; text-align: center; color: #999; font-size: 11px; border-top: 1px solid #eee; padding-top: 20px; }
    </style>
</head>
<body>

    <div class="bill-container">
        <!-- Header Section -->
        <div class="header">
            <h1>Green Leaf Kitchen</h1>
            <p>Order Invoice / Bill</p>
        </div>

        <!-- Customer & Order Info -->
        <div class="info-grid">
            <div class="info-item">
                <span class="label">Customer Name</span>
                <div class="value">{{ $order->customer->name ?? 'Guest' }}</div>
            </div>
            <div class="info-item">
                <span class="label">Order ID</span>
                <div class="value">{{ $order->order_number }}</div>
            </div>
            <div class="info-item">
                <span class="label">Date & Time</span>
                <div class="value">{{ $order->created_at->format('d-m-Y H:i') }}</div>
            </div>
            <div class="info-item">
                <span class="label">Order Type</span>
                <div class="value">{{ ucfirst($order->order_type) }}</div>
            </div>
            @if($order->table_number)
                <div class="info-item" style="grid-column: span 2; background: #e6fffa; border: none; border-radius: 4px; text-align: center;">
                    <span class="label" style="color: #006666;">Table Number</span>
                    <div class="value" style="font-size: 20px; color: #006666;">{{ $order->table_number }}</div>
                </div>
            @endif
        </div>

        <!-- Items Table -->
        <table>
            <thead>
                <tr>
                    <th style="width: 50%;">Item Description</th>
                    <th class="text-center">Qty</th>
                    <th class="text-right">Price</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>
                        <strong>{{ $item->menuItem->name }}</strong>
                    </td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right">₹{{ number_format($item->unit_price, 2) }}</td>
                    <td class="text-right">₹{{ number_format($item->total_price, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals Section -->
        <div class="total-section">
            <div class="total-row">
                <span>Subtotal</span>
                <span>₹{{ number_format($order->subtotal, 2) }}</span>
            </div>
            <div class="total-row">
                <span>Taxes (5%)</span>
                <span>₹{{ number_format($order->tax, 2) }}</span>
            </div>
            
            <div class="grand-total-row">
                <span>GRAND TOTAL</span>
                <span>₹{{ number_format($order->total_amount, 2) }}</span>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>Thank you for dining with us!</strong></p>
            <p>This is a computer generated receipt.</p>
            <p>Green Leaf Kitchen | www.greenleafkitchen.com</p>
        </div>
    </div>

</body>
</html>