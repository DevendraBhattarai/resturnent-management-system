@extends('user.layouts.app')

@section('title', 'Track Order')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('user.orders.index') }}" class="inline-flex items-center text-gray-600 hover:text-gray-900 mb-4">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Orders
        </a>
        <h1 class="text-3xl font-display font-bold text-gray-900 mb-2">Track Your Order</h1>
        <p class="text-gray-600">Order #{{ $order->order_number }}</p>
    </div>

    <!-- Order Status Banner -->
    <div class="bg-gradient-to-r from-primary-500 to-primary-600 rounded-xl shadow-lg p-6 mb-8 text-white">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-sm opacity-90 mb-1">Current Status</div>
                <div class="text-2xl font-bold">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</div>
            </div>
            <div class="text-right">
                <div class="text-sm opacity-90 mb-1">Estimated Time</div>
                <div class="text-xl font-semibold">
                    @if($order->order_type === 'delivery')
                        30-45 mins
                    @elseif($order->order_type === 'takeaway')
                        15-20 mins
                    @else
                        Ready Soon
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Tracker -->
    <div class="bg-white rounded-xl shadow-sm p-8 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 mb-6">Order Progress</h2>

        @php
            $statuses = [
                'pending' => ['icon' => '📋', 'label' => 'Order Placed', 'description' => 'We have received your order'],
                'confirmed' => ['icon' => '✓', 'label' => 'Confirmed', 'description' => 'Your order has been confirmed'],
                'preparing' => ['icon' => '👨‍🍳', 'label' => 'Preparing', 'description' => 'Our chef is preparing your food'],
                'ready' => ['icon' => '✓', 'label' => 'Ready', 'description' => 'Your order is ready'],
            ];

            if($order->order_type === 'delivery') {
                $statuses['out_for_delivery'] = ['icon' => '🚗', 'label' => 'Out for Delivery', 'description' => 'Your order is on the way'];
                $statuses['delivered'] = ['icon' => '✓', 'label' => 'Delivered', 'description' => 'Order has been delivered'];
            } else {
                $statuses['completed'] = ['icon' => '🎉', 'label' => 'Completed', 'description' => 'Enjoy your meal!'];
            }

            $statusKeys = array_keys($statuses);
            $currentIndex = array_search($order->status, $statusKeys);
        @endphp

        <!-- Desktop Progress -->
        <div class="hidden md:block">
            <div class="relative">
                <!-- Progress Line -->
                <div class="absolute top-16 left-0 right-0 h-1 bg-gray-200" style="z-index: 0;"></div>
                <div class="absolute top-16 left-0 h-1 bg-primary-500 transition-all duration-500" 
                     style="width: {{ $currentIndex !== false ? ($currentIndex / (count($statusKeys) - 1)) * 100 : 0 }}%; z-index: 1;"></div>

                <!-- Steps -->
                <div class="relative flex justify-between" style="z-index: 2;">
                    @foreach($statuses as $key => $status)
                    @php
                        $stepIndex = array_search($key, $statusKeys);
                        $isActive = $stepIndex <= $currentIndex;
                        $isCurrent = $key === $order->status;
                    @endphp
                    <div class="flex flex-col items-center" style="flex: 1;">
                        <!-- Icon Circle -->
                        <div class="w-16 h-16 rounded-full flex items-center justify-center text-2xl mb-3 transition-all duration-300
                            {{ $isActive ? 'bg-primary-500 text-white shadow-lg scale-110' : 'bg-gray-200 text-gray-400' }}
                            {{ $isCurrent ? 'ring-4 ring-primary-200 animate-pulse' : '' }}">
                            {{ $status['icon'] }}
                        </div>

                        <!-- Label -->
                        <div class="text-center">
                            <div class="font-semibold text-sm mb-1 {{ $isActive ? 'text-gray-900' : 'text-gray-400' }}">
                                {{ $status['label'] }}
                            </div>
                            <div class="text-xs text-gray-600 max-w-[100px]">
                                {{ $status['description'] }}
                            </div>
                            @if($isCurrent)
                            <div class="mt-2 inline-block px-2 py-1 bg-primary-100 text-primary-600 text-xs rounded-full font-medium">
                                Current
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Mobile Progress (Vertical) -->
        <div class="md:hidden">
            <div class="relative pl-12">
                <!-- Vertical Line -->
                <div class="absolute left-8 top-0 bottom-0 w-1 bg-gray-200"></div>
                <div class="absolute left-8 top-0 w-1 bg-primary-500 transition-all duration-500" 
                     style="height: {{ $currentIndex !== false ? ($currentIndex / (count($statusKeys) - 1)) * 100 : 0 }}%;"></div>

                <!-- Steps -->
                <div class="space-y-8">
                    @foreach($statuses as $key => $status)
                    @php
                        $stepIndex = array_search($key, $statusKeys);
                        $isActive = $stepIndex <= $currentIndex;
                        $isCurrent = $key === $order->status;
                    @endphp
                    <div class="relative">
                        <!-- Icon -->
                        <div class="absolute -left-12 w-16 h-16 rounded-full flex items-center justify-center text-2xl transition-all duration-300
                            {{ $isActive ? 'bg-primary-500 text-white shadow-lg' : 'bg-gray-200 text-gray-400' }}
                            {{ $isCurrent ? 'ring-4 ring-primary-200 animate-pulse' : '' }}">
                            {{ $status['icon'] }}
                        </div>

                        <!-- Content -->
                        <div class="ml-6">
                            <div class="font-semibold {{ $isActive ? 'text-gray-900' : 'text-gray-400' }}">
                                {{ $status['label'] }}
                                @if($isCurrent)
                                <span class="ml-2 inline-block px-2 py-0.5 bg-primary-100 text-primary-600 text-xs rounded-full">Current</span>
                                @endif
                            </div>
                            <div class="text-sm text-gray-600 mt-1">{{ $status['description'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Order Details -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Order Details</h3>
            
            <div class="space-y-3">
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-600">Order Number</span>
                    <span class="font-semibold text-gray-900">#{{ $order->order_number }}</span>
                </div>

                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-600">Order Date</span>
                    <span class="font-semibold text-gray-900">{{ $order->created_at->format('M d, Y g:i A') }}</span>
                </div>

                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-600">Order Type</span>
                    <span class="font-semibold text-gray-900 capitalize">{{ str_replace('_', ' ', $order->order_type) }}</span>
                </div>

                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-600">Payment Method</span>
                    <span class="font-semibold text-gray-900 capitalize">{{ $order->payment_method }}</span>
                </div>

                <div class="flex justify-between py-2 border-b border-gray-100">
                    <span class="text-gray-600">Payment Status</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                        {{ $order->payment_status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                </div>

                <div class="flex justify-between py-2">
                    <span class="text-gray-600">Total Amount</span>
                    <span class="text-xl font-bold text-primary-600">${{ number_format($order->total, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Delivery/Pickup Information -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                @if($order->order_type === 'delivery')
                    Delivery Information
                @elseif($order->order_type === 'takeaway')
                    Pickup Information
                @else
                    Dine-In Information
                @endif
            </h3>

            @if($order->order_type === 'delivery')
            <div class="space-y-3">
                <div>
                    <div class="text-sm text-gray-600 mb-1">Delivery Address</div>
                    <div class="font-semibold text-gray-900">{{ $order->delivery_address }}</div>
                    <div class="text-gray-700">{{ $order->delivery_city }}, {{ $order->delivery_state }} {{ $order->delivery_zip }}</div>
                </div>

                <div>
                    <div class="text-sm text-gray-600 mb-1">Contact Phone</div>
                    <div class="font-semibold text-gray-900">{{ $order->delivery_phone }}</div>
                </div>

                <div class="mt-4 p-4 bg-blue-50 rounded-lg">
                    <div class="flex items-start gap-2">
                        <svg class="w-5 h-5 text-blue-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div class="text-sm text-blue-800">
                            <strong>Estimated Delivery:</strong> 30-45 minutes from order confirmation
                        </div>
                    </div>
                </div>
            </div>
            @elseif($order->order_type === 'takeaway')
            <div class="space-y-3">
                <div class="p-4 bg-green-50 rounded-lg">
                    <div class="flex items-start gap-2 mb-3">
                        <svg class="w-5 h-5 text-green-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <div class="text-sm text-green-800">
                            <strong>Pickup Location:</strong><br>
                            123 Restaurant Street<br>
                            New York, NY 10001<br>
                            (555) 123-4567
                        </div>
                    </div>
                </div>

                <div class="p-4 bg-yellow-50 rounded-lg">
                    <div class="flex items-start gap-2">
                        <svg class="w-5 h-5 text-yellow-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div class="text-sm text-yellow-800">
                            <strong>Ready in:</strong> 15-20 minutes
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="space-y-3">
                <div class="p-4 bg-purple-50 rounded-lg">
                    <div class="flex items-start gap-2">
                        <svg class="w-5 h-5 text-purple-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <div class="text-sm text-purple-800">
                            <strong>Dine-In Service</strong><br>
                            Your order will be prepared and served at your table
                        </div>
                    </div>
                </div>
            </div>
            @endif

            @if($order->special_instructions)
            <div class="mt-4">
                <div class="text-sm text-gray-600 mb-1">Special Instructions</div>
                <div class="p-3 bg-gray-50 rounded-lg text-sm text-gray-700">
                    {{ $order->special_instructions }}
                </div>
            </div>
            @endif
        </div>

        <!-- Order Items -->
        <div class="bg-white rounded-xl shadow-sm p-6 lg:col-span-2">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Order Items ({{ $order->items->count() }})</h3>
            
            <div class="space-y-3">
                @foreach($order->items as $item)
                <div class="flex items-center gap-4 p-3 bg-gray-50 rounded-lg">
                    @if($item->menuItem && $item->menuItem->image)
                    <img src="{{ Storage::url($item->menuItem->image) }}" alt="{{ $item->item_name }}" class="w-16 h-16 rounded-lg object-cover">
                    @else
                    <div class="w-16 h-16 rounded-lg bg-gray-200 flex items-center justify-center">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    @endif

                    <div class="flex-1">
                        <div class="font-semibold text-gray-900">{{ $item->item_name }}</div>
                        <div class="text-sm text-gray-600">Quantity: {{ $item->quantity }} × ${{ number_format($item->unit_price, 2) }}</div>
                    </div>

                    <div class="font-bold text-gray-900">${{ number_format($item->total_price, 2) }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="mt-8 flex gap-4">
        <a href="{{ route('user.orders.show', $order) }}" 
           class="flex-1 text-center px-6 py-3 bg-primary-500 hover:bg-primary-600 text-white font-semibold rounded-xl transition-colors">
            View Full Details
        </a>
        
        @if(in_array($order->status, ['pending', 'confirmed']))
        <form action="{{ route('user.orders.cancel', $order) }}" 
              method="POST" 
              class="flex-1"
              onsubmit="return confirm('Are you sure you want to cancel this order?')">
            @csrf
            @method('PATCH')
            <button type="submit" 
                    class="w-full px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-xl transition-colors">
                Cancel Order
            </button>
        </form>
        @endif
    </div>

    <!-- Help Section -->
    <div class="mt-8 bg-gray-50 rounded-xl p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Need Help?</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="flex items-center gap-3">
                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                <div>
                    <div class="text-sm text-gray-600">Call us</div>
                    <div class="font-semibold text-gray-900">(555) 123-4567</div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <div>
                    <div class="text-sm text-gray-600">Email us</div>
                    <div class="font-semibold text-gray-900">support@restaurant.com</div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: .5;
    }
}

.animate-pulse {
    animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}
</style>
@endsection