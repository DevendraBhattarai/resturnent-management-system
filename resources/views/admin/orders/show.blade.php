@extends('admin.layouts.app')

@section('page-title', 'Order Details')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Order #{{ $order->order_number }}</h2>
        <p class="page-subtitle">Placed on {{ $order->created_at->format('F d, Y \a\t g:i A') }}</p>
    </div>
    <div style="display: flex; gap: 0.75rem;">
        <a href="{{ route('admin.orders.update-status', $order) }}" class="btn btn-secondary">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            Edit Order
        </a>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Orders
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

    .order-container {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 1.5rem;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        font-size: 0.875rem;
        font-weight: 600;
        text-transform: capitalize;
    }

    .status-pending { background: #fef3c7; color: #92400e; }
    .status-confirmed { background: #dbeafe; color: #1e40af; }
    .status-preparing { background: #e9d5ff; color: #6b21a8; }
    .status-ready { background: #d1fae5; color: #065f46; }
    .status-out_for_delivery { background: #cffafe; color: #0e7490; }
    .status-delivered { background: #d1fae5; color: #065f46; }
    .status-completed { background: #d1fae5; color: #065f46; }
    .status-cancelled { background: #fee2e2; color: #991b1b; }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .info-card {
        background: var(--color-bg);
        padding: 1rem;
        border-radius: 8px;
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

    .items-table {
        width: 100%;
        border-collapse: collapse;
    }

    .items-table th {
        text-align: left;
        padding: 0.75rem;
        background: var(--color-bg);
        border-bottom: 1px solid var(--color-border);
        font-weight: 600;
        font-size: 0.875rem;
        color: var(--color-text-muted);
    }

    .items-table td {
        padding: 1rem 0.75rem;
        border-bottom: 1px solid var(--color-border);
    }

    .item-image {
        width: 60px;
        height: 60px;
        border-radius: 8px;
        object-fit: cover;
        background: var(--color-surface);
    }

    .summary-table {
        width: 100%;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid var(--color-border);
    }

    .summary-row:last-child {
        border-bottom: none;
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--color-accent);
        padding-top: 1rem;
        margin-top: 0.5rem;
        border-top: 2px solid var(--color-border);
    }

    .timeline {
        position: relative;
        padding-left: 2rem;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 0.5rem;
        top: 0;
        bottom: 0;
        width: 2px;
        background: var(--color-border);
    }

    .timeline-item {
        position: relative;
        margin-bottom: 1.5rem;
    }

    .timeline-dot {
        position: absolute;
        left: -1.75rem;
        top: 0.25rem;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: var(--color-accent);
    }

    .timeline-content {
        background: var(--color-bg);
        padding: 1rem;
        border-radius: 8px;
        border-left: 3px solid var(--color-accent);
    }

    .timeline-time {
        font-size: 0.75rem;
        color: var(--color-text-muted);
        margin-top: 0.25rem;
    }

    @media print {
        .no-print {
            display: none !important;
        }
        .page-header {
            border-bottom: 2px solid #000;
            padding-bottom: 1rem;
            margin-bottom: 1rem;
        }
    }
</style>

<div class="order-container">
    <!-- Left Column -->
    <div>
        <!-- Order Status -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Order Information</h3>
            </div>
            <div class="card-body">
                <div class="info-grid">
                    <div class="info-card">
                        <div class="info-label">Status</div>
                        <div class="info-value">
                            <span class="status-badge status-{{ $order->status }}">
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="info-label">Order Type</div>
                        <div class="info-value" style="text-transform: capitalize;">
                            {{ str_replace('_', ' ', $order->order_type) }}
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="info-label">Payment Method</div>
                        <div class="info-value" style="text-transform: capitalize;">
                            {{ $order->payment_method }}
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="info-label">Payment Status</div>
                        <div class="info-value">
                            <span class="status-badge status-{{ $order->payment_status }}">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="card" style="margin-top: 1.5rem;">
            <div class="card-header">
                <h3 class="card-title">Order Items</h3>
            </div>
            <div class="card-body">
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 1rem;">
                                    @if($item->menuItem && $item->menuItem->image)
                                    <img src="{{ Storage::url($item->menuItem->image) }}" class="item-image" alt="{{ $item->item_name }}">
                                    @else
                                    <div class="item-image" style="display: flex; align-items: center; justify-content: center;">
                                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    @endif
                                    <div>
                                        <div style="font-weight: 600; margin-bottom: 0.25rem;">{{ $item->item_name }}</div>
                                        @if($item->customizations)
                                        <div style="font-size: 0.875rem; color: var(--color-text-muted);">{{ $item->customizations }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>${{ number_format($item->unit_price, 2) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td style="font-weight: 600;">${{ number_format($item->total_price, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Customer Information -->
        <div class="card" style="margin-top: 1.5rem;">
            <div class="card-header">
                <h3 class="card-title">Customer Information</h3>
            </div>
            <div class="card-body">
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                    <div>
                        <div class="info-label">Name</div>
                        <p style="font-weight: 600;">{{ $order->customer_name }}</p>
                    </div>
                    <div>
                        <div class="info-label">Phone</div>
                        <p style="font-weight: 600;">{{ $order->customer_phone }}</p>
                    </div>
                    @if($order->customer_email)
                    <div style="grid-column: 1 / -1;">
                        <div class="info-label">Email</div>
                        <p style="font-weight: 600;">{{ $order->customer_email }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Delivery Information -->
        @if($order->order_type === 'delivery')
        <div class="card" style="margin-top: 1.5rem;">
            <div class="card-header">
                <h3 class="card-title">Delivery Information</h3>
            </div>
            <div class="card-body">
                <p style="margin-bottom: 0.5rem;">{{ $order->delivery_address }}</p>
                <p style="margin-bottom: 0.5rem;">{{ $order->delivery_city }}, {{ $order->delivery_state }} {{ $order->delivery_zip }}</p>
                @if($order->delivery_phone)
                <p style="color: var(--color-text-muted);">Phone: {{ $order->delivery_phone }}</p>
                @endif
            </div>
        </div>
        @endif

        <!-- Special Instructions -->
        @if($order->special_instructions)
        <div class="card" style="margin-top: 1.5rem;">
            <div class="card-header">
                <h3 class="card-title">Special Instructions</h3>
            </div>
            <div class="card-body">
                <p>{{ $order->special_instructions }}</p>
            </div>
        </div>
        @endif
    </div>

    <!-- Right Column -->
    <div>
        <!-- Order Summary -->
        <div class="card" style="position: sticky; top: 24px;">
            <div class="card-header">
                <h3 class="card-title">Order Summary</h3>
            </div>
            <div class="card-body">
                <div class="summary-table">
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>${{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    <div class="summary-row">
                        <span>Tax</span>
                        <span>${{ number_format($order->tax, 2) }}</span>
                    </div>
                    @if($order->delivery_fee > 0)
                    <div class="summary-row">
                        <span>Delivery Fee</span>
                        <span>${{ number_format($order->delivery_fee, 2) }}</span>
                    </div>
                    @endif
                    @if($order->discount > 0)
                    <div class="summary-row" style="color: var(--color-success);">
                        <span>Discount</span>
                        <span>-${{ number_format($order->discount, 2) }}</span>
                    </div>
                    @endif
                    <div class="summary-row">
                        <span>Total</span>
                        <span>${{ number_format($order->total, 2) }}</span>
                    </div>
                </div>

                <div style="display: flex; flex-direction: column; gap: 0.75rem; margin-top: 1.5rem;" class="no-print">
                    <button onclick="window.print()" class="btn btn-secondary" style="width: 100%;">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        Print Receipt
                    </button>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card no-print" style="margin-top: 1.5rem;">
            <div class="card-header">
                <h3 class="card-title">Quick Actions</h3>
            </div>
            <div class="card-body">
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    @if($order->status === 'pending')
                    <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="confirmed">
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Confirm Order</button>
                    </form>
                    @endif

                    @if($order->status === 'confirmed')
                    <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="preparing">
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Mark as Preparing</button>
                    </form>
                    @endif

                    @if($order->status === 'preparing')
                    <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="ready">
                        <button type="submit" class="btn btn-success" style="width: 100%;">Mark as Ready</button>
                    </form>
                    @endif

                    @if($order->status === 'ready' && $order->order_type === 'delivery')
                    <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="out_for_delivery">
                        <button type="submit" class="btn btn-info" style="width: 100%;">Out for Delivery</button>
                    </form>
                    @endif

                    @if(in_array($order->status, ['ready', 'out_for_delivery']))
                    <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="completed">
                        <button type="submit" class="btn btn-success" style="width: 100%;">Mark as Completed</button>
                    </form>
                    @endif
                </div>
            </div>
        </div>

        <!-- Timeline -->
        @if(isset($order->status_history) && $order->status_history)
        <div class="card no-print" style="margin-top: 1.5rem;">
            <div class="card-header">
                <h3 class="card-title">Order Timeline</h3>
            </div>
            <div class="card-body">
                <div class="timeline">
                    @foreach(json_decode($order->status_history, true) as $history)
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <div style="font-weight: 600;">{{ ucfirst(str_replace('_', ' ', $history['status'])) }}</div>
                            <div class="timeline-time">{{ $history['timestamp'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

@endsection