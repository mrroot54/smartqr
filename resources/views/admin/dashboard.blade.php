@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <!-- ==========================================
         SECTION 1: STATS GRID
         ========================================== -->
    <div class="stats-grid">
        <!-- Card 1: Categories -->
        <div class="stat-card">
            <div class="stat-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>
                </svg>
            </div>
            <div class="stat-value" id="total-categories">{{ $totalCategories ?? 0 }}</div>
            <div class="stat-label">Categories</div>
        </div>

        <!-- Card 2: Menu Items -->
        <div class="stat-card">
            <div class="stat-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2M7 2v20M21 15V2v0a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/>
                </svg>
            </div>
            <div class="stat-value" id="total-items">{{ $totalMenuItems ?? 0 }}</div>
            <div class="stat-label">Menu Items</div>
        </div>

        <!-- Card 3: Counters -->
        <div class="stat-card">
            <div class="stat-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2"/>
                    <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
                </svg>
            </div>
            <div class="stat-value" id="total-counters">{{ $totalCounters ?? 0 }}</div>
            <div class="stat-label">Pickup Counters</div>
        </div>

        <!-- Card 4: Staff -->
        <div class="stat-card">
            <div class="stat-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
            <div class="stat-value" id="total-users">{{ $totalStaff ?? 0 }}</div>
            <div class="stat-label">Staff</div>
        </div>

        <!-- Card 5: Total Orders -->
        <div class="stat-card primary">
            <div class="stat-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="9" cy="21" r="1"/>
                    <circle cx="20" cy="21" r="1"/>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                </svg>
            </div>
            <div class="stat-value" id="total-orders">{{ $totalOrders ?? 0 }}</div>
            <div class="stat-label">Total Orders</div>
        </div>

        <!-- Card 6: Revenue -->
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(245, 158, 11, 0.1); color: #F59E0B;">
                <span style="font-size: 18px; font-weight: bold; line-height: 1;">₹</span>
            </div>
            <div class="stat-value" id="total-revenue">{{ $totalRevenue ? number_format($totalRevenue) : 0 }}</div>
            <div class="stat-label">Revenue (₹)</div>
        </div>
    </div>

    <!-- ==========================================
         SECTION 2: QUICK ACTIONS (UPDATED FOR LIST VIEW)
         ========================================== -->
    <section class="section">
      <div class="section-header">
        <h2 class="section-title">Quick Actions</h2>
      </div>
      <div class="quick-actions">
        <!-- 1. Category -->
        <a href="{{ route('admin.categories.create') }}" class="quick-action">
          <svg class="quick-action-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>
            <path d="M12 11v6M9 14h6"/>
          </svg>
          <span class="quick-action-label">Category</span>
        </a>

        <!-- 2. Add Item -->
        <a href="{{ route('admin.menu-items.create') }}" class="quick-action">
          <svg class="quick-action-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
            <path d="M12 5v14M5 12h14"/>
          </svg>
          <span class="quick-action-label">Add Item</span>
        </a>

        <!-- 3. MANAGE TABLES (UPDATED: Redirects to List) -->
        <a href="{{ route('admin.tables.index') }}" class="quick-action">
          <svg class="quick-action-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
            <!-- Table Icon -->
            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
            <line x1="3" y1="9" x2="21" y2="9"/>
            <line x1="9" y1="21" x2="9" y2="9"/>
          </svg>
          <span class="quick-action-label">Manage Tables</span>
        </a>

        <!-- 4. HIGHLIGHTS -->
        <a href="{{ route('admin.highlights.index') }}" class="quick-action">
          <svg class="quick-action-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
          </svg>
          <span class="quick-action-label">Highlights</span>
        </a>
      </div>
    </section>

    <!-- ==========================================
         SECTION 3: SETUP & ASSIGNMENT (UPDATED)
         ========================================== -->
    <section class="section">
        <div class="section-header">
            <h2 class="section-title">Setup & Assignment</h2>
            <p class="section-subtitle">Manage kitchen staff and food pickup counters</p>
        </div>
        <div class="setup-grid">
            
            <!-- Card 1: Staff Management -->
            <a href="{{ route('admin.staff.index') }}" class="setup-card">
                <div class="setup-icon" style="background: rgba(59, 130, 246, 0.1); color: #2563EB;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
                <div class="setup-content">
                    <h3>Staff</h3>
                    <p>Add or Edit Employees</p>
                </div>
                <div class="setup-arrow">→</div>
            </a>

            <!-- Card 2: Counter Management -->
            <a href="{{ route('admin.counters.index') }}" class="setup-card">
                <div class="setup-icon" style="background: rgba(20, 184, 166, 0.1); color: #0D9488;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="2" y="7" width="20" height="14" rx="2" ry="2"/>
                        <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
                    </svg>
                </div>
                <div class="setup-content">
                    <h3>Counters</h3>
                    <p>Manage Food Pickup Points</p>
                </div>
                <div class="setup-arrow">→</div>
            </a>

            <!-- Card 3: Mapping / Assignment -->
            <a href="{{ route('admin.mapping.index') }}" class="setup-card">
                <div class="setup-icon" style="background: rgba(139, 92, 246, 0.1); color: #7C3AED;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="18" cy="5" r="3"/>
                        <circle cx="6" cy="12" r="3"/>
                        <circle cx="18" cy="19" r="3"/>
                        <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/>
                        <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/>
                    </svg>
                </div>
                <div class="setup-content">
                    <h3>Mapping</h3>
                    <p>Assign Staff to Counters</p>
                </div>
                <div class="setup-arrow">→</div>
            </a>

        </div>
    </section>

    <!-- ==========================================
         SECTION 4: HIGHLIGHTS
         ========================================== -->
    <section class="section">
        <div class="section-header">
            <h2 class="section-title">Highlights</h2>
        </div>
        <div class="highlights-grid">
            <!-- Box 1: Top Selling -->
            <div class="highlight-card">
                <div class="highlight-icon" style="background: rgba(245, 158, 11, 0.15); color: #D97706;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>
                        <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                        <path d="M4 22h16"/>
                        <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                        <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                        <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>
                    </svg>
                </div>
                <div class="highlight-content">
                    <div class="highlight-value">{{ $totalTopSelling ?? 0 }}</div>
                    <div class="highlight-label">Top Selling</div>
                </div>
            </div>

            <!-- Box 2: Special -->
            <div class="highlight-card">
                <div class="highlight-icon" style="background: rgba(236, 72, 153, 0.1); color: #DB2777;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                    </svg>
                </div>
                <div class="highlight-content">
                    <div class="highlight-value">{{ $totalSpecial ?? 0 }}</div>
                    <div class="highlight-label">Special Items</div>
                </div>
            </div>

            <!-- Box 3: Recommended -->
            <div class="highlight-card">
                <div class="highlight-icon" style="background: rgba(59, 130, 246, 0.1); color: #2563EB;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M7 10v12"/>
                        <path d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2h0a3.13 3.13 0 0 1 3 3.88Z"/>
                    </svg>
                </div>
                <div class="highlight-content">
                    <div class="highlight-value">{{ $totalRecommended ?? 0 }}</div>
                    <div class="highlight-label">Recommended</div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
