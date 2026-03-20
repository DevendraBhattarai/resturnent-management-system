@extends('user.layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Breadcrumb -->
    <nav class="flex mb-8" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li>
                <a href="{{ route('user.menu.index') }}" class="text-gray-700 hover:text-primary-600">Menu</a>
            </li>
            <li>
                <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
            </li>
            <li>
                <a href="{{ route('user.cart.index') }}" class="text-gray-700 hover:text-primary-600">Cart</a>
            </li>
            <li>
                <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
            </li>
            <li class="text-gray-500">Checkout</li>
        </ol>
    </nav>

    <h1 class="text-3xl font-display font-bold text-gray-900 mb-8">Checkout</h1>

    <form action="{{ route('user.orders.store') }}" method="POST" x-data="checkoutForm()">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column: Order Details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Order Type Selection -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Order Type</h2>
                    
                    <div class="grid grid-cols-3 gap-4">
                        <label class="relative cursor-pointer">
                            <input type="radio" name="order_type" value="delivery" class="peer sr-only" x-model="orderType" required>
                            <div class="border-2 border-gray-200 rounded-xl p-4 text-center transition-all peer-checked:border-primary-500 peer-checked:bg-primary-50 hover:border-gray-300">
                                <svg class="w-8 h-8 mx-auto mb-2 text-gray-600 peer-checked:text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                                </svg>
                                <div class="font-semibold text-gray-900">Delivery</div>
                                <div class="text-xs text-gray-600">30-45 mins</div>
                            </div>
                        </label>

                        <label class="relative cursor-pointer">
                            <input type="radio" name="order_type" value="takeaway" class="peer sr-only" x-model="orderType" required>
                            <div class="border-2 border-gray-200 rounded-xl p-4 text-center transition-all peer-checked:border-primary-500 peer-checked:bg-primary-50 hover:border-gray-300">
                                <svg class="w-8 h-8 mx-auto mb-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                                <div class="font-semibold text-gray-900">Takeaway</div>
                                <div class="text-xs text-gray-600">15-20 mins</div>
                            </div>
                        </label>

                        <label class="relative cursor-pointer">
                            <input type="radio" name="order_type" value="dine_in" class="peer sr-only" x-model="orderType" required>
                            <div class="border-2 border-gray-200 rounded-xl p-4 text-center transition-all peer-checked:border-primary-500 peer-checked:bg-primary-50 hover:border-gray-300">
                                <svg class="w-8 h-8 mx-auto mb-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <div class="font-semibold text-gray-900">Dine In</div>
                                <div class="text-xs text-gray-600">Reserve table</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Delivery Address (conditional) -->
                <div class="bg-white rounded-xl shadow-sm p-6" x-show="orderType === 'delivery'" x-cloak>
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Delivery Address</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Street Address *</label>
                            <input type="text" name="delivery_address" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500" placeholder="123 Main Street">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">City *</label>
                                <input type="text" name="delivery_city" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500" placeholder="New York">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">State *</label>
                                <input type="text" name="delivery_state" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500" placeholder="NY">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">ZIP Code *</label>
                                <input type="text" name="delivery_zip" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500" placeholder="10001">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Phone *</label>
                                <input type="tel" name="delivery_phone" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500" placeholder="(555) 123-4567">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Special Instructions -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Special Instructions</h2>
                    <textarea name="special_instructions" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500" placeholder="Any dietary requirements or special requests..."></textarea>
                </div>

                <!-- Payment Method -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Payment Method</h2>
                    
                    <div class="space-y-3">
                        <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-gray-300 has-[:checked]:border-primary-500 has-[:checked]:bg-primary-50">
                            <input type="radio" name="payment_method" value="cash" class="w-5 h-5 text-primary-600" required>
                            <div class="ml-4">
                                <div class="font-semibold text-gray-900">Cash on Delivery</div>
                                <div class="text-sm text-gray-600">Pay with cash when delivered</div>
                            </div>
                        </label>

                        <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-gray-300 has-[:checked]:border-primary-500 has-[:checked]:bg-primary-50">
                            <input type="radio" name="payment_method" value="card" class="w-5 h-5 text-primary-600" required>
                            <div class="ml-4">
                                <div class="font-semibold text-gray-900">Credit/Debit Card</div>
                                <div class="text-sm text-gray-600">Visa, Mastercard, Amex</div>
                            </div>
                        </label>

                        <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-gray-300 has-[:checked]:border-primary-500 has-[:checked]:bg-primary-50">
                            <input type="radio" name="payment_method" value="online" class="w-5 h-5 text-primary-600" required>
                            <div class="ml-4">
                                <div class="font-semibold text-gray-900">Online Payment</div>
                                <div class="text-sm text-gray-600">Esewa Wallet</div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Right Column: Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Order Summary</h2>

                    <!-- Cart Items -->
                    <div class="space-y-3 mb-6 max-h-64 overflow-y-auto">
                        @foreach($cartItems as $item)
                        <div class="flex items-center gap-3 pb-3 border-b border-gray-100 last:border-0">
                            <img src="{{ $item['image'] ?? '/placeholder.jpg' }}" alt="{{ $item['name'] }}" class="w-16 h-16 rounded-lg object-cover">
                            <div class="flex-1">
                                <div class="font-medium text-gray-900">{{ $item['name'] }}</div>
                                <div class="text-sm text-gray-600">Qty: {{ $item['quantity'] }}</div>
                            </div>
                            <div class="font-semibold text-gray-900">${{ number_format($item['price'] * $item['quantity'], 2) }}</div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Price Breakdown -->
                    <div class="space-y-3 py-4 border-t border-gray-200">
                        <div class="flex justify-between text-gray-700">
                            <span>Subtotal</span>
                            <span>${{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-700">
                            <span>Tax (10%)</span>
                            <span>${{ number_format($tax, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-700" x-show="orderType === 'delivery'">
                            <span>Delivery Fee</span>
                            <span>$5.00</span>
                        </div>
                        <div class="flex justify-between text-lg font-bold text-gray-900 pt-3 border-t border-gray-200">
                            <span>Total</span>
                            <span x-text="'$' + ({{ $subtotal }} + {{ $tax }} + (orderType === 'delivery' ? 5 : 0)).toFixed(2)"></span>
                        </div>
                    </div>

                    <!-- Place Order Button -->
                    <button type="submit" class="w-full bg-primary-500 hover:bg-primary-600 text-white font-semibold py-4 rounded-xl transition-colors shadow-lg shadow-primary-500/30 mt-6">
                        Place Order
                    </button>

                    <div class="mt-4 text-center text-sm text-gray-600">
                        <svg class="w-5 h-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        Secure checkout
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
function checkoutForm() {
    return {
        orderType: 'delivery'
    }
}
</script>
@endpush
@endsection