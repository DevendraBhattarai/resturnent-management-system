@extends('admin.layouts.app')

@section('page-title', 'Edit Category')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Edit Category</h2>
        <p class="page-subtitle">Update {{ $category->name }}</p>
    </div>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back to Categories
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

    .form-container {
        max-width: 800px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }

    .form-grid .full-width {
        grid-column: 1 / -1;
    }

    .section-divider {
        margin: 1.5rem 0;
        padding: 1rem 0;
        border-bottom: 2px solid var(--color-border);
    }

    .section-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--color-text);
        margin-bottom: 0.5rem;
    }

    .section-description {
        font-size: 0.875rem;
        color: var(--color-text-muted);
    }

    .type-selector {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }

    .type-card {
        padding: 1.5rem;
        background: var(--color-bg);
        border: 2px solid var(--color-border);
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s;
        text-align: center;
    }

    .type-card:hover {
        border-color: var(--color-accent);
        background: var(--color-surface-hover);
    }

    .type-card.selected {
        border-color: var(--color-accent);
        background: rgba(255, 107, 53, 0.1);
    }

    .type-icon {
        font-size: 2.5rem;
        margin-bottom: 0.75rem;
    }

    .type-label {
        font-weight: 600;
        font-size: 1rem;
    }

    .icon-picker {
        display: grid;
        grid-template-columns: repeat(8, 1fr);
        gap: 0.5rem;
        margin-top: 1rem;
    }

    .icon-option {
        aspect-ratio: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--color-bg);
        border: 2px solid var(--color-border);
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 1.5rem;
    }

    .icon-option:hover {
        border-color: var(--color-accent);
        background: var(--color-surface-hover);
    }

    .icon-option.selected {
        border-color: var(--color-accent);
        background: rgba(255, 107, 53, 0.1);
    }

    .preview-box {
        background: var(--color-bg);
        padding: 2rem;
        border-radius: 12px;
        border: 1px solid var(--color-border);
        text-align: center;
    }

    .preview-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 1rem;
        background: var(--color-surface);
        border: 3px solid var(--color-accent);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
    }

    .preview-name {
        font-weight: 600;
        font-size: 1.25rem;
        margin-bottom: 0.5rem;
    }

    .preview-type {
        display: inline-block;
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        font-size: 0.875rem;
        font-weight: 600;
        text-transform: capitalize;
    }

    .preview-type.food {
        background: #fef3c7;
        color: #92400e;
    }

    .preview-type.beverage {
        background: #dbeafe;
        color: #1e40af;
    }

    .error-message {
        color: var(--color-danger);
        font-size: 0.875rem;
        margin-top: 0.5rem;
    }

    @media (max-width: 768px) {
        .icon-picker {
            grid-template-columns: repeat(6, 1fr);
        }
    }
</style>

