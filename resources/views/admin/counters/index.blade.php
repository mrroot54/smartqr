@extends('layouts.admin')

@section('title', 'Counter Management')

@section('content')
    <div class="page-header">
        <div class="header-row">
            <!-- Left Side: Back Button + Title -->
            <div class="header-left-group">
                <a href="{{ route('admin.dashboard') }}" class="back-btn">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 12H5M12 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div class="header-text">
                    <h1>Counter Management</h1>
                    <p>Manage service counters and their codes.</p>
                </div>
            </div>
            
            <!-- Right Side: ADD Button -->
            <a href="{{ route('admin.counters.create') }}" class="btn-primary">
                + Add New Counter
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Counter List Table -->
    <div class="table-container">
        <table class="modern-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Code</th>
                    <th>Created At</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($counters as $counter)
                    <tr>
                        <!-- Name -->
                        <td data-label="Name">
                            <div class="user-info">
                                <div class="avatar-circle" style="background: #F0FDF4; color: #15803D;">
                                    {{ Str::upper(Str::substr($counter->name, 0, 1)) }}
                                </div>
                                <span class="user-name">{{ $counter->name }}</span>
                            </div>
                        </td>
                        
                        <!-- Code -->
                        <td data-label="Code">
                            <span class="badge badge-counter">
                                {{ $counter->code }}
                            </span>
                        </td>

                        <!-- Date -->
                        <td data-label="Created">
                            {{ $counter->created_at->format('d M Y') }}
                        </td>
                        
                        <!-- Actions -->
                        <td data-label="Actions">
                            <div class="action-group">
                                <a href="{{ route('admin.counters.edit', $counter->id) }}" class="action-btn edit">Edit</a>
                                
                                <!-- Updated Form: Removed onsubmit, added class -->
                                <form action="{{ route('admin.counters.destroy', $counter->id) }}" method="POST" class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="action-btn delete delete-btn">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 40px; color: #94a3b8;">
                            <div style="font-size: 40px; margin-bottom: 10px;">🧾</div>
                            No counters found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

<!-- 🔥 CUSTOM DELETE MODAL (Added in modals stack for z-index) -->
@push('modals')
<div id="deleteModal" class="modal-overlay">
    <div class="modal-content-box">
        <!-- Icon -->
        <div class="modal-icon">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="1.5">
                <path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                <line x1="10" y1="11" x2="10" y2="17"/>
                <line x1="14" y1="11" x2="14" y2="17"/>
            </svg>
        </div>
        
        <h3>Delete Counter?</h3>
        <p>Are you sure you want to delete this counter? This action cannot be undone.</p>
        
        <div class="modal-buttons">
            <button type="button" id="cancelDelete" class="btn-modal-cancel">Cancel</button>
            <button type="button" id="confirmDelete" class="btn-modal-delete">Yes, Delete</button>
        </div>
    </div>
</div>
@endpush

