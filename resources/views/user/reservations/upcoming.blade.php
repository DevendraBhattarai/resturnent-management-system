@extends('user.layouts.app')

@section('title', 'Upcoming Reservations')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-3xl font-display font-bold text-gray-900 mb-2">Upcoming Reservations</h1>
        <p class="text-gray-600">Your confirmed and pending reservations</p>
    </div>

    <!-- Tab Navigation -->
    <div class="flex gap-4 mb-6 border-b border-gray-200">
        <a href="{{ route('user.reservations.index') }}" 
           class="px-4 py-3 text-gray-600 hover:text-gray-900 border-b-2 border-transparent hover:border-gray-300">
            All Reservations
        </a>
        <a href="{{ route('user.reservations.upcoming') }}" 
           class="px-4 py-3 text-primary-600 font-semibold border-b-2 border-primary-600">
            Upcoming
        </a>
        <a href="{{ route('user.reservations.history') }}" 
           class="px-4 py-3 text-gray-600 hover:text-gray-900 border-b-2 border-transparent hover:border-gray-300">
            History
        </a>
    </div>

    @if($reservations->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($reservations as $reservation)
        <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition-shadow">
            <!-- Status Banner -->
            <div class="h-2 
                @if($reservation->status === 'pending') bg-yellow-500
                @elseif($reservation->status === 'confirmed') bg-green-500
                @else bg-gray-500
                @endif">
            </div>

            <div class="p-6">
                <!-- Header -->
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-1">
                            #{{ $reservation->reservation_number }}
                        </h3>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if($reservation->status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($reservation->status === 'confirmed') bg-green-100 text-green-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            {{ ucfirst($reservation->status) }}
                        </span>
                    </div>
                    <div class="text-right">
                        <div class="text-2xl font-bold text-primary-600">
                            {{ \Carbon\Carbon::parse($reservation->reservation_time)->format('g:i A') }}
                        </div>
                    </div>
                </div>

                <!-- Date & Details -->
                <div class="bg-gradient-to-r from-primary-50 to-primary-100 rounded-lg p-4 mb-4">
                    <div class="flex items-center gap-2 mb-2">
                        <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="font-semibold text-gray-900">{{ $reservation->reservation_date->format('l, F d, Y') }}</span>
                    </div>
                    
                    <div class="flex items-center gap-4 text-sm text-gray-700">
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            {{ $reservation->number_of_guests }} {{ $reservation->number_of_guests === 1 ? 'Guest' : 'Guests' }}
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                            Table #{{ $reservation->restaurantTable->table_number }}
                        </span>
                    </div>
                </div>

                <!-- Customer Info -->
                <div class="mb-4 text-sm text-gray-600">
                    <p class="font-medium text-gray-900">{{ $reservation->customer_name }}</p>
                    <p>{{ $reservation->customer_phone }}</p>
                    <p class="capitalize text-gray-500 mt-1">{{ str_replace('_', ' ', $reservation->restaurantTable->location) }} seating</p>
                </div>

                <!-- Special Requests -->
                @if($reservation->special_requests)
                <div class="mb-4 p-3 bg-gray-50 rounded-lg">
                    <p class="text-xs font-medium text-gray-500 mb-1">Special Requests:</p>
                    <p class="text-sm text-gray-700">{{ Str::limit($reservation->special_requests, 80) }}</p>
                </div>
                @endif

                <!-- Time Until -->
                <div class="mb-4 flex items-center gap-2 text-sm">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-gray-600">
                        @php
                            $datetime = \Carbon\Carbon::parse($reservation->reservation_date->format('Y-m-d') . ' ' . $reservation->reservation_time);
                            $now = now();
                        @endphp
                        @if($datetime->isFuture())
                            @if($datetime->diffInHours($now) < 24)
                                <span class="font-semibold text-primary-600">{{ $datetime->diffForHumans() }}</span>
                            @else
                                In {{ $datetime->diffInDays($now) }} days
                            @endif
                        @else
                            Today
                        @endif
                    </span>
                </div>

                <!-- Actions -->
                <div class="flex gap-2">
                    <a href="{{ route('user.reservations.show', $reservation) }}" 
                       class="flex-1 text-center px-4 py-2 bg-primary-500 hover:bg-primary-600 text-white font-medium rounded-lg transition-colors text-sm">
                        View Details
                    </a>
                    <form action="{{ route('user.reservations.cancel', $reservation) }}" 
                          method="POST" 
                          class="flex-1"
                          onsubmit="return confirm('Are you sure you want to cancel this reservation?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" 
                                class="w-full px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition-colors text-sm">
                            Cancel
                        </button>
                    </form>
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
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">No Upcoming Reservations</h2>
        <p class="text-gray-600 mb-8">You don't have any upcoming reservations at the moment.</p>
        <a href="{{ route('user.reservations.create') }}" 
           class="inline-flex items-center px-6 py-3 bg-primary-500 hover:bg-primary-600 text-white font-semibold rounded-xl transition-colors">
            Book a Table
        </a>
    </div>
    @endif
</div>
@endsection