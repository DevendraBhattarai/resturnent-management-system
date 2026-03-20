{{-- resources/views/user/menu/_items.blade.php --}}
{{-- This partial is rendered on first load AND returned by AJAX fetches.    --}}
{{-- The controller's index() method returns the full page; JS extracts      --}}
{{-- #menu-results from the response HTML, so this just needs to live inside --}}
{{-- that wrapper div on the parent page.                                    --}}

<!-- Menu Items Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    @forelse($menuItems as $item)
    <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-lg transition-shadow group">
        <!-- Image -->
        <div class="relative h-48 overflow-hidden">
            @if($item->image)
                <img src="{{ Storage::url($item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            @else
                <div class="w-full h-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                    <svg class="h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            @endif

            <!-- Badges -->
            <div class="absolute top-3 right-3 flex flex-col gap-2">
                @if($item->is_featured)
                    <span class="bg-yellow-400 text-yellow-900 text-xs font-bold px-2 py-1 rounded-full">⭐ Featured</span>
                @endif
                @if($item->has_discount)
                    <span class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full">{{ $item->discount_percentage }}% OFF</span>
                @endif
            </div>

            <!-- Quick View Button -->
            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all flex items-center justify-center">
                <a href="{{ route('user.menu.show', $item->slug) }}" class="bg-white text-gray-900 px-4 py-2 rounded-lg font-medium opacity-0 group-hover:opacity-100 transform translate-y-2 group-hover:translate-y-0 transition-all">
                    Quick View
                </a>
            </div>
        </div>

        <!-- Content -->
        <div class="p-5">
            <!-- Category & Prep Time -->
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-medium text-primary-600 uppercase tracking-wide">{{ $item->category->name ?? 'no category' }}</span>
                @if($item->preparation_time)
                    <span class="text-xs text-gray-500 flex items-center">
                        <svg class="h-3.5 w-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $item->preparation_time }}
                    </span>
                @endif
            </div>

            <!-- Name -->
            <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $item->name }}</h3>

            <!-- Description -->
            @if($item->description)
                <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ $item->description }}</p>
            @endif

            <!-- Tags -->
            <div class="flex flex-wrap gap-1 mb-3">
                @if($item->is_vegetarian)
                    <span class="text-xs bg-green-100 text-green-800 px-2 py-0.5 rounded">🥗 Veg</span>
                @endif
                @if($item->is_vegan)
                    <span class="text-xs bg-green-100 text-green-800 px-2 py-0.5 rounded">🌱 Vegan</span>
                @endif
                @if($item->calories)
                    <span class="text-xs bg-gray-100 text-gray-800 px-2 py-0.5 rounded">⚡ {{ $item->calories }} cal</span>
                @endif
            </div>

            <!-- Price & Add to Cart -->
            <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                <div>
                    <span class="text-2xl font-bold text-gray-900">${{ number_format($item->effective_price, 2) }}</span>
                    @if($item->has_discount)
                        <span class="text-sm text-gray-500 line-through ml-2">${{ number_format($item->price, 2) }}</span>
                    @endif
                </div>
                {{-- Use data-cart-url (not onclick) so delegated listener works after AJAX swaps --}}
                <button
                    data-cart-url="{{ route('user.cart.add', $item) }}"
                    data-item-id="{{ $item->id }}"
                    class="bg-primary-500 hover:bg-primary-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add
                </button>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full text-center py-16">
        <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
        </svg>
        <h3 class="text-lg font-medium text-gray-900 mb-2">No menu items found</h3>
        <p class="text-gray-600">Try adjusting your search or filter to find what you're looking for.</p>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($menuItems->hasPages())
    <div class="flex justify-center">
        {{ $menuItems->links() }}
    </div>
@endif