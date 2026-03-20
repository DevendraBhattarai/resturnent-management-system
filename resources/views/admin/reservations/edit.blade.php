@extends('admin.layouts.app')

@section('page-title', 'Edit Reservation')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Edit Reservation #{{ $reservation->reservation_number }}</h2>
        <p class="page-subtitle">Update reservation details</p>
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

    .reservation-edit-container {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 1.5rem;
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

    .status-cards {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }

    .status-card {
        padding: 1.5rem;
        background: var(--color-bg);
        border: 2px solid var(--color-border);
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s;
        text-align: center;
    }

    .status-card:hover {
        border-color: var(--color-accent);
        background: var(--color-surface-hover);
    }

    .status-card.selected {
        border-color: var(--color-accent);
        background: rgba(255, 107, 53, 0.1);
    }

    .status-card.pending { border-left: 4px solid #f59e0b; }
    .status-card.confirmed { border-left: 4px solid #10b981; }
    .status-card.completed { border-left: 4px solid #3b82f6; }
    .status-card.cancelled { border-left: 4px solid #ef4444; }
    .status-card.no_show { border-left: 4px solid #6b7280; }

    .status-icon {
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .status-label {
        font-weight: 600;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .status-description {
        font-size: 0.75rem;
        color: var(--color-text-muted);
        margin-top: 0.25rem;
    }

    .info-card {
        background: var(--color-bg);
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 1rem;
        border: 1px solid var(--color-border);
    }

    .info-label {
        font-size: 0.75rem;
        color: var(--color-text-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.5rem;
    }

    .info-value {
        font-weight: 600;
        color: var(--color-text);
        font-size: 1.125rem;
    }

    .table-selector {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
    }

    .table-option {
        padding: 1.25rem;
        background: var(--color-bg);
        border: 2px solid var(--color-border);
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s;
        text-align: center;
    }

    .table-option:hover {
        border-color: var(--color-accent);
    }

    .table-option.selected {
        border-color: var(--color-accent);
        background: rgba(255, 107, 53, 0.1);
    }

    .table-number {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--color-accent);
        margin-bottom: 0.5rem;
    }

    .table-info {
        font-size: 0.75rem;
        color: var(--color-text-muted);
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
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--color-accent);
        line-height: 1;
    }

    .guest-label {
        font-size: 0.875rem;
        color: var(--color-text-muted);
        margin-top: 0.5rem;
    }

    .timeline {
        position: relative;
        padding-left: 2rem;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 0.5rem;
        top: 0;
        bottom: 0;
        width: 2px;
        background: var(--color-border);
    }

    .timeline-item {
        position: relative;
        margin-bottom: 1.5rem;
    }

    .timeline-dot {
        position: absolute;
        left: -1.75rem;
        top: 0.25rem;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: var(--color-accent);
    }

    .timeline-content {
        background: var(--color-bg);
        padding: 1rem;
        border-radius: 8px;
        border-left: 3px solid var(--color-accent);
    }

    .timeline-time {
        font-size: 0.75rem;
        color: var(--color-text-muted);
        margin-top: 0.25rem;
    }

    .action-buttons {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .error-message {
        color: var(--color-danger);
        font-size: 0.875rem;
        margin-top: 0.5rem;
    }

    .warning-box {
        background: rgba(245, 158, 11, 0.1);
        border: 1px solid rgba(245, 158, 11, 0.2);
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 1.5rem;
        display: flex;
        gap: 0.75rem;
    }

    .warning-box svg {
        flex-shrink: 0;
        color: var(--color-warning);
    }

    @media (max-width: 1024px) {
        .reservation-edit-container {
            grid-template-columns: 1fr;
        }

        .table-selector {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<form action="{{ route('admin.reservations.update', $reservation) }}" method="POST" x-data="reservationEditForm()">
    @csrf
    @method('PUT')

    <div class="reservation-edit-container">
        <!-- Left Column: Details -->
        <div>
            <!-- Customer Information -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Customer Information</h3>
                </div>
                <div class="card-body">
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Customer Name *</label>
                            <input type="text" name="customer_name" class="form-input" value="{{ old('customer_name', $reservation->customer_name) }}" required>
                            @error('customer_name')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Phone Number *</label>
                            <input type="tel" name="customer_phone" class="form-input" value="{{ old('customer_phone', $reservation->customer_phone) }}" required>
                            @error('customer_phone')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group full-width">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="customer_email" class="form-input" value="{{ old('customer_email', $reservation->customer_email) }}">
                            @error('customer_email')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reservation Details -->
            <div class="card" style="margin-top: 1.5rem;">
                <div class="card-header">
                    <h3 class="card-title">Reservation Details</h3>
                </div>
                <div class="card-body">
                    @if($reservation->status === 'confirmed' || $reservation->status === 'pending')
                        <div class="warning-box">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            <div style="font-size: 0.875rem;">
                                <strong>Note:</strong> Changing the date, time, or table may affect availability. Please verify before saving.
                            </div>
                        </div>
                    @endif

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Reservation Date *</label>
                            <input type="date" 
                                   name="reservation_date" 
                                   class="form-input" 
                                   value="{{ old('reservation_date', $reservation->reservation_date->format('Y-m-d')) }}" 
                                   min="{{ now()->format('Y-m-d') }}"
                                   required>
                            @error('reservation_date')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Reservation Time *</label>
                            <input type="time" 
                                   name="reservation_time" 
                                   class="form-input" 
                                   value="{{ old('reservation_time', \Carbon\Carbon::parse($reservation->reservation_time)->format('H:i')) }}" 
                                   required>
                            @error('reservation_time')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Number of Guests -->
                        <div class="form-group full-width">
                            <label class="form-label">Number of Guests *</label>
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

                        <!-- Table Selection -->
                        <div class="form-group full-width">
                            <label class="form-label">Select Table *</label>
                            <div class="table-selector">
                                @foreach($tables as $table)
                                <label class="table-option" :class="{ 'selected': selectedTable === {{ $table->id }} }">
                                    <input type="radio" 
                                           name="restaurant_table_id" 
                                           value="{{ $table->id }}" 
                                           style="display: none;" 
                                           x-model="selectedTable"
                                           {{ old('restaurant_table_id', $reservation->restaurant_table_id) == $table->id ? 'checked' : '' }}>
                                    <div class="table-number">#{{ $table->table_number }}</div>
                                    <div class="table-info">
                                        {{ $table->seating_capacity }} seats • {{ $table->location_label }}
                                    </div>
                                </label>
                                @endforeach
                            </div>
                            @error('restaurant_table_id')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Special Requests -->
            <div class="card" style="margin-top: 1.5rem;">
                <div class="card-header">
                    <h3 class="card-title">Special Requests & Notes</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Special Requests</label>
                        <textarea name="special_requests" class="form-textarea" rows="3">{{ old('special_requests', $reservation->special_requests) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Admin Notes (Internal Only)</label>
                        <textarea name="notes" class="form-textarea" rows="3">{{ old('notes', $reservation->notes) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Cancellation (if applicable) -->
            @if($reservation->status === 'cancelled')
            <div class="card" style="margin-top: 1.5rem;">
                <div class="card-header">
                    <h3 class="card-title">Cancellation Details</h3>
                </div>
                <div class="card-body">
                    <div class="info-card">
                        <div class="info-label">Cancelled At</div>
                        <div class="info-value">{{ $reservation->cancelled_at ? $reservation->cancelled_at->format('M d, Y g:i A') : 'N/A' }}</div>
                    </div>

                    @if($reservation->cancellation_reason)
                    <div class="info-card">
                        <div class="info-label">Cancellation Reason</div>
                        <div class="info-value" style="font-size: 0.875rem;">{{ $reservation->cancellation_reason }}</div>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>

        <!-- Right Column: Status & Summary -->
        <div>
            <!-- Reservation Info -->
            <div class="card" style="position: sticky; top: 24px;">
                <div class="card-header">
                    <h3 class="card-title">Reservation Summary</h3>
                </div>
                <div class="card-body">
                    <div class="info-card">
                        <div class="info-label">Reservation Number</div>
                        <div class="info-value">#{{ $reservation->reservation_number }}</div>
                    </div>

                    <div class="info-card">
                        <div class="info-label">Created</div>
                        <div class="info-value" style="font-size: 0.875rem;">{{ $reservation->created_at->format('M d, Y g:i A') }}</div>
                    </div>

                    @if($reservation->confirmed_at)
                    <div class="info-card">
                        <div class="info-label">Confirmed At</div>
                        <div class="info-value" style="font-size: 0.875rem;">{{ $reservation->confirmed_at->format('M d, Y g:i A') }}</div>
                    </div>
                    @endif

                    <!-- Status Selection -->
                    <div class="section-divider">
                        <h3 class="section-title">Update Status</h3>
                    </div>

                    <div class="status-cards">
                        <label class="status-card pending" :class="{ 'selected': reservationStatus === 'pending' }">
                            <input type="radio" name="status" value="pending" style="display: none;" x-model="reservationStatus">
                            <div class="status-icon">⏳</div>
                            <div class="status-label">Pending</div>
                            <div class="status-description">Awaiting confirmation</div>
                        </label>

                        <label class="status-card confirmed" :class="{ 'selected': reservationStatus === 'confirmed' }">
                            <input type="radio" name="status" value="confirmed" style="display: none;" x-model="reservationStatus">
                            <div class="status-icon">✓</div>
                            <div class="status-label">Confirmed</div>
                            <div class="status-description">Reservation confirmed</div>
                        </label>

                        <label class="status-card completed" :class="{ 'selected': reservationStatus === 'completed' }">
                            <input type="radio" name="status" value="completed" style="display: none;" x-model="reservationStatus">
                            <div class="status-icon">🎉</div>
                            <div class="status-label">Completed</div>
                            <div class="status-description">Customer arrived</div>
                        </label>

                        <label class="status-card cancelled" :class="{ 'selected': reservationStatus === 'cancelled' }">
                            <input type="radio" name="status" value="cancelled" style="display: none;" x-model="reservationStatus">
                            <div class="status-icon">✕</div>
                            <div class="status-label">Cancelled</div>
                            <div class="status-description">Reservation cancelled</div>
                        </label>

                        <label class="status-card no_show" :class="{ 'selected': reservationStatus === 'no_show' }">
                            <input type="radio" name="status" value="no_show" style="display: none;" x-model="reservationStatus">
                            <div class="status-icon">👻</div>
                            <div class="status-label">No Show</div>
                            <div class="status-description">Customer didn't arrive</div>
                        </label>
                    </div>

                    <!-- Cancellation Reason (conditional) -->
                    <div class="form-group" style="margin-top: 1.5rem;" x-show="reservationStatus === 'cancelled'">
                        <label class="form-label">Cancellation Reason</label>
                        <textarea name="cancellation_reason" class="form-textarea" rows="2">{{ old('cancellation_reason', $reservation->cancellation_reason) }}</textarea>
                    </div>

                    <!-- Action Buttons -->
                    <div class="action-buttons" style="margin-top: 2rem;">
                        <button type="submit" class="btn btn-primary" style="flex: 1;">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Update Reservation
                        </button>
                    </div>

                    <div class="action-buttons">
                        <a href="{{ route('admin.reservations.show', $reservation) }}" class="btn btn-secondary" style="flex: 1;">
                            View Details
                        </a>
                        <button type="button" onclick="printReservation()" class="btn btn-secondary" style="flex: 1;">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                            </svg>
                            Print
                        </button>
                    </div>
                </div>
            </div>

            <!-- Activity Timeline -->
            @if($reservation->activity_log)
            <div class="card" style="margin-top: 1.5rem;">
                <div class="card-header">
                    <h3 class="card-title">Activity Timeline</h3>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @foreach(json_decode($reservation->activity_log, true) as $activity)
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <div style="font-weight: 600;">{{ $activity['action'] }}</div>
                                <div class="timeline-time">{{ $activity['timestamp'] }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</form>

@push('scripts')
<script>
function reservationEditForm() {
    return {
        numberOfGuests: {{ old('number_of_guests', $reservation->number_of_guests) }},
        selectedTable: {{ old('restaurant_table_id', $reservation->restaurant_table_id) }},
        reservationStatus: '{{ old('status', $reservation->status) }}',

        incrementGuests() {
            if (this.numberOfGuests < 20) {
                this.numberOfGuests++;
            }
        },

        decrementGuests() {
            if (this.numberOfGuests > 1) {
                this.numberOfGuests--;
            }
        }
    }
}

function printReservation() {
    window.print();
}
</script>
@endpush

@endsection