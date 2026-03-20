@extends('admin.layouts.app')

@section('page-title', 'Table Details')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Table #{{ $table->table_number }}</h2>
        @if($table->table_name)
        <p class="page-subtitle">{{ $table->table_name }}</p>
        @endif
    </div>
    <div style="display: flex; gap: 0.75rem;">
        <a href="{{ route('admin.tables.edit', $table) }}" class="btn btn-secondary">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            Edit Table
        </a>
        <a href="{{ route('admin.tables.index') }}" class="btn btn-secondary">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Tables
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

    .table-container {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 1.5rem;
    }

    .table-preview {
        width: 200px;
        height: 200px;
        margin: 0 auto 2rem;
        background: var(--color-surface);
        border: 4px solid var(--color-accent);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
        font-weight: 700;
        color: var(--color-accent);
        transition: all 0.3s;
    }

    .table-preview.circle { border-radius: 50%; }
    .table-preview.square { border-radius: 16px; }
    .table-preview.rectangle { 
        width: 280px; 
        height: 180px; 
        border-radius: 16px; 
    }
    .table-preview.oval { 
        width: 240px;
        border-radius: 100px; 
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .info-card {
        background: var(--color-bg);
        padding: 1.5rem;
        border-radius: 12px;
        border: 1px solid var(--color-border);
    }

    .info-icon {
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
        font-size: 1.5rem;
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

    .status-available { background: #d1fae5; color: #065f46; }
    .status-occupied { background: #dbeafe; color: #1e40af; }
    .status-reserved { background: #fef3c7; color: #92400e; }
    .status-maintenance { background: #fee2e2; color: #991b1b; }

    .location-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .location-indoor { background: #dbeafe; color: #1e40af; }
    .location-outdoor { background: #d1fae5; color: #065f46; }
    .location-terrace { background: #e9d5ff; color: #6b21a8; }
    .location-private_room { background: #f3f4f6; color: #374151; }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
    }

    .stat-card {
        background: var(--color-surface);
        padding: 1.5rem;
        border-radius: 12px;
        text-align: center;
        border: 1px solid var(--color-border);
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: var(--color-accent);
        margin-bottom: 0.5rem;
    }

    .stat-label {
        font-size: 0.875rem;
        color: var(--color-text-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .reservations-table {
        width: 100%;
        border-collapse: collapse;
    }

    .reservations-table th {
        text-align: left;
        padding: 0.75rem;
        background: var(--color-bg);
        border-bottom: 1px solid var(--color-border);
        font-weight: 600;
        font-size: 0.875rem;
        color: var(--color-text-muted);
    }

    .reservations-table td {
        padding: 1rem 0.75rem;
        border-bottom: 1px solid var(--color-border);
    }

    .qr-code-box {
        background: var(--color-surface);
        padding: 2rem;
        border-radius: 12px;
        text-align: center;
        border: 2px dashed var(--color-border);
    }
</style>

<div class="table-container">
    <!-- Left Column: Preview & Basic Info -->
    <div>
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Table Preview</h3>
            </div>
            <div class="card-body">
                <div class="table-preview {{ $table->shape ?? 'circle' }}">
                    {{ $table->table_number }}
                </div>

                <div style="text-align: center; margin-bottom: 2rem;">
                    <span class="status-badge status-{{ $table->status }}">
                        {{ ucfirst($table->status) }}
                    </span>
                </div>

                <div class="info-grid">
                    <div class="info-card">
                        <div class="info-icon">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <div class="info-label">Capacity</div>
                        <div class="info-value">{{ $table->seating_capacity }}</div>
                        <div style="font-size: 0.875rem; color: var(--color-text-muted); margin-top: 0.25rem;">
                            Seats
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="info-icon">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div class="info-label">Location</div>
                        <div style="margin-top: 0.5rem;">
                            <span class="location-badge location-{{ $table->location }}">
                                {{ ucfirst(str_replace('_', ' ', $table->location)) }}
                            </span>
                        </div>
                    </div>
                </div>

                @if($table->minimum_order > 0)
                <div style="background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.2); border-radius: 8px; padding: 1rem; margin-bottom: 1rem;">
                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20" style="color: #3b82f6;">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <div style="font-weight: 600; font-size: 0.875rem; color: #1e40af;">Minimum Order</div>
                            <div style="font-size: 0.875rem; color: #3b82f6;">${{ number_format($table->minimum_order, 2) }}</div>
                        </div>
                    </div>
                </div>
                @endif

                @if($table->qr_code)
                <div class="qr-code-box">
                    <svg width="80" height="80" viewBox="0 0 80 80" style="margin: 0 auto 1rem;">
                        <rect width="80" height="80" fill="#000"/>
                        <rect x="10" y="10" width="20" height="20" fill="#fff"/>
                        <rect x="50" y="10" width="20" height="20" fill="#fff"/>
                        <rect x="10" y="50" width="20" height="20" fill="#fff"/>
                    </svg>
                    <div style="font-size: 0.875rem; color: var(--color-text-muted); margin-bottom: 0.5rem;">QR Code</div>
                    <div style="font-family: monospace; font-size: 0.75rem; color: var(--color-text);">{{ $table->qr_code }}</div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Right Column: Statistics & Reservations -->
    <div>
        <!-- Statistics -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Table Statistics</h3>
            </div>
            <div class="card-body">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-value">{{ $table->reservations_count ?? 0 }}</div>
                        <div class="stat-label">Total Reservations</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-value">{{ $table->active_reservations_count ?? 0 }}</div>
                        <div class="stat-label">Active Reservations</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-value">{{ $table->is_active ? 'Yes' : 'No' }}</div>
                        <div class="stat-label">Active</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Information -->
        <div class="card" style="margin-top: 1.5rem;">
            <div class="card-header">
                <h3 class="card-title">Additional Information</h3>
            </div>
            <div class="card-body">
                <div style="display: grid; gap: 1rem;">
                    <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid var(--color-border);">
                        <span style="color: var(--color-text-muted);">Table ID</span>
                        <span style="font-weight: 600;">#{{ $table->id }}</span>
                    </div>

                    <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid var(--color-border);">
                        <span style="color: var(--color-text-muted);">Shape</span>
                        <span style="font-weight: 600; text-transform: capitalize;">{{ $table->shape ?? 'Circle' }}</span>
                    </div>

                    <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid var(--color-border);">
                        <span style="color: var(--color-text-muted);">Created</span>
                        <span style="font-weight: 600;">{{ $table->created_at->format('M d, Y') }}</span>
                    </div>

                    <div style="display: flex; justify-content: space-between; padding: 0.75rem 0;">
                        <span style="color: var(--color-text-muted);">Last Updated</span>
                        <span style="font-weight: 600;">{{ $table->updated_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Reservations -->
        @if(isset($recentReservations) && $recentReservations->count() > 0)
        <div class="card" style="margin-top: 1.5rem;">
            <div class="card-header">
                <h3 class="card-title">Recent Reservations</h3>
            </div>
            <div class="card-body">
                <table class="reservations-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Customer</th>
                            <th>Guests</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentReservations as $reservation)
                        <tr>
                            <td>{{ $reservation->reservation_date->format('M d, Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($reservation->reservation_time)->format('g:i A') }}</td>
                            <td>{{ $reservation->customer_name }}</td>
                            <td>{{ $reservation->number_of_guests }}</td>
                            <td>
                                <span class="status-badge status-{{ $reservation->status }}" style="font-size: 0.75rem; padding: 0.25rem 0.75rem;">
                                    {{ ucfirst($reservation->status) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Quick Actions -->
        <div class="card" style="margin-top: 1.5rem;">
            <div class="card-header">
                <h3 class="card-title">Quick Actions</h3>
            </div>
            <div class="card-body">
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    @if($table->status === 'available')
                    <form action="{{ route('admin.tables.update-status', $table) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="occupied">
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Mark as Occupied</button>
                    </form>
                    @endif

                    @if($table->status === 'occupied')
                    <form action="{{ route('admin.tables.update-status', $table) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="available">
                        <button type="submit" class="btn btn-success" style="width: 100%;">Mark as Available</button>
                    </form>
                    @endif

                    <a href="{{ route('admin.reservations.create', ['table_id' => $table->id]) }}" class="btn btn-secondary" style="width: 100%;">
                        Create Reservation
                    </a>

                    <form action="{{ route('admin.tables.destroy', $table) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this table? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="width: 100%;">Delete Table</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection