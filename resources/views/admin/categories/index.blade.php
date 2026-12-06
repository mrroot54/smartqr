@extends('layouts.admin')

@section('title', 'Categories')

@section('content')
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        /* Base & Font Settings */
        body { font-family: 'Inter', sans-serif; background: #F9FAFB; }
        .header-title, .list-item-title, .modal-box-title { font-family: 'Poppins', sans-serif; }
        
        /* Header Styles */
        .page-header-wrapper { margin-bottom: 25px; }
        .header-title { font-size: 1.5rem; font-weight: 600; color: #111827; margin-bottom: 2px; }
        .header-subtitle { font-size: 0.9rem; color: #6B7280; }
        
        /* Search Styles */
        .search-box { position: relative; margin-bottom: 25px; }
        .search-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #9CA3AF; width: 18px; height: 18px; }
        .search-input { width: 100%; padding: 12px 12px 12px 42px; border: 1px solid #E5E7EB; border-radius: 8px; font-size: 0.95rem; background-color: #fff; }
        .search-input:focus { outline: none; border-color: #4F46E5; }
        
        /* List Item Styles */
        .list-item { background: #fff; border: 1px solid #E5E7EB; border-radius: 10px; padding: 16px 20px; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; transition: all 0.2s; }
        .list-item:hover { border-color: #D1D5DB; box-shadow: 0 2px 4px rgba(0,0,0,0.04); }
        .list-item-title { font-size: 1.1rem; font-weight: 600; color: #1F2937; margin-bottom: 4px; }
        .list-item-subtitle { font-size: 0.85rem; color: #6B7280; }
        .list-item-actions { display: flex; gap: 8px; }
        .btn-sm { padding: 6px 10px; font-size: 0.85rem; }

        /* --- MODAL STYLES (Global Ready) --- */
        .custom-modal-overlay {
            display: none;
            position: fixed;
            inset: 0; /* Full Screen */
            background: rgba(0, 0, 0, 0.6);
            z-index: 9999;
            
            /* Centering */
            align-items: center;
            justify-content: center;
            
            /* Mobile Safe Area - Adjust this if needed */
            padding: 20px;
            padding-bottom: 100px; /* Extra space to push modal up from bottom nav */
        }

        .custom-modal-overlay.active {
            display: flex;
        }

        .custom-modal-box {
            width: 100%;
            max-width: 400px;
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            text-align: center;
            box-shadow: 0 20px 25px rgba(0,0,0,0.15);
            
            /* Dynamic Height for Mobile Browsers */
            max-height: 85dvh; 
            
            overflow-y: auto;
            animation: modalSlideUp 0.3s ease-out;
        }

        @keyframes modalSlideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Other Modal Styles */
        .modal-icon-circle { width: 60px; height: 60px; background: #FEF2F2; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto; color: #EF4444; }
        .modal-box-title { font-size: 1.2rem; font-weight: 600; color: #111827; margin-bottom: 10px; }
        .modal-box-desc { font-size: 0.9rem; color: #6B7280; margin-bottom: 24px; line-height: 1.5; }
        .modal-box-desc strong { color: #111827; }
        .modal-actions-btns { display: flex; flex-direction: column; gap: 12px; width: 100%; }
        .modal-actions-btns .btn { width: 100%; padding: 12px; font-size: 0.95rem; font-weight: 600; border-radius: 8px; border: none; cursor: pointer; }
        .btn-secondary { background: #F3F4F6; color: #374151; }
        .btn-danger { background: #EF4444; color: white; }
    </style>

    <!-- Header -->
    <div class="page-header-wrapper" style="display: flex; justify-content: space-between; align-items: center;">
        <div class="header-left" style="display: flex; align-items: center; gap: 12px;">
            <a href="{{ route('admin.dashboard') }}" class="back-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
            </a>
            <div>
                <h1 class="header-title">Categories</h1>
                <p class="header-subtitle">Manage menu categories</p>
            </div>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
            Add
        </a>
    </div>

    <!-- Search -->
    <div class="search-box">
        <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
        <input type="text" class="search-input" placeholder="Search categories..." id="category-search">
    </div>

    <!-- List -->
    <div class="list" id="categories-list">
        @forelse($categories as $category)
            <div class="list-item" data-name="{{ $category->name }}">
                <div class="list-item-content">
                    <div class="list-item-title">{{ $category->name }}</div>
                    <div class="list-item-subtitle">Order: {{ $category->order }}</div>
                </div>
                <div class="list-item-actions">
                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-secondary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </a>
                    
                    <!-- Delete Button -->
                    <button class="btn btn-sm btn-danger delete-btn" 
                            data-id="{{ $category->id }}" 
                            data-name="{{ $category->name }}">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                    </button>
                </div>
            </div>
        @empty
            <div class="text-center" style="padding: 40px; color: #6B7280;">
                <p>No categories found.</p>
                <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm mt-2">Create First Category</a>
            </div>
        @endforelse
    </div>
@endsection

@push('scripts')
    <script>
        // 1. Search Logic
        document.getElementById('category-search').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const items = document.querySelectorAll('.list-item');
            items.forEach(item => {
                const name = item.getAttribute('data-name').toLowerCase();
                item.style.display = name.includes(searchTerm) ? 'flex' : 'none';
            });
        });

        // 2. Modal Logic
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                
                const modal = document.getElementById('deleteModal');
                const form = document.getElementById('modal-delete-form');
                const nameSpan = document.getElementById('modal-category-name');
                
                form.action = '/admin/categories/' + id;
                nameSpan.innerText = name;
                
                modal.classList.add('active');
                document.body.style.overflow = 'hidden'; 
            });
        });

        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.remove('active');
            document.body.style.overflow = ''; 
        }

        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) { closeDeleteModal(); }
        });
    </script>
@endpush

<!-- 🔥 PUSH MODAL TO LAYOUT STACK -->
@push('modals')
    <div class="custom-modal-overlay" id="deleteModal">
        <div class="custom-modal-box">
            <div class="modal-icon-circle">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 6h18M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                    <line x1="10" y1="11" x2="10" y2="17"/>
                    <line x1="14" y1="11" x2="14" y2="17"/>
                </svg>
            </div>
            <h3 class="modal-box-title">Delete Category?</h3>
            <p class="modal-box-desc">
                Are you sure? "<strong id="modal-category-name"></strong>" will be deleted permanently.
            </p>
            <div class="modal-actions-btns">
                <button class="btn btn-secondary" onclick="closeDeleteModal()">Cancel</button>
                <form id="modal-delete-form" action="" method="POST" style="display: contents;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                </form>
            </div>
        </div>
    </div>
@endpush