<div class="form-container">
    <form action="{{ route('admin.categories.update', $category) }}" method="POST" x-data="categoryForm()">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-body">
                <!-- Section: Basic Information -->
                <div class="section-divider">
                    <h3 class="section-title">Basic Information</h3>
                    <p class="section-description">Update category details</p>
                </div>

                <div class="form-grid">
                    <!-- Category Name -->
                    <div class="form-group">
                        <label class="form-label">Category Name *</label>
                        <input type="text" 
                               name="name" 
                               class="form-input" 
                               value="{{ old('name', $category->name) }}"
                               x-model="categoryName"
                               required>
                        @error('name')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Slug -->
                    <div class="form-group">
                        <label class="form-label">Slug (URL-friendly)</label>
                        <input type="text" 
                               name="slug" 
                               class="form-input" 
                               value="{{ old('slug', $category->slug) }}" 
                               placeholder="e.g., appetizers">
                        @error('slug')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                        <p style="font-size: 0.75rem; color: var(--color-text-muted); margin-top: 0.5rem;">Leave empty to auto-generate from name</p>
                    </div>

                    <!-- Description -->
                    <div class="form-group full-width">
                        <label class="form-label">Description</label>
                        <textarea name="description" 
                                  class="form-textarea" 
                                  rows="3"
                                  placeholder="Describe this category...">{{ old('description', $category->description) }}</textarea>
                        @error('description')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Section: Category Type -->
                <div class="section-divider">
                    <h3 class="section-title">Category Type</h3>
                    <p class="section-description">Select food or beverage</p>
                </div>

                <div class="type-selector">
                    <label class="type-card" :class="{ 'selected': categoryType === 'food' }">
                        <input type="radio" name="type" value="food" style="display: none;" x-model="categoryType" required>
                        <div class="type-icon">🍽️</div>
                        <div class="type-label">Food</div>
                        <div style="font-size: 0.75rem; color: var(--color-text-muted); margin-top: 0.5rem;">Main dishes, appetizers, etc.</div>
                    </label>

                    <label class="type-card" :class="{ 'selected': categoryType === 'beverage' }">
                        <input type="radio" name="type" value="beverage" style="display: none;" x-model="categoryType" required>
                        <div class="type-icon">🥤</div>
                        <div class="type-label">Beverage</div>
                        <div style="font-size: 0.75rem; color: var(--color-text-muted); margin-top: 0.5rem;">Drinks, cocktails, etc.</div>
                    </label>
                </div>

                @error('type')
                    <div class="error-message">{{ $message }}</div>
                @enderror

                <!-- Section: Icon -->
                <div class="section-divider">
                    <h3 class="section-title">Category Icon (Optional)</h3>
                    <p class="section-description">Choose an emoji icon for this category</p>
                </div>

                <div class="icon-picker">
                    @php
                    $icons = ['🍕', '🍔', '🌮', '🍜', '🍱', '🥗', '🥘', '🍛', '🍝', '🥙', '🥪', '🌯', '🥐', '🍰', '🍪', '🧁', '🍩', '🍦', '☕', '🍵', '🧃', '🥤', '🍺', '🍷', '🍹', '🍸', '🥂', '🍻', '🧋', '🥛', '🍯', '🥧'];
                    @endphp
                    @foreach($icons as $icon)
                    <label class="icon-option" :class="{ 'selected': selectedIcon === '{{ $icon }}' }">
                        <input type="radio" name="icon" value="{{ $icon }}" style="display: none;" x-model="selectedIcon">
                        <span>{{ $icon }}</span>
                    </label>
                    @endforeach
                </div>

                <!-- Section: Display Settings -->
                <div class="section-divider">
                    <h3 class="section-title">Display Settings</h3>
                    <p class="section-description">Control how this category appears</p>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Display Order</label>
                        <input type="number" 
                               name="sort_order" 
                               class="form-input" 
                               value="{{ old('sort_order', $category->sort_order) }}" 
                               min="0"
                               placeholder="0">
                        @error('sort_order')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                        <p style="font-size: 0.75rem; color: var(--color-text-muted); margin-top: 0.5rem;">Lower numbers appear first</p>
                    </div>

                    <div class="form-group">
                        <label style="display: flex; align-items: center; gap: 0.75rem; cursor: pointer; padding: 1rem; background: var(--color-bg); border-radius: 8px; margin-top: 1.5rem;">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }} style="width: 20px; height: 20px;">
                            <div>
                                <div style="font-weight: 600;">Active Category</div>
                                <div style="font-size: 0.75rem; color: var(--color-text-muted);">Show this category in the menu</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Preview -->
                <div class="section-divider">
                    <h3 class="section-title">Preview</h3>
                </div>

                <div class="preview-box">
                    <div class="preview-icon">
                        <span x-text="selectedIcon || '📁'"></span>
                    </div>
                    <div class="preview-name" x-text="categoryName || 'Category Name'"></div>
                    <span class="preview-type" :class="categoryType" x-text="categoryType || 'food'"></span>
                </div>

                <!-- Form Actions -->
                <div style="display: flex; gap: 1rem; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--color-border);">
                    <button type="submit" class="btn btn-primary" style="flex: 1;">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Update Category
                    </button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Cancel</a>
                    {{-- <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this category?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form> --}}
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
function categoryForm() {
    return {
        categoryName: '{{ old('name', $category->name) }}',
        categoryType: '{{ old('type', $category->type) }}',
        selectedIcon: '{{ old('icon', $category->icon) }}'
    }
}
</script>
@endpush

@endsection