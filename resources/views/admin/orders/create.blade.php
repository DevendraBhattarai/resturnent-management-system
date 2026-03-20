@extends('admin.layouts.app')

@section('page-title', 'Create Order')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Create New Order</h2>
        <p class="page-subtitle">Manually create an order for a customer</p>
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

    .order-form-container {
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

    .menu-item-selector {
        background: var(--color-bg);
        border: 1px solid var(--color-border);
        border-radius: 12px;
        padding: 1rem;
        margin-bottom: 1rem;
    }

    .menu-search {
        position: relative;
        margin-bottom: 1rem;
    }

    .menu-search input {
        width: 100%;
        padding-left: 2.5rem;
    }

    .menu-search svg {
        position: absolute;
        left: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--color-text-muted);
    }

    .menu-items-list {
        max-height: 400px;
        overflow-y: auto;
    }

    .menu-item-card {
        display: flex;
        gap: 1rem;
        padding: 1rem;
        background: var(--color-surface);
        border-radius: 8px;
        margin-bottom: 0.75rem;
        cursor: pointer;
        transition: all 0.2s;
        border: 1px solid var(--color-border);
    }

    .menu-item-card:hover {
        border-color: var(--color-accent);
        background: var(--color-surface-hover);
    }

    .menu-item-image {
        width: 60px;
        height: 60px;
        border-radius: 8px;
        object-fit: cover;
        background: var(--color-bg);
    }

    .menu-item-info {
        flex: 1;
    }

    .menu-item-name {
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .menu-item-price {
        color: var(--color-accent);
        font-weight: 600;
    }

    .cart-items {
        background: var(--color-surface);
        border-radius: 12px;
        padding: 1.5rem;
        border: 1px solid var(--color-border);
    }

    .cart-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem;
        background: var(--color-bg);
        border-radius: 8px;
        margin-bottom: 0.75rem;
    }

    .cart-item-info {
        flex: 1;
    }

    .cart-item-name {
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .quantity-controls {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .qty-btn {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
    }

    .qty-btn:hover {
        border-color: var(--color-accent);
        background: var(--color-surface-hover);
    }

    .qty-input {
        width: 50px;
        text-align: center;
        padding: 0.5rem;
        border: 1px solid var(--color-border);
        border-radius: 6px;
        background: var(--color-surface);
        color: var(--color-text);
    }

    .remove-item {
        color: var(--color-danger);
        cursor: pointer;
        padding: 0.5rem;
    }

    .order-summary {
        background: var(--color-bg);
        border-radius: 8px;
        padding: 1.5rem;
        margin-top: 1.5rem;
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
    }

    .order-type-cards {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
    }

    .order-type-card {
        padding: 1.5rem;
        background: var(--color-bg);
        border: 2px solid var(--color-border);
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s;
        text-align: center;
    }

    .order-type-card:hover {
        border-color: var(--color-accent);
        background: var(--color-surface-hover);
    }

    .order-type-card.selected {
        border-color: var(--color-accent);
        background: rgba(255, 107, 53, 0.1);
    }

    .order-type-icon {
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .order-type-label {
        font-weight: 600;
        font-size: 0.875rem;
    }

    .conditional-fields {
        display: none;
    }

    .conditional-fields.active {
        display: block;
    }

    .error-message {
        color: var(--color-danger);
        font-size: 0.875rem;
        margin-top: 0.5rem;
    }

    @media (max-width: 1024px) {
        .order-form-container {
            grid-template-columns: 1fr;
        }
    }
</style>

<form action="{{ route('admin.orders.store') }}" method="POST" x-data="orderForm()">
    @csrf

    <div class="order-form-container">
        <!-- Left Column: Order Details -->
        <div>
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Order Details</h3>
                </div>
                <div class="card-body">
                    <!-- Customer Information -->
                    <div class="section-divider">
                        <h3 class="section-title">Customer Information</h3>
                        <p class="section-description">Enter customer details</p>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Customer Name *</label>
                            <input type="text" name="customer_name" class="form-input" value="{{ old('customer_name') }}" required>
                            @error('customer_name')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Phone Number *</label>
                            <input type="tel" name="customer_phone" class="form-input" value="{{ old('customer_phone') }}" required>
                            @error('customer_phone')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group full-width">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="customer_email" class="form-input" value="{{ old('customer_email') }}">
                            @error('customer_email')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Order Type -->
                    <div class="section-divider">
                        <h3 class="section-title">Order Type</h3>
                        <p class="section-description">Select how the order will be fulfilled</p>
                    </div>

                    <div class="order-type-cards">
                        <label class="order-type-card" :class="{ 'selected': orderType === 'delivery' }">
                            <input type="radio" name="order_type" value="delivery" style="display: none;" x-model="orderType" required>
                            <div class="order-type-icon">🚗</div>
                            <div class="order-type-label">Delivery</div>
                        </label>

                        <label class="order-type-card" :class="{ 'selected': orderType === 'dine_in' }">
                            <input type="radio" name="order_type" value="dine_in" style="display: none;" x-model="orderType" required>
                            <div class="order-type-icon">🍽️</div>
                            <div class="order-type-label">Dine In</div>
                        </label>

                        <label class="order-type-card" :class="{ 'selected': orderType === 'takeaway' }">
                            <input type="radio" name="order_type" value="takeaway" style="display: none;" x-model="orderType" required>
                            <div class="order-type-icon">🥡</div>
                            <div class="order-type-label">Takeaway</div>
                        </label>
                    </div>

                    <!-- Delivery Address (conditional) -->
                    <div class="conditional-fields" :class="{ 'active': orderType === 'delivery' }">
                        <div class="section-divider">
                            <h3 class="section-title">Delivery Address</h3>
                        </div>

                        <div class="form-grid">
                            <div class="form-group full-width">
                                <label class="form-label">Street Address</label>
                                <input type="text" name="delivery_address" class="form-input" value="{{ old('delivery_address') }}">
                            </div>

                            <div class="form-group">
                                <label class="form-label">City</label>
                                <input type="text" name="delivery_city" class="form-input" value="{{ old('delivery_city') }}">
                            </div>

                            <div class="form-group">
                                <label class="form-label">State</label>
                                <input type="text" name="delivery_state" class="form-input" value="{{ old('delivery_state') }}">
                            </div>

                            <div class="form-group">
                                <label class="form-label">ZIP Code</label>
                                <input type="text" name="delivery_zip" class="form-input" value="{{ old('delivery_zip') }}">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Delivery Phone</label>
                                <input type="tel" name="delivery_phone" class="form-input" value="{{ old('delivery_phone') }}">
                            </div>
                        </div>
                    </div>

                    <!-- Dine-In Details (conditional) -->
                    <div class="conditional-fields" :class="{ 'active': orderType === 'dine_in' }">
                        <div class="section-divider">
                            <h3 class="section-title">Dine-In Details</h3>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Table Reservation (Optional)</label>
                                <select name="table_reservation_id" class="form-select">
                                    <option value="">No Reservation</option>
                                    <!-- Add table reservations dynamically -->
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Scheduled For</label>
                                <input type="datetime-local" name="scheduled_for" class="form-input" value="{{ old('scheduled_for') }}">
                            </div>
                        </div>
                    </div>

                    <!-- Payment & Status -->
                    <div class="section-divider">
                        <h3 class="section-title">Payment & Status</h3>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Payment Method *</label>
                            <select name="payment_method" class="form-select" required>
                                <option value="">Select Method</option>
                                <option value="cash">Cash</option>
                                <option value="card">Card</option>
                                <option value="online">Online</option>
                                <option value="wallet">Wallet</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Payment Status *</label>
                            <select name="payment_status" class="form-select" required>
                                <option value="pending">Pending</option>
                                <option value="paid">Paid</option>
                                <option value="failed">Failed</option>
                            </select>
                        </div>

                        <div class="form-group full-width">
                            <label class="form-label">Special Instructions</label>
                            <textarea name="special_instructions" class="form-textarea" rows="3">{{ old('special_instructions') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Menu Items Selection -->
            <div class="card" style="margin-top: 1.5rem;">
                <div class="card-header">
                    <h3 class="card-title">Add Items to Order</h3>
                </div>
                <div class="card-body">
                    <div class="menu-item-selector">
                        <div class="menu-search">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <input type="text" class="form-input" placeholder="Search menu items..." x-model="searchQuery">
                        </div>

                        <div class="menu-items-list">
                            <template x-for="item in filteredMenuItems" :key="item.id">
                                <div class="menu-item-card" @click="addToCart(item)">
                                    <img :src="item.image || '/placeholder.jpg'" class="menu-item-image">
                                    <div class="menu-item-info">
                                        <div class="menu-item-name" x-text="item.name"></div>
                                        <div style="font-size: 0.75rem; color: var(--color-text-muted);" x-text="item.category"></div>
                                        <div class="menu-item-price" x-text="'$' + item.price"></div>
                                    </div>
                                    <div style="display: flex; align-items: center;">
                                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Cart & Summary -->
        <div>
            <div class="card" style="position: sticky; top: 24px;">
                <div class="card-header">
                    <h3 class="card-title">Order Items</h3>
                </div>
                <div class="card-body">
                    <div class="cart-items">
                        <template x-if="cartItems.length === 0">
                            <div style="text-align: center; padding: 2rem; color: var(--color-text-muted);">
                                <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin: 0 auto 1rem; opacity: 0.5;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                                <p>No items added</p>
                            </div>
                        </template>

                        <template x-for="(item, index) in cartItems" :key="index">
                            <div class="cart-item">
                                <input type="hidden" :name="'cart[' + index + '][menu_item_id]'" :value="item.id">
                                <input type="hidden" :name="'cart[' + index + '][quantity]'" :value="item.quantity">
                                
                                <div class="cart-item-info">
                                    <div class="cart-item-name" x-text="item.name"></div>
                                    <div style="color: var(--color-accent); font-weight: 600;" x-text="'$' + (item.price * item.quantity).toFixed(2)"></div>
                                </div>

                                <div style="display: flex; gap: 1rem; align-items: center;">
                                    <div class="quantity-controls">
                                        <button type="button" class="qty-btn" @click="updateQuantity(index, -1)">
                                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                                            </svg>
                                        </button>
                                        <input type="number" class="qty-input" :value="item.quantity" readonly>
                                        <button type="button" class="qty-btn" @click="updateQuantity(index, 1)">
                                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                            </svg>
                                        </button>
                                    </div>

                                    <button type="button" class="remove-item" @click="removeFromCart(index)">
                                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Order Summary -->
                    <div class="order-summary">
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span x-text="'$' + subtotal.toFixed(2)"></span>
                        </div>
                        <div class="summary-row">
                            <span>Tax (10%)</span>
                            <span x-text="'$' + tax.toFixed(2)"></span>
                        </div>
                        <div class="summary-row" x-show="orderType === 'delivery'">
                            <span>Delivery Fee</span>
                            <span>$5.00</span>
                        </div>
                        <div class="summary-row">
                            <span>Total</span>
                            <span x-text="'$' + total.toFixed(2)"></span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1.5rem;" :disabled="cartItems.length === 0">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Create Order
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
function orderForm() {
    return {
        orderType: 'delivery',
        searchQuery: '',
        cartItems: [],
        menuItems: @json($menuItems ?? []),
        
        get filteredMenuItems() {
            if (!this.searchQuery) return this.menuItems;
            return this.menuItems.filter(item => 
                item.name.toLowerCase().includes(this.searchQuery.toLowerCase())
            );
        },
        
        get subtotal() {
            return this.cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        },
        
        get tax() {
            return this.subtotal * 0.1;
        },
        
        get deliveryFee() {
            return this.orderType === 'delivery' ? 5.00 : 0;
        },
        
        get total() {
            return this.subtotal + this.tax + this.deliveryFee;
        },
        
        addToCart(item) {
            const existing = this.cartItems.find(i => i.id === item.id);
            if (existing) {
                existing.quantity++;
            } else {
                this.cartItems.push({ ...item, quantity: 1 });
            }
        },
        
        updateQuantity(index, change) {
            this.cartItems[index].quantity += change;
            if (this.cartItems[index].quantity <= 0) {
                this.removeFromCart(index);
            }
        },
        
        removeFromCart(index) {
            this.cartItems.splice(index, 1);
        }
    }
}
</script>
@endpush

@endsection