@extends('user.layouts.app')

@section('title', 'My Reservations')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8">
        <div>
            <h1 class="text-3xl font-display font-bold text-gray-900">Table Reservations</h1>
            <p class="text-gray-600 mt-2">Manage your table bookings</p>
        </div>
        <a href="{{ route('user.reservations.create') }}" class="mt-4 sm:mt-0 inline-flex items-center px-6 py-3 bg-primary-500 text-white rounded-lg font-medium hover:bg-primary-600 transition-colors">
            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Book a Table
        </a>
    </div>

    <!-- Tabs -->
    <div class="border-b border-gray-200 mb-8">
        <nav class="-mb-px flex space-x-8">
            <a href="{{ route('user.reservations.index') }}" class="border-b-2 border-primary-500 py-4 px-1 text-sm font-medium text-primary-600">
                All Reservations
            </a>
            <a href="{{ route('user.reservations.upcoming') }}" class="border-b-2 border-transparent py-4 px-1 text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300">
                Upcoming
            </a>
            <a href="{{ route('user.reservations.history') }}" class="border-b-2 border-transparent py-4 px-1 text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300">
                History
            </a>
        </nav>
    </div>

    <!-- Reservations Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @forelse($reservations as $reservation)
        <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition-shadow">
            <!-- Status Banner -->
            <div class="h-2
                @if($reservation->status === 'confirmed') bg-green-500
                @elseif($reservation->status === 'pending') bg-yellow-500
                @elseif($reservation->status === 'cancelled') bg-red-500
                @else bg-gray-500
                @endif">
            </div>

            <div class="p-6">
                <!-- Header -->
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Reservation Number</p>
                        <p class="font-mono font-semibold text-gray-900">#{{ $reservation->reservation_number }}</p>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                        @if($reservation->status === 'confirmed') bg-green-100 text-green-800
                        @elseif($reservation->status === 'pending') bg-yellow-100 text-yellow-800
                        @elseif($reservation->status === 'cancelled') bg-red-100 text-red-800
                        @elseif($reservation->status === 'completed') bg-blue-100 text-blue-800
                        @else bg-gray-100 text-gray-800
                        @endif">
                        {{ ucfirst($reservation->status) }}
                    </span>
                </div>

                <!-- Date & Time -->
                <div class="bg-gradient-to-r from-primary-50 to-primary-100 rounded-lg p-4 mb-4">
                    <div class="flex items-center space-x-4">
                        <div class="bg-white rounded-lg p-3 shadow-sm">
                            <svg class="h-8 w-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-gray-900">
                                {{ $reservation->reservation_date->format('M d, Y') }}
                            </p>
                            <p class="text-lg text-gray-700">
                                {{ \Carbon\Carbon::parse($reservation->reservation_time)->format('g:i A') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Details -->
                <div class="space-y-3 mb-6">
                    <div class="flex items-center text-gray-700">
                        <svg class="h-5 w-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                        <span class="font-medium">Table #{{ $reservation->restaurantTable?->table_number??'N/A' }}</span>
                        <span class="mx-2 text-gray-400">•</span>
                        <span>{{ $reservation->restaurantTable?->location_label??'N/A' }}</span>
                    </div>

                    <div class="flex items-center text-gray-700">
                        <svg class="h-5 w-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span>{{ $reservation->number_of_guests }} {{ Str::plural('Guest', $reservation->number_of_guests) }}</span>
                    </div>

                    <div class="flex items-center text-gray-700">
                        <svg class="h-5 w-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span>{{ $reservation->customer_name }}</span>
                    </div>

                    @if($reservation->special_requests)
                    <div class="bg-gray-50 rounded-lg p-3 mt-4">
                        <p class="text-sm text-gray-600 mb-1">Special Requests:</p>
                        <p class="text-sm text-gray-900">{{ $reservation->special_requests }}</p>
                    </div>
                    @endif
                </div>

                <!-- Actions -->
                <div class="flex gap-3">
                    <a href="{{ route('user.reservations.show', $reservation) }}" class="flex-1 bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg font-medium hover:bg-gray-50 transition-colors text-center">
                        View Details
                    </a>
                    @if($reservation->can_be_cancelled)
                    <button onclick="cancelReservation({{ $reservation->id }})" class="flex-1 bg-white border border-red-300 text-red-700 px-4 py-2 rounded-lg font-medium hover:bg-red-50 transition-colors">
                        Cancel
                    </button>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white rounded-xl shadow-sm p-12 text-center">
            <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No reservations yet</h3>
            <p class="text-gray-600 mb-6">Book a table for your next dining experience</p>
            <a href="{{ route('user.reservations.create') }}" class="inline-flex items-center px-6 py-3 bg-primary-500 text-white rounded-lg font-medium hover:bg-primary-600 transition-colors">
                Book a Table
            </a>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($reservations->hasPages())
        <div class="mt-8">
            {{ $reservations->links() }}
        </div>
    @endif
</div>

@push('scripts')
<script>
function cancelReservation(reservationId) {
    if (confirm('Are you sure you want to cancel this reservation?')) {
        const reason = prompt('Please provide a reason for cancellation (optional):');
        
        fetch(`/reservations/${reservationId}/cancel`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ 
                cancellation_reason: reason || 'Cancelled by customer' 
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to cancel reservation. Please try again.');
        });
    }
}
</script>
@endpush
@endsection