<style>
    /* Highlights Grid Layout */
    .highlights-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
    }

    .highlight-card {
        background: #fff;
        border: 1px solid var(--border-light);
        border-radius: var(--radius-md);
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .highlight-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .highlight-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .highlight-content { flex: 1; }
    .highlight-value { font-size: 1.5rem; font-weight: 700; color: var(--text-primary); line-height: 1.2; }
    .highlight-label { font-size: 0.8125rem; color: var(--text-muted); margin-top: 4px; }

    /* ==========================================
       SECTION: SETUP & ASSIGNMENT STYLES
       ========================================== */
    .section-subtitle {
        font-size: 0.875rem;
        color: var(--text-muted);
        margin-top: 4px;
    }

    .setup-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
    }

    .setup-card {
        background: #fff;
        border: 1px solid var(--border-light);
        border-radius: var(--radius-md);
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        text-decoration: none;
        transition: all 0.2s ease;
        position: relative;
        overflow: hidden;
    }

    .setup-card:hover {
        border-color: #14B8A6;
        box-shadow: 0 4px 12px rgba(20, 184, 166, 0.1);
        transform: translateY(-2px);
    }

    .setup-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .setup-content {
        flex: 1;
    }

    .setup-content h3 {
        margin: 0;
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-primary);
    }

    .setup-content p {
        margin: 4px 0 0 0;
        font-size: 0.8125rem;
        color: var(--text-muted);
    }

    .setup-arrow {
        color: #cbd5e1;
        font-size: 1.25rem;
        transition: transform 0.2s;
    }

    .setup-card:hover .setup-arrow {
        transform: translateX(4px);
        color: #14B8A6;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .setup-grid { grid-template-columns: 1fr; }
        .highlights-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    if (typeof animateStatsCards === 'function') animateStatsCards();
    if (typeof animateQuickActions === 'function') animateQuickActions();
  });
</script>
@endpush