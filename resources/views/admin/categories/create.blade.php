@extends('admin.layouts.app')

@section('page-title', isset($category) ? 'Edit Category' : 'Create Category')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">{{ isset($category) ? 'Edit Category' : 'Create New Category' }}</h2>
        <p class="page-subtitle">{{ isset($category) ? 'Update category information' : 'Add a new category to your menu' }}</p>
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

    .image-upload {
        position: relative;
        width: 100%;
        height: 240px;
        border: 2px dashed var(--color-border);
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
        overflow: hidden;
        background: var(--color-bg);
    }

    .image-upload:hover {
        border-color: var(--color-accent);
        background: var(--color-surface);
    }

    .image-upload input {
        display: none;
    }

    .image-preview {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: none;
    }

    .image-preview.active {
        display: block;
    }

    .upload-placeholder {
        text-align: center;
        color: var(--color-text-muted);
    }

    .upload-placeholder svg {
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem;
        background: var(--color-bg);
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .checkbox-group:hover {
        background: var(--color-surface-hover);
    }

    .checkbox-group input[type="checkbox"] {
        width: 20px;
        height: 20px;
        cursor: pointer;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid var(--color-border);
    }

    .error-message {
        color: var(--color-danger);
        font-size: 0.875rem;
        margin-top: 0.5rem;
    }
</style>

<div class="form-container">
    <div class="card">
        <div class="card-body">
            <form action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}" 
                  method="POST" 
                  enctype="multipart/form-data"
                  x-data="{ imagePreview: '{{ isset($category) && $category->image ? Storage::url($category->image) : '' }}' }">
                @csrf
                @if(isset($category))
                    @method('PUT')
                @endif

                <div class="form-grid">
                    <!-- Category Name -->
                    <div class="form-group">
                        <label class="form-label">Category Name *</label>
                        <input type="text" 
                               name="name" 
                               class="form-input" 
                               value="{{ old('name', $category->name ?? '') }}" 
                               placeholder="e.g., Main Course, Beverages"
                               required>
                        @error('name')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Slug -->
                    <div class="form-group">
                        <label class="form-label">Slug (URL-friendly name)</label>
                        <input type="text" 
                               name="slug" 
                               class="form-input" 
                               value="{{ old('slug', $category->slug ?? '') }}" 
                               placeholder="e.g., main-course">
                        @error('slug')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                        <p style="font-size: 0.75rem; color: var(--color-text-muted); margin-top: 0.5rem;">Leave empty to auto-generate from name</p>
                    </div>

                    <!-- Type -->
                    <div class="form-group">
                        <label class="form-label">Type *</label>
                        <select name="type" class="form-select" required>
                            <option value="">Select Type</option>
                            <option value="food" {{ old('type', $category->type ?? '') == 'food' ? 'selected' : '' }}>Food</option>
                            <option value="drinks" {{ old('type', $category->type ?? '') == 'drinks' ? 'selected' : '' }}>Drinks</option>
                        </select>
                        @error('type')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Sort Order -->
                    <div class="form-group">
                        <label class="form-label">Sort Order</label>
                        <input type="number" 
                               name="sort_order" 
                               class="form-input" 
                               value="{{ old('sort_order', $category->sort_order ?? 0) }}" 
                               min="0">
                        @error('sort_order')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="form-group full-width">
                        <label class="form-label">Description</label>
                        <textarea name="description" 
                                  class="form-textarea" 
                                  placeholder="Brief description of this category">{{ old('description', $category->description ?? '') }}</textarea>
                        @error('description')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Image Upload -->
                    <div class="form-group full-width">
                        <label class="form-label">Category Image</label>
                        <label class="image-upload" @click="$refs.fileInput.click()">
                            <input type="file" 
                                   name="image" 
                                   accept="image/*"
                                   x-ref="fileInput"
                                   @change="imagePreview = URL.createObjectURL($event.target.files[0])">
                            
                            <img :src="imagePreview" 
                                 class="image-preview" 
                                 :class="{ 'active': imagePreview }"
                                 alt="Preview">
                            
                            <div class="upload-placeholder" x-show="!imagePreview">
                                <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <p style="font-weight: 500; margin-bottom: 0.5rem;">Click to upload image</p>
                                <p style="font-size: 0.75rem;">PNG, JPG, GIF up to 2MB</p>
                            </div>
                        </label>
                        @error('image')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Is Active -->
                    <div class="form-group full-width">
                        <label class="checkbox-group">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" 
                                   name="is_active" 
                                   value="1" 
                                   {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}>
                            <div>
                                <div style="font-weight: 500;">Active Category</div>
                                <div style="font-size: 0.75rem; color: var(--color-text-muted);">Make this category visible in the menu</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary" style="flex: 1;">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        {{ isset($category) ? 'Update Category' : 'Create Category' }}
                    </button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
