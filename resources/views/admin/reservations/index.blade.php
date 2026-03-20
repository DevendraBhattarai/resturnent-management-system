@extends('admin.layouts.app')

@section('page-title', 'Table Reservations')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Table Reservations</h2>
        <p class="page-subtitle">Manage table bookings</p>
    </div>
    <a href="{{ route('admin.reservations.create') }}" class="btn btn-primary">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        New Reservation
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

    .quick-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .quick-stat {
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: 12px;
        padding: 1.25rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .stat-info h4 {
        font-size: 0.75rem;
        color: var(--color-text-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.5rem;
    }

    .stat-info .value {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--color-text);
    }

    .stat-icon-circle {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .calendar-header {
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .date-selector {
        display: flex;
        gap: 1rem;
        align-items: center;
    }

    .date-btn {
        padding: 0.5rem 1rem;
        background: var(--color-bg);
        border: 1px solid var(--color-border);
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .date-btn:hover {
        border-color: var(--color-accent);
    }

    .date-btn.active {
        background: var(--color-accent);
        border-color: var(--color-accent);
        color: white;
    }

    .reservation-timeline {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .time-slot {
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: 12px;
        overflow: hidden;
    }

    .time-header {
        padding: 1rem 1.5rem;
        background: var(--color-bg);
        border-bottom: 1px solid var(--color-border);
        font-weight: 600;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .reservation-item {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--color-border);
        display: grid;
        grid-template-columns: auto 1fr auto auto;
        gap: 1.5rem;
        align-items: center;
        transition: all 0.2s;
    }

    .reservation-item:last-child {
        border-bottom: none;
    }

    .reservation-item:hover {
        background: var(--color-surface-hover);
    }

    .reservation-number {
        font-family: var(--font-mono);
        font-size: 0.875rem;
        color: var(--color-accent);
        font-weight: 600;
        min-width: 120px;
    }

    .reservation-details {
        flex: 1;
    }

    .customer-name {
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .reservation-meta {
        font-size: 0.875rem;
        color: var(--color-text-muted);
        display: flex;
        gap: 1.5rem;
        flex-wrap: wrap;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.375rem;
    }

    .meta-item svg {
        width: 14px;
        height: 14px;
    }

    .table-badge {
        padding: 0.5rem 1rem;
        background: var(--color-bg);
        border: 1px solid var(--color-border);
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.875rem;
    }

    .action-group {
        display: flex;
        gap: 0.5rem;
    }

    .action-btn {
        padding: 0.5rem 1rem;
        border: 1px solid var(--color-border);
        border-radius: 6px;
        background: var(--color-bg);
        color: var(--color-text);
        font-size: 0.75rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .action-btn:hover {
        border-color: var(--color-accent);
        background: var(--color-surface-hover);
    }

    .action-btn.confirm {
        background: var(--color-success);
        border-color: var(--color-success);
        color: white;
    }

    .action-btn.cancel {
        background: var(--color-danger);
        border-color: var(--color-danger);
        color: white;
    }
</style>

<!-- Quick Stats -->
<div class="quick-stats">
    <div class="quick-stat">
        <div class="stat-info">
            <h4>Today's Total</h4>
            <div class="value">{{ $stats['total_today'] ?? 0 }}</div>
        </div>
        <div class="stat-icon-circle" style="background: rgba(255, 107, 53, 0.1); color: var(--color-accent);">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>
    </div>

    <div class="quick-stat">
        <div class="stat-info">
            <h4>Pending</h4>
            <div class="value" style="color: var(--color-warning);">{{ $stats['pending_today'] ?? 0 }}</div>
        </div>
        <div class="stat-icon-circle" style="background: rgba(245, 158, 11, 0.1); color: var(--color-warning);">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
    </div>

    <div class="quick-stat">
        <div class="stat-info">
            <h4>Confirmed</h4>
            <div class="value" style="color: var(--color-success);">{{ $stats['confirmed_today'] ?? 0 }}</div>
        </div>
        <div class="stat-icon-circle" style="background: rgba(16, 185, 129, 0.1); color: var(--color-success);">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
    </div>
</div>

<!-- Calendar Header -->
<div class="calendar-header">
    <div class="date-selector">
        <button class="date-btn">← Previous</button>
        <div style="font-weight: 600; font-size: 1.125rem;">
            {{ now()->format('l, F j, Y') }}
        </div>
        <button class="date-btn">Next →</button>
    </div>
    <div>
        <a href="{{ route('admin.reservations.calendar') }}" class="btn btn-secondary">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            Calendar View
        </a>
    </div>
</div>

<!-- Reservations Timeline -->
<div class="reservation-timeline">
    @forelse($reservations->groupBy(function($item) {
        return \Carbon\Carbon::parse($item->reservation_time)->format('H:00');
    }) as $time => $timeReservations)
    <div class="time-slot">
        <div class="time-header">
            <span>{{ \Carbon\Carbon::parse($time)->format('g:00 A') }}</span>
            <span style="font-size: 0.875rem; color: var(--color-text-muted); font-weight: 500;">
                {{ $timeReservations->count() }} {{ Str::plural('reservation', $timeReservations->count()) }}
            </span>
        </div>

        @foreach($timeReservations as $reservation)
        <div class="reservation-item">
            <div class="reservation-number">#{{ $reservation->reservation_number }}</div>
            
            <div class="reservation-details">
                <div class="customer-name">{{ $reservation->customer_name }}</div>
                <div class="reservation-meta">
                    <div class="meta-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ \Carbon\Carbon::parse($reservation->reservation_time)->format('g:i A') }}
                    </div>
                    <div class="meta-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        {{ $reservation->number_of_guests }} guests
                    </div>
                    <div class="meta-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        {{ $reservation->customer_phone }}
                    </div>
                </div>
            </div>

            <div class="table-badge">
                Table #{{ $reservation->restaurantTable?->table_number ??'N/A' }}
            </div>

            <div style="display: flex; align-items: center; gap: 1rem;">
                <span class="badge badge-{{ $reservation->status == 'confirmed' ? 'success' : ($reservation->status == 'pending' ? 'warning' : 'danger') }}">
                    {{ ucfirst($reservation->status) }}
                </span>

                <div class="action-group">
                    @if($reservation->status === 'pending')
                        <form action="{{ route('admin.reservations.confirm', $reservation) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="action-btn confirm">Confirm</button>
                        </form>
                    @endif
                    
                    @if(in_array($reservation->status, ['pending', 'confirmed']))
                        <button class="action-btn" onclick="showCancelModal({{ $reservation->id }})">Cancel</button>
                    @endif
                    
                    <a href="{{ route('admin.reservations.show', $reservation) }}" class="action-btn">View</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @empty
    <div style="text-align: center; padding: 4rem 2rem;">
        <svg width="64" height="64" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin: 0 auto 1rem; opacity: 0.5;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <h3 style="color: var(--color-text-muted);">No reservations for this date</h3>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($reservations->hasPages())
<div style="margin-top: 2rem;">
    {{ $reservations->links() }}
</div>
@endif

@push('scripts')
<script>
function showCancelModal(reservationId) {
    const reason = prompt('Enter cancellation reason:');
    if (reason) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/reservations/${reservationId}/cancel`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]').content;
        
        const reasonInput = document.createElement('input');
        reasonInput.type = 'hidden';
        reasonInput.name = 'cancellation_reason';
        reasonInput.value = reason;
        
        form.appendChild(csrfToken);
        form.appendChild(reasonInput);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush

@endsection
