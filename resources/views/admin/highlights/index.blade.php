@extends('layouts.admin')

@section('title', 'Highlights Manager')

@section('content')
    <div class="page-header">
        <div class="header-row">
            <div class="header-left-group">
                <a href="{{ route('admin.dashboard') }}" class="back-btn">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 12H5M12 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div class="header-text">
                    <h1>Highlights Manager</h1>
                    <p>Select category and manage items.</p>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- CENTER Dropdown -->
    <div class="selector-wrapper">
        <div class="custom-select-box">
            <select id="mainSelector" onchange="changeView()">
                <option value="top-selling" selected>🔥 Top Selling</option>
                <option value="special">⭐ Special Items</option>
                <option value="recommended">👍 Recommended</option>
            </select>
        </div>
    </div>

    <!-- Dynamic Content -->
    <div class="content-wrapper">
        
        <!-- Section 1: Top Selling -->
        <div id="section-top-selling" class="content-section active">
            <div class="section-header">
                <h3>Top Selling Items</h3>
                <!-- ✅ UPDATED: Button is now a Redirect Link -->
                <a href="{{ route('admin.highlights.add', ['type' => 'is_top_selling']) }}" class="btn-add">+ Add New</a>
            </div>
            <div class="items-grid">
                @forelse($topSelling as $item)
                    <div class="item-card">
                        @if($item->image)
                            <img src="{{ asset('storage/menu_items/small/' . $item->image) }}" class="item-img" alt="{{ $item->name }}">
                        @else
                            <div class="item-img" style="display:flex;align-items:center;justify-content:center;color:#ccc;">No Img</div>
                        @endif
                        <div class="sno-badge">{{ $loop->iteration }}</div>
                        <div class="item-body">
                            <div class="item-name">{{ $item->name }}</div>
                            <div class="item-price">₹{{ $item->price }}</div>
                        </div>
                        <!-- Remove Button Placeholder -->
                        <a href="#" class="remove-btn" onclick="return false;">&times;</a>
                    </div>
                @empty
                    <div class="empty-state">No items found.</div>
                @endforelse
            </div>
        </div>

        <!-- Section 2: Special Items -->
        <div id="section-special" class="content-section">
            <div class="section-header">
                <h3>Special Items</h3>
                <!-- ✅ UPDATED: Redirect Link -->
                <a href="{{ route('admin.highlights.add', ['type' => 'is_special']) }}" class="btn-add">+ Add New</a>
            </div>
            <div class="items-grid">
                @forelse($specials as $item)
                    <div class="item-card">
                        @if($item->image)
                            <img src="{{ asset('storage/menu_items/small/' . $item->image) }}" class="item-img" alt="{{ $item->name }}">
                        @else
                            <div class="item-img" style="display:flex;align-items:center;justify-content:center;color:#ccc;">No Img</div>
                        @endif
                        <div class="sno-badge">{{ $loop->iteration }}</div>
                        <div class="item-body">
                            <div class="item-name">{{ $item->name }}</div>
                            <div class="item-price">₹{{ $item->price }}</div>
                        </div>
                        <a href="#" class="remove-btn" onclick="return false;">&times;</a>
                    </div>
                @empty
                    <div class="empty-state">No items found.</div>
                @endforelse
            </div>
        </div>

        <!-- Section 3: Recommended -->
        <div id="section-recommended" class="content-section">
            <div class="section-header">
                <h3>Recommended Items</h3>
                <!-- ✅ UPDATED: Redirect Link -->
                <a href="{{ route('admin.highlights.add', ['type' => 'is_recommended']) }}" class="btn-add">+ Add New</a>
            </div>
            <div class="items-grid">
                @forelse($recommended as $item)
                    <div class="item-card">
                        @if($item->image)
                            <img src="{{ asset('storage/menu_items/small/' . $item->image) }}" class="item-img" alt="{{ $item->name }}">
                        @else
                            <div class="item-img" style="display:flex;align-items:center;justify-content:center;color:#ccc;">No Img</div>
                        @endif
                        <div class="sno-badge">{{ $loop->iteration }}</div>
                        <div class="item-body">
                            <div class="item-name">{{ $item->name }}</div>
                            <div class="item-price">₹{{ $item->price }}</div>
                        </div>
                        <a href="#" class="remove-btn" onclick="return false;">&times;</a>
                    </div>
                @empty
                    <div class="empty-state">No items found.</div>
                @endforelse
            </div>
        </div>

    </div>
