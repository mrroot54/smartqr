@extends('layouts.admin')

@section('title', 'Add Item to Highlights')

@section('content')
    <div class="page-header">
        <div class="header-flex">
            <!-- Back Button -->
            <a href="{{ route('admin.highlights.index') }}" class="back-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
            </a>
            <div class="header-text">
                <h1>Add to Highlights</h1>
                <p>Select an item to add.</p>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="form-card">
        <!-- ✅ UPDATED: Added redirect_to hidden field -->
        <form action="{{ route('admin.menu-items.toggle-status', 0) }}" method="POST" onsubmit="return confirm('Are you sure you want to add this item?');">
            @csrf
            <input type="hidden" name="status" value="1">
            <input type="hidden" name="type" value="{{ $type }}">
            <input type="hidden" name="redirect_to" value="highlights">
            
            <div class="form-group">
                <label>Select Food Item</label>
                <select name="item_id" required class="form-input">
                    <option value="">-- Select Item --</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->name }} - ₹{{ $item->price }}
                            @if($item->category)
                                ({{ $item->category->name }})
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Action Buttons -->
            <div class="action-bar">
                <a href="{{ route('admin.highlights.index') }}" class="btn-cancel">Cancel</a>
                <button type="submit" class="btn-submit">Add to List</button>
            </div>
        </form>
    </div>
@endsection

@push('styles')
<style>
    /* Basic Styling Matching your theme */
    h1, h2, h3 { font-family: 'Poppins', sans-serif; }
    body, p, label, input, select, button, a { font-family: 'Inter', sans-serif; }

    .header-flex { display: flex; align-items: center; gap: 15px; margin-bottom: 20px; }
    .back-btn { background: #f1f5f9; padding: 8px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #475569; text-decoration: none; transition: all 0.2s; border: 1px solid #e2e8f0; }
    .back-btn:hover { background: #e2e8f0; color: #1e293b; transform: translateX(-2px); }
    .header-text h1 { margin: 0; line-height: 1.2; font-size: 1.5rem; }
    .header-text p { margin: 5px 0 0 0; color: #64748b; }

    .form-card { background: #fff; border-radius: 16px; padding: 24px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); margin-bottom: 80px; border: 1px solid #e2e8f0; }

    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #334155; font-size: 0.9rem; }
    .form-input, .form-select { width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 16px; background: #F8FAFC; transition: all 0.2s; }
    .form-input:focus, .form-select:focus { border-color: #14B8A6; background: #fff; outline: none; box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.1); }

    /* Action Bar */
    .action-bar { margin-top: 30px; display: flex; justify-content: flex-end; gap: 10px; padding-top: 20px; border-top: 1px solid #f1f5f9; }

    /* Buttons */
    .btn-submit { background: #14B8A6; color: white; padding: 12px 24px; border-radius: 8px; border: none; font-weight: 600; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 6px -1px rgba(20, 184, 166, 0.3); }
    .btn-submit:hover { background: #0D9488; transform: translateY(-2px); box-shadow: 0 8px 12px -1px rgba(20, 184, 166, 0.4); }

    .btn-cancel { background: #f1f5f9; color: #475569; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.2s; }
    .btn-cancel:hover { background: #e2e8f0; color: #1e293b; }

    @media (max-width: 768px) {
        .action-bar { flex-direction: column-reverse; }
        .btn-submit, .btn-cancel { width: 100%; text-align: center; }
    }
</style>
@endpush