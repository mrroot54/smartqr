@extends('layouts.admin')

@section('title', 'Edit Menu Item')

@section('content')
    <!-- Page Specific Styles (Matching Index Page) -->
    <style>
        .edit-form-card {
            background: #fff;
            border: 1px solid var(--border-light, #E5E7EB);
            border-radius: var(--radius-md, 8px);
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .form-group { margin-bottom: 20px; }
        .form-label { font-weight: 600; color: #374151; font-size: 0.875rem; margin-bottom: 8px; display: block; }
        .form-control {
            width: 100%; padding: 10px 12px; border: 1px solid #D1D5DB; border-radius: 6px;
            font-size: 0.9375rem; transition: border 0.2s;
        }
        .form-control:focus { outline: none; border-color: var(--primary, #4F46E5); box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }
        
        /* Checkbox Styling */
        .status-grid {
            display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px;
            background: #F9FAFB; padding: 16px; border-radius: 8px; border: 1px solid #F3F4F6;
        }
        .status-item {
            display: flex; align-items: center; gap: 10px; cursor: pointer;
        }
        .status-item input { width: 18px; height: 18px; accent-color: var(--primary, #4F46E5); }
        .status-item label { margin: 0; cursor: pointer; font-size: 0.9rem; color: #4B5563; }

        /* Current Image Box */
        .current-img-box {
            margin-top: 10px; padding: 10px; background: #F3F4F6; border-radius: 6px;
            display: inline-flex; align-items: center; gap: 10px;
        }
        .current-img-box img { border-radius: 4px; object-fit: cover; }
        .current-img-box small { color: #6B7280; }
    </style>

    <!-- Page Header (Similar to Index) -->
    <div class="page-header-wrapper" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <a href="{{ route('admin.menu-items.index') }}" class="back-btn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
            </a>
            <div>
                <h1 class="header-title" style="font-size: 1.25rem;">Edit Item</h1>
                <p class="header-subtitle">Updating: {{ $menuItem->name }}</p>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="edit-form-card">
        <form action="{{ route('admin.menu-items.update', $menuItem->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <!-- Left Column -->
                <div class="col-md-6">
                    <!-- Name -->
                    <div class="form-group">
                        <label class="form-label">Item Name *</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $menuItem->name) }}" required>
                    </div>

                    <!-- Category -->
                    <div class="form-group">
                        <label class="form-label">Category *</label>
                        <select name="category_id" class="form-control" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $menuItem->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Counter -->
                    <div class="form-group">
                        <label class="form-label">Counter</label>
                        <select name="counter_id" class="form-control">
                            <option value="">None</option>
                            @foreach($counters as $counter)
                                <option value="{{ $counter->id }}" {{ $menuItem->counter_id == $counter->id ? 'selected' : '' }}>
                                    {{ $counter->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Price & Stock Row -->
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-label">Price (₹) *</label>
                                <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $menuItem->price) }}" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-label">Stock Qty</label>
                                <input type="number" name="stock_quantity" class="form-control" value="{{ old('stock_quantity', $menuItem->stock_quantity) }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-md-6">
                    <!-- Description -->
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $menuItem->description) }}</textarea>
                    </div>

                    <!-- Image -->
                    <div class="form-group">
                        <label class="form-label">Item Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        
                        @if($menuItem->image)
                            <div class="current-img-box" style="display:flex; align-items:center; gap:12px;">
                                <img src="{{ Str::startsWith($menuItem->image, 'http') ? $menuItem->image : asset('storage/menu_items/small/' . $menuItem->image) }}" width="60" height="60" alt="">
                                <small>Current Image</small>
                                <button type="submit" form="delete-image-form" class="btn btn-danger btn-sm"
                                        style="margin-left:auto; background:#EF4444; color:#fff; border:none; padding:6px 12px; border-radius:8px; cursor:pointer; font-size:0.8rem;"
                                        onclick="return confirm('Is image ko delete karna hai?')">
                                    Delete Image
                                </button>
                            </div>
                        @endif
                    </div>

                    <!-- Status Checkboxes -->
                    <div class="form-group">
                        <label class="form-label" style="margin-bottom: 12px;">Status & Tags</label>
                        <div class="status-grid">
                            <div class="status-item">
                                <input type="checkbox" id="is_available" name="is_available" value="1" {{ $menuItem->is_available ? 'checked' : '' }}>
                                <label for="is_available">Available</label>
                            </div>
                            <div class="status-item">
                                <input type="checkbox" id="is_top_selling" name="is_top_selling" value="1" {{ $menuItem->is_top_selling ? 'checked' : '' }}>
                                <label for="is_top_selling">Top Selling</label>
                            </div>
                            <div class="status-item">
                                <input type="checkbox" id="is_special" name="is_special" value="1" {{ $menuItem->is_special ? 'checked' : '' }}>
                                <label for="is_special">Special</label>
                            </div>
                            <div class="status-item">
                                <input type="checkbox" id="is_recommended" name="is_recommended" value="1" {{ $menuItem->is_recommended ? 'checked' : '' }}>
                                <label for="is_recommended">Recommended</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <hr style="margin: 24px 0;">

            <!-- Buttons -->
            <div style="display: flex; justify-content: flex-end; gap: 12px;">
                <a href="{{ route('admin.menu-items.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Item</button>
            </div>
        </form>

        @if($menuItem->image)
        <form id="delete-image-form" action="{{ route('admin.menu-items.image.destroy', $menuItem) }}" method="POST" style="display:none;">
            @csrf
            @method('DELETE')
        </form>
        @endif
    </div>
@endsection