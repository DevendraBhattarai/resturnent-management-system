@extends('admin.layouts.app')

@section('page-title', 'Menu Items')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Menu Items</h2>
        <p class="page-subtitle">Manage your restaurant menu</p>
    </div>
    <a href="{{ route('admin.menu-items.create') }}" class="btn btn-primary">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Add Menu Item
    </a>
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

    .filter-bar {
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }

    .menu-item-row {
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: 12px;
        padding: 1.25rem;
        display: grid;
        grid-template-columns: 80px 1fr auto;
        gap: 1.5rem;
        align-items: center;
        margin-bottom: 1rem;
        transition: all 0.2s;
    }

    .menu-item-row:hover {
        border-color: var(--color-accent);
        transform: translateX(4px);
    }

    .item-image {
        width: 80px;
        height: 80px;
        border-radius: 8px;
        object-fit: cover;
        background: var(--color-bg);
    }

    .item-image-placeholder {
        width: 80px;
        height: 80px;
        border-radius: 8px;
        background: var(--color-bg);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--color-text-muted);
    }

    .item-info {
        flex: 1;
    }

    .item-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 0.5rem;
    }

    .item-name {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--color-text);
    }

    .item-meta {
        display: flex;
        gap: 1.5rem;
        margin-top: 0.75rem;
        flex-wrap: wrap;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        color: var(--color-text-muted);
    }

    .meta-item svg {
        width: 16px;
        height: 16px;
    }

    .item-price {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--color-accent);
    }

    .item-price-old {
        font-size: 1rem;
        color: var(--color-text-muted);
        text-decoration: line-through;
        margin-left: 0.5rem;
    }

    .item-actions {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        align-items: flex-end;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .btn-icon {
        padding: 0.5rem;
        background: var(--color-bg);
        border: 1px solid var(--color-border);
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        color: var(--color-text);
    }

    .btn-icon:hover {
        border-color: var(--color-accent);
        background: var(--color-surface-hover);
    }

    .dietary-tags {
        display: flex;
        gap: 0.5rem;
        margin-top: 0.5rem;
    }

    .tag {
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .tag-veg {
        background: rgba(16, 185, 129, 0.1);
        color: var(--color-success);
    }

    .tag-vegan {
        background: rgba(34, 197, 94, 0.1);
        color: #22c55e;
    }

    .tag-featured {
        background: rgba(245, 158, 11, 0.1);
        color: var(--color-warning);
    }
</style>

<!-- Filter Bar -->
<div class="filter-bar">
    <div class="form-group" style="margin: 0;">
        <label class="form-label">Search</label>
        <input type="text" class="form-input" placeholder="Search menu items...">
    </div>
    <div class="form-group" style="margin: 0;">
        <label class="form-label">Category</label>
        <select class="form-select">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group" style="margin: 0;">
        <label class="form-label">Availability</label>
        <select class="form-select">
            <option value="">All Items</option>
            <option value="1">Available</option>
            <option value="0">Unavailable</option>
        </select>
    </div>
</div>

<!-- Menu Items List -->
<div class="menu-items-list">
    @forelse($menuItems as $item)
    <div class="menu-item-row">
        <!-- Image -->
        <div>
            @if($item->image)
                <img src="{{ Storage::url($item->image) }}" alt="{{ $item->name }}" class="item-image">
            @else
                <div class="item-image-placeholder">
                    <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            @endif
        </div>

        <!-- Info -->
        <div class="item-info">
            <div class="item-header">
                <h3 class="item-name">{{ $item->name }}</h3>
                <span class="badge badge-{{ $item->is_available ? 'success' : 'danger' }}">
                    {{ $item->is_available ? 'Available' : 'Unavailable' }}
                </span>
            </div>

            @if($item->description)
                <p style="color: var(--color-text-muted); font-size: 0.875rem; margin: 0.5rem 0;">
                    {{ Str::limit($item->description, 100) }}
                </p>
            @endif

            <div class="item-meta">
                <div class="meta-item">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    {{ $item->category->name??'no category'}}
                </div>
                @if($item->preparation_time)
                    <div class="meta-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $item->preparation_time }}
                    </div>
                @endif
                @if($item->calories)
                    <div class="meta-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        {{ $item->calories }} cal
                    </div>
                @endif
            </div>

            <div class="dietary-tags">
                @if($item->is_vegetarian)
                    <span class="tag tag-veg">VEG</span>
                @endif
                @if($item->is_vegan)
                    <span class="tag tag-vegan">VEGAN</span>
                @endif
                @if($item->is_featured)
                    <span class="tag tag-featured">⭐ FEATURED</span>
                @endif
            </div>
        </div>

        <!-- Actions -->
        <div class="item-actions">
            <div>
                <div class="item-price">
                    ${{ number_format($item->effective_price, 2) }}
                    @if($item->has_discount)
                        <span class="item-price-old">${{ number_format($item->price, 2) }}</span>
                    @endif
                </div>
            </div>

            <div class="action-buttons">
                <a href="{{ route('admin.menu-items.show', $item) }}" class="btn-icon" title="View">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </a>
                <a href="{{ route('admin.menu-items.edit', $item) }}" class="btn-icon" title="Edit">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </a>
                <form action="{{ route('admin.menu-items.destroy', $item) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-icon" title="Delete">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div style="text-align: center; padding: 4rem 2rem;">
        <svg width="64" height="64" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin: 0 auto 1rem; opacity: 0.5;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
        </svg>
        <h3 style="color: var(--color-text-muted); margin-bottom: 0.5rem;">No menu items yet</h3>
        <p style="color: var(--color-text-muted); margin-bottom: 1.5rem;">Start building your menu</p>
        <a href="{{ route('admin.menu-items.create') }}" class="btn btn-primary">Add First Item</a>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($menuItems->hasPages())
<div style="margin-top: 2rem;">
    {{ $menuItems->links() }}
</div>
@endif

@endsection
