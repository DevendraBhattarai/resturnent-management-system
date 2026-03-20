@extends('admin.layouts.app')

@section('page-title', 'Add Menu Item')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Add New Menu Item</h2>
        <p class="page-subtitle">Create a new dish or drink for your menu</p>
    </div>
    <a href="{{ route('admin.menu-items.index') }}" class="btn btn-secondary">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back to Menu Items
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
        max-width: 1200px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }

    .form-grid .full-width {
        grid-column: 1 / -1;
    }

    .image-upload-section {
        background: var(--color-bg);
        border-radius: 12px;
        padding: 1.5rem;
        border: 1px solid var(--color-border);
    }

    .main-image-upload {
        position: relative;
        width: 100%;
        height: 300px;
        border: 2px dashed var(--color-border);
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
        overflow: hidden;
        background: var(--color-surface);
    }

    .main-image-upload:hover {
        border-color: var(--color-accent);
        background: rgba(255, 107, 53, 0.05);
    }

    .main-image-upload input {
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

    .multiple-images-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
        margin-top: 1rem;
    }

    .image-upload-item {
        position: relative;
        aspect-ratio: 1;
        border: 2px dashed var(--color-border);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
        overflow: hidden;
        background: var(--color-surface);
    }

    .image-upload-item:hover {
        border-color: var(--color-accent);
    }

    .image-upload-item input {
        display: none;
    }

    .image-upload-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .remove-image {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        background: var(--color-danger);
        color: white;
        border: none;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        opacity: 0;
        transition: opacity 0.3s;
    }

    .image-upload-item:hover .remove-image {
        opacity: 1;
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

    .input-group {
        display: flex;
        gap: 0.5rem;
    }

    .input-group-prepend {
        display: flex;
        align-items: center;
        padding: 0 1rem;
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-right: none;
        border-radius: 8px 0 0 8px;
        color: var(--color-text-muted);
        font-weight: 600;
    }

    .input-group .form-input {
        border-radius: 0 8px 8px 0;
    }

    .tag-input-wrapper {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        padding: 0.75rem;
        background: var(--color-bg);
        border: 1px solid var(--color-border);
        border-radius: 8px;
        min-height: 48px;
    }

    .tag-item {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.375rem 0.75rem;
        background: var(--color-accent);
        color: white;
        border-radius: 6px;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .tag-item button {
        background: none;
        border: none;
        color: white;
        cursor: pointer;
        padding: 0;
        display: flex;
        align-items: center;
    }

    .section-divider {
        grid-column: 1 / -1;
        margin: 1rem 0;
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
</style>

<div class="form-container">
    <form action="{{ route('admin.menu-items.store') }}" 
          method="POST" 
          enctype="multipart/form-data"
          x-data="menuItemForm()">
        @csrf

        <div class="card">
            <div class="card-body">
                <div class="form-grid">
                    <!-- Section: Basic Information -->
                    <div class="section-divider">
                        <h3 class="section-title">Basic Information</h3>
                        <p class="section-description">Essential details about the menu item</p>
                    </div>

                    <!-- Item Name -->
                    <div class="form-group">
                        <label class="form-label">Item Name *</label>
                        <input type="text" 
                               name="name" 
                               class="form-input" 
                               value="{{ old('name') }}" 
                               placeholder="e.g., Margherita Pizza"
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
                               value="{{ old('slug') }}" 
                               placeholder="e.g., margherita-pizza">
                        @error('slug')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                        <p style="font-size: 0.75rem; color: var(--color-text-muted); margin-top: 0.5rem;">Leave empty to auto-generate from name</p>
                    </div>

                    <!-- Category -->
                    <div class="form-group">
                        <label class="form-label">Category *</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }} ({{ ucfirst($category->type) }})
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Preparation Time -->
                    <div class="form-group">
                        <label class="form-label">Preparation Time</label>
                        <input type="text" 
                               name="preparation_time" 
                               class="form-input" 
                               value="{{ old('preparation_time') }}" 
                               placeholder="e.g., 15-20 mins">
                        @error('preparation_time')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="form-group full-width">
                        <label class="form-label">Description</label>
                        <textarea name="description" 
                                  class="form-textarea" 
                                  rows="4"
                                  placeholder="Describe your dish...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Section: Pricing -->
                    <div class="section-divider">
                        <h3 class="section-title">Pricing</h3>
                        <p class="section-description">Set the price and optional discount</p>
                    </div>

                    <!-- Price -->
                    <div class="form-group">
                        <label class="form-label">Regular Price *</label>
                        <div class="input-group">
                            <div class="input-group-prepend">$</div>
                            <input type="number" 
                                   name="price" 
                                   class="form-input" 
                                   value="{{ old('price') }}" 
                                   step="0.01"
                                   min="0"
                                   placeholder="0.00"
                                   required>
                        </div>
                        @error('price')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Discount Price -->
                    <div class="form-group">
                        <label class="form-label">Discount Price (Optional)</label>
                        <div class="input-group">
                            <div class="input-group-prepend">$</div>
                            <input type="number" 
                                   name="discount_price" 
                                   class="form-input" 
                                   value="{{ old('discount_price') }}" 
                                   step="0.01"
                                   min="0"
                                   placeholder="0.00">
                        </div>
                        @error('discount_price')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                        <p style="font-size: 0.75rem; color: var(--color-text-muted); margin-top: 0.5rem;">Set a lower price to show a discount</p>
                    </div>

                    <!-- Section: Images -->
                    <div class="section-divider">
                        <h3 class="section-title">Images</h3>
                        <p class="section-description">Upload images of your menu item</p>
                    </div>

                    <!-- Main Image -->
                    <div class="form-group full-width">
                        <label class="form-label">Main Image</label>
                        <div class="image-upload-section">
                            <label class="main-image-upload" @click="$refs.mainImageInput.click()">
                                <input type="file" 
                                       name="image" 
                                       accept="image/*"
                                       x-ref="mainImageInput"
                                       @change="previewMainImage($event)">
                                
                                <img x-ref="mainImagePreview" 
                                     class="image-preview" 
                                     alt="Preview">
                                
                                <div class="upload-placeholder" x-show="!mainImageSrc">
                                    <svg width="64" height="64" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <p style="font-weight: 500; margin-bottom: 0.5rem;">Click to upload main image</p>
                                    <p style="font-size: 0.75rem;">PNG, JPG, GIF up to 2MB</p>
                                </div>
                            </label>
                            @error('image')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Additional Images -->
                    <div class="form-group full-width">
                        <label class="form-label">Additional Images (Optional)</label>
                        <div class="multiple-images-grid">
                            <template x-for="i in 4" :key="i">
                                <div class="image-upload-item">
                                    <input type="file" 
                                           name="images[]" 
                                           accept="image/*"
                                           x-ref="'additionalImage' + i"
                                           @change="previewAdditionalImage($event, i)">
                                    <img x-ref="'additionalPreview' + i" 
                                         style="display: none;"
                                         alt="Preview">
                                    <div x-show="!additionalImages[i - 1]">
                                        <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                    </div>
                                </div>
                            </template>
                        </div>
                        @error('images')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Section: Nutritional & Dietary Info -->
                    <div class="section-divider">
                        <h3 class="section-title">Nutritional & Dietary Information</h3>
                        <p class="section-description">Optional health and dietary details</p>
                    </div>

                    <!-- Calories -->
                    <div class="form-group">
                        <label class="form-label">Calories</label>
                        <input type="number" 
                               name="calories" 
                               class="form-input" 
                               value="{{ old('calories') }}" 
                               min="0"
                               placeholder="e.g., 350">
                        @error('calories')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Sort Order -->
                    <div class="form-group">
                        <label class="form-label">Display Order</label>
                        <input type="number" 
                               name="sort_order" 
                               class="form-input" 
                               value="{{ old('sort_order', 0) }}" 
                               min="0"
                               placeholder="0">
                        @error('sort_order')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                        <p style="font-size: 0.75rem; color: var(--color-text-muted); margin-top: 0.5rem;">Lower numbers appear first</p>
                    </div>

                    <!-- Allergens -->
                    <div class="form-group full-width">
                        <label class="form-label">Allergens (Optional)</label>
                        <div x-data="{ allergens: [], newAllergen: '' }">
                            <div class="tag-input-wrapper" @click="$refs.allergenInput.focus()">
                                <template x-for="(allergen, index) in allergens" :key="index">
                                    <div class="tag-item">
                                        <span x-text="allergen"></span>
                                        <input type="hidden" name="allergens[]" :value="allergen">
                                        <button type="button" @click="allergens.splice(index, 1)">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </div>
                                </template>
                                <input type="text" 
                                       x-ref="allergenInput"
                                       x-model="newAllergen"
                                       @keydown.enter.prevent="if(newAllergen.trim()) { allergens.push(newAllergen.trim()); newAllergen = ''; }"
                                       @keydown.comma.prevent="if(newAllergen.trim()) { allergens.push(newAllergen.trim()); newAllergen = ''; }"
                                       placeholder="Type allergen and press Enter"
                                       style="border: none; outline: none; background: transparent; flex: 1; min-width: 200px;">
                            </div>
                            <p style="font-size: 0.75rem; color: var(--color-text-muted); margin-top: 0.5rem;">Common allergens: Nuts, Dairy, Gluten, Eggs, Soy, etc.</p>
                        </div>
                        @error('allergens')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Dietary Options -->
                    <div class="form-group full-width">
                        <div class="form-grid">
                            <label class="checkbox-group">
                                <input type="hidden" name="is_vegetarian" value="0">
                                <input type="checkbox" name="is_vegetarian" value="1" {{ old('is_vegetarian') ? 'checked' : '' }}>
                                <div>
                                    <div style="font-weight: 500;">🥗 Vegetarian</div>
                                    <div style="font-size: 0.75rem; color: var(--color-text-muted);">Contains no meat or fish</div>
                                </div>
                            </label>

                            <label class="checkbox-group">
                                <input type="hidden" name="is_vegan" value="0">
                                <input type="checkbox" name="is_vegan" value="1" {{ old('is_vegan') ? 'checked' : '' }}>
                                <div>
                                    <div style="font-weight: 500;">🌱 Vegan</div>
                                    <div style="font-size: 0.75rem; color: var(--color-text-muted);">Contains no animal products</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Section: Availability -->
                    <div class="section-divider">
                        <h3 class="section-title">Availability & Status</h3>
                        <p class="section-description">Control visibility and availability</p>
                    </div>

                    <!-- Status Options -->
                    <div class="form-group full-width">
                        <div class="form-grid">
                            <label class="checkbox-group">
                                <input type="hidden" name="is_available" value="0">
                                <input type="checkbox" name="is_available" value="1" {{ old('is_available', true) ? 'checked' : '' }}>
                                <div>
                                    <div style="font-weight: 500;">✓ Available for Order</div>
                                    <div style="font-size: 0.75rem; color: var(--color-text-muted);">Item can be ordered by customers</div>
                                </div>
                            </label>

                            <label class="checkbox-group">
                                <input type="hidden" name="is_featured" value="0">
                                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}>
                                <div>
                                    <div style="font-weight: 500;">⭐ Featured Item</div>
                                    <div style="font-size: 0.75rem; color: var(--color-text-muted);">Show as featured on menu</div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary" style="flex: 1;">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Create Menu Item
                    </button>
                    <a href="{{ route('admin.menu-items.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
function menuItemForm() {
    return {
        mainImageSrc: null,
        additionalImages: [null, null, null, null],
        
        previewMainImage(event) {
            const file = event.target.files[0];
            if (file) {
                this.mainImageSrc = URL.createObjectURL(file);
                this.$refs.mainImagePreview.src = this.mainImageSrc;
                this.$refs.mainImagePreview.classList.add('active');
            }
        },
        
        previewAdditionalImage(event, index) {
            const file = event.target.files[0];
            if (file) {
                const url = URL.createObjectURL(file);
                this.additionalImages[index - 1] = url;
                const preview = this.$refs['additionalPreview' + index];
                preview.src = url;
                preview.style.display = 'block';
            }
        }
    }
}
</script>
@endpush

@endsection