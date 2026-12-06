@extends('layouts.admin')

@section('title', 'Manage Tables')

@section('content')
    <!-- Page Header -->
    <div class="page-header-wrapper" style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1 class="header-title" style="font-size: 1.25rem; font-weight: 600;">Manage Tables</h1>
            <p class="header-subtitle" style="font-size: 0.875rem;">View QR Codes and manage tables</p>
        </div>
        <a href="{{ route('admin.tables.create') }}" class="btn btn-primary" style="background-color: #14B8A6; color: white; padding: 8px 16px; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            + Create QR Table
        </a>
    </div>

    @if($tables->count() > 0)
        <!-- Grid Layout for Tables -->
        <div class="tables-grid">
            @foreach($tables as $table)
                <div class="card" style="padding: 20px; text-align: center; border: 1px solid #e5e7eb; border-radius: 12px; background: #fff;">
                    
                    <!-- QR Code Image -->
                    <div style="background: #f9fafb; padding: 10px; border-radius: 8px; margin-bottom: 15px; display: inline-block;">
                        @if($table->qr_image_path)
                            <img src="{{ asset('storage/' . $table->qr_image_path) }}" alt="QR Code" style="width: 150px; height: 150px; object-fit: contain;">
                        @else
                            <div style="width: 150px; height: 150px; background: #eee; display: flex; align-items: center; justify-content: center; color: #999;">No QR</div>
                        @endif
                    </div>

                    <!-- Table Number -->
                    <h3 style="margin: 0 0 5px 0; font-size: 1.1rem; color: #333;">Table No: {{ $table->table_number }}</h3>
                    
                    <!-- Unique Code (Small) -->
                    <p style="margin: 0 0 15px 0; font-size: 0.75rem; color: #9CA3AF; font-family: monospace;">{{ $table->qr_code }}</p>

                    <!-- Status Badge -->
                    @if($table->status === 'available')
                        <span style="background: #D1FAE5; color: #065F46; padding: 4px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: 600;">
                            {{ ucfirst($table->status) }}
                        </span>
                    @else
                        <span style="background: #FEE2E2; color: #991B1B; padding: 4px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: 600;">
                            {{ ucfirst($table->status) }}
                        </span>
                    @endif

                    <!-- Action Buttons: Download & Delete -->
                    <div style="margin-top: 20px; display: flex; flex-direction: column; gap: 10px;">
                        
                        <!-- ✅ NEW: Download Button -->
                        @if($table->qr_image_path)
                            <a href="{{ asset('storage/' . $table->qr_image_path) }}" 
                               download="table_{{ $table->table_number }}_qr.png" 
                               class="btn" 
                               style="display: block; width: 100%; background: #E0F2FE; color: #0284C7; border: none; padding: 10px; border-radius: 8px; font-weight: 600; cursor: pointer; text-decoration: none; text-align: center;">
                                ⬇ Download QR
                            </a>
                        @endif

                        <!-- Delete Button -->
                        <form action="{{ route('admin.tables.destroy', $table->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn" style="width: 100%; background: #FEE2E2; color: #DC2626; border: none; padding: 10px; border-radius: 8px; font-weight: 600; cursor: pointer;" onclick="return confirm('Are you sure you want to delete this table?');">
                                🗑 Delete Table
                            </button>
                        </form>
                    </div>

                </div>
            @endforeach
        </div>
    @else
        <!-- Empty State -->
        <div class="card" style="padding: 40px; text-align: center; color: #6B7280;">
            <p>No tables found. Click "+ Create QR Table" to create one.</p>
        </div>
    @endif
@endsection

@push('styles')
<style>
    .tables-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 16px;
    }
</style>
@endpush