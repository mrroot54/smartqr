@extends('layouts.admin')

@section('title', 'Create Counter')

@section('content')
    <div class="page-header">
        <div class="header-flex">
            <a href="{{ route('admin.counters.index') }}" class="back-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M19 12H5M12 19l-7-7 7-7"/>
                </svg>
            </a>
            <div class="header-text">
                <h1>Create Counter</h1>
                <p>Add a new service counter</p>
            </div>
        </div>
    </div>

    <div class="form-card">
        <form action="{{ route('admin.counters.store') }}" method="POST">
            @csrf
            
            <div class="form-grid">
                <div class="form-group">
                    <label>Counter Name</label>
                    <input type="text" name="name" placeholder="Counter 1" required>
                </div>

                <div class="form-group">
                    <label>Counter Code</label>
                    <input type="text" name="code" placeholder="C01" required>
                    <small style="color: #64748b; font-size: 12px; margin-top: 4px; display: block;">Short code for display (e.g., C01, TKN-1)</small>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-bar">
                <a href="{{ route('admin.counters.index') }}" class="btn-cancel">Cancel</a>
                <!-- Create Button with Enhanced Hover -->
                <button type="submit" class="btn-submit special-card">Create Counter</button>
            </div>
        </form>
    </div>
@endsection

@push('styles')
<style>
    /* Fonts */
    h1, h2, h3 { font-family: 'Poppins', sans-serif; }
    body, p, label, input, button, a { font-family: 'Inter', sans-serif; }

    .header-flex { display: flex; align-items: center; gap: 15px; }
    .back-btn { background: #f1f5f9; padding: 8px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #475569; text-decoration: none; transition: all 0.2s; border: 1px solid #e2e8f0; }
    .back-btn:hover { background: #e2e8f0; transform: translateX(-2px); }
    .header-text h1 { margin: 0; line-height: 1.2; font-size: 1.5rem; }
    .header-text p { margin: 5px 0 0 0; color: #64748b; }

    .form-card { background: #fff; border-radius: 16px; padding: 24px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); margin-bottom: 80px; border: 1px solid #e2e8f0; }
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

    .form-group { margin-bottom: 5px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #334155; font-size: 0.9rem; }
    .form-group input { width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 16px; background: #F8FAFC; transition: all 0.2s; }
    .form-group input:focus { border-color: #14B8A6; background: #fff; outline: none; box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.1); }

    /* Action Bar */
    .action-bar { margin-top: 30px; display: flex; justify-content: flex-end; gap: 10px; padding-top: 20px; border-top: 1px solid #f1f5f9; }

    /* Button Base Style */
    .btn-submit {
        background: #14B8A6;
        color: white;
        padding: 12px 24px;
        border-radius: 8px;
        border: none;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1); 
        box-shadow: 0 4px 6px -1px rgba(20, 184, 166, 0.3);
        opacity: 1; /* Always Visible */
        position: relative;
        overflow: hidden;
    }

    .btn-submit:hover { 
        background: #0F766E; 
        transform: translateY(-3px) scale(1.02); 
        box-shadow: 0 10px 15px -3px rgba(13, 148, 136, 0.5); 
    }

    .btn-submit:active {
        transform: translateY(1px) scale(0.98);
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }

    .btn-cancel {
        background: #f1f5f9;
        color: #475569;
        padding: 12px 24px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.2s;
    }
    .btn-cancel:hover { background: #e2e8f0; color: #1e293b; }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .form-grid { grid-template-columns: 1fr; }
        .form-card { padding: 16px; }
        .header-text h1 { font-size: 1.25rem; }
        
        .action-bar { 
            margin-top: 20px; 
            padding-top: 15px; 
            flex-direction: column-reverse;
        }
        
        .btn-submit, .btn-cancel { 
            width: 100%; 
            text-align: center;
            display: block; 
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // 1. Fade Up Animation (Header)
        gsap.from(".header-flex", { y: 30, opacity: 0, duration: 0.8, ease: "power2.out" });

        // 2. Section Animation (Form Card)
        gsap.from(".form-card", { scale: 0.98, opacity: 0, y: 20, duration: 0.8, ease: "power3.out", delay: 0.3 });

        // 3. Staggered Form Groups (Inputs)
        gsap.from(".form-group", { y: 20, opacity: 0, scale: 0.98, duration: 0.5, stagger: 0.1, ease: "power2.out", delay: 0.5 });

        // 4. Special Card Animation (Create Button)
        gsap.from(".special-card", { 
            scale: 0.8, 
            opacity: 0.5, 
            duration: 0.8, 
            ease: "elastic.out(1, 0.5)", 
            delay: 0.8 
        });
    });
</script>
@endpush