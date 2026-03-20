@extends('user.layouts.app')

@section('title', 'Reservation History')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-display font-bold text-gray-900 mb-2">Reservation History</h1>
        <p class="text-gray-600">Your past reservations</p>
    </div>

    <!-- Tab Navigation -->
    <div class="flex gap-4 mb-6 border-b border-gray-200">
        <a href="{{ route('user.reservations.index') }}" 
           class="px-4 py-3 text-gray-600 hover:text-gray-900 border-b-2 border-transparent hover:border-gray-300">
            All Reservations
        </a>
        <a href="{{ route('user.reservations.upcoming') }}" 
           class="px-4 py-3 text-gray-600 hover:text-gray-900 border-b-2 border-transparent hover:border-gray-300">
            Upcoming
        </a>
        <a href="{{ route('user.reservations.history') }}" 
           class="px-4 py-3 text-primary-600 font-semibold border-b-2 border-primary-600">
            History
        </a>
    </div>

    @if($reservations->count() > 0)
    <div class="space-y-4">
        @foreach($reservations as $reservation)
        <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition-shadow">
            <div class="p-6">
                <div class="flex items-start justify-between">
                    <!-- Left Side: Details -->
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-3">
                            <h3 class="text-lg font-semibold text-gray-900">
                                #{{ $reservation->reservation_number }}
                            </h3>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($reservation->status === 'completed') bg-blue-100 text-blue-800
                                @elseif($reservation->status === 'cancelled') bg-red-100 text-red-800
                                @elseif($reservation->status === 'no_show') bg-gray-100 text-gray-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst(str_replace('_', ' ', $reservation->status)) }}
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
                                <p class="font-semibold text-gray-900">{{ $reservation->reservation_date->format('M d, Y') }}</p>
                            </div>

                            <!-- Time -->
                            <div>
                                <div class="flex items-center gap-2 text-gray-600 mb-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span class="text-xs font-medium">Time</span>
                                </div>
                                <p class="font-semibold text-gray-900">{{ \Carbon\Carbon::parse($reservation->reservation_time)->format('g:i A') }}</p>
                            </div>

                            <!-- Guests -->
                            <div>
                                <div class="flex items-center gap-2 text-gray-600 mb-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    <span class="text-xs font-medium">Guests</span>
                                </div>
                                <p class="font-semibold text-gray-900">{{ $reservation->number_of_guests }}</p>
                            </div>

                            <!-- Table -->
                            <div>
                                <div class="flex items-center gap-2 text-gray-600 mb-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="text-xs font-medium">Table</span>
                                </div>
                                <p class="font-semibold text-gray-900">#{{ $reservation->restaurantTable?->table_number??'N/A' }}</p>
                            </div>
                        </div>

                        <!-- Additional Info -->
                        <div class="text-sm text-gray-600">
                            <p>{{ $reservation->customer_name }}</p>
                            <p class="capitalize">{{ str_replace('_', ' ', $reservation->restaurantTable?->location??'N/A') }} seating</p>
                        </div>

                        <!-- Cancellation Info -->
                        @if($reservation->status === 'cancelled' && $reservation->cancelled_at)
                        <div class="mt-3 text-sm text-red-600">
                            <p>Cancelled on {{ $reservation->cancelled_at->format('M d, Y \a\t g:i A') }}</p>
                        </div>
                        @endif
                    </div>

                    <!-- Right Side: Actions -->
                    <div class="flex flex-col gap-2 ml-4">
                        <a href="{{ route('user.reservations.show', $reservation) }}" 
                           class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition-colors text-sm text-center whitespace-nowrap">
                            View Details
                        </a>
                        
                        @if($reservation->status === 'completed')
                        <a href="{{ route('user.reservations.create') }}" 
                           class="px-4 py-2 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors text-sm text-center whitespace-nowrap">
                            Book Again
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $reservations->links() }}
    </div>

    @else
    <!-- Empty State -->
    <div class="bg-white rounded-xl shadow-sm p-12 text-center">
        <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">No Past Reservations</h2>
        <p class="text-gray-600 mb-8">You don't have any reservation history yet.</p>
        <a href="{{ route('user.reservations.create') }}" 
           class="inline-flex items-center px-6 py-3 bg-primary-500 hover:bg-primary-600 text-white font-semibold rounded-xl transition-colors">
            Book Your First Table
        </a>
    </div>
    @endif
</div>
@endsection