@extends('layouts.admin')

@section('title', 'New Category')

@section('content')
    <!-- Page Specific Header -->
    <div class="page-header-wrapper" style="margin-bottom: 20px;">
        <div class="header-left" style="display: flex; align-items: center; gap: 12px;">
            <a href="{{ route('admin.categories.index') }}" class="back-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
            </a>
            <div>
                <h1 class="header-title" style="font-size: 1.25rem; font-weight: 600;">New Category</h1>
                <p class="header-subtitle" style="font-size: 0.875rem;">Add a new menu category</p>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.categories.store') }}" method="POST" id="category-form">
                @csrf
                
                <div class="form-group">
                    <label class="form-label" for="name">Category Name *</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        class="form-input" 
                        placeholder="e.g., Main Course"
                        value="{{ old('name') }}"
                        required
                    >
                    @error('name')
                        <p class="text-danger mt-1" style="font-size: 0.8125rem; color: #EF4444;">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="order">Display Order</label>
                    <input 
                        type="number" 
                        id="order" 
                        name="order" 
                        class="form-input" 
                        placeholder="1"
                        min="1"
                        value="{{ old('order', $nextOrderNumber ?? 1) }}"
                    >
                    <p class="text-muted mt-1" style="font-size: 0.8125rem;">Categories are displayed in ascending order.</p>
                </div>
                
                <button type="submit" class="btn btn-primary btn-full btn-lg mt-4">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    Create Category
                </button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Animation logic if needed
        });
    </script>
@endpush