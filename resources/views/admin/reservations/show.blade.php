@extends('admin.layouts.app')

@section('page-title', 'Reservation Details')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Reservation #{{ $reservation->reservation_number }}</h2>
        <p class="page-subtitle">Booked on {{ $reservation->created_at->format('F d, Y \a\t g:i A') }}</p>
    </div>
    <div style="display: flex; gap: 0.75rem;">
        <a href="{{ route('admin.reservations.edit', $reservation) }}" class="btn btn-secondary">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            Edit Reservation
        </a>
        <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Reservations
        </a>
    </div>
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
        grid-template-columns: 2fr 1fr;
        gap: 1.5rem;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        font-size: 0.875rem;
        font-weight: 600;
        text-transform: capitalize;
    }

    .status-pending { background: #fef3c7; color: #92400e; }
    .status-confirmed { background: #d1fae5; color: #065f46; }
    .status-completed { background: #dbeafe; color: #1e40af; }
    .status-cancelled { background: #fee2e2; color: #991b1b; }
    .status-no_show { background: #f3f4f6; color: #374151; }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }

    .detail-card {
        background: var(--color-bg);
        padding: 1.5rem;
        border-radius: 12px;
        border: 1px solid var(--color-border);
    }

    .detail-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: rgba(255, 107, 53, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        color: var(--color-accent);
    }

    .detail-label {
        font-size: 0.75rem;
        color: var(--color-text-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.5rem;
    }

    .detail-value {
        font-weight: 600;
        color: var(--color-text);
        font-size: 1.25rem;
    }

    .info-section {
        display: flex;
        align-items: start;
        gap: 1rem;
        padding: 1rem 0;
        border-bottom: 1px solid var(--color-border);
    }

    .info-section:last-child {
        border-bottom: none;
    }

    .info-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        background: var(--color-surface);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: var(--color-text-muted);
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

    @media print {
        .no-print {
            display: none !important;
        }
    }
</style>

<div class="reservation-container">
    <!-- Left Column -->
    <div>
        <!-- Reservation Details -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Reservation Details</h3>
            </div>
            <div class="card-body">
                <div class="detail-grid">
                    <!-- Date -->
                    <div class="detail-card">
                        <div class="detail-icon">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="detail-label">Date</div>
                        <div class="detail-value">{{ $reservation->reservation_date->format('M d, Y') }}</div>
                        <div style="font-size: 0.875rem; color: var(--color-text-muted); margin-top: 0.25rem;">
                            {{ $reservation->reservation_date->format('l') }}
                        </div>
                    </div>

                    <!-- Time -->
                    <div class="detail-card">
                        <div class="detail-icon">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="detail-label">Time</div>
                        <div class="detail-value">{{ \Carbon\Carbon::parse($reservation->reservation_time)->format('g:i A') }}</div>
                    </div>

                    <!-- Guests -->
                    <div class="detail-card">
                        <div class="detail-icon">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <div class="detail-label">Party Size</div>
                        <div class="detail-value">{{ $reservation->number_of_guests }}</div>
                        <div style="font-size: 0.875rem; color: var(--color-text-muted); margin-top: 0.25rem;">
                            {{ $reservation->number_of_guests === 1 ? 'Guest' : 'Guests' }}
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="detail-card">
                        <div class="detail-icon">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="detail-label">Table</div>
                        <div class="detail-value">#{{ $reservation->restaurantTable?->table_number??'N/A' }}</div>
                        <div style="font-size: 0.875rem; color: var(--color-text-muted); margin-top: 0.25rem; text-transform: capitalize;">
                            {{ str_replace('_', ' ', $reservation->restaurantTable?->location??'N/A') }} • {{ $reservation->restaurantTable?->seating_capacity??'N/A' }} seats
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer Information -->
        <div class="card" style="margin-top: 1.5rem;">
            <div class="card-header">
                <h3 class="card-title">Customer Information</h3>
            </div>
            <div class="card-body">
                <div class="info-section">
                    <div class="info-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div style="flex: 1;">
                        <div class="detail-label">Full Name</div>
                        <div style="font-weight: 600; font-size: 1.125rem;">{{ $reservation->customer_name }}</div>
                    </div>
                </div>

                <div class="info-section">
                    <div class="info-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                    </div>
                    <div style="flex: 1;">
                        <div class="detail-label">Phone Number</div>
                        <div style="font-weight: 600; font-size: 1.125rem;">{{ $reservation->customer_phone }}</div>
                    </div>
                </div>

                @if($reservation->customer_email)
                <div class="info-section">
                    <div class="info-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div style="flex: 1;">
                        <div class="detail-label">Email Address</div>
                        <div style="font-weight: 600; font-size: 1.125rem;">{{ $reservation->customer_email }}</div>
                    </div>
                </div>
                @endif

                @if($reservation->user)
                <div class="info-section">
                    <div class="info-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div style="flex: 1;">
                        <div class="detail-label">User Account</div>
                        <div style="font-weight: 600;">{{ $reservation->user->email }}</div>
                        <div style="font-size: 0.875rem; color: var(--color-text-muted); margin-top: 0.25rem;">
                            Registered User #{{ $reservation->user->id }}
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Special Requests -->
        @if($reservation->special_requests)
        <div class="card" style="margin-top: 1.5rem;">
            <div class="card-header">
                <h3 class="card-title">Special Requests</h3>
            </div>
            <div class="card-body">
                <p style="line-height: 1.6;">{{ $reservation->special_requests }}</p>
            </div>
        </div>
        @endif

        <!-- Admin Notes -->
        @if($reservation->notes)
        <div class="card" style="margin-top: 1.5rem;">
            <div class="card-header">
                <h3 class="card-title">Admin Notes</h3>
            </div>
            <div class="card-body">
                <p style="line-height: 1.6;">{{ $reservation->notes }}</p>
            </div>
        </div>
        @endif

        <!-- Cancellation Info -->
        @if($reservation->status === 'cancelled')
        <div class="card" style="margin-top: 1.5rem; border-left: 4px solid var(--color-danger);">
            <div class="card-header" style="background: rgba(239, 68, 68, 0.1);">
                <h3 class="card-title" style="color: var(--color-danger);">Cancellation Details</h3>
            </div>
            <div class="card-body">
                @if($reservation->cancelled_at)
                <p style="margin-bottom: 0.5rem;"><strong>Cancelled At:</strong> {{ $reservation->cancelled_at->format('F d, Y \a\t g:i A') }}</p>
                @endif
                @if($reservation->cancellation_reason)
                <p><strong>Reason:</strong> {{ $reservation->cancellation_reason }}</p>
                @endif
            </div>
        </div>
        @endif
    </div>

    <!-- Right Column -->
    <div>
        <!-- Status Card -->
        <div class="card" style="position: sticky; top: 24px;">
            <div class="card-header">
                <h3 class="card-title">Status & Actions</h3>
            </div>
            <div class="card-body">
                <div style="margin-bottom: 1.5rem;">
                    <div class="detail-label">Current Status</div>
                    <span class="status-badge status-{{ $reservation->status }}">
                        {{ ucfirst(str_replace('_', ' ', $reservation->status)) }}
                    </span>
                </div>

                @if($reservation->confirmed_at)
                <div style="margin-bottom: 1.5rem;">
                    <div class="detail-label">Confirmed At</div>
                    <p style="font-weight: 600;">{{ $reservation->confirmed_at->format('M d, Y g:i A') }}</p>
                </div>
                @endif

                <div class="no-print" style="display: flex; flex-direction: column; gap: 0.75rem; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--color-border);">
                    @if($reservation->status === 'pending')
                    <form action="{{ route('admin.reservations.confirm', $reservation) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="confirmed">
                        <button type="submit" class="btn btn-success" style="width: 100%;">Confirm Reservation</button>
                    </form>
                    @endif

                    @if(in_array($reservation->status, ['pending', 'confirmed']))
                    <form action="{{ route('admin.reservations.complete', $reservation) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="completed">
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Mark as Completed</button>
                    </form>

                    <form action="{{ route('admin.reservations.no-show', $reservation) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="no_show">
                        <button type="submit" class="btn btn-warning" style="width: 100%;">Mark as No Show</button>
                    </form>
                    @endif

                    <button onclick="window.print()" class="btn btn-secondary" style="width: 100%;">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        Print Reservation
                    </button>
                </div>
            </div>
        </div>

        <!-- Activity Timeline -->
        @if(isset($reservation->activity_log) && $reservation->activity_log)
        <div class="card no-print" style="margin-top: 1.5rem;">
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

@endsection