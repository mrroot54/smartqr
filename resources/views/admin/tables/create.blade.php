@extends('layouts.admin')

@section('title', 'New Table')

@section('content')
    <!-- Page Specific Header -->
    <div class="page-header-wrapper" style="margin-bottom: 20px;">
        <div class="header-left" style="display: flex; align-items: center; gap: 12px;">
            <a href="{{ route('admin.tables.index') }}" class="back-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
            </a>
            <div>
                <h1 class="header-title" style="font-size: 1.25rem; font-weight: 600;">New Table</h1>
                <p class="header-subtitle" style="font-size: 0.875rem;">Add a new dining table & generate QR</p>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.tables.store') }}" method="POST" id="table-form">
                @csrf
                
                <div class="form-group">
                    <label class="form-label" for="table_number">Table Number *</label>
                    <input 
                        type="number" 
                        id="table_number" 
                        name="table_number" 
                        class="form-input" 
                        placeholder="e.g., 5"
                        value="{{ old('table_number') }}"
                        required
                        autofocus
                    >
                    <!-- Success Hint -->
                    <p class="text-muted mt-1" style="font-size: 0.8125rem; color: #6B7280;">
                        A unique QR code will be generated automatically for this table.
                    </p>
                    
                    @error('table_number')
                        <p class="text-danger mt-1" style="font-size: 0.8125rem; color: #EF4444;">{{ $message }}</p>
                    @enderror
                </div>
                
                <button type="submit" class="btn btn-primary btn-full btn-lg mt-4">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    Create Table
                </button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Future: Add live preview of QR if needed
        });
    </script>
@endpush