@extends('layouts.admin')

@section('title', 'Analytics Overview')

@section('content')
<div class="analytics-container">

    <!-- Page Heading + Filter -->
    <div class="page-header">
        <h1>Analytics Overview</h1>
        
        <form id="filterForm" method="GET" action="{{ route('admin.analytics.index') }}" class="filter-wrap">
            <select name="filter" id="filterSelect" class="filter-select">
                <option value="all_time" {{ $filter == 'all_time' ? 'selected' : '' }}>All Time</option>
                <option value="today" {{ $filter == 'today' ? 'selected' : '' }}>Today</option>
                <option value="last_7_days" {{ $filter == 'last_7_days' ? 'selected' : '' }}>Last 7 Days</option>
                <option value="last_30_days" {{ $filter == 'last_30_days' ? 'selected' : '' }}>Last 30 Days</option>
                <option value="this_month" {{ $filter == 'this_month' ? 'selected' : '' }}>This Month</option>
                <option value="custom" {{ $filter == 'custom' ? 'selected' : '' }}>Custom</option>
            </select>

            <div id="customDates" class="custom-dates" style="display: none;">
                <input type="date" name="from_date" value="{{ $startDate ? $startDate->format('Y-m-d') : '' }}" class="date-input">
                <span class="date-sep">to</span>
                <input type="date" name="to_date" value="{{ $endDate ? $endDate->format('Y-m-d') : '' }}" class="date-input">
            </div>

            <button type="submit" class="filter-btn">Apply</button>
        </form>
    </div>

    <!-- Row 1: 3 Stat Cards -->
    <div class="stats-grid">
        <div class="stat-card card-today-sale">
            <div class="stat-icon-wrap">💰</div>
            <div class="stat-details">
                <span class="stat-label">Today Sale</span>
                <span class="stat-value">Rs. {{ number_format($todaySale) }}</span>
            </div>
        </div>

        <div class="stat-card card-revenue">
            <div class="stat-icon-wrap">🏦</div>
            <div class="stat-details">
                <span class="stat-label">Total Revenue</span>
                <span class="stat-value">Rs. {{ number_format($totalRevenue) }}</span>
                <span class="stat-sub">({{ $displayStart }} - {{ $displayEnd }})</span>
            </div>
        </div>

        <div class="stat-card card-orders">
            <div class="stat-icon-wrap">🛒</div>
            <div class="stat-details">
                <span class="stat-label">Today Orders</span>
                <span class="stat-value">{{ $todayOrders }}</span>
            </div>
        </div>
    </div>

    <!-- Row 2: Star Item + Peak Hours -->
    <div class="mid-grid">

        <!-- Star Item -->
        <div class="star-card">
            <div class="star-header">
                <span class="star-icon">👑</span>
                <span class="star-title">Star Item - Most Ordered Single Item</span>
            </div>
            @if($starItem)
                <div class="star-body">
                    <div class="star-image-wrap">
                        <img src="{{ $starItem->menuItem->image ? asset('storage/menu_items/small/' . $starItem->menuItem->image) : asset('images/placeholder.png') }}" alt="{{ $starItem->menuItem->name }}">
                    </div>
                    <div class="star-info">
                        <h3>{{ $starItem->menuItem->name }}</h3>
                        <p class="star-price">Rs. {{ number_format($starItem->menuItem->price) }}</p>
                        <div class="star-stats-row">
                            <div class="star-stat">
                                <span class="star-stat-num">{{ $starItem->total_sold }}</span>
                                <span class="star-stat-label">Sold</span>
                            </div>
                            <div class="star-stat">
                                <span class="star-stat-num">{{ $starItemPercentage }}%</span>
                                <span class="star-stat-label">Of All</span>
                            </div>
                            <div class="star-stat">
                                <span class="star-stat-num">Rs. {{ number_format($starItem->total_revenue) }}</span>
                                <span class="star-stat-label">Revenue</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="star-insight">
                    💡 This item alone brings <strong>{{ $starItemPercentage }}%</strong> of your total item sales!
                </div>
            @else
                <div class="empty-card">No data available for this period.</div>
            @endif
        </div>

        <!-- Peak Hours -->
        <div class="peak-card">
            <div class="peak-header">
                <span class="peak-icon">⏰</span>
                <span class="peak-title">Peak Hours</span>
            </div>
            
            <div class="peak-body">
                @if($peakHours->count() > 0)
                    <div class="peak-bars">
                        @foreach($peakHours as $index => $data)
                            @php
                                $percentage = $maxOrders > 0 ? round(($data->total_orders / $maxOrders) * 100) : 0;
                                $displayHour = date('h A', strtotime($data->hour . ':00'));
                                
                                // Score based color logic
                                if($index === 0) {
                                    $barColor = '#ef4444'; // Red (Highest)
                                } elseif($index === 1) {
                                    $barColor = '#f59e0b'; // Orange (2nd Highest)
                                } elseif($index === 2) {
                                    $barColor = '#3CB2A1'; // Primary Teal (3rd Highest)
                                } else {
                                    $barColor = '#94a3b8'; // Grey (Rest)
                                }
                            @endphp
                            <div class="pbar-row">
                                <span class="pbar-time" style="color: {{ $barColor }}; font-weight: {{ $index < 3 ? '800' : '600' }};">{{ $displayHour }}</span>
                                <div class="pbar-track">
                                    <div class="pbar-fill" style="width: 0%; background: {{ $barColor }};" data-width="{{ $percentage }}%"></div>
                                </div>
                                <span class="pbar-num" style="color: {{ $barColor }}; font-weight: {{ $index < 3 ? '800' : '600' }};">{{ $data->total_orders }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-card">No orders in this period.</div>
                @endif
            </div>
        </div>

    </div>

    <!-- Row 3: Top 5 Selling -->
    <div class="top5-card">
        <div class="top5-header">
            <span class="top5-icon">🔥</span>
            <span class="top5-title">Top 5 Selling Items</span>
        </div>
        <div class="top5-body">
            @if($topItems->count() > 0)
                @php $topMaxSold = $topItems->max('total_sold'); @endphp
                @foreach($topItems as $index => $item)
                    @php
                        $barPercent = $topMaxSold > 0 ? round(($item->total_sold / $topMaxSold) * 100) : 0;
                        $medal = ['', '🥇', '🥈', '🥉', '4️⃣', '5️⃣'];
                    @endphp
                    <div class="top5-row">
                        <span class="top5-rank">{{ $medal[$index + 1] ?? ($index + 1) }}</span>
                        <div class="top5-item-img">
                            <img src="{{ $item->menuItem->image ? asset('storage/menu_items/small/' . $item->menuItem->image) : asset('images/placeholder.png') }}" alt="">
                        </div>
                        <div class="top5-item-info">
                            <span class="top5-item-name">{{ $item->menuItem->name }}</span>
                            <div class="top5-bar-wrap">
                                <div class="top5-bar" style="width: 0%;" data-width="{{ $barPercent }}%"></div>
                            </div>
                        </div>
                        <div class="top5-item-stats">
                            <span class="top5-sold">x{{ $item->total_sold }}</span>
                            <span class="top5-revenue">Rs. {{ number_format($item->total_revenue) }}</span>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="empty-card">No data available for this period.</div>
            @endif
        </div>
    </div>

</div>
@endsection

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    :root {
        --bg: #f1f5f9; --card-bg: #ffffff; --text-dark: #0f172a; --text-light: #64748b;
        --primary: #3CB2A1; 
        --primary-dark: #2E9A8A; 
        --primary-light: #E0F5F1;
        --gold: #f59e0b; --gold-light: #fef3c7;
        --red: #ef4444; --red-light: #fee2e2;
        --border: #e2e8f0;
    }
    body { background: var(--bg); font-family: 'Outfit', sans-serif; -webkit-font-smoothing: antialiased; }
    .analytics-container { padding: 25px; max-width: 1400px; margin: 0 auto; }

    /* Page Header & Filter */
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px; }
    .page-header h1 { font-size: 24px; font-weight: 800; color: var(--text-dark); margin: 0; }
    .filter-wrap { display: flex; align-items: center; gap: 10px; }
    .filter-select { padding: 10px 16px; border-radius: 12px; border: 1px solid var(--border); background: white; font-family: 'Outfit', sans-serif; font-weight: 600; font-size: 14px; color: var(--text-dark); cursor: pointer; outline: none; }
    .filter-select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(60, 178, 161, 0.15); }
    .custom-dates { display: flex; align-items: center; gap: 8px; }
    .date-input { padding: 9px 14px; border-radius: 12px; border: 1px solid var(--border); background: white; font-family: 'Outfit', sans-serif; font-weight: 500; font-size: 13px; color: var(--text-dark); outline: none; }
    .date-input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(60, 178, 161, 0.15); }
    .date-sep { font-size: 13px; color: var(--text-light); font-weight: 600; }
    .filter-btn { padding: 10px 22px; border-radius: 12px; border: none; background: var(--primary); color: white; font-family: 'Outfit', sans-serif; font-weight: 700; font-size: 14px; cursor: pointer; transition: 0.2s; }
    .filter-btn:hover { background: var(--primary-dark); transform: translateY(-1px); }

    /* Stats Grid */
    .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 25px; }
    .stat-card { background: var(--card-bg); padding: 24px; border-radius: 20px; display: flex; align-items: center; gap: 18px; border: 1px solid var(--border); box-shadow: 0 1px 3px rgba(0,0,0,0.04); transition: transform 0.2s; }
    .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.06); }
    .stat-icon-wrap { width: 56px; height: 56px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 26px; flex-shrink: 0; }
    .card-today-sale .stat-icon-wrap { background: #d1fae5; }
    .card-revenue .stat-icon-wrap { background: var(--primary-light); }
    .card-orders .stat-icon-wrap { background: var(--gold-light); }
    .stat-details { display: flex; flex-direction: column; }
    .stat-label { font-size: 13px; color: var(--text-light); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
    .stat-value { font-size: 26px; font-weight: 800; color: var(--text-dark); line-height: 1.2; }
    .stat-sub { font-size: 11px; color: var(--text-light); font-weight: 500; margin-top: 2px; }

    /* Mid Grid */
    .mid-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px; }

    /* Star Item */
    .star-card { background: var(--card-bg); border-radius: 20px; border: 2px solid #fde68a; overflow: hidden; box-shadow: 0 4px 15px rgba(245, 158, 11, 0.1); }
    .star-header { background: linear-gradient(135deg, #fef3c7, #fde68a); padding: 16px 20px; display: flex; align-items: center; gap: 10px; }
    .star-icon { font-size: 22px; }
    .star-title { font-size: 15px; font-weight: 700; color: #92400e; }
    .star-body { padding: 24px 20px; display: flex; gap: 20px; align-items: flex-start; }
    .star-image-wrap { width: 100px; height: 100px; border-radius: 16px; overflow: hidden; flex-shrink: 0; border: 2px solid var(--gold-light); }
    .star-image-wrap img { width: 100%; height: 100%; object-fit: cover; }
    .star-info { flex: 1; }
    .star-info h3 { font-size: 20px; font-weight: 800; color: var(--text-dark); margin: 0 0 4px; }
    .star-price { font-size: 14px; color: var(--text-light); font-weight: 500; margin: 0 0 16px; }
    .star-stats-row { display: flex; gap: 16px; }
    .star-stat { background: var(--gold-light); padding: 10px 14px; border-radius: 12px; display: flex; flex-direction: column; align-items: center; }
    .star-stat-num { font-size: 16px; font-weight: 800; color: #92400e; }
    .star-stat-label { font-size: 10px; color: #b45309; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
    .star-insight { padding: 14px 20px; background: #fffbeb; border-top: 1px solid #fde68a; font-size: 13px; color: #92400e; font-weight: 500; }

    /* Peak Hours */
    .peak-card { background: var(--card-bg); border-radius: 20px; border: 1px solid var(--border); overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.04); }
    .peak-header { padding: 16px 20px; display: flex; align-items: center; gap: 10px; border-bottom: 1px solid var(--border); }
    .peak-icon { font-size: 22px; }
    .peak-title { font-size: 16px; font-weight: 700; color: var(--text-dark); }
    .peak-body { padding: 20px; }
    .peak-bars { display: flex; flex-direction: column; gap: 12px; }
    .pbar-row { display: flex; align-items: center; gap: 12px; }
    .pbar-time { width: 55px; font-size: 13px; color: var(--text-light); text-align: right; flex-shrink: 0; }
    .pbar-track { flex: 1; height: 24px; background: #f1f5f9; border-radius: 8px; overflow: hidden; }
    .pbar-fill { height: 100%; border-radius: 8px; }
    .pbar-num { width: 35px; font-size: 13px; font-weight: 700; color: var(--text-dark); }

    /* Top 5 */
    .top5-card { background: var(--card-bg); border-radius: 20px; border: 1px solid var(--border); overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.04); }
    .top5-header { padding: 16px 20px; display: flex; align-items: center; gap: 10px; border-bottom: 1px solid var(--border); }
    .top5-icon { font-size: 22px; }
    .top5-title { font-size: 15px; font-weight: 700; color: var(--text-dark); }
    .top5-body { padding: 16px 20px; }
    .top5-row { display: flex; align-items: center; gap: 14px; padding: 14px 0; border-bottom: 1px solid #f8fafc; }
    .top5-row:last-child { border-bottom: none; }
    .top5-rank { font-size: 20px; width: 32px; text-align: center; flex-shrink: 0; }
    .top5-item-img { width: 46px; height: 46px; border-radius: 12px; overflow: hidden; flex-shrink: 0; border: 1px solid var(--border); }
    .top5-item-img img { width: 100%; height: 100%; object-fit: cover; }
    .top5-item-info { flex: 1; min-width: 0; }
    .top5-item-name { font-size: 15px; font-weight: 700; color: var(--text-dark); display: block; margin-bottom: 6px; }
    .top5-bar-wrap { height: 8px; background: #f1f5f9; border-radius: 10px; overflow: hidden; }
    .top5-bar { height: 100%; background: linear-gradient(90deg, var(--primary-light), var(--primary)); border-radius: 10px; }
    .top5-item-stats { display: flex; flex-direction: column; align-items: flex-end; flex-shrink: 0; gap: 2px; }
    .top5-sold { font-size: 16px; font-weight: 800; color: var(--text-dark); }
    .top5-revenue { font-size: 12px; color: var(--text-light); font-weight: 600; }

    .empty-card { padding: 40px; text-align: center; color: var(--text-light); font-weight: 500; }

    /* Responsive */
    @media (max-width: 1024px) { .mid-grid { grid-template-columns: 1fr; } }
    @media (max-width: 768px) {
        .analytics-container { padding: 15px; }
        .stats-grid { grid-template-columns: 1fr; }
        .page-header { flex-direction: column; align-items: flex-start; }
        .filter-wrap { width: 100%; flex-wrap: wrap; }
        .star-body { flex-direction: column; align-items: center; text-align: center; }
        .star-stats-row { justify-content: center; }
        .top5-item-info { display: none; }
    }
</style>
@endpush

@push('scripts')
<script>
    // Show/Hide Custom Dates
    document.getElementById('filterSelect').addEventListener('change', function() {
        document.getElementById('customDates').style.display = this.value === 'custom' ? 'flex' : 'none';
    });

    document.addEventListener('DOMContentLoaded', function() {
        if (document.getElementById('filterSelect').value === 'custom') {
            document.getElementById('customDates').style.display = 'flex';
        }

        // ✅ GSAP Animations
        if (typeof gsap !== 'undefined') {
            // Stats Cards
            gsap.from(".stat-card", { y: -30, opacity: 0, duration: 0.6, stagger: 0.1, ease: "back.out(1.7)" });
            
            // Star & Peak Cards
            gsap.from(".star-card", { x: -40, opacity: 0, duration: 0.7, delay: 0.2, ease: "power2.out" });
            gsap.from(".peak-card", { x: 40, opacity: 0, duration: 0.7, delay: 0.2, ease: "power2.out" });

            // Peak Hour Bars Slide In
            gsap.from(".pbar-row", { x: 30, opacity: 0, duration: 0.4, stagger: 0.05, delay: 0.4, ease: "power2.out" });
            
            // Peak Hour Bar Widths Fill Animation
            gsap.to(".pbar-fill", { 
                width: function(i, el) { return el.getAttribute('data-width'); }, 
                duration: 0.8, 
                stagger: 0.06, 
                delay: 0.6, 
                ease: "power2.out" 
            });

            // Top 5 Card
            gsap.from(".top5-card", { y: 30, opacity: 0, duration: 0.6, delay: 0.3, ease: "power2.out" });
            
            // Top 5 Rows Slide In
            gsap.from(".top5-row", { x: -30, opacity: 0, duration: 0.4, stagger: 0.08, delay: 0.5, ease: "power2.out" });

            // Top 5 Bar Widths Fill Animation
            gsap.to(".top5-bar", { 
                width: function(i, el) { return el.getAttribute('data-width'); }, 
                duration: 0.8, 
                stagger: 0.1, 
                delay: 0.7, 
                ease: "power2.out" 
            });
        } else {
            // Fallback if GSAP is not loaded
            document.querySelectorAll('.pbar-fill').forEach(el => {
                el.style.width = el.getAttribute('data-width');
            });
            document.querySelectorAll('.top5-bar').forEach(el => {
                el.style.width = el.getAttribute('data-width');
            });
        }
    });
</script>
@endpush