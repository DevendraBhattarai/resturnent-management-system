@extends('user.layouts.app')

@section('title', 'Order History')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-display font-bold text-gray-900 mb-2">Order History</h1>
        <p class="text-gray-600">Your past orders</p>
    </div>

    <!-- Tab Navigation -->
    <div class="flex gap-4 mb-6 border-b border-gray-200">
        <a href="{{ route('user.orders.index') }}" 
           class="px-4 py-3 text-gray-600 hover:text-gray-900 border-b-2 border-transparent hover:border-gray-300">
            All Orders
        </a>
        <a href="{{ route('user.orders.active') }}" 
           class="px-4 py-3 text-gray-600 hover:text-gray-900 border-b-2 border-transparent hover:border-gray-300">
            Active Orders
        </a>
        <a href="{{ route('user.orders.history') }}" 
           class="px-4 py-3 text-primary-600 font-semibold border-b-2 border-primary-600">
            Order History
        </a>
    </div>

    @if($orders->count() > 0)
    <div class="space-y-4">
        @foreach($orders as $order)
        <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition-shadow">
            <div class="p-6">
                <div class="flex items-start justify-between">
                    <!-- Left Side: Order Details -->
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-3">
                            <h3 class="text-lg font-semibold text-gray-900">
                                Order #{{ $order->order_number }}
                            </h3>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($order->status === 'delivered' || $order->status === 'completed') bg-green-100 text-green-800
                                @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                            <!-- Date -->
                            <div>
                                <div class="flex items-center gap-2 text-gray-600 mb-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="text-xs font-medium">Date</span>
                                </div>
                                <p class="font-semibold text-gray-900">{{ $order->created_at->format('M d, Y') }}</p>
                                <p class="text-xs text-gray-600">{{ $order->created_at->format('g:i A') }}</p>
                            </div>

                            <!-- Order Type -->
                            <div>
                                <div class="flex items-center gap-2 text-gray-600 mb-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        @if($order->order_type === 'delivery')
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                                        @elseif($order->order_type === 'takeaway')
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                        @else
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        @endif
                                    </svg>
                                    <span class="text-xs font-medium">Type</span>
                                </div>
                                <p class="font-semibold text-gray-900 capitalize">{{ str_replace('_', ' ', $order->order_type) }}</p>
                            </div>

                            <!-- Items -->
                            <div>
                                <div class="flex items-center gap-2 text-gray-600 mb-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                    </svg>
                                    <span class="text-xs font-medium">Items</span>
                                </div>
                                <p class="font-semibold text-gray-900">{{ $order->items->count() }} items</p>
                                <p class="text-xs text-gray-600">{{ $order->items->sum('quantity') }} total qty</p>
                            </div>

                            <!-- Total -->
                            <div>
                                <div class="flex items-center gap-2 text-gray-600 mb-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span class="text-xs font-medium">Total</span>
                                </div>
                                <p class="font-semibold text-gray-900 text-lg">${{ number_format($order->total, 2) }}</p>
                            </div>
                        </div>

                        <!-- Order Items Preview -->
                        <div class="flex items-center gap-2 mb-4">
                            @foreach($order->items->take(4) as $item)
                                @if($item->menuItem && $item->menuItem->image)
                                <img src="{{ Storage::url($item->menuItem->image) }}" 
                                     alt="{{ $item->item_name }}" 
                                     class="w-12 h-12 rounded-lg object-cover border border-gray-200"
                                     title="{{ $item->item_name }}">
                                @endif
                            @endforeach
                            @if($order->items->count() > 4)
                            <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center text-xs font-semibold text-gray-600">
                                +{{ $order->items->count() - 4 }}
                            </div>
                            @endif
                        </div>

                        <!-- Payment Status -->
                        <div class="flex items-center gap-4 text-sm text-gray-600">
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                </svg>
                                <span class="capitalize">{{ $order->payment_method }}</span>
                            </span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                {{ $order->payment_status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </div>

                        <!-- Cancellation Info -->
                        @if($order->status === 'cancelled' && $order->cancelled_at)
                        <div class="mt-3 text-sm text-red-600 bg-red-50 rounded-lg p-2">
                            <span class="font-medium">Cancelled:</span> {{ $order->cancelled_at->format('M d, Y \a\t g:i A') }}
                        </div>
                        @endif
                    </div>

                    <!-- Right Side: Actions -->
                    <div class="flex flex-col gap-2 ml-4">
                        <a href="{{ route('user.orders.show', $order) }}" 
                           class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition-colors text-sm text-center whitespace-nowrap">
                            View Details
                        </a>
                        
                        @if($order->status === 'delivered' || $order->status === 'completed')
                        <a href="{{ route('user.orders.create') }}" 
                           class="px-4 py-2 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors text-sm text-center whitespace-nowrap">
                            Reorder
                        </a>
                        @endif

                        @if($order->status === 'delivered' || $order->status === 'completed')
                        <button onclick="openReviewModal({{ $order->id }})"
                                class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white font-medium rounded-lg transition-colors text-sm text-center whitespace-nowrap">
                            Rate Order
                        </button>
                        @endif
                    </div>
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
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">No Order History</h2>
        <p class="text-gray-600 mb-8">You haven't placed any orders yet.</p>
        <a href="{{ route('user.menu.index') }}" 
           class="inline-flex items-center px-6 py-3 bg-primary-500 hover:bg-primary-600 text-white font-semibold rounded-xl transition-colors">
            Browse Menu
        </a>
    </div>
    @endif
</div>

<!-- Review Modal (Optional) -->
<div id="reviewModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full p-6">
        <h3 class="text-xl font-semibold text-gray-900 mb-4">Rate Your Order</h3>
        <form action="#" method="POST">
            @csrf
            <input type="hidden" name="order_id" id="reviewOrderId">
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Rating</label>
                <div class="flex gap-2">
                    @for($i = 1; $i <= 5; $i++)
                    <button type="button" 
                            onclick="setRating({{ $i }})"
                            class="text-3xl text-gray-300 hover:text-yellow-400 transition-colors">
                        ★
                    </button>
                    @endfor
                </div>
                <input type="hidden" name="rating" id="ratingValue" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Review (Optional)</label>
                <textarea name="review" 
                          rows="3" 
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                          placeholder="Share your experience..."></textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit" 
                        class="flex-1 bg-primary-500 hover:bg-primary-600 text-white font-semibold py-2 rounded-lg transition-colors">
                    Submit Review
                </button>
                <button type="button" 
                        onclick="closeReviewModal()"
                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2 rounded-lg transition-colors">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openReviewModal(orderId) {
    document.getElementById('reviewOrderId').value = orderId;
    document.getElementById('reviewModal').classList.remove('hidden');
}

function closeReviewModal() {
    document.getElementById('reviewModal').classList.add('hidden');
    document.getElementById('ratingValue').value = '';
}

function setRating(rating) {
    document.getElementById('ratingValue').value = rating;
    const stars = document.querySelectorAll('#reviewModal button[onclick^="setRating"]');
    stars.forEach((star, index) => {
        if (index < rating) {
            star.classList.add('text-yellow-400');
            star.classList.remove('text-gray-300');
        } else {
            star.classList.add('text-gray-300');
            star.classList.remove('text-yellow-400');
        }
    });
}
</script>
@endpush
@endsection