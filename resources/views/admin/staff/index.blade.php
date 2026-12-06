@extends('layouts.admin')

@section('title', 'Staff Management')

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
                    <h1>Staff Management</h1>
                    <p>Manage employees and assign them to specific counters.</p>
                </div>
            </div>
            
            <!-- Right Side: ADD Button -->
            <a href="{{ route('admin.staff.create') }}" class="btn-primary">
                + Add New Staff
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Staff List Table / Card View -->
    <div class="table-container">
        <table class="modern-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Assigned Counter</th>
                    <th>Role</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($staffs as $staff)
                    <tr>
                        <!-- Name -->
                        <td data-label="Name">
                            <div class="user-info">
                                <div class="avatar-circle">
                                    {{ Str::upper(Str::substr($staff->name, 0, 1)) }}
                                </div>
                                <span class="user-name">{{ $staff->name }}</span>
                            </div>
                        </td>
                        
                        <!-- Email -->
                        <td data-label="Email" class="email-text">{{ $staff->email }}</td>
                        
                        <!-- Counter -->
                        <td data-label="Counter">
                            @if($staff->counter)
                                <span class="badge badge-counter">
                                    {{ $staff->counter->name }} ({{ $staff->counter->code }})
                                </span>
                            @else
                                <span class="badge badge-inactive">Unassigned</span>
                            @endif
                        </td>
                        
                        <!-- Role -->
                        <td data-label="Role">
                            <span class="badge {{ $staff->role === 'admin' ? 'badge-admin' : 'badge-staff' }}">
                                {{ ucfirst($staff->role) }}
                            </span>
                        </td>
                        
                        <!-- Actions -->
                        <td data-label="Actions">
                            <div class="action-group">
                                <a href="{{ route('admin.staff.edit', $staff->id) }}" class="action-btn edit">Edit</a>
                                
                                <!-- Delete Form -->
                                <form action="{{ route('admin.staff.destroy', $staff->id) }}" method="POST" onsubmit="return confirm('Are you sure?');" class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn delete">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px; color: #94a3b8;">
                            <div style="font-size: 40px; margin-bottom: 10px;">🧑‍💼</div>
                            No staff members found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