@endsection

@push('styles')
<style>
    h1, h2, h3, h4 { font-family: 'Poppins', sans-serif; }
    body, p, span, a, button, select { font-family: 'Inter', sans-serif; }

    .header-row { display: flex; justify-content: space-between; align-items: center; gap: 15px; }
    .back-btn { background: #fff; padding: 8px; border-radius: 50%; border: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: center; color: #475569; text-decoration: none; }
    .header-text h1 { margin: 0; font-size: 1.5rem; }
    .header-text p { margin: 5px 0 0 0; color: #64748b; }

    .selector-wrapper { display: flex; justify-content: center; margin: 30px 0; position: relative; z-index: 1;}
    .custom-select-box select {
        appearance: none; background: #fff; border: 2px solid #14B8A6;
        padding: 14px 60px 14px 30px; border-radius: 50px; font-size: 1.1rem;
        font-weight: 600; color: #0f172a; cursor: pointer;
        box-shadow: 0 4px 6px -1px rgba(20, 184, 166, 0.2);
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%2314B8A6' stroke-linecap='round' stroke-linejoin='round' stroke-width='2.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 20px center; background-repeat: no-repeat;
    }

    .content-section { display: none !important; }
    .content-section.active { display: block !important; }
    .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #e2e8f0; padding-bottom: 15px; position: relative; z-index: 2; }
    .section-header h3 { margin: 0; font-size: 1.25rem; }
    .btn-add { background: #14B8A6; color: white; padding: 8px 20px; border-radius: 8px; border: none; font-weight: 600; cursor: pointer; text-decoration: none !important; display: inline-block; position: relative; z-index: 10; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
    
    .items-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; }
    .item-card { background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; position: relative; }
    .item-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.05); transform: translateY(-2px); }
    
    .sno-badge {
        position: absolute; top: 10px; left: 10px; background: #14B8A6; color: white;
        width: 24px; height: 24px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; font-weight: 600; z-index: 10;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .item-img { width: 100%; height: 120px; object-fit: cover; background: #f1f5f9; }
    .item-body { padding: 12px; text-align: center; }
    .item-name { font-weight: 600; color: #0f172a; font-size: 0.95rem; }
    .item-price { font-size: 0.85rem; color: #64748b; margin-top: 4px; }
    
    .remove-btn {
        position: absolute; top: 10px; right: 10px; background: rgba(255,255,255,0.9);
        border: 1px solid #fecaca; color: #dc2626; border-radius: 50%;
        width: 24px; height: 24px; display: flex; align-items: center; justify-content: center;
        cursor: pointer; opacity: 0; transition: opacity 0.2s;
    }
    .item-card:hover .remove-btn { opacity: 1; }

    .empty-state { grid-column: 1/-1; text-align: center; padding: 40px; color: #94a3b8; background: #f8fafc; border-radius: 12px; border: 1px dashed #e2e8f0; }

    @media (max-width: 768px) { .items-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@push('scripts')
<script>
    // 1. Section Switcher (Simple JS)
    function changeView() {
        var val = document.getElementById('mainSelector').value;
        document.querySelectorAll('.content-section').forEach(el => el.classList.remove('active'));
        var target = document.getElementById('section-' + val);
        if(target) target.classList.add('active');
    }

    // 2. Initialize
    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('mainSelector').value = 'top-selling';
        changeView();
    });
</script>
@endpush