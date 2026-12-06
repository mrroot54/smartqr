@extends('layouts.admin')

@section('title', 'Create New Menu Item')

@section('content')
    <!-- Page Specific CSS -->
    <style>
        /* Toggle Switch Styling */
        .toggle-switch {
            position: relative;
            width: 46px;
            height: 26px;
            background: #D1D5DB; /* Light Grey when OFF */
            border-radius: 26px;
            cursor: pointer;
            transition: background 0.3s;
            flex-shrink: 0;
        }
        
        .toggle-switch.active {
            background: #14B8A6; /* Teal Color when ON */
        }

        .toggle-switch::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            background: #fff;
            border-radius: 50%;
            top: 3px;
            left: 3px;
            transition: transform 0.3s;
            box-shadow: 0 1px 3px rgba(0,0,0,0.2);
        }

        .toggle-switch.active::after {
            transform: translateX(20px);
        }

        /* Improved Highlight Option Styling */
        .highlight-option {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 16px;
            background-color: #F9FAFB; /* Very light grey background */
            border: 1px solid #E5E7EB;
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .highlight-option:hover {
            border-color: #14B8A6; /* Teal border on hover */
            background-color: #F0FDFA; /* Very light teal on hover */
        }
        
        .highlight-option.active {
             border-color: #14B8A6;
             background-color: #F0FDFA;
        }

        .highlight-label {
            font-size: 0.9375rem; /* Slightly larger text */
            font-weight: 600;
            color: #111827;
            margin-bottom: 2px;
        }

        .highlight-desc {
            font-size: 0.8125rem;
            color: #6B7280;
        }
    </style>

    <!-- Page Header -->
    <div class="page-header-wrapper" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <a href="{{ route('admin.menu-items.index') }}" class="back-btn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
            </a>
            <div>
                <h1 class="header-title" style="font-size: 1.25rem;">New Item</h1>
                <p class="header-subtitle">Add a new menu item</p>
            </div>
        </div>
    </div>

    <!-- Form Start -->
    <form action="{{ route('admin.menu-items.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Image Upload -->
        <div class="card mb-4">
            <div class="card-body">
                <label class="form-label">Item Image</label>
                <div class="image-upload" onclick="document.getElementById('imageInput').click()">
                    <svg class="image-upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                        <circle cx="9" cy="9" r="2"/>
                        <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>
                    </svg>
                    <span class="image-upload-text" id="imageNameDisplay">Tap to upload image</span>
                    <img id="imagePreview" class="image-upload-preview" style="display:none;" alt="Preview">
                    <input type="file" name="image" id="imageInput" accept="image/*" style="display: none;" onchange="showFileName(this)">
                </div>
                @error('image')
                    <span class="text-danger" style="font-size: 0.8rem; color: #EF4444;">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Basic Info -->
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Basic Information</h3>
            </div>
            <div class="card-body">
                <!-- Name -->
                <div class="form-group">
                    <label class="form-label" for="name">Item Name *</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        class="form-input @error('name') is-invalid @enderror" 
                        placeholder="e.g., Garden Fresh Salad"
                        value="{{ old('name') }}"
                        required
                    >
                    @error('name')
                        <span class="text-danger" style="font-size: 0.8rem; color: #EF4444;">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Description -->
                <div class="form-group">
                    <label class="form-label" for="description">Description</label>
                    <textarea 
                        id="description" 
                        name="description" 
                        class="form-input form-textarea" 
                        placeholder="Describe this menu item..."
                        rows="3"
                    >{{ old('description') }}</textarea>
                </div>
                
                <!-- Price -->
                <div class="form-group">
                    <label class="form-label" for="price">Price (₹) *</label>
                    <div class="price-input-wrapper">
                        <span class="currency">₹</span>
                        <input 
                            type="number" 
                            id="price" 
                            name="price" 
                            class="form-input" 
                            placeholder="0.00"
                            step="0.01"
                            min="0"
                            value="{{ old('price') }}"
                            required
                        >
                    </div>
                </div>

                <!-- Category -->
                <div class="form-group">
                    <label class="form-label" for="category_id">Category *</label>
                    <select id="category_id" name="category_id" class="form-input form-select" required>
                        <option value="">Select a category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Counter -->
                <div class="form-group">
                    <label class="form-label" for="counter_id">Counter / Kitchen Station</label>
                    <select id="counter_id" name="counter_id" class="form-input form-select">
                        <option value="">Select a counter (Optional)</option>
                        @foreach ($counters as $counter)
                            <option value="{{ $counter->id }}" {{ old('counter_id') == $counter->id ? 'selected' : '' }}>
                                {{ $counter->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Menu Highlights (Improved Visibility) -->
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Menu Highlights</h3>
                <p class="card-description">Mark special attributes for this item</p>
            </div>
            <div class="card-body" style="display: flex; flex-direction: column; gap: 12px;">
                
                <!-- Option 1: Top Selling -->
                <div class="highlight-option">
                    <div>
                        <div class="highlight-label">Top Selling</div>
                        <div class="highlight-desc">Show as a popular item</div>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" name="is_top_selling" style="display: none;">
                    </label>
                </div>
                
                <!-- Option 2: Special -->
                <div class="highlight-option">
                    <div>
                        <div class="highlight-label">Special</div>
                        <div class="highlight-desc">Today's special or limited offer</div>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" name="is_special" style="display: none;">
                    </label>
                </div>
                
                <!-- Option 3: Recommended -->
                <div class="highlight-option">
                    <div>
                        <div class="highlight-label">Recommended</div>
                        <div class="highlight-desc">Chef's recommendation</div>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" name="is_recommended" style="display: none;">
                    </label>
                </div>

            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-full btn-lg">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Create Item
        </button>
    </form>
@endsection

@push('scripts')
    <script>
        // Show selected file name
        function showFileName(input) {
            const display = document.getElementById('imageNameDisplay');
            if (input.files && input.files[0]) {
                const pv = document.getElementById('imagePreview'); pv.src = URL.createObjectURL(input.files[0]); pv.style.display = 'block'; document.querySelector('.image-upload-icon').style.display = 'none'; display.style.display = 'none';
                display.style.color = '#14B8A6';
            }
        }

        // Toggle Switch Logic
        document.querySelectorAll('.toggle-switch').forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.preventDefault(); // Prevent default if needed
                const checkbox = this.querySelector('input[type="checkbox"]');
                checkbox.checked = !checkbox.checked;
                
                // Toggle visual active state
                this.classList.toggle('active', checkbox.checked);
                
                // Toggle parent box active state for highlight effect
                const parentBox = this.closest('.highlight-option');
                if(parentBox) {
                    parentBox.classList.toggle('active', checkbox.checked);
                }
            });
            
            // Initialize state (All OFF by default)
            const checkbox = toggle.querySelector('input[type="checkbox"]');
            if(checkbox.checked) {
                toggle.classList.add('active');
                const parentBox = toggle.closest('.highlight-option');
                if(parentBox) parentBox.classList.add('active');
            }
        });
    </script>
@endpush