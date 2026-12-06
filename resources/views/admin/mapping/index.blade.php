@extends('layouts.admin')

@section('title', 'Counter Mapping')

@section('content')
    <!-- MAIN WRAPPER: Added specific class to handle bottom nav gap -->
    <div class="mapping-page-wrapper">
        
        <!-- Header Section -->
        <div class="page-header">
            <div class="header-flex">
                <a href="{{ route('admin.dashboard') }}" class="back-btn">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 12H5M12 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div class="header-text">
                    <h1>Counter Mapping</h1>
                    <p>Assign food items to counters</p>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <!-- CARD LIST CONTAINER -->
        <div class="card-container">
            @forelse($counters as $counter)
                <div class="map-card">
                    <!-- Card Header -->
                    <div class="map-card-head">
                        <div>
                            <h3>{{ $counter->name }}</h3>
                            <span class="code-badge">{{ $counter->code }}</span>
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="map-card-body">
                        <!-- ✅ REMOVED: Assigned Staff List & Add Staff Form Section -->
                        
                        <!-- ✅ UPDATED: Food Items Mapping Section with Search & S.No -->
                        <div class="food-section">
                            <h4>Assigned Food Items</h4>
                            
                            <!-- Already Assigned Food List -->
                            <div class="assigned-food-list">
                                @if($counter->menuItems->count() > 0)
                                    @foreach($counter->menuItems as $index => $food)
                                        <div class="food-chip">
                                            <span>({{ $index + 1 }}) {{ $food->name }}</span>
                                            <form action="{{ route('admin.mapping.unassign-food') }}" method="POST" onsubmit="return confirm('Remove this food item?');">
                                                @csrf
                                                <input type="hidden" name="menu_item_id" value="{{ $food->id }}">
                                                <button type="submit" class="chip-remove">×</button>
                                            </form>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="no-data">No Food Assigned</div>
                                @endif
                            </div>

                            <!-- Available Food Checkboxes -->
                            @if($availableFoodItems->count() > 0)
                                <form action="{{ route('admin.mapping.assign-food') }}" method="POST" class="assign-food-form">
                                    @csrf
                                    <input type="hidden" name="counter_id" value="{{ $counter->id }}">
                                    
                                    <!-- Search Input -->
                                    <div class="search-wrapper">
                                        <input type="text" id="searchFood-{{ $counter->id }}" class="food-search-input" placeholder="Search food to assign...">
                                    </div>

                                    <!-- Food List -->
                                    <div class="food-checkbox-list" id="foodList-{{ $counter->id }}">
                                        @foreach($availableFoodItems as $food)
                                            <label class="custom-checkbox">
                                                <input type="checkbox" name="menu_item_ids[]" value="{{ $food->id }}">
                                                <span class="food-name">{{ $food->name }}</span>
                                                <span class="food-price">Rs. {{ number_format($food->price) }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    
                                    <button type="submit" class="form-btn food-save-btn">Assign Selected Food</button>
                                </form>
                            @endif
                        </div>

                    </div>
                </div>
            @empty
                <div class="no-counters">
                    <p>No counters found. <a href="{{ route('admin.counters.create') }}">Create One</a></p>
                </div>
            @endforelse
        </div>
    </div>
@endsection

@push('styles')
<style>
    /* ======================= */
    /* 🎨 GLOBAL RESET & FONTS */
    /* ======================= */
    h1, h2, h3, h4 { font-family: 'Poppins', sans-serif; margin: 0; }
    body, p, span, div, a, button, input, select { font-family: 'Inter', sans-serif; box-sizing: border-box; }

    /* MAIN WRAPPER: Push content up from bottom nav */
    .mapping-page-wrapper {
        padding-bottom: 120px; /* Safe space for Bottom Nav */
    }

    /* HEADER STYLE */
    .page-header { margin-bottom: 20px; }
    .header-flex { display: flex; align-items: center; gap: 15px; }
    
    .back-btn {
        background: #f1f5f9; width: 36px; height: 36px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center; color: #64748b;
        text-decoration: none; border: 1px solid #e2e8f0; transition: 0.2s;
    }
    .back-btn:hover { background: #e2e8f0; color: #0f172a; }
    
    .header-text h1 { font-size: 1.5rem; color: #0f172a; }
    .header-text p { font-size: 0.9rem; color: #64748b; margin-top: 2px; }

    /* ALERTS */
    .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 0.9rem; }
    .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

    /* ======================= */
    /* 🃏 CARD LAYOUT (DESKTOP) */
    /* ======================= */
    .card-container {
        display: grid;
        grid-template-columns: repeat(3, 1fr); /* 3 Columns on Desktop */
        gap: 20px;
    }

    /* Card Styling */
    .map-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        transition: box-shadow 0.3s;
    }
    .map-card:hover { box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }

    .map-card-head {
        background: #f8fafc;
        padding: 14px 16px;
        border-bottom: 1px solid #e2e8f0;
        display: flex; justify-content: space-between; align-items: center;
    }
    .map-card-head h3 { font-size: 1rem; color: #1e293b; margin-right: 10px; }
    .code-badge {
        background: #e0f2fe; color: #0284c7;
        padding: 4px 8px; border-radius: 6px; font-size: 0.7rem; font-weight: 600;
    }

    .map-card-body { padding: 16px; }

    .no-data { text-align: center; color: #94a3b8; padding: 20px 0; font-size: 0.85rem; }

    /* Empty State */
    .no-counters { grid-column: 1/-1; text-align: center; padding: 40px; color: #64748b; background: #fff; border-radius: 12px; }

    /* ======================= */
    /* 🍔 FOOD MAPPING STYLES  */
    /* ======================= */
    .food-section {
        border-top: 1px solid #f1f5f9;
        padding-top: 16px;
        margin-top: 10px;
    }

    .food-section h4 {
        font-size: 0.75rem;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    /* Assigned Food Chips */
    .assigned-food-list {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 16px;
    }

    .food-chip {
        display: flex;
        align-items: center;
        gap: 6px;
        background: #f0fdfa; /* Teal light */
        color: #0f766e;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
        border: 1px solid #ccfbf1;
    }

    .chip-remove {
        background: transparent;
        border: none;
        color: #ef4444;
        font-size: 16px;
        cursor: pointer;
        padding: 0;
        line-height: 1;
        font-weight: bold;
    }

    /* Search Input Styles */
    .search-wrapper {
        margin-bottom: 12px;
    }
    
    .food-search-input {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 0.9rem;
        outline: none;
        background: #fff;
        color: #334155;
        transition: border-color 0.2s;
    }
    
    .food-search-input:focus {
        border-color: #14b8a6;
        box-shadow: 0 0 0 2px rgba(20, 184, 166, 0.1);
    }

    /* Checkbox List */
    .assign-food-form {
        background: #f8fafc;
        padding: 12px;
        border-radius: 8px;
        border: 1px dashed #cbd5e1;
    }

    .food-checkbox-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 12px;
        max-height: 150px;
        overflow-y: auto;
    }

    /* Custom Checkbox */
    .custom-checkbox {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        font-size: 0.85rem;
        padding: 4px 0;
    }

    .custom-checkbox input[type="checkbox"] {
        width: 16px;
        height: 16px;
        accent-color: #14b8a6; /* Teal checkbox */
        cursor: pointer;
    }

    .food-name {
        flex: 1;
        color: #334155;
        font-weight: 500;
    }

    .food-price {
        color: #64748b;
        font-size: 0.8rem;
    }

    .food-save-btn {
        width: 100%;
        padding: 10px;
        background: #0f766e;
        font-size: 0.85rem;
    }

    .food-save-btn:hover {
        background: #115e59;
    }

    /* ======================= */
    /* 📱 MOBILE RESPONSIVE (FIX) */
    /* ======================= */
    @media (max-width: 1024px) {
        .card-container { grid-template-columns: repeat(2, 1fr); } /* Tablet: 2 Columns */
    }

    @media (max-width: 768px) {
        /* MOBILE: FORCE SINGLE COLUMN */
        .card-container {
            display: block; /* Reset Grid to Block */
        }

        .map-card {
            width: 100%; /* Full Width */
            margin-bottom: 20px; /* Gap between cards */
            border-radius: 12px;
        }

        /* Typography Adjustments */
        .header-text h1 { font-size: 1.25rem; }

        /* MOBILE: Food Section Adjustments */
        .assigned-food-list {
            gap: 6px;
        }
        .food-chip {
            font-size: 0.75rem;
            padding: 5px 8px;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // GSAP Animations
        gsap.from(".header-flex", { y: -20, opacity: 0, duration: 0.5, ease: "power2.out" });
        gsap.from(".map-card", { 
            y: 30, opacity: 0, scale: 0.98, duration: 0.5, 
            stagger: 0.1, ease: "power2.out", delay: 0.2 
        });

        // Live Search Functionality
        const searchInputs = document.querySelectorAll('.food-search-input');

        searchInputs.forEach(input => {
            input.addEventListener('keyup', function(e) {
                const counterId = this.id.split('-')[1];
                const listContainer = document.getElementById(`foodList-${counterId}`);
                const filter = this.value.toLowerCase();
                const items = listContainer.getElementsByClassName('custom-checkbox');

                for (let i = 0; i < items.length; i++) {
                    const nameSpan = items[i].getElementsByClassName('food-name')[0];
                    if (nameSpan) {
                        const txtValue = nameSpan.textContent || nameSpan.innerText;
                        if (txtValue.toLowerCase().indexOf(filter) > -1) {
                            items[i].style.display = "";
                        } else {
                            items[i].style.display = "none";
                        }
                    }
                }
            });
        });
    });
</script>
@endpush