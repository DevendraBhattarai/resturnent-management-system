@extends('user.layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-2">
            <h1 class="text-3xl font-display font-bold text-gray-900">Order #{{ $order->order_number }}</h1>
            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold
                @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                @elseif($order->status === 'confirmed') bg-blue-100 text-blue-800
                @elseif($order->status === 'preparing') bg-purple-100 text-purple-800
                @elseif($order->status === 'ready') bg-green-100 text-green-800
                @elseif($order->status === 'out_for_delivery') bg-cyan-100 text-cyan-800
                @elseif($order->status === 'delivered') bg-green-100 text-green-800
                @elseif($order->status === 'completed') bg-green-100 text-green-800
                @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                @else bg-gray-100 text-gray-800
                @endif">
                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
            </span>
        </div>
        <p class="text-gray-600">Placed on {{ $order->created_at->format('F d, Y \a\t g:i A') }}</p>
    </div>

    <!-- Order Progress (for active orders) -->
    @if(in_array($order->status, ['confirmed', 'preparing', 'ready', 'out_for_delivery']))
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Order Progress</h2>
        <div class="relative">
            <div class="flex justify-between mb-2">
                <div class="flex-1 text-center">
                    <div class="w-10 h-10 mx-auto rounded-full flex items-center justify-center
                        {{ in_array($order->status, ['confirmed', 'preparing', 'ready', 'out_for_delivery', 'delivered']) ? 'bg-primary-500 text-white' : 'bg-gray-200 text-gray-600' }}">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <p class="text-xs mt-2 font-medium">Confirmed</p>
                </div>
                <div class="flex-1 text-center">
                    <div class="w-10 h-10 mx-auto rounded-full flex items-center justify-center
                        {{ in_array($order->status, ['preparing', 'ready', 'out_for_delivery', 'delivered']) ? 'bg-primary-500 text-white' : 'bg-gray-200 text-gray-600' }}">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"/>
                        </svg>
                    </div>
                    <p class="text-xs mt-2 font-medium">Preparing</p>
                </div>
                <div class="flex-1 text-center">
                    <div class="w-10 h-10 mx-auto rounded-full flex items-center justify-center
                        {{ in_array($order->status, ['ready', 'out_for_delivery', 'delivered']) ? 'bg-primary-500 text-white' : 'bg-gray-200 text-gray-600' }}">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <p class="text-xs mt-2 font-medium">Ready</p>
                </div>
                @if($order->order_type === 'delivery')
                <div class="flex-1 text-center">
                    <div class="w-10 h-10 mx-auto rounded-full flex items-center justify-center
                        {{ in_array($order->status, ['out_for_delivery', 'delivered']) ? 'bg-primary-500 text-white' : 'bg-gray-200 text-gray-600' }}">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
                            <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1v-5a1 1 0 00-.293-.707l-2-2A1 1 0 0015 7h-1z"/>
                        </svg>
                    </div>
                    <p class="text-xs mt-2 font-medium">Delivering</p>
                </div>
                @endif
            </div>
            <div class="absolute top-5 left-0 right-0 h-0.5 bg-gray-200 -z-10"></div>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Order Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Order Items -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Order Items</h2>
                <div class="space-y-4">
                    @foreach($order->items as $item)
                    <div class="flex items-center gap-4 pb-4 border-b border-gray-100 last:border-0">
                        @if($item->menuItem && $item->menuItem->image)
                        <img src="{{ Storage::url($item->menuItem->image) }}" alt="{{ $item->item_name }}" class="w-20 h-20 rounded-lg object-cover">
                        @else
                        <div class="w-20 h-20 rounded-lg bg-gray-100 flex items-center justify-center">
                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        @endif
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900">{{ $item->item_name }}</h3>
                            @if($item->customizations)
                            <p class="text-sm text-gray-600">{{ $item->customizations }}</p>
                            @endif
                            <p class="text-sm text-gray-600">Quantity: {{ $item->quantity }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-600">${{ number_format($item->unit_price, 2) }} each</p>
                            <p class="font-semibold text-gray-900">${{ number_format($item->total_price, 2) }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Delivery Information -->
            @if($order->order_type === 'delivery')
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Delivery Information</h2>
                <div class="space-y-2 text-gray-700">
                    <p class="font-medium">{{ $order->customer_name }}</p>
                    <p>{{ $order->delivery_address }}</p>
                    <p>{{ $order->delivery_city }}, {{ $order->delivery_state }} {{ $order->delivery_zip }}</p>
                    <p>Phone: {{ $order->delivery_phone ?? $order->customer_phone }}</p>
                </div>
            </div>
            @endif

            <!-- Special Instructions -->
            @if($order->special_instructions)
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Special Instructions</h2>
                <p class="text-gray-700">{{ $order->special_instructions }}</p>
            </div>
            @endif
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Order Summary</h2>
                
                <div class="space-y-3 mb-6">
                    <div class="flex justify-between text-gray-700">
                        <span>Order Type</span>
                        <span class="font-medium capitalize">{{ str_replace('_', ' ', $order->order_type) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-700">
                        <span>Payment Method</span>
                        <span class="font-medium capitalize">{{ $order->payment_method }}</span>
                    </div>
                    <div class="flex justify-between text-gray-700">
                        <span>Payment Status</span>
                        <span class="inline-flex items-center px-2 py-1 rounded text-xs font-semibold
                            @if($order->payment_status === 'paid') bg-green-100 text-green-800
                            @elseif($order->payment_status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($order->payment_status === 'failed') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </div>
                </div>

                <div class="space-y-3 py-4 border-t border-gray-200">
                    <div class="flex justify-between text-gray-700">
                        <span>Subtotal</span>
                        <span>${{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-700">
                        <span>Tax</span>
                        <span>${{ number_format($order->tax, 2) }}</span>
                    </div>
                    @if($order->delivery_fee > 0)
                    <div class="flex justify-between text-gray-700">
                        <span>Delivery Fee</span>
                        <span>${{ number_format($order->delivery_fee, 2) }}</span>
                    </div>
                    @endif
                    @if($order->discount > 0)
                    <div class="flex justify-between text-green-600">
                        <span>Discount</span>
                        <span>-${{ number_format($order->discount, 2) }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between text-xl font-bold text-gray-900 pt-3 border-t border-gray-200">
                        <span>Total</span>
                        <span>${{ number_format($order->total, 2) }}</span>
                    </div>
                </div>

                <!-- Actions -->
                @if(in_array($order->status, ['pending', 'confirmed']))
                <div class="space-y-3 mt-6">
                    <form action="{{ route('user.orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this order?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full px-4 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-xl transition-colors">
                            Cancel Order
                        </button>
                    </form>
                </div>
                @endif

                @if($order->status === 'delivered' || $order->status === 'completed')
                <div class="mt-6">
                    <a href="{{ route('user.orders.create') }}" class="block w-full text-center px-4 py-3 bg-primary-500 hover:bg-primary-600 text-white font-semibold rounded-xl transition-colors">
                        Reorder
                    </a>
                </div>
                @endif

                <div class="mt-4">
                    <a href="{{ route('user.orders.index') }}" class="block w-full text-center px-4 py-3 bg-gray-100 hover:bg-gray-200 text-gray-900 font-semibold rounded-xl transition-colors">
                        View All Orders
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection