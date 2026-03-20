@extends('user.layouts.app')

@section('title', 'Reservation Details')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-2">
            <h1 class="text-3xl font-display font-bold text-gray-900">Reservation #{{ $reservation->reservation_number }}</h1>
            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold
                @if($reservation->status === 'pending') bg-yellow-100 text-yellow-800
                @elseif($reservation->status === 'confirmed') bg-green-100 text-green-800
                @elseif($reservation->status === 'completed') bg-blue-100 text-blue-800
                @elseif($reservation->status === 'cancelled') bg-red-100 text-red-800
                @elseif($reservation->status === 'no_show') bg-gray-100 text-gray-800
                @else bg-gray-100 text-gray-800
                @endif">
                {{ ucfirst(str_replace('_', ' ', $reservation->status)) }}
            </span>
        </div>
        <p class="text-gray-600">Booked on {{ $reservation->created_at->format('F d, Y \a\t g:i A') }}</p>
    </div>

    <!-- Reservation Confirmed Badge -->
    @if($reservation->status === 'confirmed')
    <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-6 flex items-center gap-3">
        <svg class="w-6 h-6 text-green-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
        </svg>
        <div>
            <p class="font-semibold text-green-900">Your reservation is confirmed!</p>
            <p class="text-sm text-green-700">We look forward to serving you.</p>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Reservation Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Date & Time -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Reservation Details</h2>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <div class="flex items-center gap-2 text-gray-600 mb-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-sm font-medium">Date</span>
                        </div>
                        <p class="text-xl font-bold text-gray-900">{{ $reservation->reservation_date->format('F d, Y') }}</p>
                        <p class="text-sm text-gray-600 mt-1">{{ $reservation->reservation_date->format('l') }}</p>
                    </div>

                    <div>
                        <div class="flex items-center gap-2 text-gray-600 mb-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="text-sm font-medium">Time</span>
                        </div>
                        <p class="text-xl font-bold text-gray-900">{{ \Carbon\Carbon::parse($reservation->reservation_time)->format('g:i A') }}</p>
                        <p class="text-sm text-gray-600 mt-1">Dinner service</p>
                    </div>

                    <div>
                        <div class="flex items-center gap-2 text-gray-600 mb-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <span class="text-sm font-medium">Party Size</span>
                        </div>
                        <p class="text-xl font-bold text-gray-900">{{ $reservation->number_of_guests }} {{ $reservation->number_of_guests === 1 ? 'Guest' : 'Guests' }}</p>
                    </div>

                    <div>
                        <div class="flex items-center gap-2 text-gray-600 mb-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-sm font-medium">Table</span>
                        </div>
                        <p class="text-xl font-bold text-gray-900">Table #{{ $reservation->restaurantTable->table_number }}</p>
                        <p class="text-sm text-gray-600 mt-1 capitalize">{{ str_replace('_', ' ', $reservation->restaurantTable->location) }}</p>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Contact Information</h2>
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <div>
                            <p class="text-sm text-gray-600">Name</p>
                            <p class="font-semibold text-gray-900">{{ $reservation->customer_name }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <div>
                            <p class="text-sm text-gray-600">Phone</p>
                            <p class="font-semibold text-gray-900">{{ $reservation->customer_phone }}</p>
                        </div>
                    </div>

                    @if($reservation->customer_email)
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <div>
                            <p class="text-sm text-gray-600">Email</p>
                            <p class="font-semibold text-gray-900">{{ $reservation->customer_email }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Special Requests -->
            @if($reservation->special_requests)
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Special Requests</h2>
                <p class="text-gray-700">{{ $reservation->special_requests }}</p>
            </div>
            @endif

            <!-- Cancellation Info -->
            @if($reservation->status === 'cancelled')
            <div class="bg-red-50 border border-red-200 rounded-xl p-6">
                <h2 class="text-lg font-semibold text-red-900 mb-2">Cancelled</h2>
                <p class="text-sm text-red-700">Cancelled on {{ $reservation->cancelled_at ? $reservation->cancelled_at->format('F d, Y \a\t g:i A') : 'N/A' }}</p>
                @if($reservation->cancellation_reason)
                <p class="text-sm text-red-700 mt-2">Reason: {{ $reservation->cancellation_reason }}</p>
                @endif
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h2>

                <div class="space-y-3">
                    <!-- Edit Reservation -->
                    @if(in_array($reservation->status, ['pending', 'confirmed']))
                    <a href="{{ route('user.reservations.edit', $reservation) }}" 
                       class="block w-full text-center px-4 py-3 bg-primary-500 hover:bg-primary-600 text-white font-semibold rounded-xl transition-colors">
                        Edit Reservation
                    </a>
                    @endif

                    <!-- Cancel Reservation -->
                    @if(in_array($reservation->status, ['pending', 'confirmed']))
                    <form action="{{ route('user.reservations.cancel', $reservation) }}" 
                          method="POST" 
                          onsubmit="return confirm('Are you sure you want to cancel this reservation?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" 
                                class="w-full px-4 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-xl transition-colors">
                            Cancel Reservation
                        </button>
                    </form>
                    @endif

                    <!-- Book Another Table -->
                    <a href="{{ route('user.reservations.create') }}" 
                       class="block w-full text-center px-4 py-3 bg-gray-100 hover:bg-gray-200 text-gray-900 font-semibold rounded-xl transition-colors">
                        Book Another Table
                    </a>

                    <!-- View All Reservations -->
                    <a href="{{ route('user.reservations.index') }}" 
                       class="block w-full text-center px-4 py-3 bg-gray-100 hover:bg-gray-200 text-gray-900 font-semibold rounded-xl transition-colors">
                        View All Reservations
                    </a>
                </div>

                <!-- Restaurant Info -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <h3 class="font-semibold text-gray-900 mb-3">Need Help?</h3>
                    <div class="space-y-2 text-sm text-gray-600">
                        <p class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            (555) 123-4567
                        </p>
                        <p class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            info@restaurant.com
                        </p>
                    </div>
                </div>

                <!-- Cancellation Policy -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <h3 class="font-semibold text-gray-900 mb-2 text-sm">Cancellation Policy</h3>
                    <p class="text-xs text-gray-600">You can cancel or modify your reservation up to 2 hours before your scheduled time.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection