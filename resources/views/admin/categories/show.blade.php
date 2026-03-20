@extends('admin.layouts.app')

@section('page-title', 'Category Details')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">{{ $category->name }}</h2>
        <p class="page-subtitle">Category Details</p>
    </div>
    <div style="display: flex; gap: 0.75rem;">
        <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-secondary">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            Edit Category
        </a>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Categories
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

    .category-container {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 1.5rem;
    }

    .category-icon-display {
        width: 120px;
        height: 120px;
        margin: 0 auto 1.5rem;
        background: var(--color-surface);
        border: 3px solid var(--color-accent);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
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

    .type-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        font-size: 0.875rem;
        font-weight: 600;
        text-transform: capitalize;
    }

    .type-food { background: #fef3c7; color: #92400e; }
    .type-beverage { background: #dbeafe; color: #1e40af; }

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
        font-size: 2.5rem;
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

    .items-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 1rem;
    }

    .item-card {
        background: var(--color-surface);
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--color-border);
        transition: all 0.2s;
    }

    .item-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        border-color: var(--color-accent);
    }

    .item-image {
        width: 100%;
        height: 150px;
        object-fit: cover;
        background: var(--color-bg);
    }

    .item-content {
        padding: 1rem;
    }

    .item-name {
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: var(--color-text);
    }

    .item-price {
        font-size: 1.125rem;
        font-weight: 700;
        color: var(--color-accent);
    }

    .item-status {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-top: 0.5rem;
    }

    .item-available {
        background: #d1fae5;
        color: #065f46;
    }

    .item-unavailable {
        background: #fee2e2;
        color: #991b1b;
    }
</style>

<div class="category-container">
    <!-- Left Column: Category Info -->
    <div>
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Category Information</h3>
            </div>
            <div class="card-body">
                @if($category->icon)
                <div class="category-icon-display">
                    {{ $category->icon }}
                </div>
                @endif

                <div style="text-align: center; margin-bottom: 2rem;">
                    <span class="type-badge type-{{ $category->type }}">
                        {{ ucfirst($category->type) }}
                    </span>
                </div>

                <div style="display: grid; gap: 1rem;">
                    <div style="padding: 1rem 0; border-bottom: 1px solid var(--color-border);">
                        <div class="info-label">Category ID</div>
                        <div style="font-weight: 600;">#{{ $category->id }}</div>
                    </div>

                    <div style="padding: 1rem 0; border-bottom: 1px solid var(--color-border);">
                        <div class="info-label">Name</div>
                        <div style="font-weight: 600; font-size: 1.25rem;">{{ $category->name }}</div>
                    </div>

                    <div style="padding: 1rem 0; border-bottom: 1px solid var(--color-border);">
                        <div class="info-label">Slug</div>
                        <div style="font-weight: 600; font-family: monospace;">{{ $category->slug }}</div>
                    </div>

                    @if($category->description)
                    <div style="padding: 1rem 0; border-bottom: 1px solid var(--color-border);">
                        <div class="info-label">Description</div>
                        <div style="line-height: 1.6;">{{ $category->description }}</div>
                    </div>
                    @endif

                    <div style="padding: 1rem 0; border-bottom: 1px solid var(--color-border);">
                        <div class="info-label">Display Order</div>
                        <div style="font-weight: 600;">{{ $category->sort_order }}</div>
                    </div>

                    <div style="padding: 1rem 0; border-bottom: 1px solid var(--color-border);">
                        <div class="info-label">Status</div>
                        <div style="font-weight: 600;">
                            @if($category->is_active)
                                <span style="color: var(--color-success);">✓ Active</span>
                            @else
                                <span style="color: var(--color-danger);">✕ Inactive</span>
                            @endif
                        </div>
                    </div>

                    <div style="padding: 1rem 0; border-bottom: 1px solid var(--color-border);">
                        <div class="info-label">Created</div>
                        <div style="font-weight: 600;">{{ $category->created_at->format('M d, Y') }}</div>
                    </div>

                    <div style="padding: 1rem 0;">
                        <div class="info-label">Last Updated</div>
                        <div style="font-weight: 600;">{{ $category->updated_at->format('M d, Y') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card" style="margin-top: 1.5rem;">
            <div class="card-header">
                <h3 class="card-title">Quick Actions</h3>
            </div>
            <div class="card-body">
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    <a href="{{ route('admin.menu-items.create', ['category_id' => $category->id]) }}" class="btn btn-primary" style="width: 100%;">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Add Menu Item
                    </a>

                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Are you sure? This will not delete menu items, only the category.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="width: 100%;">Delete Category</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Statistics & Items -->
    <div>
        <!-- Statistics -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Statistics</h3>
            </div>
            <div class="card-body">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-value">{{ $category->menu_items_count ?? 0 }}</div>
                        <div class="stat-label">Total Items</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-value">{{ $category->active_items_count ?? 0 }}</div>
                        <div class="stat-label">Active Items</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-value">{{ $category->featured_items_count ?? 0 }}</div>
                        <div class="stat-label">Featured Items</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu Items -->
        @if($menuItems && $menuItems->count() > 0)
        <div class="card" style="margin-top: 1.5rem;">
            <div class="card-header">
                <h3 class="card-title">Menu Items ({{ $menuItems->count() }})</h3>
            </div>
            <div class="card-body">
                <div class="items-grid">
                    @foreach($menuItems as $item)
                    <a href="{{ route('admin.menu-items.show', $item) }}" class="item-card" style="text-decoration: none;">
                        @if($item->image)
                        <img src="{{ Storage::url($item->image) }}" alt="{{ $item->name }}" class="item-image">
                        @else
                        <div class="item-image" style="display: flex; align-items: center; justify-content: center;">
                            <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: var(--color-text-muted);">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        @endif
                        <div class="item-content">
                            <div class="item-name">{{ $item->name }}</div>
                            <div class="item-price">${{ number_format($item->price, 2) }}</div>
                            <span class="item-status {{ $item->is_available ? 'item-available' : 'item-unavailable' }}">
                                {{ $item->is_available ? 'Available' : 'Unavailable' }}
                            </span>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
        @else
        <div class="card" style="margin-top: 1.5rem;">
            <div class="card-body">
                <div style="text-align: center; padding: 3rem 1rem;">
                    <svg width="64" height="64" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin: 0 auto 1rem; color: var(--color-text-muted); opacity: 0.5;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                    <p style="font-weight: 600; color: var(--color-text); margin-bottom: 0.5rem;">No Menu Items</p>
                    <p style="font-size: 0.875rem; color: var(--color-text-muted); margin-bottom: 1.5rem;">This category doesn't have any menu items yet.</p>
                    <a href="{{ route('admin.menu-items.create', ['category_id' => $category->id]) }}" class="btn btn-primary">
                        Add First Item
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

@endsection