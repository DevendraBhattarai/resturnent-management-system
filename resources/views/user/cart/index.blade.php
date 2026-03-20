@extends('user.layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-display font-bold text-gray-900 mb-8">Shopping Cart</h1>

    @if(count($cartItems) > 0)
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Cart Items -->
        <div class="lg:col-span-2 space-y-4">
            @foreach($cartItems as $key => $item)
            <div class="bg-white rounded-xl shadow-sm p-6 flex items-center gap-6">
                <!-- Item Image -->
                <img src="{{ $item['image'] ?? 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=200&h=200&fit=crop' }}" 
                     alt="{{ $item['name'] }}" 
                     class="w-24 h-24 rounded-lg object-cover">

                <!-- Item Details -->
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-900">{{ $item['name'] }}</h3>
                    <p class="text-gray-600 text-sm mt-1">{{ $item['category'] ?? 'Main Course' }}</p>
                    <div class="text-primary-600 font-bold text-xl mt-2">${{ number_format($item['price'], 2) }}</div>
                </div>

                <!-- Quantity Controls -->
                <div class="flex items-center gap-3">
                    <form action="{{ route('user.cart.update', $key) }}" method="POST" class="inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="quantity" value="{{ max(1, $item['quantity'] - 1) }}">
                        <button type="submit" 
                                class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                            </svg>
                        </button>
                    </form>

                    <span class="w-12 text-center font-semibold text-gray-900">{{ $item['quantity'] }}</span>

                    <form action="{{ route('user.cart.update', $key) }}" method="POST" class="inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="quantity" value="{{ $item['quantity'] + 1 }}">
                        <button type="submit" 
                                class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </button>
                    </form>
                </div>

                <!-- Item Total -->
                <div class="text-right">
                    <div class="text-lg font-bold text-gray-900">${{ number_format($item['price'] * $item['quantity'], 2) }}</div>
                    <form action="{{ route('user.cart.remove', $key) }}" method="POST" class="mt-2">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-medium">
                            Remove
                        </button>
                    </form>
                </div>
            </div>
            @endforeach

            <!-- Continue Shopping -->
            <div class="pt-4">
                <a href="{{ route('user.menu.index') }}" 
                class="inline-flex items-center text-primary-600 hover:text-primary-700 font-medium">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Continue Shopping
                </a>
            </div>
        </div>

        <!-- Order Summary -->
        <form action="{{route ('user.orders.create')}}" method="get">
            @csrf
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24">
                <h2 class="text-xl font-semibold text-gray-900 mb-6">Order Summary</h2>

                <div class="space-y-4 mb-6">
                    <div class="flex justify-between text-gray-700">
                        <span>Subtotal ({{ array_sum(array_column($cartItems, 'quantity')) }} items)</span>
                        <span>${{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-700">
                        <span>Tax (10%)</span>
                        <span>${{ number_format($tax, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-700">
                        <span>Estimated Delivery</span>
                        <span>$5.00</span>
                    </div>
                    <div class="border-t border-gray-200 pt-4">
                        <div class="flex justify-between text-xl font-bold text-gray-900">
                            <span>Total</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Promo Code -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Promo Code</label>
                    <div class="flex gap-2">
                        <input type="text" 
                               class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                               placeholder="Enter code">
                        <button class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
                            Apply
                        </button>
                    </div>
                </div>
                <input type="hidden" name="amount" value="{{ number_format($total, 2) }}">

                <button type="submit"
                class="block w-full bg-primary-500 hover:bg-primary-600 text-white text-center font-semibold py-4 rounded-xl transition-colors shadow-lg shadow-primary-500/30">
                    Proceed to Checkout
                </button>
                </form>

                <div class="mt-4 text-center">
                    <div class="flex items-center justify-center text-sm text-gray-600">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        Secure Checkout
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <!-- Empty Cart -->
    <div class="bg-white rounded-xl shadow-sm p-12 text-center">
        <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
        </svg>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Your cart is empty</h2>
        <p class="text-gray-600 mb-8">Start adding some delicious items to your cart!</p>
        <a href="{{ route('user.menu.index') }}" 
        class="inline-flex items-center px-6 py-3 bg-primary-500 hover:bg-primary-600 text-white font-semibold rounded-xl transition-colors">
            Browse Menu
        </a>
    </div>
    @endif
</div>
@endsection