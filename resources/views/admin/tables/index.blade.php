@extends('admin.layouts.app')

@section('page-title', 'Restaurant Tables')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Restaurant Tables</h2>
        <p class="page-subtitle">Manage seating arrangements</p>
    </div>
    <a href="{{ route('admin.tables.create') }}" class="btn btn-primary">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Add Table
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

    .location-tabs {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 2rem;
        overflow-x: auto;
    }

    .location-tab {
        padding: 0.75rem 1.5rem;
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
        white-space: nowrap;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .location-tab:hover {
        border-color: var(--color-accent);
    }

    .location-tab.active {
        background: var(--color-accent);
        border-color: var(--color-accent);
        color: white;
    }

    .tables-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.5rem;
    }

    .table-card {
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: 12px;
        padding: 1.5rem;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }

    .table-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        transition: all 0.3s;
    }

    .table-card.available::before {
        background: var(--color-success);
    }

    .table-card.occupied::before {
        background: #3b82f6;
    }

    .table-card.reserved::before {
        background: var(--color-warning);
    }

    .table-card.maintenance::before {
        background: var(--color-danger);
    }

    .table-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }

    .table-number-display {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: var(--color-bg);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        border: 3px solid var(--color-border);
        transition: all 0.3s;
    }

    .table-card:hover .table-number-display {
        border-color: var(--color-accent);
        transform: rotate(360deg);
    }

    .table-number {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--color-accent);
    }

    .table-info {
        text-align: center;
    }

    .table-location {
        font-size: 0.75rem;
        color: var(--color-text-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.75rem;
    }

    .table-capacity {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        margin: 1rem 0;
        padding: 0.75rem;
        background: var(--color-bg);
        border-radius: 8px;
    }

    .capacity-icon {
        display: flex;
        gap: 2px;
    }

    .person-icon {
        width: 6px;
        height: 12px;
        background: var(--color-accent);
        border-radius: 2px;
    }

    .table-status-display {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin: 0.75rem 0;
    }

    .table-status-display.available {
        background: rgba(16, 185, 129, 0.1);
        color: var(--color-success);
    }

    .table-status-display.occupied {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
    }

    .table-status-display.reserved {
        background: rgba(245, 158, 11, 0.1);
        color: var(--color-warning);
    }

    .table-status-display.maintenance {
        background: rgba(239, 68, 68, 0.1);
        color: var(--color-danger);
    }

    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }

    .table-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.5rem;
        margin-top: 1rem;
    }

    .table-actions .btn-icon {
        width: 100%;
    }

    .quick-actions {
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid var(--color-border);
    }

    .status-toggle {
        display: flex;
        gap: 0.25rem;
        margin-top: 0.5rem;
    }

    .status-btn {
        flex: 1;
        padding: 0.5rem;
        background: var(--color-bg);
        border: 1px solid var(--color-border);
        border-radius: 6px;
        font-size: 0.7rem;
        cursor: pointer;
        transition: all 0.2s;
        text-align: center;
        font-weight: 600;
    }

    .status-btn:hover {
        border-color: var(--color-accent);
    }

    .status-btn.active-status {
        background: var(--color-accent);
        border-color: var(--color-accent);
        color: white;
    }
</style>

<!-- Location Tabs -->
<div class="location-tabs">
    <div class="location-tab active">
        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
        </svg>
        All Tables
    </div>
    <div class="location-tab">
        🏠 Indoor
    </div>
    <div class="location-tab">
        🌳 Outdoor
    </div>
    <div class="location-tab">
        ☀️ Terrace
    </div>
    <div class="location-tab">
        🚪 Private Room
    </div>
</div>

<!-- Tables Grid -->
<div class="tables-grid">
    @forelse($tables as $table)
    <div class="table-card {{ $table->status }}">
        <div class="table-number-display">
            <div class="table-number">#{{ $table->table_number }}</div>
        </div>

        <div class="table-info">
            <div class="table-location">{{ $table->location_label }}</div>

            <div class="table-status-display {{ $table->status }}">
                <span class="status-dot"></span>
                {{ ucfirst($table->status) }}
            </div>

            <div class="table-capacity">
                <div class="capacity-icon">
                    @for($i = 0; $i < min($table->seating_capacity, 8); $i++)
                        <div class="person-icon"></div>
                    @endfor
                </div>
                <span style="font-weight: 600;">{{ $table->seating_capacity }} Seats</span>
            </div>

            @if($table->minimum_order)
                <div style="font-size: 0.75rem; color: var(--color-text-muted); margin-top: 0.5rem;">
                    Min. Order: ${{ number_format($table->minimum_order, 2) }}
                </div>
            @endif

            @if($table->description)
                <p style="font-size: 0.875rem; color: var(--color-text-muted); margin-top: 0.75rem;">
                    {{ Str::limit($table->description, 60) }}
                </p>
            @endif

            <div class="quick-actions">
                <div style="font-size: 0.75rem; color: var(--color-text-muted); margin-bottom: 0.5rem; font-weight: 600;">
                    QUICK STATUS
                </div>
                <div class="status-toggle">
                    <button class="status-btn {{ $table->status == 'available' ? 'active-status' : '' }}" 
                            onclick="updateStatus({{ $table->id }}, 'available')">
                        ✓
                    </button>
                    <button class="status-btn {{ $table->status == 'occupied' ? 'active-status' : '' }}"
                            onclick="updateStatus({{ $table->id }}, 'occupied')">
                        👥
                    </button>
                    <button class="status-btn {{ $table->status == 'reserved' ? 'active-status' : '' }}"
                            onclick="updateStatus({{ $table->id }}, 'reserved')">
                        📅
                    </button>
                    <button class="status-btn {{ $table->status == 'maintenance' ? 'active-status' : '' }}"
                            onclick="updateStatus({{ $table->id }}, 'maintenance')">
                        🔧
                    </button>
                </div>
            </div>

            <div class="table-actions">
                <a href="{{ route('admin.tables.edit', $table) }}" class="btn-icon">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </a>
                <a href="{{ route('admin.tables.show', $table) }}" class="btn-icon">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
    @empty
    <div style="grid-column: 1/-1; text-align: center; padding: 4rem 2rem;">
        <svg width="64" height="64" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin: 0 auto 1rem; opacity: 0.5;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
        </svg>
        <h3 style="color: var(--color-text-muted); margin-bottom: 0.5rem;">No tables configured</h3>
        <p style="color: var(--color-text-muted); margin-bottom: 1.5rem;">Add tables to start accepting reservations</p>
        <a href="{{ route('admin.tables.create') }}" class="btn btn-primary">Add First Table</a>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($tables->hasPages())
<div style="margin-top: 2rem;">
    {{ $tables->links() }}
</div>
@endif

@push('scripts')
<script>
function updateStatus(tableId, status) {
    fetch(`/admin/tables/${tableId}/update-status`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ status: status })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>
@endpush

@endsection
