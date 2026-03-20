@extends('admin.layouts.app')

@section('page-title', 'Orders')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Orders</h2>
        <p class="page-subtitle">Manage customer orders</p>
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

    .stats-overview {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: 12px;
        padding: 1.5rem;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: var(--color-accent);
        opacity: 0;
        transition: opacity 0.3s;
    }

    .stat-card:hover::before {
        opacity: 1;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
    }

    .stat-label {
        font-size: 0.875rem;
        color: var(--color-text-muted);
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-weight: 600;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: var(--color-text);
    }

    .filter-tabs {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
    }

    .tab {
        padding: 0.75rem 1.5rem;
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
        font-weight: 500;
        font-size: 0.875rem;
    }

    .tab:hover {
        border-color: var(--color-accent);
    }

    .tab.active {
        background: var(--color-accent);
        border-color: var(--color-accent);
        color: white;
    }

    .order-card {
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        transition: all 0.2s;
    }

    .order-card:hover {
        border-color: var(--color-accent);
        box-shadow: 0 4px 12px rgba(255, 107, 53, 0.1);
    }

    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--color-border);
    }

    .order-number {
        font-family: var(--font-mono);
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--color-accent);
    }

    .order-time {
        font-size: 0.875rem;
        color: var(--color-text-muted);
    }

    .order-content {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 2rem;
        align-items: start;
    }

    .order-details {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .detail-row {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 0.875rem;
    }

    .detail-row svg {
        width: 16px;
        height: 16px;
        color: var(--color-text-muted);
    }

    .order-summary {
        text-align: right;
    }

    .order-total {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--color-accent);
        margin-bottom: 0.5rem;
    }

    .order-items-count {
        font-size: 0.875rem;
        color: var(--color-text-muted);
    }

    .order-actions {
        display: flex;
        gap: 0.5rem;
        margin-top: 1rem;
    }

    .status-select {
        padding: 0.5rem 1rem;
        background: var(--color-bg);
        border: 1px solid var(--color-border);
        border-radius: 6px;
        color: var(--color-text);
        font-family: var(--font-display);
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.2s;
    }

    .status-select:hover {
        border-color: var(--color-accent);
    }

    .order-type-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.375rem 0.75rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .type-delivery {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
    }

    .type-dine-in {
        background: rgba(16, 185, 129, 0.1);
        color: var(--color-success);
    }

    .type-takeaway {
        background: rgba(245, 158, 11, 0.1);
        color: var(--color-warning);
    }
</style>

<!-- Stats Overview -->
<div class="stats-overview">
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(255, 107, 53, 0.1);">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="color: var(--color-accent);">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
        </div>
        <div class="stat-label">Total Orders</div>
        <div class="stat-value">{{ $stats['total_orders'] ?? 0 }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(245, 158, 11, 0.1);">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="color: var(--color-warning);">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div class="stat-label">Pending</div>
        <div class="stat-value">{{ $stats['pending_orders'] ?? 0 }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1);">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="color: var(--color-success);">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <div class="stat-label">Completed</div>
        <div class="stat-value">{{ $stats['completed_orders'] ?? 0 }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(34, 197, 94, 0.1);">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="color: #22c55e;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div class="stat-label">Today's Revenue</div>
        <div class="stat-value">${{ number_format($stats['today_revenue'] ?? 0, 2) }}</div>
    </div>
</div>

<!-- Filter Tabs -->
<div class="filter-tabs">
    <div class="tab active">All Orders</div>
    <div class="tab">Pending</div>
    <div class="tab">Preparing</div>
    <div class="tab">Ready</div>
    <div class="tab">Out for Delivery</div>
    <div class="tab">Completed</div>
</div>

<!-- Orders List -->
<div class="orders-list">
    @forelse($orders as $order)
    <div class="order-card">
        <div class="order-header">
            <div>
                <div class="order-number">#{{ $order->order_number }}</div>
                <div class="order-time">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: inline; vertical-align: middle;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $order->created_at->diffForHumans() }}
                </div>
            </div>
            <div style="display: flex; gap: 0.5rem; align-items: center;">
                <span class="order-type-badge type-{{ $order->order_type }}">
                    {{ $order->order_type_label }}
                </span>
                <span class="badge badge-{{ $order->payment_status == 'paid' ? 'success' : 'warning' }}">
                    {{ ucfirst($order->payment_status) }}
                </span>
            </div>
        </div>

        <div class="order-content">
            <div class="order-details">
                <div class="detail-row">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <strong>{{ $order->customer_name }}</strong>
                </div>
                <div class="detail-row">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    {{ $order->customer_phone }}
                </div>
                @if($order->order_type === 'delivery')
                    <div class="detail-row">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        {{ $order->delivery_address }}, {{ $order->delivery_city }}
                    </div>
                @endif
                <div class="detail-row">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span style="color: var(--color-text-muted);">{{ $order->items->count() }} items</span>
                </div>
            </div>

            <div class="order-summary">
                <div class="order-total">${{ number_format($order->total, 2) }}</div>
                <div class="order-items-count">{{ $order->total_items }} items</div>
                
                <div class="order-actions">
                    <select class="status-select" onchange="updateOrderStatus({{ $order->id }}, this.value)">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="preparing" {{ $order->status == 'preparing' ? 'selected' : '' }}>Preparing</option>
                        <option value="ready" {{ $order->status == 'ready' ? 'selected' : '' }}>Ready</option>
                        <option value="out_for_delivery" {{ $order->status == 'out_for_delivery' ? 'selected' : '' }}>Out for Delivery</option>
                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary">
                        View Details
                    </a>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div style="text-align: center; padding: 4rem 2rem;">
        <svg width="64" height="64" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin: 0 auto 1rem; opacity: 0.5;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
        </svg>
        <h3 style="color: var(--color-text-muted);">No orders yet</h3>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($orders->hasPages())
<div style="margin-top: 2rem;">
    {{ $orders->links() }}
</div>
@endif

@push('scripts')
<script>
function updateOrderStatus(orderId, status) {
    fetch(`/admin/orders/${orderId}/update-status`, {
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
    });
}
</script>
@endpush

@endsection
