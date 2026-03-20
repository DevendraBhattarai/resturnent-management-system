@extends('admin.layouts.app')

@section('page-title', 'Categories')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Categories</h2>
        <p class="page-subtitle">Manage food and drinks categories</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Add Category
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
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .filter-group {
        flex: 1;
        min-width: 200px;
    }

    .category-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.5rem;
    }

    .category-card {
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s;
    }

    .category-card:hover {
        transform: translateY(-4px);
        border-color: var(--color-accent);
        box-shadow: 0 8px 24px rgba(255, 107, 53, 0.15);
    }

    .category-image {
        width: 100%;
        height: 180px;
        object-fit: cover;
        background: var(--color-bg);
    }

    .category-content {
        padding: 1.5rem;
    }

    .category-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 0.75rem;
    }

    .category-name {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .category-type {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--color-text-muted);
    }

    .category-stats {
        display: flex;
        gap: 1rem;
        margin: 1rem 0;
        padding: 0.75rem;
        background: var(--color-bg);
        border-radius: 8px;
    }

    .stat-item {
        flex: 1;
        text-align: center;
    }

    .stat-number {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--color-accent);
    }

    .stat-label {
        font-size: 0.75rem;
        color: var(--color-text-muted);
        margin-top: 0.25rem;
    }

    .category-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: 1rem;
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
    }

    .btn-icon:hover {
        border-color: var(--color-accent);
        background: var(--color-surface-hover);
    }

    .toggle-switch {
        position: relative;
        width: 48px;
        height: 24px;
        background: var(--color-border);
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .toggle-switch.active {
        background: var(--color-accent);
    }

    .toggle-slider {
        position: absolute;
        top: 2px;
        left: 2px;
        width: 20px;
        height: 20px;
        background: white;
        border-radius: 50%;
        transition: all 0.3s;
    }

    .toggle-switch.active .toggle-slider {
        transform: translateX(24px);
    }
</style>

<!-- Filter Bar -->
<div class="filter-bar">
    <div class="filter-group">
        <label class="form-label">Search</label>
        <input type="text" class="form-input" placeholder="Search categories...">
    </div>
    <div class="filter-group">
        <label class="form-label">Type</label>
        <select class="form-select">
            <option value="">All Types</option>
            <option value="food">Food</option>
            <option value="drinks">Drinks</option>
        </select>
    </div>
    <div class="filter-group">
        <label class="form-label">Status</label>
        <select class="form-select">
            <option value="">All Status</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>
    </div>
</div>

<!-- Categories Grid -->
<div class="category-grid">
    @forelse($categories as $category)
    <div class="category-card">
        @if($category->image)
            <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}" class="category-image">
        @else
            <div class="category-image" style="display: flex; align-items: center; justify-content: center; color: var(--color-text-muted);">
                <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        @endif

        <div class="category-content">
            <div class="category-header">
                <div>
                    <h3 class="category-name">{{ $category->name }}</h3>
                    <div class="category-type">{{ $category->type }}</div>
                </div>
                <div class="toggle-switch {{ $category->is_active ? 'active' : '' }}" 
                     onclick="toggleStatus({{ $category->id }})">
                    <div class="toggle-slider"></div>
                </div>
            </div>

            @if($category->description)
                <p style="color: var(--color-text-muted); font-size: 0.875rem; margin: 0.75rem 0;">
                    {{ Str::limit($category->description, 80) }}
                </p>
            @endif

            <div class="category-stats">
                <div class="stat-item">
                    <div class="stat-number">{{ $category->menu_items_count ?? 0 }}</div>
                    <div class="stat-label">Items</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">{{ $category->sort_order }}</div>
                    <div class="stat-label">Order</div>
                </div>
            </div>

            <div class="category-actions">
                <a href="{{ route('admin.categories.show', $category) }}" class="btn-icon" style="flex: 1;" title="View">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </a>
                <a href="{{ route('admin.categories.edit', $category) }}" class="btn-icon" style="flex: 1;" title="Edit">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </a>
                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" style="flex: 1;" onsubmit="return confirm('Are you sure you want to delete this category?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-icon" style="width: 100%;" title="Delete">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div style="grid-column: 1/-1; text-align: center; padding: 4rem 2rem;">
        <svg width="64" height="64" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin: 0 auto 1rem; opacity: 0.5;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
        </svg>
        <h3 style="color: var(--color-text-muted); margin-bottom: 0.5rem;">No categories yet</h3>
        <p style="color: var(--color-text-muted); margin-bottom: 1.5rem;">Get started by creating your first category</p>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">Create Category</a>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($categories->hasPages())
<div style="margin-top: 2rem;">
    {{ $categories->links() }}
</div>
@endif

@push('scripts')
<script>
function toggleStatus(categoryId) {
    fetch(`/admin/categories/${categoryId}/toggle-status`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}
</script>
@endpush

@endsection
