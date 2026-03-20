@extends('user.layouts.app')

@section('title', 'Book a Table')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-4xl font-display font-bold text-gray-900 mb-2">Book a Table</h1>
    <p class="text-gray-600 mb-8">Reserve your table for an unforgettable dining experience</p>

    <form action="{{ route('user.reservations.store') }}" method="POST" x-data="reservationForm()">
        @csrf

        <div class="space-y-6">
            <!-- Date & Time Selection -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">When would you like to dine?</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date *</label>
                        <input type="date" 
                               name="reservation_date" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                               :min="new Date().toISOString().split('T')[0]"
                               x-model="reservationDate"
                               required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Time *</label>
                        <select name="reservation_time" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                                x-model="reservationTime"
                                required>
                            <option value="">Select time</option>
                            <option value="11:00">11:00 AM</option>
                            <option value="11:30">11:30 AM</option>
                            <option value="12:00">12:00 PM</option>
                            <option value="12:30">12:30 PM</option>
                            <option value="13:00">1:00 PM</option>
                            <option value="13:30">1:30 PM</option>
                            <option value="14:00">2:00 PM</option>
                            <option value="14:30">2:30 PM</option>
                            <option value="15:00">3:00 PM</option>
                            <option value="15:30">3:30 PM</option>
                            <option value="16:00">4:00 PM</option>
                            <option value="16:30">4:30 PM</option>
                            <option value="17:00">5:00 PM</option>
                            <option value="17:30">5:30 PM</option>
                            <option value="18:00">6:00 PM</option>
                            <option value="18:30">6:30 PM</option>
                            <option value="19:00">7:00 PM</option>
                            <option value="19:30">7:30 PM</option>
                            <option value="20:00">8:00 PM</option>
                            <option value="20:30">8:30 PM</option>
                            <option value="21:00">9:00 PM</option>
                            <option value="21:30">9:30 PM</option>
                            <option value="22:00">10:00 PM</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Party Size -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">How many guests?</h2>
                
                <div class="flex items-center justify-center gap-6">
                    <button type="button" 
                            @click="guests = Math.max(1, guests - 1)"
                            class="w-12 h-12 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                        </svg>
                    </button>

                    <div class="text-center">
                        <div class="text-5xl font-bold text-primary-600" x-text="guests"></div>
                        <div class="text-gray-600 mt-1" x-text="guests === 1 ? 'Guest' : 'Guests'"></div>
                    </div>

                    <button type="button" 
                            @click="guests = Math.min(20, guests + 1)"
                            class="w-12 h-12 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </button>
                </div>

                <input type="hidden" name="number_of_guests" :value="guests">
            </div>

            <!-- Table Selection -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Choose Your Table</h2>
                
                @if(isset($tables) && count($tables) > 0)
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach($tables as $table)
                        <label class="relative cursor-pointer group"
                               :class="{ 'opacity-50 cursor-not-allowed': {{ $table->seating_capacity }} < guests }">
                            <input type="radio" 
                                   name="restaurant_table_id" 
                                   value="{{ $table->id }}" 
                                   class="peer sr-only"
                                   :disabled="{{ $table->seating_capacity }} < guests"
                                   x-model="selectedTable"
                                   required>
                            
                            <div class="border-2 border-gray-200 rounded-xl p-4 text-center transition-all
                                        peer-checked:border-primary-500 peer-checked:bg-primary-50 
                                        peer-disabled:opacity-50 peer-disabled:cursor-not-allowed
                                        group-hover:border-gray-300 peer-checked:group-hover:border-primary-600">
                                
                                <!-- Table Number -->
                                <div class="text-3xl font-bold text-primary-600 mb-2">
                                    #{{ $table->table_number }}
                                </div>

                                <!-- Table Name (if exists) -->
                                @if($table->table_name)
                                <div class="text-sm text-gray-600 mb-2">{{ $table->table_name }}</div>
                                @endif

                                <!-- Capacity -->
                                <div class="flex items-center justify-center gap-1 text-sm text-gray-700 mb-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    <span class="font-medium">{{ $table->seating_capacity }} seats</span>
                                </div>

                                <!-- Location Badge -->
                                <div class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            @if($table->location === 'indoor') bg-blue-100 text-blue-800
                                            @elseif($table->location === 'outdoor') bg-green-100 text-green-800
                                            @elseif($table->location === 'terrace') bg-purple-100 text-purple-800
                                            @else bg-gray-100 text-gray-800
                                            @endif">
                                    @if($table->location === 'indoor')
                                        🏠 Indoor
                                    @elseif($table->location === 'outdoor')
                                        🌳 Outdoor
                                    @elseif($table->location === 'terrace')
                                        🌆 Terrace
                                    @elseif($table->location === 'private_room')
                                        🚪 Private
                                    @else
                                        {{ ucfirst($table->location) }}
                                    @endif
                                </div>

                                <!-- Unavailable Badge (if capacity too small) -->
                                <div x-show="{{ $table->seating_capacity }} < guests" 
                                     class="mt-2 text-xs text-red-600 font-medium">
                                    Too small
                                </div>

                                <!-- Checkmark for selected -->
                                <div class="absolute top-2 right-2 hidden peer-checked:block">
                                    <svg class="w-6 h-6 text-primary-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </div>
                        </label>
                        @endforeach
                    </div>

                    <!-- Table Legend -->
                    <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                        <div class="text-sm text-gray-600 mb-2 font-medium">Table Legend:</div>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm">
                            <div class="flex items-center gap-2">
                                <span class="inline-block w-3 h-3 bg-blue-100 border border-blue-200 rounded"></span>
                                <span class="text-gray-700">Indoor</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="inline-block w-3 h-3 bg-green-100 border border-green-200 rounded"></span>
                                <span class="text-gray-700">Outdoor</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="inline-block w-3 h-3 bg-purple-100 border border-purple-200 rounded"></span>
                                <span class="text-gray-700">Terrace</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="inline-block w-3 h-3 bg-gray-100 border border-gray-200 rounded"></span>
                                <span class="text-gray-700">Private Room</span>
                            </div>
                        </div>
                    </div>

                    <!-- Info Box -->
                    <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg flex gap-2">
                        <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        <div class="text-sm text-blue-800">
                            <strong>Note:</strong> Tables are filtered based on your party size. Only tables that can accommodate {{ '<span x-text="guests"></span>' }} {{ '<span x-text="guests === 1 ? \'guest\' : \'guests\'"></span>' }} are selectable.
                        </div>
                    </div>

                @else
                    <div class="text-center py-8 text-gray-500">
                        <svg class="w-16 h-16 mx-auto mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="font-medium">No tables available</p>
                        <p class="text-sm mt-1">Please contact us to make a reservation</p>
                    </div>
                @endif

                @error('restaurant_table_id')
                    <div class="mt-2 text-sm text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <!-- Contact Information -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Your Contact Information</h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                        <input type="text" 
                               name="customer_name" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                               value="{{ auth()->user()->name }}"
                               required>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number *</label>
                            <input type="tel" 
                                   name="customer_phone" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                                   value="{{ auth()->user()->phone }}"
                                   required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                            <input type="email" 
                                   name="customer_email" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                                   value="{{ auth()->user()->email }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Special Requests -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Special Requests (Optional)</h2>
                <textarea name="special_requests" 
                          rows="4" 
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                          placeholder="Dietary restrictions, occasion, seating preferences, etc."></textarea>
            </div>

            <!-- Summary & Submit -->
            <div class="bg-gradient-to-r from-primary-500 to-primary-600 rounded-xl shadow-lg p-6 text-white">
                <h3 class="text-lg font-semibold mb-4">Reservation Summary</h3>
                <div class="space-y-2 mb-6">
                    <div class="flex justify-between">
                        <span class="text-primary-100">Date:</span>
                        <span class="font-semibold" x-text="reservationDate || 'Not selected'"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-primary-100">Time:</span>
                        <span class="font-semibold" x-text="formatTime(reservationTime) || 'Not selected'"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-primary-100">Guests:</span>
                        <span class="font-semibold" x-text="guests + ' ' + (guests === 1 ? 'Guest' : 'Guests')"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-primary-100">Table:</span>
                        <span class="font-semibold" x-text="selectedTable ? 'Table #' + selectedTable : 'Not selected'"></span>
                    </div>
                </div>

                <button type="submit" 
                        class="w-full bg-white text-primary-600 font-semibold py-4 rounded-xl hover:bg-gray-50 transition-colors shadow-lg">
                    Confirm Reservation
                </button>
            </div>

            <div class="text-center text-sm text-gray-600">
                <p>By booking, you agree to our cancellation policy. You can cancel or modify your reservation up to 2 hours before your scheduled time.</p>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
function reservationForm() {
    return {
        reservationDate: '',
        reservationTime: '',
        guests: 2,
        selectedTable: null,

        formatTime(time) {
            if (!time) return '';
            const [hours, minutes] = time.split(':');
            const h = parseInt(hours);
            const period = h >= 12 ? 'PM' : 'AM';
            const displayHour = h > 12 ? h - 12 : h;
            return `${displayHour}:${minutes} ${period}`;
        }
    }
}
</script>
@endpush
@endsection