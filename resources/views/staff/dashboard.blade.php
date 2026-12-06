@extends('layouts.admin')

@section('title', 'Kitchen Display')

@section('content')
<div class="kds-container">
    
    <div class="stats-bar">
        <div class="stat-box glass">
            <div class="stat-icon bg-blue-glass">📋</div>
            <div class="stat-info">
                <span class="stat-num" id="total-orders">{{ $totalOrders ?? 0 }}</span>
                <span class="stat-label">Total Pending Orders</span>
            </div>
        </div>
        <div class="stat-box glass">
            <div class="stat-icon bg-green-glass">✓</div>
            <div class="stat-info">
                <span class="stat-num" id="completed-count">{{ $completedCount ?? 0 }}</span>
                <span class="stat-label">Done Today</span>
            </div>
        </div>
    </div>

    <div class="section-header">
        <h2 class="live-title"><span class="dot"></span> Live Orders</h2>
    </div>

    <div id="orders-container" class="orders-grid">
        @foreach($activeOrders as $order)
            @php
                $total = $order->items->sum('total_price');
            @endphp
            <div class="order-card" data-order-id="{{ $order->id }}">
                <div class="card-header">
                    <span class="order-id">#{{ $order->id }}</span>
                    @if($order->order_type === 'dine_in' && $order->table_number)
                        <span class="table-badge">Table {{ $order->table_number }}</span>
                    @else
                        <span class="table-badge" style="background:#64748b">Take Away</span>
                    @endif
                </div>
                
                <div class="card-body">
                    @foreach($order->items as $item)
                        @php
                            $statusClass = 'st-pending';
                            $statusLabel = 'Pending';
                            if($item->status == 'preparing') { $statusClass = 'st-preparing'; $statusLabel = 'Cooking'; }
                            if($item->status == 'ready') { $statusClass = 'st-ready'; $statusLabel = 'Ready'; }
                        @endphp
                        <div class="item-row">
                            <div class="item-info">
                                <span class="item-name">{{ $item->menuItem->name }}</span>
                                <span class="item-status {{ $statusClass }}">{{ $statusLabel }}</span>
                            </div>
                            <span class="item-qty">x{{ $item->quantity }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="card-footer">
                    <div class="total-price">
                        <span>Total Bill</span>
                        <span>Rs. {{ number_format($total) }}</span>
                    </div>
                    
                    <button onclick="completeOrder(this, {{ $order->id }})" class="action-btn btn-done">Completed ✔</button>
                </div>
            </div>
        @endforeach
        
        @if($activeOrders->count() == 0)
            <div class="empty-state">
                <div style="font-size:48px;margin-bottom:10px;">🍽️</div>
                <h3 style="color:#475569;">All Caught Up!</h3>
                <p>No active orders in the kitchen right now.</p>
            </div>
        @endif
    </div>

</div>
@endsection

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    :root { --primary: #0d9488; --primary-dark: #0f766e; --bg: #f1f5f9; --card-bg: #ffffff; --text-dark: #0f172a; --text-light: #64748b; }
    body { background-color: var(--bg); font-family: 'Outfit', sans-serif; -webkit-font-smoothing: antialiased; }
    .kds-container { padding: 20px; padding-bottom: 100px; max-width: 1400px; margin: 0 auto; }
    
    .stats-bar { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 25px; }
    .stat-box { background: rgba(255,255,255,0.7); backdrop-filter: blur(12px); padding: 20px; border-radius: 24px; border: 1px solid rgba(255,255,255,0.6); display: flex; align-items: center; gap: 15px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); }
    .stat-icon { width: 50px; height: 50px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
    .bg-blue-glass { background: linear-gradient(135deg, #60a5fa, #3b82f6); color: white; box-shadow: 0 4px 10px rgba(59,130,246,0.3); }
    .bg-green-glass { background: linear-gradient(135deg, #34d399, #10b981); color: white; box-shadow: 0 4px 10px rgba(16,185,129,0.3); }
    .stat-info { display: flex; flex-direction: column; }
    .stat-num { font-size: 26px; font-weight: 700; color: var(--text-dark); line-height: 1; }
    .stat-label { font-size: 12px; color: var(--text-light); font-weight: 600; text-transform: uppercase; margin-top: 4px; letter-spacing: 0.5px; }

    .section-header { margin-bottom: 20px; }
    .live-title { font-size: 20px; font-weight: 700; color: var(--text-dark); margin: 0; display: inline-flex; align-items: center; gap: 6px; }
    .dot { width: 10px; height: 10px; background: #dc2626; border-radius: 50%; animation: pulse 1.5s infinite; }
    @keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.4; } 100% { opacity: 1; } }

    .orders-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
    .order-card { background: var(--card-bg); border-radius: 24px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; display: flex; flex-direction: column; transition: all 0.3s ease; }
    .order-card:hover { transform: translateY(-4px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
    .order-card.new-card { animation: slideIn 0.4s ease-out; }
    .order-card.removing { animation: slideOut 0.4s ease-in forwards; }
    @keyframes slideIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes slideOut { from { opacity: 1; transform: scale(1); } to { opacity: 0; transform: scale(0.95); } }

    .card-header { padding: 15px 20px; border-bottom: 1px dashed #e2e8f0; display: flex; justify-content: space-between; align-items: center; background: #f8fafc; }
    .order-id { font-weight: 700; color: var(--text-dark); font-size: 18px; }
    .table-badge { background: var(--primary); color: white; padding: 5px 12px; border-radius: 10px; font-size: 12px; font-weight: 700; }
    .card-body { padding: 20px; flex: 1; }
    .item-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #f8fafc; }
    .item-row:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
    .item-info { display: flex; flex-direction: column; }
    .item-name { font-weight: 600; color: var(--text-dark); font-size: 15px; }
    .item-status { font-size: 10px; text-transform: uppercase; font-weight: 800; padding: 3px 8px; border-radius: 6px; display: inline-block; width: fit-content; margin-top: 6px; letter-spacing: 0.5px; }
    .item-qty { font-size: 20px; font-weight: 800; color: var(--primary); }
    .st-pending { color: #d97706; background: #fef3c7; }
    .st-preparing { color: #2563eb; background: #dbeafe; }
    .st-ready { color: #059669; background: #d1fae5; }
    .card-footer { padding: 20px; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; flex-direction: column; gap: 12px; }
    .total-price { font-size: 14px; color: var(--text-light); display: flex; justify-content: space-between; align-items: center; }
    .total-price span:last-child { font-weight: 700; color: var(--text-dark); font-size: 18px; }
    .action-btn { width: 100%; padding: 14px; border: none; border-radius: 14px; font-weight: 700; font-size: 14px; cursor: pointer; transition: 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px; font-family: 'Outfit', sans-serif; }
    .action-btn:disabled { opacity: 0.7; cursor: not-allowed; }
    .btn-done { background: #ef4444; color: white; }
    .btn-done:hover:not(:disabled) { background: #dc2626; transform: scale(1.02); }
    .empty-state { grid-column: 1/-1; text-align: center; padding: 60px; color: #94a3b8; }
    
    @media (max-width: 768px) { .stats-bar { grid-template-columns: 1fr; } .orders-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@push('scripts')
<script>
    let existingOrderIds = new Set();
    
    document.querySelectorAll('.order-card[data-order-id]').forEach(card => {
        existingOrderIds.add(card.dataset.orderId);
    });

    if (typeof gsap !== 'undefined') {
        gsap.from(".stat-box", { y: -20, opacity: 0, duration: 0.6, stagger: 0.1, ease: "back.out(1.7)" });
        gsap.from(".order-card", { y: 30, opacity: 0, duration: 0.5, stagger: 0.1, delay: 0.2, ease: "power2.out" });
    }

    setInterval(fetchLiveOrders, 5000);

    function fetchLiveOrders() {
        fetch("{{ route('staff.dashboard.live') }}")
            .then(r => r.json())
            .then(data => {
                const container = document.getElementById('orders-container');
                if (!container || data.html === undefined) return;

                document.getElementById('total-orders').textContent = data.totalOrders || 0;
                document.getElementById('completed-count').textContent = data.completedCount || 0;

                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = data.html;
                const newIds = new Set();
                tempDiv.querySelectorAll('.order-card[data-order-id]').forEach(card => {
                    newIds.add(card.dataset.orderId);
                });

                const currentIds = [...existingOrderIds].sort().join(',');
                const incomingIds = [...newIds].sort().join(',');

                if (currentIds === incomingIds) {
                    container.innerHTML = data.html;
                    return;
                }

                container.innerHTML = data.html;
                
                container.querySelectorAll('.order-card[data-order-id]').forEach(card => {
                    if (!existingOrderIds.has(card.dataset.orderId)) {
                        card.classList.add('new-card');
                    }
                });

                existingOrderIds = newIds;
            })
            .catch(err => console.error('Error:', err));
    }

    function completeOrder(btn, orderId) {
        const original = btn.innerHTML;
        btn.innerHTML = 'Completing...';
        btn.disabled = true;

        const fd = new FormData();
        fd.append('order_id', orderId);
        fd.append('_token', '{{ csrf_token() }}');

        fetch("{{ route('staff.order.complete') }}", {
            method: 'POST',
            body: fd
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const card = btn.closest('.order-card');
                card.classList.add('removing');
                
                setTimeout(() => {
                    card.remove();
                    
                    const totalEl = document.getElementById('total-orders');
                    totalEl.textContent = parseInt(totalEl.textContent) - 1;
                    
                    const doneEl = document.getElementById('completed-count');
                    doneEl.textContent = parseInt(doneEl.textContent) + 1;

                    const container = document.getElementById('orders-container');
                    if (container.querySelectorAll('.order-card').length === 0) {
                        container.innerHTML = '<div class="empty-state"><div style="font-size:48px;margin-bottom:10px;">🍽️</div><h3 style="color:#475569;">All Caught Up!</h3><p>No active orders in the kitchen right now.</p></div>';
                    }
                }, 400);
            } else {
                alert(data.message || 'Error');
                btn.innerHTML = original;
                btn.disabled = false;
            }
        })
        .catch(() => {
            alert('Network Error');
            btn.innerHTML = original;
            btn.disabled = false;
        });
    }
</script>
@endpush
