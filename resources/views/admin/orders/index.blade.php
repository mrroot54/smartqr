@extends('layouts.admin')

@section('title', 'Orders')

@section('content')
<div class="ord-header">
    <div>
        <h1 class="ord-title">Orders</h1>
        <p class="ord-sub">Total {{ $orders->total() }} orders</p>
    </div>
</div>

@if($orders->count())
    {{-- Desktop table --}}
    <div class="ord-table-wrap">
        <table class="ord-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Table / Type</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Payment</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    @php
                        $lines = $order->items->where('is_cancelled', false)->map(fn($i) => $i->quantity . '× ' . ($i->menuItem->name ?? 'Item'));
                    @endphp
                    <tr>
                        <td class="ord-strong">{{ $order->order_number }}</td>
                        <td>{{ $order->getTableDisplayText() ?? ucfirst(str_replace('_', ' ', $order->order_type)) }}</td>
                        <td class="ord-items">{{ $lines->implode(', ') ?: '-' }}</td>
                        <td class="ord-strong">₹{{ number_format($order->total_amount, 2) }}</td>
                        <td><span class="ord-badge ord-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                        <td><span class="ord-badge ord-pay-{{ $order->payment_status }}">{{ ucfirst($order->payment_status) }}</span></td>
                        <td class="ord-muted">{{ $order->created_at->format('d M, h:i A') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Mobile cards --}}
    <div class="ord-cards">
        @foreach($orders as $order)
            @php
                $lines = $order->items->where('is_cancelled', false)->map(fn($i) => $i->quantity . '× ' . ($i->menuItem->name ?? 'Item'));
            @endphp
            <div class="ord-card">
                <div class="ord-card-top">
                    <span class="ord-strong">{{ $order->order_number }}</span>
                    <span class="ord-badge ord-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                </div>
                <div class="ord-card-row"><span class="ord-muted">Table / Type</span><span>{{ $order->getTableDisplayText() ?? ucfirst(str_replace('_', ' ', $order->order_type)) }}</span></div>
                <div class="ord-card-row"><span class="ord-muted">Items</span><span class="ord-items-m">{{ $lines->implode(', ') ?: '-' }}</span></div>
                <div class="ord-card-row"><span class="ord-muted">Total</span><span class="ord-strong">₹{{ number_format($order->total_amount, 2) }}</span></div>
                <div class="ord-card-row"><span class="ord-muted">Payment</span><span class="ord-badge ord-pay-{{ $order->payment_status }}">{{ ucfirst($order->payment_status) }}</span></div>
                <div class="ord-card-row"><span class="ord-muted">Time</span><span>{{ $order->created_at->format('d M, h:i A') }}</span></div>
            </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    @if($orders->hasPages())
        <div class="ord-pager">
            @if($orders->onFirstPage())
                <span class="ord-btn ord-btn-off">← Previous</span>
            @else
                <a class="ord-btn" href="{{ $orders->previousPageUrl() }}">← Previous</a>
            @endif
            <span class="ord-muted">Page {{ $orders->currentPage() }} of {{ $orders->lastPage() }}</span>
            @if($orders->hasMorePages())
                <a class="ord-btn" href="{{ $orders->nextPageUrl() }}">Next →</a>
            @else
                <span class="ord-btn ord-btn-off">Next →</span>
            @endif
        </div>
    @endif
@else
    <div class="ord-empty">Abhi koi order nahi aaya</div>
@endif
@endsection

@push('styles')
<style>
    .ord-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; }
    .ord-title { margin:0; font-size:1.5rem; font-weight:700; color:var(--text-primary); }
    .ord-sub { margin:4px 0 0; font-size:.875rem; color:var(--text-muted); }

    .ord-table-wrap { background:#fff; border:1px solid var(--border-light); border-radius:var(--radius-md); overflow-x:auto; }
    .ord-table { width:100%; border-collapse:collapse; font-size:.875rem; }
    .ord-table th { text-align:left; padding:12px 16px; color:var(--text-muted); font-weight:500; border-bottom:1px solid var(--border-light); white-space:nowrap; }
    .ord-table td { padding:12px 16px; border-bottom:1px solid var(--border-light); vertical-align:middle; }
    .ord-table tr:last-child td { border-bottom:none; }
    .ord-items { max-width:280px; color:var(--text-muted); }

    .ord-strong { font-weight:600; color:var(--text-primary); }
    .ord-muted { color:var(--text-muted); font-size:.8125rem; }

    .ord-badge { display:inline-block; padding:3px 10px; border-radius:999px; font-size:.75rem; font-weight:600; background:#F1F5F9; color:#475569; }
    .ord-pending { background:#FEF3C7; color:#B45309; }
    .ord-preparing { background:#DBEAFE; color:#1D4ED8; }
    .ord-ready { background:#E0E7FF; color:#4338CA; }
    .ord-served, .ord-completed { background:#DCFCE7; color:#15803D; }
    .ord-cancelled { background:#FEE2E2; color:#B91C1C; }
    .ord-pay-paid { background:#DCFCE7; color:#15803D; }
    .ord-pay-unpaid, .ord-pay-pending { background:#FEF3C7; color:#B45309; }

    .ord-cards { display:none; }
    .ord-card { background:#fff; border:1px solid var(--border-light); border-radius:var(--radius-md); padding:16px; margin-bottom:12px; }
    .ord-card-top { display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; }
    .ord-card-row { display:flex; justify-content:space-between; align-items:flex-start; gap:16px; padding:6px 0; font-size:.875rem; }
    .ord-items-m { text-align:right; }

    .ord-pager { display:flex; justify-content:space-between; align-items:center; gap:12px; margin-top:20px; flex-wrap:wrap; }
    .ord-btn { padding:8px 16px; border:1px solid var(--border-light); border-radius:8px; background:#fff; color:var(--text-primary); text-decoration:none; font-size:.875rem; }
    .ord-btn:hover { border-color:#14B8A6; color:#0D9488; }
    .ord-btn-off { opacity:.4; pointer-events:none; }

    .ord-empty { background:#fff; border:1px solid var(--border-light); border-radius:var(--radius-md); padding:40px; text-align:center; color:var(--text-muted); }

    @media (max-width: 768px) {
        .ord-table-wrap { display:none; }
        .ord-cards { display:block; }
    }
</style>
@endpush
