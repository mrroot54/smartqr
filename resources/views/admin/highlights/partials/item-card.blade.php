<!-- resources/views/admin/highlights/partials/item-card.blade.php -->

<div class="item-card">
    <!-- Remove Button (Top Right) -->
    <form action="{{ route('admin.menu-items.toggle-status', $item->id) }}" method="POST" style="display: contents;">
        @csrf
        <input type="hidden" name="type" value="{{ $type }}">
        <button type="submit" class="remove-btn" onclick="return confirm('Remove item?')">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M18 6L6 18M6 6l12 12"/>
            </svg>
        </button>
    </form>

    <!-- Item Image -->
    <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('images/placeholder.png') }}" class="item-img" alt="{{ $item->name }}">

    <!-- Item Details -->
    <div class="item-body">
        <div class="item-name">{{ $item->name }}</div>
        <div class="item-price">₹{{ number_format($item->price) }}</div>
    </div>
</div>