@push('styles')
<style>
    /* ===================== */
    /* 🎨 FONT SETUP */
    /* ===================== */
    h1, h2, h3, .header-text h1 { font-family: 'Poppins', sans-serif; }
    body, p, td, th, span, label, input, select, button, a { font-family: 'Inter', sans-serif; }

    /* Page Header Layout */
    .header-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    /* Left Group: Back Btn + Title */
    .header-left-group {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    /* Back Button Style */
    .back-btn {
        background: #f1f5f9;
        padding: 8px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #475569;
        text-decoration: none;
        transition: all 0.2s ease;
        border: 1px solid #e2e8f0;
    }
    .back-btn:hover {
        background: #e2e8f0;
        color: #1e293b;
        transform: translateX(-2px);
    }
    
    .header-text h1 { margin: 0; line-height: 1.2; }
    .header-text p { margin: 5px 0 0 0; color: #64748b; }

    /* Add Button Style */
    .btn-primary {
        background: #14B8A6; 
        color: white; 
        padding: 10px 24px; 
        border-radius: 8px;
        font-weight: 600; 
        border: none; 
        cursor: pointer; 
        text-decoration: none; 
        display: inline-flex; 
        align-items: center; 
        gap: 8px; 
        font-size: 14px;
        box-shadow: 0 4px 6px -1px rgba(20, 184, 166, 0.3);
    }
    .btn-primary:hover { 
        background: #0D9488; 
        transform: translateY(-2px);
        box-shadow: 0 8px 12px -1px rgba(20, 184, 166, 0.4);
    }

    /* Table Container */
    .table-container {
        background: #fff; border-radius: 12px;
        overflow: hidden; border: 1px solid #e2e8f0; margin-top: 20px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }
    .modern-table { width: 100%; border-collapse: collapse; }
    
    /* Desktop Table Styles */
    .modern-table th { 
        background: #F8FAFC; padding: 12px 16px; text-align: left; 
        font-size: 0.75rem; text-transform: uppercase; color: #64748b; 
        border-bottom: 1px solid #e2e8f0; 
    }
    .modern-table td { padding: 16px; border-bottom: 1px solid #f1f5f9; }
    
    .avatar-circle { 
        width: 36px; height: 36px; border-radius: 50%; background: #E0F2FE; 
        color: #0284C7; display: flex; align-items: center; justify-content: center; 
        font-weight: 600; font-size: 14px; flex-shrink: 0;
    }
    .user-info { display: flex; align-items: center; gap: 10px; }
    .user-name { font-weight: 600; color: #1e293b; }

    /* Badges */
    .badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; display: inline-block; }
    .badge-counter { background: #E0F2FE; color: #0284C7; }
    .badge-inactive { background: #F1F5F9; color: #64748B; }
    .badge-staff { background: #DCFCE7; color: #166534; }

    /* Action Buttons Container */
    .action-group { display: flex; gap: 8px; justify-content: flex-end; align-items: center; }
    
    /* Fix: Remove default form spacing */
    .delete-form { display: inline-block; margin: 0; padding: 0; }

    /* Action Buttons Common Styles */
    .action-btn { 
        padding: 6px 12px; 
        border-radius: 6px; 
        font-size: 12px; 
        font-weight: 500; 
        border: none; 
        cursor: pointer; 
        text-decoration: none; 
        display: inline-block; 
        transition: all 0.2s ease;
    }

    /* Edit Button Style */
    .action-btn.edit { 
        background: #EFF6FF; 
        color: #2563EB; 
    }
    .action-btn.edit:hover { 
        background: #DBEAFE; 
        transform: translateY(-1px);
    }

    /* 🔥 DELETE BUTTON STYLE - FULLY UPDATED */
    .action-btn.delete { 
        background: #FEF2F2;      /* Light Red Background */
        color: #DC2626;           /* Red Text */
        border: 1px solid #FECACA; /* Light Red Border */
    }
    .action-btn.delete:hover { 
        background: #FEE2E2;      /* Darker Red on Hover */
        color: #B91C1C;           /* Darker Text */
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(220, 38, 38, 0.1);
    }

    /* Alert */
    .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; }
    .alert-success { background: #DCFCE7; color: #166534; border: 1px solid #BBF7D0; }

    /* ========================================= */
    /* 📱 MOBILE RESPONSIVE FIX */
    /* ========================================= */
    @media (max-width: 768px) {
        .header-row {
            flex-direction: column;
            align-items: flex-start; /* Align items to start */
            gap: 15px;
        }
        
        /* On Mobile: Stack Header Elements */
        .header-left-group {
            width: 100%;
            margin-bottom: 5px;
        }

        /* Add Button takes full width */
        .btn-primary {
            width: 100%;
            justify-content: center;
            padding: 12px;
        }

        /* Table Card Logic */
        .modern-table thead { display: none; }
        
        .modern-table, .modern-table tbody, .modern-table tr, .modern-table td {
            display: block; width: 100%;
        }

        .modern-table tr {
            margin-bottom: 15px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #fff;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .modern-table td {
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            text-align: right;
        }

        /* Add Labels using Data Attributes */
        .modern-table td::before {
            content: attr(data-label);
            font-weight: 600;
            color: #64748b;
            font-size: 12px;
            text-transform: uppercase;
            margin-right: auto;
            padding-right: 10px;
        }

        /* Last td (Actions) full width */
        .modern-table td:last-child {
            border-bottom: none;
            justify-content: center;
            background: #F8FAFC;
            padding: 12px;
        }
        .modern-table td:last-child::before { display: none; }
        
        .action-group { width: 100%; justify-content: center; gap: 10px; }

        /* User Cell Specifics */
        .modern-table td:first-child {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
        }
        .user-info { justify-content: flex-end; }
        
        h1 { font-size: 1.25rem; }
        p { font-size: 0.875rem; }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // 1. Fade Up Animation (Header Group)
        gsap.from(".header-left-group", {
            y: 30,
            opacity: 0,
            duration: 0.8,
            ease: "power2.out"
        });

        // 2. Fade Up Animation (Add Button)
        gsap.from(".btn-primary", {
            y: 30,
            opacity: 0,
            duration: 0.8,
            ease: "power2.out",
            delay: 0.1
        });

        // 3. Section Animation (Table Container)
        gsap.from(".table-container", {
            scale: 0.98,
            opacity: 0,
            y: 20,
            duration: 0.8,
            ease: "power3.out",
            delay: 0.3
        });

        // 4. Menu Items Animation (Table Rows)
        gsap.from(".modern-table tbody tr", {
            x: -50,
            opacity: 0,
            scale: 0.95,
            duration: 0.6,
            stagger: 0.1,
            ease: "power2.out",
            delay: 0.5
        });

        // 5. Slider/Avatar Hover Effect
        const avatars = document.querySelectorAll('.avatar-circle');
        avatars.forEach(avatar => {
            avatar.addEventListener('mouseenter', () => {
                gsap.to(avatar, { scale: 1.2, rotation: 10, duration: 0.3, ease: "power1.out" });
            });
            avatar.addEventListener('mouseleave', () => {
                gsap.to(avatar, { scale: 1, rotation: 0, duration: 0.3, ease: "power1.out" });
            });
        });
    });
</script>
@endpush