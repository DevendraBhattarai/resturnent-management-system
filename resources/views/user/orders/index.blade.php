@extends('user.layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-display font-bold text-gray-900">My Orders</h1>
        <p class="text-gray-600 mt-2">Track and manage your food orders</p>
    </div>

    <!-- Tabs -->
    <div class="border-b border-gray-200 mb-8">
        <nav class="-mb-px flex space-x-8">
            <a href="{{ route('user.orders.index') }}" class="border-b-2 border-primary-500 py-4 px-1 text-sm font-medium text-primary-600">
                All Orders
            </a>
            <a href="{{ route('user.orders.active') }}" class="border-b-2 border-transparent py-4 px-1 text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300">
                Active Orders
            </a>
            <a href="{{ route('user.orders.history') }}" class="border-b-2 border-transparent py-4 px-1 text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300">
                Order History
            </a>
        </nav>
    </div>

    <!-- Orders List -->
    <div class="space-y-6">
        @forelse($orders as $order)
        <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition-shadow">
            <!-- Order Header -->
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center space-x-4 mb-3 sm:mb-0">
                        <div>
                            <p class="text-sm text-gray-600">Order Number</p>
                            <p class="font-mono font-semibold text-gray-900">#{{ $order->order_number }}</p>
                        </div>
                        <div class="h-8 w-px bg-gray-300"></div>
                        <div>
                            <p class="text-sm text-gray-600">Placed on</p>
                            <p class="font-medium text-gray-900">{{ $order->created_at->format('M d, Y') }}</p>
                        </div>
                        <div class="h-8 w-px bg-gray-300"></div>
                        <div>
                            <p class="text-sm text-gray-600">Total</p>
                            <p class="font-semibold text-gray-900">${{ number_format($order->total, 2) }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                            @if($order->status === 'delivered' || $order->status === 'completed') bg-green-100 text-green-800
                            @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                            @elseif($order->status === 'preparing') bg-blue-100 text-blue-800
                            @else bg-yellow-100 text-yellow-800
                            @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                            {{ $order->order_type_label }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="px-6 py-5">
                <div class="space-y-4">
                    @foreach($order->items as $item)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            @if($item->menuItem && $item->menuItem->image)
                                <img src="{{ Storage::url($item->menuItem->image) }}" alt="{{ $item->item_name }}" class="w-16 h-16 rounded-lg object-cover">
                            @else
                                <div class="w-16 h-16 rounded-lg bg-gray-100 flex items-center justify-center">
                                    <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif
                            <div>
                                <p class="font-medium text-gray-900">{{ $item->item_name }}</p>
                                <p class="text-sm text-gray-600">Quantity: {{ $item->quantity }}</p>
                            </div>
                        </div>
                        <p class="font-semibold text-gray-900">${{ number_format($item->total_price, 2) }}</p>
                    </div>
                    @endforeach
                </div>

                <!-- Order Summary -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="text-gray-900">${{ number_format($order->subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Tax</span>
                            <span class="text-gray-900">${{ number_format($order->tax, 2) }}</span>
                        </div>
                        @if($order->delivery_fee > 0)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Delivery Fee</span>
                            <span class="text-gray-900">${{ number_format($order->delivery_fee, 2) }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between text-base font-semibold pt-2 border-t border-gray-200">
                            <span class="text-gray-900">Total</span>
                            <span class="text-primary-600">${{ number_format($order->total, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-6 flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('user.orders.show', $order) }}" class="flex-1 bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg font-medium hover:bg-gray-50 transition-colors text-center">
                        View Details
                    </a>
                    @if($order->can_be_cancelled)
                    <button onclick="cancelOrder({{ $order->id }})" class="flex-1 bg-white border border-red-300 text-red-700 px-4 py-2 rounded-lg font-medium hover:bg-red-50 transition-colors">
                        Cancel Order
                    </button>
                    @endif
                    @if($order->status === 'completed')
                    <button class="flex-1 bg-primary-500 text-white px-4 py-2 rounded-lg font-medium hover:bg-primary-600 transition-colors">
                        Reorder
                    </button>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-xl shadow-sm p-12 text-center">
            <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No orders yet</h3>
            <p class="text-gray-600 mb-6">Start ordering delicious food from our menu</p>
            <a href="{{ route('user.menu.index') }}" class="inline-flex items-center px-6 py-3 bg-primary-500 text-white rounded-lg font-medium hover:bg-primary-600 transition-colors">
                Browse Menu
            </a>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($orders->hasPages())
        <div class="mt-8">
            {{ $orders->links() }}
        </div>
    @endif
</div>

@push('scripts')
<script>
function cancelOrder(orderId) {
    if (confirm('Are you sure you want to cancel this order?')) {
        const reason = prompt('Please provide a reason for cancellation:');
        if (reason) {
            fetch(`/orders/${orderId}/cancel`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ cancellation_reason: reason })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }
    }
}
</script>
@endpush
@endsection