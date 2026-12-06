@extends('layouts.admin')

@section('title', 'Menu Items')

@section('content')
    <!-- Page Specific Styles -->
    <style>
        .menu-item-card {
            background: #fff;
            border: 1px solid var(--border-light);
            border-radius: var(--radius-md);
            margin-bottom: 12px;
            overflow: hidden;
            transition: all 0.2s;
        }
        .menu-item-card:active { transform: scale(0.99); }
        .menu-item-inner { display: flex; padding: 12px; gap: 12px; }
        .menu-img-wrapper {
            width: 70px; height: 70px;
            border-radius: var(--radius-sm);
            background: var(--bg-subtle);
            flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            overflow: hidden;
        }
        .menu-img { width: 100%; height: 100%; object-fit: cover; }
        .menu-details { flex: 1; min-width: 0; display: flex; flex-direction: column; justify-content: center; }
        .menu-name { font-size: 0.9375rem; font-weight: 600; color: var(--text-primary); margin-bottom: 4px; display: flex; align-items: center; }
        .menu-sno { color: #6B7280; margin-right: 6px; font-size: 0.875rem; }
        .menu-info-row { display: flex; align-items: center; gap: 8px; margin-bottom: 6px; font-size: 0.8125rem; }
        .menu-category-text { color: #6B7280; display: flex; align-items: center; gap: 4px; }
        .menu-price-text { color: var(--primary); font-weight: 700; }
        .separator { color: #D1D5DB; }
        .menu-meta { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
        .menu-actions { display: flex; flex-direction: column; justify-content: center; align-items: flex-end; padding-left: 8px; }
        .action-btns { display: flex; gap: 6px; }

        /* Pagination Styles */
        .pagination-container { display: flex; justify-content: center; gap: 8px; margin-top: 20px; }
        .page-btn { padding: 6px 12px; border-radius: 6px; font-size: 0.875rem; border: 1px solid #E5E7EB; background: #fff; cursor: pointer; transition: all 0.2s; }
        .page-btn:hover { background: #F3F4F6; }
        .page-btn.active { background: var(--primary); color: white; border-color: var(--primary); }

        /* Modal Styles (Kept minimal) */
        .custom-modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.6); z-index: 9999; align-items: center; justify-content: center; padding: 20px; }
        .custom-modal-overlay.active { display: flex; }
        .custom-modal-box { width: 100%; max-width: 400px; background: #fff; border-radius: 16px; padding: 24px; text-align: center; }
        .modal-actions-btns { display: flex; flex-direction: column; gap: 12px; margin-top: 20px; }
        .modal-actions-btns .btn { width: 100%; padding: 10px; font-weight: 600; border-radius: 8px; }
    </style>

    <!-- Header -->
    <div class="page-header-wrapper" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <a href="{{ route('admin.dashboard') }}" class="back-btn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
            </a>
            <div>
                <h1 class="header-title" style="font-size: 1.25rem;">Menu Items</h1>
                <p class="header-subtitle" id="itemCount">{{ $menuItems->count() }} items found</p>
            </div>
        </div>
        <a href="{{ route('admin.menu-items.create') }}" class="btn btn-primary btn-sm">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M5 12h14"/></svg>
            Add
        </a>
    </div>

    <!-- Search & Filter Section -->
    <div style="margin-bottom: 20px;">
        <!-- Search Box -->
        <div class="search-box" style="margin-bottom: 15px;">
            <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
            <input type="text" class="search-input" placeholder="Search by name..." id="searchInput">
        </div>
        
        <!-- Category Filters -->
        <div class="filter-pills" id="categoryContainer"></div>
    </div>

    <!-- Items List -->
    <div class="list" id="itemsList">
        <div class="text-center" style="padding: 40px; color: var(--text-muted);">Loading...</div>
    </div>

    <!-- Pagination -->
    <div class="pagination-container" id="paginationContainer"></div>

    <!-- Delete Modal -->
    <div class="custom-modal-overlay" id="deleteModal">
        <div class="custom-modal-box">
            <h3 style="font-size: 1.1rem; font-weight: 600;">Delete Item?</h3>
            <p style="color: #6B7280; margin-top: 10px;">Are you sure? "<strong id="modalItemName"></strong>" will be removed.</p>
            <div class="modal-actions-btns">
                <button class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                <form id="deleteForm" action="" method="POST" style="display: contents;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // --- 1. DATA INJECTION ---
        const allMenuItems = @json($menuItems);
        const allCategories = @json($categories);
        
        const routeEdit = "{{ route('admin.menu-items.edit', ['menu_item' => 'ID_PLACEHOLDER']) }}";
        const routeDelete = "{{ route('admin.menu-items.destroy', ['menu_item' => 'ID_PLACEHOLDER']) }}";

        // --- 2. STATE MANAGEMENT ---
        let currentFilter = 'all';   // Current Category
        let searchTerm = '';         // Current Search Text
        let currentPage = 1;         // Current Page
        const itemsPerPage = 10;     // Items per page

        // --- 3. INITIALIZATION ---
        document.addEventListener('DOMContentLoaded', () => {
            renderCategories();
            applyLogic(); // Initial Load
            setupEvents();
        });

        // --- 4. EVENT LISTENERS ---
        function setupEvents() {
            // A. Search Input (Real-time)
            document.getElementById('searchInput').addEventListener('input', (e) => {
                searchTerm = e.target.value.toLowerCase().trim();
                currentPage = 1; // Reset to page 1 on search
                applyLogic();
            });

            // B. Category Click
            document.getElementById('categoryContainer').addEventListener('click', (e) => {
                const btn = e.target.closest('.filter-pill');
                if (!btn) return;

                // Update Active UI
                document.querySelectorAll('.filter-pill').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                // Update State
                currentFilter = btn.getAttribute('data-id');
                currentPage = 1; // Reset to page 1 on filter change
                applyLogic();
            });
        }

        // --- 5. CORE LOGIC (COMBINED FILTERING) ---
        function applyLogic() {
            // Step 1: Start with all items
            let filtered = [...allMenuItems];

            // Step 2: Filter by Category (If not 'all')
            if (currentFilter !== 'all') {
                filtered = filtered.filter(item => item.category_id == currentFilter);
            }

            // Step 3: Filter by Search Term (If exists)
            if (searchTerm.length > 0) {
                filtered = filtered.filter(item => {
                    // Safety check for name existence
                    const name = (item.name || '').toLowerCase();
                    return name.includes(searchTerm);
                });
            }

            // Step 4: Update Count Text
            document.getElementById('itemCount').innerText = filtered.length + ' items found';

            // Step 5: Pagination Calculation
            const totalPages = Math.ceil(filtered.length / itemsPerPage);
            const start = (currentPage - 1) * itemsPerPage;
            const end = start + itemsPerPage;
            
            // Slice items for current page
            const paginatedItems = filtered.slice(start, end);

            // Step 6: Render
            renderItems(paginatedItems, start);
            renderPagination(totalPages);
        }

        // --- 6. RENDER CATEGORIES ---
        function renderCategories() {
            const container = document.getElementById('categoryContainer');
            let html = `<button class="filter-pill active" data-id="all">All</button>`;
            
            allCategories.forEach(cat => {
                html += `<button class="filter-pill" data-id="${cat.id}">${escapeHtml(cat.name)}</button>`;
            });
            container.innerHTML = html;
        }

        // --- 7. RENDER ITEMS ---
        function renderItems(items, startIndex) {
            const list = document.getElementById('itemsList');
            list.innerHTML = '';

            if (items.length === 0) {
                list.innerHTML = `<div class="text-center" style="padding: 40px; color: var(--text-muted);">No items found.</div>`;
                return;
            }

            items.forEach((item, index) => {
                const globalIndex = startIndex + index + 1;
                
                // Image Logic
                const imgUrl = item.image ? (item.image.startsWith('http') ? item.image : '/storage/menu_items/small/' + item.image) : '';
                const imgHtml = imgUrl 
                    ? `<img src="${imgUrl}" class="menu-img">` 
                    : `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:#ccc"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>`;

                // Stock Badges
                let stockBadge = '';
                if(item.stock_quantity == 0) stockBadge = '<span class="badge badge-danger">Out of Stock</span>';
                else if(item.stock_quantity <= 5) stockBadge = `<span class="badge badge-warning">Low: ${item.stock_quantity}</span>`;
                else stockBadge = '<span class="badge badge-success">In Stock</span>';

                const editUrl = routeEdit.replace('ID_PLACEHOLDER', item.id);
                const deleteUrl = routeDelete.replace('ID_PLACEHOLDER', item.id);

                const card = document.createElement('div');
                card.className = 'menu-item-card';
                card.innerHTML = `
                    <div class="menu-item-inner">
                        <div class="menu-img-wrapper">${imgHtml}</div>
                        <div class="menu-details">
                            <div class="menu-name">
                                <span class="menu-sno">${globalIndex}.</span>
                                ${escapeHtml(item.name)}
                            </div>
                            <div class="menu-info-row">
                                <span class="menu-category-text">${escapeHtml(item.category?.name || 'Uncategorized')}</span>
                                <span class="separator">/</span>
                                <span class="menu-price-text">₹${parseFloat(item.price).toFixed(2)}</span>
                            </div>
                            <div class="menu-meta">${stockBadge}</div>
                        </div>
                        <div class="menu-actions">
                            <div class="action-btns">
                                <a href="${editUrl}" class="btn btn-sm btn-secondary">Edit</a>
                                <button class="btn btn-sm btn-danger deleteBtn" data-url="${deleteUrl}" data-name="${escapeHtml(item.name)}">Delete</button>
                            </div>
                        </div>
                    </div>
                `;
                list.appendChild(card);
            });
            attachDeleteEvents();
        }

        // --- 8. RENDER PAGINATION ---
        function renderPagination(totalPages) {
            const container = document.getElementById('paginationContainer');
            container.innerHTML = '';
            
            if (totalPages <= 1) return;

            for (let i = 1; i <= totalPages; i++) {
                const btn = document.createElement('button');
                btn.className = `page-btn ${i === currentPage ? 'active' : ''}`;
                btn.textContent = i;
                btn.addEventListener('click', () => {
                    currentPage = i;
                    applyLogic(); // Re-run logic with new page
                    // Scroll to top of list smoothly
                    document.getElementById('itemsList').scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
                container.appendChild(btn);
            }
        }

        // --- 9. MODAL & HELPERS ---
        function attachDeleteEvents() {
            document.querySelectorAll('.deleteBtn').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.getElementById('modalItemName').innerText = this.dataset.name;
                    document.getElementById('deleteForm').action = this.dataset.url;
                    document.getElementById('deleteModal').classList.add('active');
                });
            });
        }

        window.closeModal = function() {
            document.getElementById('deleteModal').classList.remove('active');
        };

        function escapeHtml(text) {
            if (!text) return text;
            return text.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;");
        }
    </script>
@endsection