@extends('layouts.admin')

@section('title', 'Edit Category')

@section('content')
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        /* Base & Font Settings */
        body { font-family: 'Inter', sans-serif; background: #F9FAFB; }
        .header-title, .form-label { font-family: 'Poppins', sans-serif; }
        
        /* Header Styles */
        .page-header-wrapper { margin-bottom: 25px; }
        .header-title { font-size: 1.5rem; font-weight: 600; color: #111827; margin-bottom: 2px; }
        .header-subtitle { font-size: 0.9rem; color: #6B7280; }

        /* Card & Form Styles */
        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .card-body { padding: 25px; }
        
        .form-group { margin-bottom: 20px; }
        .form-label {
            display: block;
            font-size: 0.9rem;
            font-weight: 500;
            color: #374151;
            margin-bottom: 8px;
        }
        .form-input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #E5E7EB;
            border-radius: 8px;
            font-size: 0.95rem;
            transition: border-color 0.2s;
        }
        .form-input:focus {
            outline: none;
            border-color: #4F46E5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        .text-muted { color: #9CA3AF; font-size: 0.8rem; margin-top: 6px; }

        /* Buttons */
        .btn { font-family: 'Inter', sans-serif; cursor: pointer; transition: all 0.2s; }
        .btn-full { width: 100%; justify-content: center; }
        .btn-lg { padding: 14px; font-size: 1rem; }
        
        /* Delete Button in Header */
        .btn-ghost { background: transparent; border: none; padding: 8px; border-radius: 8px; }
        .btn-ghost:hover { background: #FEE2E2; }
        .text-danger { color: #EF4444; }

        /* --- 🔥 FIXED PERFECT CENTER POPUP (FROM PREVIOUS FIX) --- */
        .custom-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh; 
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
            visibility: hidden;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .custom-modal-overlay.active {
            visibility: visible;
            opacity: 1;
        }

        .custom-modal-box {
            width: 100%;
            max-width: 300px;
            background: #fff;
            border-radius: 12px;
            padding: 20px 15px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            transform: scale(0.9);
            transition: transform 0.3s ease;
        }

        .custom-modal-overlay.active .custom-modal-box {
            transform: scale(1);
        }

        .modal-icon-circle {
            width: 50px; height: 50px;
            background: #FEF2F2;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 15px auto;
            color: #EF4444;
        }

        .modal-box-title { font-size: 1.1rem; font-weight: 600; color: #111827; margin-bottom: 8px; font-family: 'Poppins', sans-serif; }
        .modal-box-desc { font-size: 0.85rem; color: #6B7280; margin-bottom: 20px; line-height: 1.4; }

        .modal-actions-btns { display: flex; flex-direction: column; gap: 10px; }
        .modal-actions-btns .btn { width: 100%; padding: 10px; border-radius: 8px; border: none; font-weight: 500; }
        
        .btn-secondary { background: #F3F4F6; color: #374151; }
        .btn-danger { background: #EF4444; color: white; }

        @media (min-width: 400px) { .modal-actions-btns { flex-direction: row; } }
    </style>

    <!-- Header -->
    <div class="page-header-wrapper" style="display: flex; justify-content: space-between; align-items: center;">
        <div class="header-left" style="display: flex; align-items: center; gap: 12px;">
            <a href="{{ route('admin.categories.index') }}" class="back-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
            </a>
            <div>
                <h1 class="header-title">Edit Category</h1>
                <p class="header-subtitle">Update category details</p>
            </div>
        </div>
        
        <!-- Delete Button (Top Right) -->
        <button class="btn btn-ghost text-danger delete-btn" data-id="{{ $category->id }}" data-name="{{ $category->name }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 6h18M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
            </svg>
        </button>
    </div>

    <!-- Main Content -->
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label" for="name">Category Name *</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        class="form-input" 
                        placeholder="e.g., Main Course"
                        value="{{ old('name', $category->name) }}"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="order">Display Order</label>
                    <input 
                        type="number" 
                        id="order" 
                        name="order" 
                        class="form-input" 
                        placeholder="1"
                        value="{{ old('order', $category->order) }}"
                        min="1"
                    >
                    <p class="text-muted">Categories are displayed in ascending order.</p>
                </div>
                
                <button type="submit" class="btn btn-primary btn-full btn-lg mt-4">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 8px;">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                    Save Changes
                </button>
            </form>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="custom-modal-overlay" id="deleteModal">
        <div class="custom-modal-box">
            <div class="modal-icon-circle">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 6h18M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                    <line x1="10" y1="11" x2="10" y2="17"/>
                    <line x1="14" y1="11" x2="14" y2="17"/>
                </svg>
            </div>
            
            <h3 class="modal-box-title">Delete Category?</h3>
            <p class="modal-box-desc">
                Are you sure? "<strong id="modal-category-name"></strong>" will be deleted.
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
@endsection

@push('scripts')
    <script>
        // Delete Modal Logic
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.dataset.id;
                const name = this.dataset.name;

                document.getElementById('modal-category-name').innerText = name;
                document.getElementById('modal-delete-form').action = '/admin/categories/' + id;

                document.getElementById('deleteModal').classList.add('active');
                document.body.style.overflow = 'hidden';
            });
        });

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.remove('active');
            document.body.style.overflow = '';
        }

        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });
    </script>
@endpush