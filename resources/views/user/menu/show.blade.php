@extends('user.layouts.app')

@section('title', $menuItem->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Breadcrumb -->
    <nav class="flex mb-8" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li>
                <a href="{{ route('user.menu.index') }}" class="text-gray-700 hover:text-primary-600 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                    Menu
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                    </svg>
                    <span class="ml-1 text-gray-500">{{ $menuItem->name }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">
        <!-- Image Gallery -->
        <div>
            <div class="sticky top-24">
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-4">
                    @if($menuItem->image)
                        <img src="{{ Storage::url($menuItem->image) }}" alt="{{ $menuItem->name }}" class="w-full h-96 object-cover">
                    @else
                        <div class="w-full h-96 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                            <svg class="h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    @endif

                    @if($menuItem->has_discount)
                        <div class="absolute top-4 right-4">
                            <span class="bg-red-500 text-white text-sm font-bold px-3 py-1.5 rounded-full shadow-lg">
                                {{ $menuItem->discount_percentage }}% OFF
                            </span>
                        </div>
                    @endif
                </div>

                <!-- Thumbnail Gallery (if multiple images) -->
                @if($menuItem->images && count(json_decode($menuItem->images, true)) > 0)
                    <div class="grid grid-cols-4 gap-2">
                        @foreach(json_decode($menuItem->images, true) as $image)
                            <img src="{{ Storage::url($image) }}" alt="{{ $menuItem->name }}" class="w-full h-20 object-cover rounded-lg cursor-pointer hover:opacity-75 transition">
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Product Info -->
        <div>
            <!-- Category Badge -->
            <div class="mb-4">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-primary-100 text-primary-800">
                    {{ $menuItem->category->name??'no category' }}
                </span>
                @if($menuItem->is_featured)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800 ml-2">
                        ⭐ Featured
                    </span>
                @endif
            </div>

            <!-- Title -->
            <h1 class="text-4xl font-display font-bold text-gray-900 mb-4">{{ $menuItem->name }}</h1>

            <!-- Tags -->
            <div class="flex flex-wrap gap-2 mb-6">
                @if($menuItem->is_vegetarian)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                        🥗 Vegetarian
                    </span>
                @endif
                @if($menuItem->is_vegan)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                        🌱 Vegan
                    </span>
                @endif
                @if($menuItem->preparation_time)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                        <svg class="h-4 w-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $menuItem->preparation_time }}
                    </span>
                @endif
                @if($menuItem->calories)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                        ⚡ {{ $menuItem->calories }} calories
                    </span>
                @endif
            </div>

            <!-- Description -->
            @if($menuItem->description)
                <p class="text-lg text-gray-600 mb-8 leading-relaxed">{{ $menuItem->description }}</p>
            @endif

            <!-- Allergens -->
            @if($menuItem->allergens && count(json_decode($menuItem->allergens, true)) > 0)
                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-6">
                    <div class="flex items-start">
                        <svg class="h-5 w-5 text-yellow-600 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <h4 class="font-semibold text-yellow-900 mb-1">Allergen Information</h4>
                            <p class="text-sm text-yellow-800">Contains: {{ implode(', ', json_decode($menuItem->allergens, true)) }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Price -->
            <div class="mb-8">
                <div class="flex items-baseline">
                    <span class="text-5xl font-bold text-gray-900">${{ number_format($menuItem->effective_price, 2) }}</span>
                    @if($menuItem->has_discount)
                        <span class="text-2xl text-gray-500 line-through ml-4">${{ number_format($menuItem->price, 2) }}</span>
                    @endif
                </div>
            </div>

            <!-- Quantity & Add to Cart -->
            <div class="bg-gray-50 rounded-xl p-6 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <label class="text-sm font-medium text-gray-700">Quantity</label>
                    <div class="flex items-center space-x-4" x-data="{ quantity: 1 }">
                        <button @click="quantity = Math.max(1, quantity - 1)" class="w-10 h-10 rounded-full bg-white border border-gray-300 flex items-center justify-center hover:bg-gray-50 transition">
                            <svg class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                            </svg>
                        </button>
                        <span class="text-xl font-semibold w-12 text-center" x-text="quantity"></span>
                        <button @click="quantity++" class="w-10 h-10 rounded-full bg-white border border-gray-300 flex items-center justify-center hover:bg-gray-50 transition">
                            <svg class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button class="w-full bg-primary-500 hover:bg-primary-600 text-white py-4 rounded-xl font-semibold text-lg transition-colors flex items-center justify-center gap-2 shadow-lg shadow-primary-500/30">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    Add to Cart
                </button>
            </div>

            <!-- Availability -->
            <div class="flex items-center text-sm">
                @if($menuItem->is_available)
                    <svg class="h-5 w-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span class="text-green-700 font-medium">Available now</span>
                @else
                    <svg class="h-5 w-5 text-red-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <span class="text-red-700 font-medium">Currently unavailable</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Related Items -->
    @if($relatedItems->count() > 0)
        <div class="mt-16">
            <h2 class="text-3xl font-display font-bold text-gray-900 mb-8">You Might Also Like</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedItems as $item)
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-lg transition-shadow">
                        <a href="{{ route('user.menu.show', $item->slug) }}">
                            <div class="h-48 overflow-hidden">
                                @if($item->image)
                                    <img src="{{ Storage::url($item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-gray-100 to-gray-200"></div>
                                @endif
                            </div>
                            <div class="p-4">
                                <h3 class="font-semibold text-gray-900 mb-2">{{ $item->name }}</h3>
                                <div class="flex items-center justify-between">
                                    <span class="text-lg font-bold text-primary-600">${{ number_format($item->effective_price, 2) }}</span>
                                    <button class="text-primary-600 hover:text-primary-700">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection