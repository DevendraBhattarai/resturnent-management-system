@extends('admin.layouts.app')

@section('page-title', 'Create Reservation')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Create New Reservation</h2>
        <p class="page-subtitle">Book a table for a customer</p>
    </div>
    <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back to Reservations
    </a>
</div>

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .page-subtitle {
        color: var(--color-text-muted);
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }

    .reservation-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        max-width: 1400px;
    }

    .section-divider {
        margin: 1.5rem 0;
        padding: 1rem 0;
        border-bottom: 2px solid var(--color-border);
    }

    .section-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--color-text);
        margin-bottom: 0.5rem;
    }

    .section-description {
        font-size: 0.875rem;
        color: var(--color-text-muted);
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }

    .form-grid .full-width {
        grid-column: 1 / -1;
    }

    .date-time-picker {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    .calendar-container {
        background: var(--color-bg);
        border-radius: 12px;
        padding: 1.5rem;
        border: 1px solid var(--color-border);
    }

    .calendar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .calendar-nav {
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: 6px;
        padding: 0.5rem;
        cursor: pointer;
        transition: all 0.2s;
    }

    .calendar-nav:hover {
        border-color: var(--color-accent);
        background: var(--color-surface-hover);
    }

    .calendar-month {
        font-weight: 600;
        font-size: 1.125rem;
    }

    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 0.5rem;
    }

    .calendar-day-label {
        text-align: center;
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--color-text-muted);
        text-transform: uppercase;
        padding: 0.5rem;
    }

    .calendar-day {
        aspect-ratio: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
        font-weight: 500;
    }

    .calendar-day:hover {
        background: var(--color-surface-hover);
    }

    .calendar-day.disabled {
        color: var(--color-text-muted);
        opacity: 0.3;
        cursor: not-allowed;
    }

    .calendar-day.disabled:hover {
        background: transparent;
    }

    .calendar-day.selected {
        background: var(--color-accent);
        color: white;
    }

    .calendar-day.today {
        border: 2px solid var(--color-accent);
    }

    .time-slots-container {
        background: var(--color-bg);
        border-radius: 12px;
        padding: 1.5rem;
        border: 1px solid var(--color-border);
    }

    .time-slots-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.75rem;
        max-height: 400px;
        overflow-y: auto;
    }

    .time-slot {
        padding: 1rem;
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
        text-align: center;
        font-weight: 600;
    }

    .time-slot:hover {
        border-color: var(--color-accent);
        background: var(--color-surface-hover);
    }

    .time-slot.selected {
        background: var(--color-accent);
        border-color: var(--color-accent);
        color: white;
    }

    .time-slot.unavailable {
        opacity: 0.3;
        cursor: not-allowed;
        background: var(--color-bg);
    }

    .time-slot.unavailable:hover {
        border-color: var(--color-border);
        background: var(--color-bg);
    }

    .guest-counter {
        display: flex;
        align-items: center;
        gap: 1rem;
        background: var(--color-bg);
        border-radius: 12px;
        padding: 1.5rem;
        border: 1px solid var(--color-border);
    }

    .guest-btn {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
    }

    .guest-btn:hover {
        border-color: var(--color-accent);
        background: var(--color-surface-hover);
    }

    .guest-display {
        flex: 1;
        text-align: center;
    }

    .guest-count {
        font-size: 3rem;
        font-weight: 700;
        color: var(--color-accent);
        line-height: 1;
    }

    .guest-label {
        font-size: 0.875rem;
        color: var(--color-text-muted);
        margin-top: 0.5rem;
    }

    .table-selector {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 1rem;
    }

    .table-card {
        background: var(--color-surface);
        border: 2px solid var(--color-border);
        border-radius: 12px;
        padding: 1.5rem;
        cursor: pointer;
        transition: all 0.3s;
        text-align: center;
    }

    .table-card:hover {
        border-color: var(--color-accent);
        transform: translateY(-2px);
    }

    .table-card.selected {
        border-color: var(--color-accent);
        background: rgba(255, 107, 53, 0.1);
    }

    .table-card.unavailable {
        opacity: 0.4;
        cursor: not-allowed;
    }

    .table-card.unavailable:hover {
        transform: none;
        border-color: var(--color-border);
    }

    .table-number {
        font-size: 2rem;
        font-weight: 700;
        color: var(--color-accent);
        margin-bottom: 0.5rem;
    }

    .table-capacity {
        font-size: 0.875rem;
        color: var(--color-text-muted);
        margin-bottom: 0.25rem;
    }

    .table-location {
        font-size: 0.75rem;
        color: var(--color-text-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .reservation-summary {
        background: var(--color-bg);
        border-radius: 12px;
        padding: 1.5rem;
        border: 1px solid var(--color-border);
        position: sticky;
        top: 24px;
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        padding: 1rem 0;
        border-bottom: 1px solid var(--color-border);
    }

    .summary-item:last-child {
        border-bottom: none;
    }

    .summary-label {
        color: var(--color-text-muted);
        font-size: 0.875rem;
    }

    .summary-value {
        font-weight: 600;
        color: var(--color-text);
    }

    .error-message {
        color: var(--color-danger);
        font-size: 0.875rem;
        margin-top: 0.5rem;
    }

    .info-box {
        background: rgba(59, 130, 246, 0.1);
        border: 1px solid rgba(59, 130, 246, 0.2);
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 1.5rem;
        display: flex;
        gap: 0.75rem;
    }

    .info-box svg {
        flex-shrink: 0;
        color: #3b82f6;
    }

    @media (max-width: 1024px) {
        .reservation-container {
            grid-template-columns: 1fr;
        }

        .time-slots-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<form action="{{ route('admin.reservations.store') }}" method="POST" x-data="reservationForm()">
    @csrf

    <div class="reservation-container">
        <!-- Left Column: Customer & Details -->
        <div>
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Customer Information</h3>
                </div>
                <div class="card-body">
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Customer Name *</label>
                            <input type="text" name="customer_name" class="form-input" value="{{ old('customer_name') }}" required x-model="customerName">
                            @error('customer_name')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Phone Number *</label>
                            <input type="tel" name="customer_phone" class="form-input" value="{{ old('customer_phone') }}" required x-model="customerPhone">
                            @error('customer_phone')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group full-width">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="customer_email" class="form-input" value="{{ old('customer_email') }}" x-model="customerEmail">
                            @error('customer_email')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Date & Time Selection -->
            <div class="card" style="margin-top: 1.5rem;">
                <div class="card-header">
                    <h3 class="card-title">Select Date & Time</h3>
                </div>
                <div class="card-body">
                    <div class="info-box">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        <div style="font-size: 0.875rem;">
                            <strong>Reservation Policy:</strong> Bookings available from 11:00 AM to 10:00 PM. Please arrive within 15 minutes of your reservation time.
                        </div>
                    </div>

                    <!-- Date Picker -->
                    <div class="calendar-container">
                        <div class="calendar-header">
                            <button type="button" class="calendar-nav" @click="previousMonth()">
                                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                </svg>
                            </button>
                            <div class="calendar-month" x-text="currentMonthYear"></div>
                            <button type="button" class="calendar-nav" @click="nextMonth()">
                                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                        </div>

                        <div class="calendar-grid">
                            <div class="calendar-day-label">Sun</div>
                            <div class="calendar-day-label">Mon</div>
                            <div class="calendar-day-label">Tue</div>
                            <div class="calendar-day-label">Wed</div>
                            <div class="calendar-day-label">Thu</div>
                            <div class="calendar-day-label">Fri</div>
                            <div class="calendar-day-label">Sat</div>

                            <template x-for="day in calendarDays" :key="day.date">
                                <div class="calendar-day"
                                     :class="{
                                         'disabled': day.disabled,
                                         'selected': selectedDate === day.date,
                                         'today': day.isToday
                                     }"
                                     @click="!day.disabled && selectDate(day.date)"
                                     x-text="day.day">
                                </div>
                            </template>
                        </div>
                    </div>

                    <input type="hidden" name="reservation_date" :value="selectedDate">

                    <!-- Time Slots -->
                    <div class="time-slots-container" style="margin-top: 1.5rem;">
                        <h4 style="margin-bottom: 1rem; font-weight: 600;">Select Time</h4>
                        <div class="time-slots-grid">
                            <template x-for="slot in timeSlots" :key="slot.time">
                                <div class="time-slot"
                                     :class="{
                                         'selected': selectedTime === slot.time,
                                         'unavailable': slot.unavailable
                                     }"
                                     @click="!slot.unavailable && selectTime(slot.time)"
                                     x-text="slot.display">
                                </div>
                            </template>
                        </div>
                    </div>

                    <input type="hidden" name="reservation_time" :value="selectedTime">
                </div>
            </div>

            <!-- Number of Guests -->
            <div class="card" style="margin-top: 1.5rem;">
                <div class="card-header">
                    <h3 class="card-title">Number of Guests</h3>
                </div>
                <div class="card-body">
                    <div class="guest-counter">
                        <button type="button" class="guest-btn" @click="decrementGuests()">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                            </svg>
                        </button>

                        <div class="guest-display">
                            <div class="guest-count" x-text="numberOfGuests"></div>
                            <div class="guest-label" x-text="numberOfGuests === 1 ? 'Guest' : 'Guests'"></div>
                        </div>

                        <button type="button" class="guest-btn" @click="incrementGuests()">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </button>
                    </div>
                    <input type="hidden" name="number_of_guests" :value="numberOfGuests">
                </div>
            </div>

            <!-- Table Selection -->
            <div class="card" style="margin-top: 1.5rem;">
                <div class="card-header">
                    <h3 class="card-title">Select Table</h3>
                </div>
                <div class="card-body">
                    <div class="table-selector">
                        @foreach($tables as $table)
                        <label class="table-card" 
                               :class="{ 
                                   'selected': selectedTable === {{ $table->id }},
                                   'unavailable': {{ $table->seating_capacity }} < numberOfGuests
                               }">
                            <input type="radio" name="restaurant_table_id" value="{{ $table->id }}" style="display: none;" x-model="selectedTable">
                            <div class="table-number">#{{ $table->table_number }}</div>
                            <div class="table-capacity">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: inline; vertical-align: middle;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                {{ $table->seating_capacity }} seats
                            </div>
                            <div class="table-location">{{ $table->location_label }}</div>
                        </label>
                        @endforeach
                    </div>
                    @error('restaurant_table_id')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Special Requests -->
            <div class="card" style="margin-top: 1.5rem;">
                <div class="card-header">
                    <h3 class="card-title">Special Requests (Optional)</h3>
                </div>
                <div class="card-body">
                    <textarea name="special_requests" class="form-textarea" rows="4" placeholder="Any dietary requirements, special occasions, or seating preferences...">{{ old('special_requests') }}</textarea>
                    @error('special_requests')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Right Column: Summary & Actions -->
        <div>
            <div class="card" style="position: sticky; top: 24px;">
                <div class="card-header">
                    <h3 class="card-title">Reservation Summary</h3>
                </div>
                <div class="card-body">
                    <div class="reservation-summary">
                        <div class="summary-item">
                            <span class="summary-label">Customer</span>
                            <span class="summary-value" x-text="customerName || 'Not set'"></span>
                        </div>

                        <div class="summary-item">
                            <span class="summary-label">Phone</span>
                            <span class="summary-value" x-text="customerPhone || 'Not set'"></span>
                        </div>

                        <div class="summary-item">
                            <span class="summary-label">Date</span>
                            <span class="summary-value" x-text="selectedDate ? formatDate(selectedDate) : 'Not selected'"></span>
                        </div>

                        <div class="summary-item">
                            <span class="summary-label">Time</span>
                            <span class="summary-value" x-text="selectedTime ? formatTime(selectedTime) : 'Not selected'"></span>
                        </div>

                        <div class="summary-item">
                            <span class="summary-label">Guests</span>
                            <span class="summary-value" x-text="numberOfGuests + ' ' + (numberOfGuests === 1 ? 'Guest' : 'Guests')"></span>
                        </div>

                        <div class="summary-item">
                            <span class="summary-label">Table</span>
                            <span class="summary-value" x-text="selectedTable ? 'Table #' + selectedTable : 'Not selected'"></span>
                        </div>

                        <div class="summary-item">
                            <span class="summary-label">Status</span>
                            <span class="summary-value">
                                <select name="status" class="form-select" style="padding: 0.5rem; font-size: 0.875rem;">
                                    <option value="pending">Pending</option>
                                    <option value="confirmed" selected>Confirmed</option>
                                </select>
                            </span>
                        </div>
                    </div>

                    <button type="submit" 
                            class="btn btn-primary" 
                            style="width: 100%; margin-top: 1.5rem;"
                            :disabled="!isFormValid">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Create Reservation
                    </button>

                    <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary" style="width: 100%; margin-top: 0.75rem;">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
function reservationForm() {
    return {
        customerName: '',
        customerPhone: '',
        customerEmail: '',
        selectedDate: null,
        selectedTime: null,
        numberOfGuests: 2,
        selectedTable: null,
        currentMonth: new Date().getMonth(),
        currentYear: new Date().getFullYear(),

        get currentMonthYear() {
            const months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
            return `${months[this.currentMonth]} ${this.currentYear}`;
        },

        get calendarDays() {
            const firstDay = new Date(this.currentYear, this.currentMonth, 1).getDay();
            const daysInMonth = new Date(this.currentYear, this.currentMonth + 1, 0).getDate();
            const today = new Date();
            const days = [];

            // Previous month days
            for (let i = 0; i < firstDay; i++) {
                days.push({ day: '', date: null, disabled: true });
            }

            // Current month days
            for (let i = 1; i <= daysInMonth; i++) {
                const date = new Date(this.currentYear, this.currentMonth, i);
                const dateStr = date.toISOString().split('T')[0];
                const isPast = date < new Date(today.getFullYear(), today.getMonth(), today.getDate());
                
                days.push({
                    day: i,
                    date: dateStr,
                    disabled: isPast,
                    isToday: date.toDateString() === today.toDateString()
                });
            }

            return days;
        },

        get timeSlots() {
            const slots = [];
            for (let hour = 11; hour <= 22; hour++) {
                for (let min = 0; min < 60; min += 30) {
                    const time = `${String(hour).padStart(2, '0')}:${String(min).padStart(2, '0')}`;
                    const displayHour = hour > 12 ? hour - 12 : hour;
                    const period = hour >= 12 ? 'PM' : 'AM';
                    
                    slots.push({
                        time: time,
                        display: `${displayHour}:${String(min).padStart(2, '0')} ${period}`,
                        unavailable: false // Check availability via AJAX in production
                    });
                }
            }
            return slots;
        },

        get isFormValid() {
            return this.customerName && 
                   this.customerPhone && 
                   this.selectedDate && 
                   this.selectedTime && 
                   this.selectedTable;
        },

        previousMonth() {
            if (this.currentMonth === 0) {
                this.currentMonth = 11;
                this.currentYear--;
            } else {
                this.currentMonth--;
            }
        },

        nextMonth() {
            if (this.currentMonth === 11) {
                this.currentMonth = 0;
                this.currentYear++;
            } else {
                this.currentMonth++;
            }
        },

        selectDate(date) {
            this.selectedDate = date;
            this.selectedTime = null; // Reset time when date changes
        },

        selectTime(time) {
            this.selectedTime = time;
        },

        incrementGuests() {
            if (this.numberOfGuests < 20) {
                this.numberOfGuests++;
            }
        },

        decrementGuests() {
            if (this.numberOfGuests > 1) {
                this.numberOfGuests--;
            }
        },

        formatDate(dateStr) {
            const date = new Date(dateStr);
            return date.toLocaleDateString('en-US', { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' });
        },

        formatTime(timeStr) {
            const [hour, min] = timeStr.split(':');
            const h = parseInt(hour);
            const period = h >= 12 ? 'PM' : 'AM';
            const displayHour = h > 12 ? h - 12 : h;
            return `${displayHour}:${min} ${period}`;
        }
    }
}
</script>
@endpush

@endsection