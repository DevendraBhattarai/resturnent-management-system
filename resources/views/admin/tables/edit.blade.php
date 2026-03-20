@extends('admin.layouts.app')

@section('page-title', 'Edit Table')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Edit Table #{{ $table->table_number }}</h2>
        <p class="page-subtitle">Update table details and settings</p>
    </div>
    <a href="{{ route('admin.tables.index') }}" class="btn btn-secondary">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back to Tables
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

    .table-edit-container {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 1.5rem;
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

    .location-cards {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }

    .location-card {
        padding: 1.5rem;
        background: var(--color-bg);
        border: 2px solid var(--color-border);
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s;
        text-align: center;
    }

    .location-card:hover {
        border-color: var(--color-accent);
        transform: translateY(-2px);
    }

    .location-card.selected {
        border-color: var(--color-accent);
        background: rgba(255, 107, 53, 0.1);
    }

    .location-icon {
        font-size: 2.5rem;
        margin-bottom: 0.75rem;
    }

    .location-label {
        font-weight: 600;
        font-size: 1rem;
        margin-bottom: 0.25rem;
    }

    .location-description {
        font-size: 0.75rem;
        color: var(--color-text-muted);
    }

    .capacity-selector {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 0.75rem;
    }

    .capacity-option {
        aspect-ratio: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: var(--color-bg);
        border: 2px solid var(--color-border);
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s;
        padding: 1rem;
    }

    .capacity-option:hover {
        border-color: var(--color-accent);
        background: var(--color-surface-hover);
    }

    .capacity-option.selected {
        border-color: var(--color-accent);
        background: rgba(255, 107, 53, 0.1);
    }

    .capacity-number {
        font-size: 2rem;
        font-weight: 700;
        color: var(--color-accent);
        margin-bottom: 0.25rem;
    }

    .capacity-label {
        font-size: 0.75rem;
        color: var(--color-text-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .shape-selector {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
    }

    .shape-card {
        padding: 1.5rem;
        background: var(--color-bg);
        border: 2px solid var(--color-border);
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s;
        text-align: center;
    }

    .shape-card:hover {
        border-color: var(--color-accent);
    }

    .shape-card.selected {
        border-color: var(--color-accent);
        background: rgba(255, 107, 53, 0.1);
    }

    .shape-icon {
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .shape-label {
        font-weight: 600;
        font-size: 0.875rem;
    }

    .status-toggle {
        display: flex;
        gap: 1rem;
    }

    .status-option {
        flex: 1;
        padding: 1.25rem;
        background: var(--color-bg);
        border: 2px solid var(--color-border);
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s;
        text-align: center;
    }

    .status-option:hover {
        border-color: var(--color-accent);
    }

    .status-option.selected {
        border-color: var(--color-accent);
        background: rgba(255, 107, 53, 0.1);
    }

    .status-option.available { border-left: 4px solid #10b981; }
    .status-option.occupied { border-left: 4px solid #3b82f6; }
    .status-option.reserved { border-left: 4px solid #f59e0b; }
    .status-option.maintenance { border-left: 4px solid #ef4444; }

    .status-indicator {
        font-size: 1.5rem;
        margin-bottom: 0.5rem;
    }

    .status-label {
        font-weight: 600;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .info-card {
        background: var(--color-bg);
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 1rem;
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
        font-size: 1.125rem;
    }

    .preview-card {
        background: var(--color-bg);
        border: 1px solid var(--color-border);
        border-radius: 12px;
        padding: 2rem;
        text-align: center;
    }

    .preview-table {
        width: 120px;
        height: 120px;
        margin: 0 auto 1.5rem;
        background: var(--color-surface);
        border: 3px solid var(--color-accent);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--color-accent);
        transition: all 0.3s;
    }

    .preview-table.circle { border-radius: 50%; }
    .preview-table.square { border-radius: 8px; }
    .preview-table.rectangle { 
        width: 160px; 
        height: 100px; 
        border-radius: 8px; 
    }
    .preview-table.oval { 
        width: 140px;
        border-radius: 60px; 
    }

    .preview-info {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1rem;
        margin-top: 1.5rem;
    }

    .preview-detail {
        padding: 1rem;
        background: var(--color-surface);
        border-radius: 8px;
    }

    .preview-detail-label {
        font-size: 0.75rem;
        color: var(--color-text-muted);
        margin-bottom: 0.5rem;
    }

    .preview-detail-value {
        font-weight: 600;
        color: var(--color-text);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1rem;
        margin-top: 1.5rem;
    }

    .stat-card {
        background: var(--color-bg);
        padding: 1rem;
        border-radius: 8px;
        border: 1px solid var(--color-border);
    }

    .stat-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--color-accent);
        margin-bottom: 0.25rem;
    }

    .stat-label {
        font-size: 0.75rem;
        color: var(--color-text-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .error-message {
        color: var(--color-danger);
        font-size: 0.875rem;
        margin-top: 0.5rem;
    }

    .input-with-addon {
        display: flex;
        align-items: center;
    }

    .input-addon {
        padding: 0 1rem;
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-right: none;
        border-radius: 8px 0 0 8px;
        color: var(--color-text-muted);
        font-weight: 600;
        display: flex;
        align-items: center;
    }

    .input-with-addon .form-input {
        border-radius: 0 8px 8px 0;
    }

    .action-buttons {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    @media (max-width: 1024px) {
        .table-edit-container {
            grid-template-columns: 1fr;
        }

        .location-cards {
            grid-template-columns: 1fr;
        }

        .capacity-selector {
            grid-template-columns: repeat(3, 1fr);
        }

        .shape-selector {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<form action="{{ route('admin.tables.update', $table) }}" method="POST" x-data="tableEditForm()">
    @csrf
    @method('PUT')

    <div class="table-edit-container">
        <!-- Left Column: Table Details -->
        <div>
            <div class="card">
                <div class="card-body">
                    <!-- Section: Basic Information -->
                    <div class="section-divider">
                        <h3 class="section-title">Basic Information</h3>
                        <p class="section-description">Enter table identification details</p>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Table Number *</label>
                            <div class="input-with-addon">
                                <span class="input-addon">#</span>
                                <input type="text" 
                                       name="table_number" 
                                       class="form-input" 
                                       value="{{ old('table_number', $table->table_number) }}" 
                                       x-model="tableNumber"
                                       required>
                            </div>
                            @error('table_number')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Table Name (Optional)</label>
                            <input type="text" 
                                   name="table_name" 
                                   class="form-input" 
                                   value="{{ old('table_name', $table->table_name) }}" 
                                   placeholder="e.g., Window Table">
                            @error('table_name')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Section: Location -->
                    <div class="section-divider">
                        <h3 class="section-title">Table Location</h3>
                        <p class="section-description">Select where this table is located</p>
                    </div>

                    <div class="location-cards">
                        <label class="location-card" :class="{ 'selected': location === 'indoor' }">
                            <input type="radio" name="location" value="indoor" style="display: none;" x-model="location" required>
                            <div class="location-icon">🏠</div>
                            <div class="location-label">Indoor</div>
                            <div class="location-description">Main dining area</div>
                        </label>

                        <label class="location-card" :class="{ 'selected': location === 'outdoor' }">
                            <input type="radio" name="location" value="outdoor" style="display: none;" x-model="location" required>
                            <div class="location-icon">🌳</div>
                            <div class="location-label">Outdoor</div>
                            <div class="location-description">Patio seating</div>
                        </label>

                        <label class="location-card" :class="{ 'selected': location === 'terrace' }">
                            <input type="radio" name="location" value="terrace" style="display: none;" x-model="location" required>
                            <div class="location-icon">🌆</div>
                            <div class="location-label">Terrace</div>
                            <div class="location-description">Rooftop area</div>
                        </label>

                        <label class="location-card" :class="{ 'selected': location === 'private_room' }">
                            <input type="radio" name="location" value="private_room" style="display: none;" x-model="location" required>
                            <div class="location-icon">🚪</div>
                            <div class="location-label">Private Room</div>
                            <div class="location-description">Exclusive space</div>
                        </label>
                    </div>

                    <!-- Section: Seating Capacity -->
                    <div class="section-divider">
                        <h3 class="section-title">Seating Capacity</h3>
                        <p class="section-description">How many people can this table accommodate?</p>
                    </div>

                    <div class="capacity-selector">
                        <template x-for="capacity in [2, 4, 6, 8, 10]" :key="capacity">
                            <label class="capacity-option" :class="{ 'selected': seatingCapacity === capacity }">
                                <input type="radio" name="seating_capacity" :value="capacity" style="display: none;" x-model="seatingCapacity" required>
                                <div class="capacity-number" x-text="capacity"></div>
                                <div class="capacity-label">Seats</div>
                            </label>
                        </template>
                    </div>

                    <div class="form-group" style="margin-top: 1rem;">
                        <label class="form-label">Custom Capacity</label>
                        <input type="number" 
                               class="form-input" 
                               placeholder="Enter custom capacity"
                               min="1"
                               max="50"
                               :value="seatingCapacity"
                               @input="seatingCapacity = parseInt($event.target.value) || 2">
                    </div>

                    <input type="hidden" name="seating_capacity" :value="seatingCapacity">

                    <!-- Section: Table Shape -->
                    <div class="section-divider">
                        <h3 class="section-title">Table Shape</h3>
                        <p class="section-description">Select the table shape for visual reference</p>
                    </div>

                    <div class="shape-selector">
                        <label class="shape-card" :class="{ 'selected': shape === 'circle' }">
                            <input type="radio" name="shape" value="circle" style="display: none;" x-model="shape">
                            <div class="shape-icon">⭕</div>
                            <div class="shape-label">Circle</div>
                        </label>

                        <label class="shape-card" :class="{ 'selected': shape === 'square' }">
                            <input type="radio" name="shape" value="square" style="display: none;" x-model="shape">
                            <div class="shape-icon">⬜</div>
                            <div class="shape-label">Square</div>
                        </label>

                        <label class="shape-card" :class="{ 'selected': shape === 'rectangle' }">
                            <input type="radio" name="shape" value="rectangle" style="display: none;" x-model="shape">
                            <div class="shape-icon">▭</div>
                            <div class="shape-label">Rectangle</div>
                        </label>

                        <label class="shape-card" :class="{ 'selected': shape === 'oval' }">
                            <input type="radio" name="shape" value="oval" style="display: none;" x-model="shape">
                            <div class="shape-icon">🔵</div>
                            <div class="shape-label">Oval</div>
                        </label>
                    </div>

                    <!-- Section: Additional Details -->
                    <div class="section-divider">
                        <h3 class="section-title">Additional Details</h3>
                        <p class="section-description">Optional settings and requirements</p>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Minimum Order Amount</label>
                            <div class="input-with-addon">
                                <span class="input-addon">$</span>
                                <input type="number" 
                                       name="minimum_order" 
                                       class="form-input" 
                                       value="{{ old('minimum_order', $table->minimum_order) }}" 
                                       step="0.01"
                                       min="0"
                                       placeholder="0.00">
                            </div>
                            @error('minimum_order')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">QR Code (Optional)</label>
                            <input type="text" 
                                   name="qr_code" 
                                   class="form-input" 
                                   value="{{ old('qr_code', $table->qr_code) }}" 
                                   placeholder="QR code for digital menu">
                            @error('qr_code')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Section: Status -->
                    <div class="section-divider">
                        <h3 class="section-title">Table Status</h3>
                        <p class="section-description">Set the current status of this table</p>
                    </div>

                    <div class="status-toggle">
                        <label class="status-option available" :class="{ 'selected': status === 'available' }">
                            <input type="radio" name="status" value="available" style="display: none;" x-model="status" required>
                            <div class="status-indicator">✓</div>
                            <div class="status-label">Available</div>
                        </label>

                        <label class="status-option occupied" :class="{ 'selected': status === 'occupied' }">
                            <input type="radio" name="status" value="occupied" style="display: none;" x-model="status">
                            <div class="status-indicator">👥</div>
                            <div class="status-label">Occupied</div>
                        </label>

                        <label class="status-option reserved" :class="{ 'selected': status === 'reserved' }">
                            <input type="radio" name="status" value="reserved" style="display: none;" x-model="status">
                            <div class="status-indicator">📅</div>
                            <div class="status-label">Reserved</div>
                        </label>

                        <label class="status-option maintenance" :class="{ 'selected': status === 'maintenance' }">
                            <input type="radio" name="status" value="maintenance" style="display: none;" x-model="status">
                            <div class="status-indicator">🔧</div>
                            <div class="status-label">Maintenance</div>
                        </label>
                    </div>

                    <div class="form-group" style="margin-top: 1.5rem;">
                        <label style="display: flex; align-items: center; gap: 0.75rem; cursor: pointer;">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $table->is_active) ? 'checked' : '' }} style="width: 20px; height: 20px;">
                            <div>
                                <div style="font-weight: 600;">Active Table</div>
                                <div style="font-size: 0.75rem; color: var(--color-text-muted);">Table is active and can be used for reservations</div>
                            </div>
                        </label>
                    </div>

                    <!-- Form Actions -->
                    <div style="display: flex; gap: 1rem; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--color-border);">
                        <button type="submit" class="btn btn-primary" style="flex: 1;">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Update Table
                        </button>
                        <a href="{{ route('admin.tables.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Preview & Stats -->
        <div>
            <div class="card" style="position: sticky; top: 24px;">
                <div class="card-header">
                    <h3 class="card-title">Table Information</h3>
                </div>
                <div class="card-body">
                    <div class="info-card">
                        <div class="info-label">Table ID</div>
                        <div class="info-value">#{{ $table->id }}</div>
                    </div>

                    <div class="info-card">
                        <div class="info-label">Created</div>
                        <div class="info-value" style="font-size: 0.875rem;">{{ $table->created_at->format('M d, Y') }}</div>
                    </div>

                    <!-- Preview -->
                    <div class="preview-card" style="margin-top: 1.5rem;">
                        <h4 style="font-weight: 600; margin-bottom: 1.5rem;">Live Preview</h4>
                        <div class="preview-table" :class="shape">
                            <span x-text="tableNumber || '?'"></span>
                        </div>

                        <div class="preview-info">
                            <div class="preview-detail">
                                <div class="preview-detail-label">Capacity</div>
                                <div class="preview-detail-value" x-text="seatingCapacity + ' seats'"></div>
                            </div>
                            <div class="preview-detail">
                                <div class="preview-detail-label">Location</div>
                                <div class="preview-detail-value" x-text="location.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())"></div>
                            </div>
                            <div class="preview-detail">
                                <div class="preview-detail-label">Status</div>
                                <div class="preview-detail-value" x-text="status.charAt(0).toUpperCase() + status.slice(1)"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Usage Stats -->
                    @if($table->reservations_count > 0)
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-value">{{ $table->reservations_count }}</div>
                            <div class="stat-label">Total Reservations</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-value">{{ $table->active_reservations_count }}</div>
                            <div class="stat-label">Active Reservations</div>
                        </div>
                    </div>
                    @endif

                    <!-- Quick Actions -->
                    <div class="action-buttons" style="margin-top: 1.5rem;">
                        <a href="{{ route('admin.tables.show', $table) }}" class="btn btn-secondary" style="flex: 1;">
                            View Details
                        </a>
                    </div>

                    {{-- <form action="{{ route('admin.tables.destroy', $table) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this table?')" style="margin-top: 0.75rem;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="width: 100%;">Delete Table</button>
                    </form> --}}
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
function tableEditForm() {
    return {
        tableNumber: '{{ old('table_number', $table->table_number) }}',
        location: '{{ old('location', $table->location) }}',
        seatingCapacity: {{ old('seating_capacity', $table->seating_capacity) }},
        shape: '{{ old('shape', $table->shape ?? 'circle') }}',
        status: '{{ old('status', $table->status) }}'
    }
}
</script>
@endpush

@endsection