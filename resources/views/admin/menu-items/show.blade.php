@extends('admin.layouts.app')

@section('page-title', 'Menu Item Details')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">{{ $menuItem->name }}</h2>
        <p class="page-subtitle">Menu Item Details</p>
    </div>
    <div style="display: flex; gap: 0.75rem;">
        <a href="{{ route('admin.menu-items.edit', $menuItem) }}" class="btn btn-secondary">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            Edit Item
        </a>
        <a href="{{ route('admin.menu-items.index') }}" class="btn btn-secondary">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Menu Items
        </a>
    </div>
</div>

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .page-subtitle {
        color: var(--color-text-muted);
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }

    .menu-item-container {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 1.5rem;
    }

    .image-gallery {
        background: var(--color-bg);
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--color-border);
    }

    .main-image {
        width: 100%;
        height: 400px;
        object-fit: cover;
        background: var(--color-surface);
    }

    .thumbnail-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0.5rem;
        padding: 1rem;
        background: var(--color-surface);
    }

    .thumbnail {
        aspect-ratio: 1;
        border-radius: 8px;
        object-fit: cover;
        cursor: pointer;
        border: 2px solid transparent;
        transition: all 0.2s;
    }

    .thumbnail:hover {
        border-color: var(--color-accent);
    }

    .thumbnail.active {
        border-color: var(--color-accent);
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .info-card {
        background: var(--color-bg);
        padding: 1.5rem;
        border-radius: 12px;
        border: 1px solid var(--color-border);
    }

    .info-label {
        font-size: 0.75rem;
        color: var(--color-text-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.5rem;
    }

    .info-value {
        font-weight: 600;
        color: var(--color-text);
        font-size: 1.25rem;
    }

    .price-display {
        display: flex;
        align-items: baseline;
        gap: 1rem;
    }

    .price-regular {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--color-accent);
    }

    .price-discount {
        font-size: 1.5rem;
        color: var(--color-text-muted);
        text-decoration: line-through;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .badge-available { background: #d1fae5; color: #065f46; }
    .badge-unavailable { background: #fee2e2; color: #991b1b; }
    .badge-featured { background: #fef3c7; color: #92400e; }

    .tag {
        display: inline-block;
        padding: 0.375rem 0.75rem;
        background: var(--color-accent);
        color: white;
        border-radius: 6px;
        font-size: 0.875rem;
        font-weight: 500;
        margin-right: 0.5rem;
        margin-bottom: 0.5rem;
    }

    .dietary-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background: var(--color-bg);
        border: 1px solid var(--color-border);
        border-radius: 8px;
        font-size: 0.875rem;
        margin-right: 0.5rem;
        margin-bottom: 0.5rem;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
    }

    .stat-card {
        background: var(--color-surface);
        padding: 1.5rem;
        border-radius: 12px;
        text-align: center;
        border: 1px solid var(--color-border);
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: var(--color-accent);
        margin-bottom: 0.5rem;
    }

    .stat-label {
        font-size: 0.875rem;
        color: var(--color-text-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .detail-section {
        background: var(--color-bg);
        padding: 1.5rem;
        border-radius: 12px;
        border: 1px solid var(--color-border);
        margin-bottom: 1.5rem;
    }

    .detail-title {
        font-weight: 600;
        font-size: 1.125rem;
        margin-bottom: 1rem;
        color: var(--color-text);
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid var(--color-border);
    }

    .detail-row:last-child {
        border-bottom: none;
    }
</style>

<div class="menu-item-container">
    <!-- Left Column: Images -->
    <div>
        <div class="image-gallery">
            @if($menuItem->image)
            <img src="{{ Storage::url($menuItem->image) }}" alt="{{ $menuItem->name }}" class="main-image" id="mainImage">
            @else
            <div class="main-image" style="display: flex; align-items: center; justify-content: center;">
                <svg width="120" height="120" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: var(--color-text-muted); opacity: 0.3;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            @endif

            @if($menuItem->images && count(json_decode($menuItem->images, true)) > 0)
            <div class="thumbnail-grid">
                <img src="{{ Storage::url($menuItem->image) }}" class="thumbnail active" onclick="changeImage(this.src)">
                @foreach(json_decode($menuItem->images, true) as $image)
                <img src="{{ Storage::url($image) }}" class="thumbnail" onclick="changeImage(this.src)">
                @endforeach
            </div>
            @endif
        </div>

        <!-- Quick Info Cards -->
        <div class="info-grid" style="margin-top: 1.5rem;">
            <div class="info-card">
                <div class="info-label">Category</div>
                <div class="info-value">{{ $menuItem->category->name ?? 'N/A' }}</div>
            </div>

            <div class="info-card">
                <div class="info-label">Preparation Time</div>
                <div class="info-value">{{ $menuItem->preparation_time ?? 'N/A' }}</div>
            </div>

            @if($menuItem->calories)
            <div class="info-card">
                <div class="info-label">Calories</div>
                <div class="info-value">{{ $menuItem->calories }} kcal</div>
            </div>
            @endif

            <div class="info-card">
                <div class="info-label">Display Order</div>
                <div class="info-value">{{ $menuItem->sort_order }}</div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Quick Actions</h3>
            </div>
            <div class="card-body">
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    @if(!$menuItem->is_available)
                    <form action="{{ route('admin.menu-items.toggle-availability', $menuItem) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success" style="width: 100%;">Mark as Available</button>
                    </form>
                    @else
                    <form action="{{ route('admin.menu-items.toggle-availability', $menuItem) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-warning" style="width: 100%;">Mark as Unavailable</button>
                    </form>
                    @endif

                    @if(!$menuItem->is_featured)
                    <form action="{{ route('admin.menu-items.toggle-featured', $menuItem) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Feature This Item</button>
                    </form>
                    @else
                    <form action="{{ route('admin.menu-items.toggle-featured', $menuItem) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-secondary" style="width: 100%;">Remove from Featured</button>
                    </form>
                    @endif

                    <form action="{{ route('admin.menu-items.destroy', $menuItem) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this menu item?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="width: 100%;">Delete Item</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Details -->
    <div>
        <!-- Basic Information -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Item Information</h3>
            </div>
            <div class="card-body">
                <!-- Name & Status -->
                <div style="margin-bottom: 2rem;">
                    <h1 style="font-size: 2rem; font-weight: 700; margin-bottom: 1rem; color: var(--color-text);">
                        {{ $menuItem->name }}
                    </h1>
                    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                        <span class="badge {{ $menuItem->is_available ? 'badge-available' : 'badge-unavailable' }}">
                            {{ $menuItem->is_available ? '✓ Available' : '✕ Unavailable' }}
                        </span>
                        @if($menuItem->is_featured)
                        <span class="badge badge-featured">⭐ Featured</span>
                        @endif
                    </div>
                </div>

                <!-- Price -->
                <div style="margin-bottom: 2rem;">
                    <div class="info-label">Price</div>
                    <div class="price-display">
                        @if($menuItem->discount_price && $menuItem->discount_price < $menuItem->price)
                        <span class="price-regular">${{ number_format($menuItem->discount_price, 2) }}</span>
                        <span class="price-discount">${{ number_format($menuItem->price, 2) }}</span>
                        <span class="badge" style="background: #dc2626; color: white;">
                            {{ round((($menuItem->price - $menuItem->discount_price) / $menuItem->price) * 100) }}% OFF
                        </span>
                        @else
                        <span class="price-regular">${{ number_format($menuItem->price, 2) }}</span>
                        @endif
                    </div>
                </div>

                <!-- Description -->
                @if($menuItem->description)
                <div style="margin-bottom: 2rem;">
                    <div class="info-label">Description</div>
                    <p style="line-height: 1.6; color: var(--color-text);">{{ $menuItem->description }}</p>
                </div>
                @endif

                <!-- Dietary Information -->
                @if($menuItem->is_vegetarian || $menuItem->is_vegan)
                <div style="margin-bottom: 2rem;">
                    <div class="info-label">Dietary Information</div>
                    <div>
                        @if($menuItem->is_vegetarian)
                        <span class="dietary-badge">
                            🥗 Vegetarian
                        </span>
                        @endif
                        @if($menuItem->is_vegan)
                        <span class="dietary-badge">
                            🌱 Vegan
                        </span>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Allergens -->
                @if($menuItem->allergens && count($menuItem->allergens) > 0)
                <div style="margin-bottom: 2rem;">
                    <div class="info-label">Allergens</div>
                    <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 8px; padding: 1rem;">
                        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20" style="color: #dc2626;">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            <strong style="color: #991b1b;">Contains Allergens</strong>
                        </div>
                        <div>
                            @foreach($menuItem->allergens as $allergen)
                            <span class="tag" style="background: #dc2626;">{{ $allergen }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Additional Details -->
        <div class="detail-section" style="margin-top: 1.5rem;">
            <div class="detail-title">Additional Details</div>
            
            <div class="detail-row">
                <span style="color: var(--color-text-muted);">Item ID</span>
                <span style="font-weight: 600;">#{{ $menuItem->id }}</span>
            </div>

            <div class="detail-row">
                <span style="color: var(--color-text-muted);">Slug</span>
                <span style="font-weight: 600; font-family: monospace;">{{ $menuItem->slug }}</span>
            </div>

            <div class="detail-row">
                <span style="color: var(--color-text-muted);">Category</span>
                <span style="font-weight: 600;">{{ $menuItem->category->name ?? 'N/A' }} ({{ ucfirst($menuItem->category->type ?? 'N/A') }})</span>
            </div>

            <div class="detail-row">
                <span style="color: var(--color-text-muted);">Created</span>
                <span style="font-weight: 600;">{{ $menuItem->created_at->format('M d, Y g:i A') }}</span>
            </div>

            <div class="detail-row">
                <span style="color: var(--color-text-muted);">Last Updated</span>
                <span style="font-weight: 600;">{{ $menuItem->updated_at->format('M d, Y g:i A') }}</span>
            </div>
        </div>

        <!-- Statistics -->
        @if(isset($menuItem->orders_count))
        <div class="card" style="margin-top: 1.5rem;">
            <div class="card-header">
                <h3 class="card-title">Statistics</h3>
            </div>
            <div class="card-body">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-value">{{ $menuItem->orders_count ?? 0 }}</div>
                        <div class="stat-label">Total Orders</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-value">{{ $menuItem->total_quantity ?? 0 }}</div>
                        <div class="stat-label">Items Sold</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-value">${{ number_format($menuItem->total_revenue ?? 0, 2) }}</div>
                        <div class="stat-label">Revenue</div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
function changeImage(src) {
    document.getElementById('mainImage').src = src;
    
    // Update active thumbnail
    document.querySelectorAll('.thumbnail').forEach(thumb => {
        thumb.classList.remove('active');
        if(thumb.src === src) {
            thumb.classList.add('active');
        }
    });
}
</script>
@endpush

@endsection