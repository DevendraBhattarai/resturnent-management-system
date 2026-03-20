@extends('user.layouts.app')

@section('title', 'Active Orders')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-display font-bold text-gray-900 mb-2">Active Orders</h1>
        <p class="text-gray-600">Track your ongoing orders in real-time</p>
    </div>

    <!-- Tab Navigation -->
    <div class="flex gap-4 mb-6 border-b border-gray-200">
        <a href="{{ route('user.orders.index') }}" 
           class="px-4 py-3 text-gray-600 hover:text-gray-900 border-b-2 border-transparent hover:border-gray-300">
            All Orders
        </a>
        <a href="{{ route('user.orders.active') }}" 
           class="px-4 py-3 text-primary-600 font-semibold border-b-2 border-primary-600">
            Active Orders
        </a>
        <a href="{{ route('user.orders.history') }}" 
           class="px-4 py-3 text-gray-600 hover:text-gray-900 border-b-2 border-transparent hover:border-gray-300">
            Order History
        </a>
    </div>

    @if($orders->count() > 0)
    <div class="space-y-6">
        @foreach($orders as $order)
        <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition-shadow">
            <!-- Status Banner -->
            <div class="h-2 
                @if($order->status === 'pending') bg-yellow-500
                @elseif($order->status === 'confirmed') bg-blue-500
                @elseif($order->status === 'preparing') bg-purple-500
                @elseif($order->status === 'ready') bg-green-500
                @elseif($order->status === 'out_for_delivery') bg-cyan-500
                @else bg-gray-500
                @endif">
            </div>

            <div class="p-6">
                <!-- Header -->
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-1">
                            Order #{{ $order->order_number }}
                        </h3>
                        <p class="text-sm text-gray-600">{{ $order->created_at->format('M d, Y \a\t g:i A') }}</p>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold
                            @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($order->status === 'confirmed') bg-blue-100 text-blue-800
                            @elseif($order->status === 'preparing') bg-purple-100 text-purple-800
                            @elseif($order->status === 'ready') bg-green-100 text-green-800
                            @elseif($order->status === 'out_for_delivery') bg-cyan-100 text-cyan-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                        </span>
                        <div class="text-2xl font-bold text-gray-900 mt-2">${{ number_format($order->total, 2) }}</div>
                    </div>
                </div>

                <!-- Progress Bar -->
                <div class="mb-6">
                    <div class="flex justify-between items-center mb-2">
                        @php
                            $steps = ['confirmed', 'preparing', 'ready'];
                            if($order->order_type === 'delivery') {
                                $steps[] = 'out_for_delivery';
                                $steps[] = 'delivered';
                            }
                            $currentIndex = array_search($order->status, $steps);
                            $progress = $currentIndex !== false ? (($currentIndex + 1) / count($steps)) * 100 : 0;
                        @endphp

                        <div class="flex-1 flex items-center">
                            @foreach(['Confirmed', 'Preparing', 'Ready', ($order->order_type === 'delivery' ? 'Out for Delivery' : ''), ($order->order_type === 'delivery' ? 'Delivered' : '')] as $index => $step)
                                @if($step)
                                <div class="flex-1 flex flex-col items-center">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-semibold
                                        {{ $index <= $currentIndex ? 'bg-primary-500 text-white' : 'bg-gray-200 text-gray-600' }}">
                                        {{ $index + 1 }}
                                    </div>
                                    <div class="text-xs mt-1 text-center {{ $index <= $currentIndex ? 'text-primary-600 font-semibold' : 'text-gray-500' }}">
                                        {{ $step }}
                                    </div>
                                </div>
                                @if(!$loop->last && $loop->iteration < count(array_filter(['Confirmed', 'Preparing', 'Ready', ($order->order_type === 'delivery' ? 'Out for Delivery' : ''), ($order->order_type === 'delivery' ? 'Delivered' : '')])))
                                <div class="flex-1 h-1 mx-2 {{ $index < $currentIndex ? 'bg-primary-500' : 'bg-gray-200' }} rounded"></div>
                                @endif
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Order Type & Details -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div class="flex items-center gap-2 text-sm">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            @if($order->order_type === 'delivery')
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                            @elseif($order->order_type === 'takeaway')
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            @else
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            @endif
                        </svg>
                        <span class="text-gray-700 capitalize">{{ str_replace('_', ' ', $order->order_type) }}</span>
                    </div>

                    <div class="flex items-center gap-2 text-sm">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                        <span class="text-gray-700 capitalize">{{ $order->payment_method }}</span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                            {{ $order->payment_status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </div>

                    <div class="flex items-center gap-2 text-sm">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-gray-700">
                            @if($order->order_type === 'delivery')
                                Est. 30-45 mins
                            @elseif($order->order_type === 'takeaway')
                                Est. 15-20 mins
                            @else
                                Preparing now
                            @endif
                        </span>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="border-t border-gray-100 pt-4 mb-4">
                    <h4 class="text-sm font-semibold text-gray-900 mb-3">Order Items ({{ $order->items->count() }})</h4>
                    <div class="space-y-2">
                        @foreach($order->items->take(2) as $item)
                        <div class="flex items-center gap-3">
                            @if($item->menuItem && $item->menuItem->image)
                            <img src="{{ Storage::url($item->menuItem->image) }}" alt="{{ $item->item_name }}" class="w-12 h-12 rounded-lg object-cover">
                            @else
                            <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center">
                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            @endif
                            <div class="flex-1">
                                <div class="font-medium text-gray-900">{{ $item->item_name }}</div>
                                <div class="text-sm text-gray-600">Qty: {{ $item->quantity }} × ${{ number_format($item->unit_price, 2) }}</div>
                            </div>
                            <div class="font-semibold text-gray-900">${{ number_format($item->total_price, 2) }}</div>
                        </div>
                        @endforeach
                        @if($order->items->count() > 2)
                        <div class="text-sm text-gray-600 pl-15">
                            +{{ $order->items->count() - 2 }} more items
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Delivery Address -->
                @if($order->order_type === 'delivery' && $order->delivery_address)
                <div class="bg-gray-50 rounded-lg p-3 mb-4">
                    <div class="flex items-start gap-2">
                        <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <div class="text-sm">
                            <div class="font-medium text-gray-900">Delivery Address</div>
                            <div class="text-gray-600">{{ $order->delivery_address }}, {{ $order->delivery_city }}, {{ $order->delivery_state }} {{ $order->delivery_zip }}</div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Actions -->
                <div class="flex gap-3">
                    <a href="{{ route('user.orders.show', $order) }}" 
                       class="flex-1 text-center px-4 py-2 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors">
                        View Details
                    </a>
                    <a href="{{ route('user.orders.track', $order) }}" 
                       class="flex-1 text-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition-colors">
                        Track Order
                    </a>
                    @if(in_array($order->status, ['pending', 'confirmed']))
                    <form action="{{ route('user.orders.cancel', $order) }}" 
                          method="POST" 
                          class="flex-1"
                          onsubmit="return confirm('Are you sure you want to cancel this order?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" 
                                class="w-full px-4 py-2 bg-red-50 hover:bg-red-100 text-red-700 font-medium rounded-lg transition-colors">
                            Cancel
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $orders->links() }}
    </div>

    @else
    <!-- Empty State -->
    <div class="bg-white rounded-xl shadow-sm p-12 text-center">
        <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
        </svg>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">No Active Orders</h2>
        <p class="text-gray-600 mb-8">You don't have any active orders at the moment.</p>
        <a href="{{ route('user.menu.index') }}" 
           class="inline-flex items-center px-6 py-3 bg-primary-500 hover:bg-primary-600 text-white font-semibold rounded-xl transition-colors">
            Browse Menu
        </a>
    </div>
    @endif
</div>
@endsection