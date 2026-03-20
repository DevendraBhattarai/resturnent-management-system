@extends('admin.layouts.app')

@section('page-title', 'Edit Order')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Edit Order #{{ $order->order_number }}</h2>
        <p class="page-subtitle">Update order details and status</p>
    </div>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back to Orders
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

    .order-edit-container {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 1.5rem;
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

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }

    .form-grid .full-width {
        grid-column: 1 / -1;
    }

    .order-items-table {
        width: 100%;
        margin-bottom: 1.5rem;
    }

    .order-items-table th {
        text-align: left;
        padding: 0.75rem;
        background: var(--color-bg);
        border-bottom: 1px solid var(--color-border);
        font-weight: 600;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .order-items-table td {
        padding: 1rem 0.75rem;
        border-bottom: 1px solid var(--color-border);
    }

    .item-image {
        width: 50px;
        height: 50px;
        border-radius: 6px;
        object-fit: cover;
    }

    .item-name {
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .item-price {
        color: var(--color-text-muted);
        font-size: 0.875rem;
    }

    .quantity-display {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1rem;
        background: var(--color-bg);
        border-radius: 6px;
        font-weight: 600;
    }

    .status-selector {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.75rem;
        margin-top: 1rem;
    }

    .status-option {
        padding: 1rem;
        background: var(--color-bg);
        border: 2px solid var(--color-border);
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
        text-align: center;
    }

    .status-option:hover {
        border-color: var(--color-accent);
        background: var(--color-surface-hover);
    }

    .status-option.selected {
        border-color: var(--color-accent);
        background: rgba(255, 107, 53, 0.1);
    }

    .status-option.pending { border-left: 4px solid #f59e0b; }
    .status-option.confirmed { border-left: 4px solid #3b82f6; }
    .status-option.preparing { border-left: 4px solid #8b5cf6; }
    .status-option.ready { border-left: 4px solid #10b981; }
    .status-option.out_for_delivery { border-left: 4px solid #06b6d4; }
    .status-option.delivered { border-left: 4px solid #22c55e; }
    .status-option.completed { border-left: 4px solid #10b981; }
    .status-option.cancelled { border-left: 4px solid #ef4444; }

    .status-label {
        font-weight: 600;
        font-size: 0.875rem;
        margin-bottom: 0.25rem;
    }

    .status-description {
        font-size: 0.75rem;
        color: var(--color-text-muted);
    }

    .payment-status-badges {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .payment-badge {
        padding: 0.75rem 1.5rem;
        background: var(--color-bg);
        border: 2px solid var(--color-border);
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
        font-weight: 600;
        font-size: 0.875rem;
    }

    .payment-badge:hover {
        border-color: var(--color-accent);
    }

    .payment-badge.selected {
        border-color: var(--color-accent);
        background: rgba(255, 107, 53, 0.1);
        color: var(--color-accent);
    }

    .order-summary-card {
        background: var(--color-bg);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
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

    .info-card {
        background: var(--color-bg);
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 1rem;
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
    }

    .error-message {
        color: var(--color-danger);
        font-size: 0.875rem;
        margin-top: 0.5rem;
    }

    .action-buttons {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    @media (max-width: 1024px) {
        .order-edit-container {
            grid-template-columns: 1fr;
        }
    }
</style>

<form action="{{ route('admin.orders.update', $order) }}" method="POST" x-data="orderEditForm()">
    @csrf
    @method('PUT')

    <div class="order-edit-container">
        <!-- Left Column: Order Details -->
        <div>
            <!-- Customer Information -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Customer Information</h3>
                </div>
                <div class="card-body">
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Customer Name *</label>
                            <input type="text" name="customer_name" class="form-input" value="{{ old('customer_name', $order->customer_name) }}" required>
                            @error('customer_name')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Phone Number *</label>
                            <input type="tel" name="customer_phone" class="form-input" value="{{ old('customer_phone', $order->customer_phone) }}" required>
                            @error('customer_phone')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group full-width">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="customer_email" class="form-input" value="{{ old('customer_email', $order->customer_email) }}">
                            @error('customer_email')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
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
                    <table class="order-items-table">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Price</th>
                                <th>Quantity</th>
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
                                            <div class="item-image" style="background: var(--color-surface); display: flex; align-items: center; justify-content: center;">
                                                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="item-name">{{ $item->item_name }}</div>
                                            @if($item->customizations)
                                                <div class="item-price">{{ $item->customizations }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>${{ number_format($item->unit_price, 2) }}</td>
                                <td>
                                    <span class="quantity-display">{{ $item->quantity }}</span>
                                </td>
                                <td style="font-weight: 600;">${{ number_format($item->total_price, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <!-- Order Summary -->
                    <div class="order-summary-card">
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
                        <div class="summary-row">
                            <span>Discount</span>
                            <span style="color: var(--color-success);">-${{ number_format($order->discount, 2) }}</span>
                        </div>
                        @endif
                        <div class="summary-row">
                            <span>Total</span>
                            <span>${{ number_format($order->total, 2) }}</span>
                        </div>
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
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label class="form-label">Delivery Address</label>
                            <input type="text" name="delivery_address" class="form-input" value="{{ old('delivery_address', $order->delivery_address) }}">
                        </div>

                        <div class="form-group">
                            <label class="form-label">City</label>
                            <input type="text" name="delivery_city" class="form-input" value="{{ old('delivery_city', $order->delivery_city) }}">
                        </div>

                        <div class="form-group">
                            <label class="form-label">State</label>
                            <input type="text" name="delivery_state" class="form-input" value="{{ old('delivery_state', $order->delivery_state) }}">
                        </div>

                        <div class="form-group">
                            <label class="form-label">ZIP Code</label>
                            <input type="text" name="delivery_zip" class="form-input" value="{{ old('delivery_zip', $order->delivery_zip) }}">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Delivery Phone</label>
                            <input type="tel" name="delivery_phone" class="form-input" value="{{ old('delivery_phone', $order->delivery_phone) }}">
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Additional Information -->
            <div class="card" style="margin-top: 1.5rem;">
                <div class="card-header">
                    <h3 class="card-title">Additional Information</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Special Instructions</label>
                        <textarea name="special_instructions" class="form-textarea" rows="3">{{ old('special_instructions', $order->special_instructions) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Admin Notes (Internal Only)</label>
                        <textarea name="notes" class="form-textarea" rows="3">{{ old('notes', $order->notes) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Status & Actions -->
        <div>
            <!-- Order Status -->
            <div class="card" style="position: sticky; top: 24px;">
                <div class="card-header">
                    <h3 class="card-title">Order Status</h3>
                </div>
                <div class="card-body">
                    <div class="info-card">
                        <div class="info-label">Order Number</div>
                        <div class="info-value">#{{ $order->order_number }}</div>
                    </div>

                    <div class="info-card">
                        <div class="info-label">Order Type</div>
                        <div class="info-value">{{ $order->order_type_label }}</div>
                    </div>

                    <div class="info-card">
                        <div class="info-label">Order Date</div>
                        <div class="info-value">{{ $order->created_at->format('M d, Y g:i A') }}</div>
                    </div>

                    <div class="section-divider">
                        <h3 class="section-title">Update Status</h3>
                    </div>

                    <div class="status-selector">
                        <label class="status-option pending" :class="{ 'selected': orderStatus === 'pending' }">
                            <input type="radio" name="status" value="pending" style="display: none;" x-model="orderStatus">
                            <div class="status-label">Pending</div>
                            <div class="status-description">Awaiting confirmation</div>
                        </label>

                        <label class="status-option confirmed" :class="{ 'selected': orderStatus === 'confirmed' }">
                            <input type="radio" name="status" value="confirmed" style="display: none;" x-model="orderStatus">
                            <div class="status-label">Confirmed</div>
                            <div class="status-description">Order accepted</div>
                        </label>

                        <label class="status-option preparing" :class="{ 'selected': orderStatus === 'preparing' }">
                            <input type="radio" name="status" value="preparing" style="display: none;" x-model="orderStatus">
                            <div class="status-label">Preparing</div>
                            <div class="status-description">Being cooked</div>
                        </label>

                        <label class="status-option ready" :class="{ 'selected': orderStatus === 'ready' }">
                            <input type="radio" name="status" value="ready" style="display: none;" x-model="orderStatus">
                            <div class="status-label">Ready</div>
                            <div class="status-description">Ready for pickup/delivery</div>
                        </label>

                        @if($order->order_type === 'delivery')
                        <label class="status-option out_for_delivery" :class="{ 'selected': orderStatus === 'out_for_delivery' }">
                            <input type="radio" name="status" value="out_for_delivery" style="display: none;" x-model="orderStatus">
                            <div class="status-label">Out for Delivery</div>
                            <div class="status-description">On the way</div>
                        </label>

                        <label class="status-option delivered" :class="{ 'selected': orderStatus === 'delivered' }">
                            <input type="radio" name="status" value="delivered" style="display: none;" x-model="orderStatus">
                            <div class="status-label">Delivered</div>
                            <div class="status-description">Delivered to customer</div>
                        </label>
                        @endif

                        <label class="status-option completed" :class="{ 'selected': orderStatus === 'completed' }">
                            <input type="radio" name="status" value="completed" style="display: none;" x-model="orderStatus">
                            <div class="status-label">Completed</div>
                            <div class="status-description">Order finished</div>
                        </label>

                        <label class="status-option cancelled" :class="{ 'selected': orderStatus === 'cancelled' }">
                            <input type="radio" name="status" value="cancelled" style="display: none;" x-model="orderStatus">
                            <div class="status-label">Cancelled</div>
                            <div class="status-description">Order cancelled</div>
                        </label>
                    </div>

                    <div class="section-divider">
                        <h3 class="section-title">Payment Status</h3>
                    </div>

                    <div class="payment-status-badges">
                        <label class="payment-badge" :class="{ 'selected': paymentStatus === 'pending' }">
                            <input type="radio" name="payment_status" value="pending" style="display: none;" x-model="paymentStatus">
                            Pending
                        </label>

                        <label class="payment-badge" :class="{ 'selected': paymentStatus === 'paid' }">
                            <input type="radio" name="payment_status" value="paid" style="display: none;" x-model="paymentStatus">
                            Paid
                        </label>

                        <label class="payment-badge" :class="{ 'selected': paymentStatus === 'failed' }">
                            <input type="radio" name="payment_status" value="failed" style="display: none;" x-model="paymentStatus">
                            Failed
                        </label>

                        <label class="payment-badge" :class="{ 'selected': paymentStatus === 'refunded' }">
                            <input type="radio" name="payment_status" value="refunded" style="display: none;" x-model="paymentStatus">
                            Refunded
                        </label>
                    </div>

                    <div class="form-group" style="margin-top: 1.5rem;">
                        <label class="form-label">Payment Method</label>
                        <select name="payment_method" class="form-select">
                            <option value="cash" {{ $order->payment_method === 'cash' ? 'selected' : '' }}>Cash</option>
                            <option value="card" {{ $order->payment_method === 'card' ? 'selected' : '' }}>Card</option>
                            <option value="online" {{ $order->payment_method === 'online' ? 'selected' : '' }}>Online</option>
                            <option value="wallet" {{ $order->payment_method === 'wallet' ? 'selected' : '' }}>Wallet</option>
                        </select>
                    </div>

                    <div class="action-buttons" style="margin-top: 2rem;">
                        <button type="submit" class="btn btn-primary" style="flex: 1;">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Update Order
                        </button>
                    </div>

                    <div class="action-buttons">
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary" style="flex: 1;">
                            View Details
                        </a>
                        <button type="button" onclick="printReceipt()" class="btn btn-secondary" style="flex: 1;">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                            </svg>
                            Print
                        </button>
                    </div>
                </div>
            </div>

            <!-- Order Timeline -->
            @if($order->status_history)
            <div class="card" style="margin-top: 1.5rem;">
                <div class="card-header">
                    <h3 class="card-title">Order Timeline</h3>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @foreach(json_decode($order->status_history, true) as $history)
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <div style="font-weight: 600;">{{ ucfirst($history['status']) }}</div>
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
</form>

@push('scripts')
<script>
function orderEditForm() {
    return {
        orderStatus: '{{ old('status', $order->status) }}',
        paymentStatus: '{{ old('payment_status', $order->payment_status) }}'
    }
}

function printReceipt() {
    window.open('{{ route('admin.orders.print', $order) }}', '_blank');
}
</script>
@endpush

@endsection