@push('styles')
<style>
    /* Fonts */
    h1, h2, h3, .header-text h1 { font-family: 'Poppins', sans-serif; }
    body, p, td, th, span, a, button { font-family: 'Inter', sans-serif; }

    /* Header */
    .header-row { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
    .header-left-group { display: flex; align-items: center; gap: 15px; }
    .back-btn { background: #f1f5f9; padding: 8px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #475569; text-decoration: none; transition: all 0.2s ease; border: 1px solid #e2e8f0; }
    .back-btn:hover { background: #e2e8f0; color: #1e293b; transform: translateX(-2px); }
    .header-text h1 { margin: 0; line-height: 1.2; }
    .header-text p { margin: 5px 0 0 0; color: #64748b; }

    /* Button */
    .btn-primary { background: #14B8A6; color: white; padding: 10px 24px; border-radius: 8px; font-weight: 600; border: none; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-size: 14px; box-shadow: 0 4px 6px -1px rgba(20, 184, 166, 0.3); }
    .btn-primary:hover { background: #0D9488; transform: translateY(-2px); }

    /* Table */
    .table-container { background: #fff; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; margin-top: 20px; }
    .modern-table { width: 100%; border-collapse: collapse; }
    .modern-table th { background: #F8FAFC; padding: 12px 16px; text-align: left; font-size: 0.75rem; text-transform: uppercase; color: #64748b; border-bottom: 1px solid #e2e8f0; }
    .modern-table td { padding: 16px; border-bottom: 1px solid #f1f5f9; }

    .avatar-circle { width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 14px; flex-shrink: 0; }
    .user-info { display: flex; align-items: center; gap: 10px; }
    .user-name { font-weight: 600; color: #1e293b; }

    /* Badges */
    .badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; display: inline-block; }
    .badge-counter { background: #E0F2FE; color: #0284C7; }

    /* Actions */
    .action-group { display: flex; gap: 8px; justify-content: flex-end; align-items: center; }
    .delete-form { display: inline-block; margin: 0; padding: 0; }
    .action-btn { padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 500; border: none; cursor: pointer; text-decoration: none; display: inline-block; transition: all 0.2s ease; }
    .action-btn.edit { background: #EFF6FF; color: #2563EB; }
    .action-btn.edit:hover { background: #DBEAFE; }
    .action-btn.delete { background: #FEF2F2; color: #DC2626; border: 1px solid #FECACA; }
    .action-btn.delete:hover { background: #FEE2E2; color: #B91C1C; }

    .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; }
    .alert-success { background: #DCFCE7; color: #166534; border: 1px solid #BBF7D0; }

    /* ========================================= */
    /* 🔥 MODAL CSS STYLES */
    /* ========================================= */
    .modal-overlay {
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0, 0, 0, 0.5); backdrop-filter: blur(4px);
        z-index: 9999; display: none; align-items: center; justify-content: center;
        padding: 20px;
    }
    .modal-overlay.active { display: flex; }

    .modal-content-box {
        background: #fff; width: 100%; max-width: 400px;
        border-radius: 16px; padding: 30px; text-align: center;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        transform: scale(0.8); opacity: 0; /* Initial state for GSAP */
    }

    .modal-icon {
        width: 60px; height: 60px; border-radius: 50%;
        background: #FEF2F2; display: flex; align-items: center; justify-content: center;
        margin: 0 auto 20px auto;
        border: 1px solid #FECACA;
    }

    .modal-content-box h3 { margin: 0 0 10px 0; font-size: 1.25rem; color: #1e293b; }
    .modal-content-box p { margin: 0 0 25px 0; color: #64748b; font-size: 0.9rem; }

    .modal-buttons { display: flex; gap: 10px; justify-content: center; }

    .btn-modal-cancel {
        background: #f1f5f9; color: #475569; padding: 10px 20px;
        border-radius: 8px; border: none; font-weight: 600; cursor: pointer;
        transition: all 0.2s; width: 100%;
    }
    .btn-modal-cancel:hover { background: #e2e8f0; }

    .btn-modal-delete {
        background: #DC2626; color: white; padding: 10px 20px;
        border-radius: 8px; border: none; font-weight: 600; cursor: pointer;
        transition: all 0.2s; width: 100%;
        box-shadow: 0 4px 6px -1px rgba(220, 38, 38, 0.3);
    }
    .btn-modal-delete:hover { background: #B91C1C; transform: translateY(-1px); }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .header-row { flex-direction: column; align-items: flex-start; gap: 15px; }
        .header-left-group { width: 100%; margin-bottom: 5px; }
        .btn-primary { width: 100%; justify-content: center; padding: 12px; }

        .modern-table thead { display: none; }
        .modern-table, .modern-table tbody, .modern-table tr, .modern-table td { display: block; width: 100%; }
        .modern-table tr { margin-bottom: 15px; border: 1px solid #e2e8f0; border-radius: 12px; background: #fff; overflow: hidden; }
        .modern-table td { padding: 12px 16px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; text-align: right; }
        .modern-table td::before { content: attr(data-label); font-weight: 600; color: #64748b; font-size: 12px; text-transform: uppercase; margin-right: auto; padding-right: 10px; }
        .modern-table td:last-child { border-bottom: none; justify-content: center; background: #F8FAFC; padding: 12px; }
        .modern-table td:last-child::before { display: none; }
        .action-group { width: 100%; justify-content: center; }
        .user-info { justify-content: flex-end; }
        h1 { font-size: 1.25rem; }
        
        /* Modal Mobile */
        .modal-buttons { flex-direction: column-reverse; }
        .modal-content-box { padding: 20px; }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // 1. Page Animations
        gsap.from(".header-left-group", { y: 30, opacity: 0, duration: 0.8, ease: "power2.out" });
        gsap.from(".btn-primary", { y: 30, opacity: 0, duration: 0.8, ease: "power2.out", delay: 0.1 });
        gsap.from(".table-container", { scale: 0.98, opacity: 0, y: 20, duration: 0.8, ease: "power3.out", delay: 0.3 });
        gsap.from(".modern-table tbody tr", { x: -50, opacity: 0, scale: 0.95, duration: 0.6, stagger: 0.1, ease: "power2.out", delay: 0.5 });

        // 2. Delete Modal Logic
        const modal = document.getElementById('deleteModal');
        const modalContent = document.querySelector('.modal-content-box');
        const cancelBtn = document.getElementById('cancelDelete');
        const confirmBtn = document.getElementById('confirmDelete');
        let currentForm = null;

        // Open Modal on Delete Click
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                currentForm = btn.closest('form'); // Find the parent form
                
                // Show Modal
                modal.classList.add('active');
                
                // Animate Modal
                gsap.fromTo(modalContent, 
                    { scale: 0.8, opacity: 0, y: 30 }, 
                    { scale: 1, opacity: 1, y: 0, duration: 0.5, ease: "back.out(1.7)" }
                );
            });
        });

        // Close Modal
        const closeModal = () => {
            gsap.to(modalContent, {
                scale: 0.8, opacity: 0, duration: 0.2, ease: "power2.in", 
                onComplete: () => modal.classList.remove('active')
            });
        };

        cancelBtn.addEventListener('click', closeModal);
        
        // Click outside to close
        modal.addEventListener('click', (e) => {
            if(e.target === modal) closeModal();
        });

        // Confirm Delete
        confirmBtn.addEventListener('click', () => {
            if(currentForm) currentForm.submit();
        });
    });
</script>
@endpush