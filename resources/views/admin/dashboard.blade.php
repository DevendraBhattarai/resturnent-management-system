@extends('admin.layouts.app')

@section('page-title', 'Dashboard')

@section('content')
<style>
    .welcome-banner {
        background: linear-gradient(135deg, var(--color-accent) 0%, #ff8555 100%);
        border-radius: 16px;
        padding: 2.5rem;
        margin-bottom: 2rem;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .welcome-banner::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }

    .welcome-content {
        position: relative;
        z-index: 1;
    }

    .welcome-title {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .welcome-subtitle {
        font-size: 1.125rem;
        opacity: 0.9;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .metric-card {
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: 12px;
        padding: 1.75rem;
        position: relative;
        overflow: hidden;
        transition: all 0.3s;
    }

    .metric-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
    }

    .metric-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--color-accent), #ff8555);
        transform: scaleX(0);
        transition: transform 0.3s;
    }

    .metric-card:hover::before {
        transform: scaleX(1);
    }

    .metric-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 1rem;
    }

    .metric-icon {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .metric-label {
        font-size: 0.875rem;
        color: var(--color-text-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .metric-value {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--color-text);
        line-height: 1;
    }

    .metric-change {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        margin-top: 0.75rem;
        padding: 0.375rem 0.75rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .metric-change.positive {
        background: rgba(16, 185, 129, 0.1);
        color: var(--color-success);
    }

    .metric-change.negative {
        background: rgba(239, 68, 68, 0.1);
        color: var(--color-danger);
    }

    .content-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 1.5rem;
    }

    .recent-section {
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: 12px;
        overflow: hidden;
    }

    .section-header {
        padding: 1.5rem;
        border-bottom: 1px solid var(--color-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .section-title {
        font-size: 1.125rem;
        font-weight: 600;
    }

    .section-body {
        padding: 0;
    }

    .activity-item {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--color-border);
        display: flex;
        gap: 1rem;
        align-items: start;
        transition: all 0.2s;
    }

    .activity-item:last-child {
        border-bottom: none;
    }

    .activity-item:hover {
        background: var(--color-surface-hover);
    }

    .activity-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .activity-content {
        flex: 1;
    }

    .activity-title {
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .activity-meta {
        font-size: 0.875rem;
        color: var(--color-text-muted);
    }

    .activity-time {
        font-size: 0.75rem;
        color: var(--color-text-muted);
        white-space: nowrap;
    }

    .quick-actions-grid {
        display: grid;
        gap: 1rem;
    }

    .quick-action-card {
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: 12px;
        padding: 1.25rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        color: var(--color-text);
    }

    .quick-action-card:hover {
        border-color: var(--color-accent);
        background: var(--color-surface-hover);
    }

    .quick-action-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .quick-action-content h4 {
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .quick-action-content p {
        font-size: 0.875rem;
        color: var(--color-text-muted);
    }

    @media (max-width: 1024px) {
        .content-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Welcome Banner -->
<div class="welcome-banner">
    <div class="welcome-content">
        <h1 class="welcome-title">Welcome back, {{ Auth::user()->name ?? 'Admin' }}! 👋</h1>
        <p class="welcome-subtitle">Here's what's happening in your restaurant today</p>
    </div>
</div>

<!-- Metrics Grid -->
<div class="dashboard-grid">
    <div class="metric-card">
        <div class="metric-header">
            <div>
                <div class="metric-label">Today's Orders</div>
                <div class="metric-value">48</div>
                <div class="metric-change positive">
                    <svg width="12" height="12" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 7.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 5.414V17a1 1 0 11-2 0V5.414L6.707 7.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                    </svg>
                    +12% from yesterday
                </div>
            </div>
            <div class="metric-icon" style="background: rgba(255, 107, 53, 0.1); color: var(--color-accent);">
                🛍️
            </div>
        </div>
    </div>

    <div class="metric-card">
        <div class="metric-header">
            <div>
                <div class="metric-label">Revenue</div>
                <div class="metric-value">$2,847</div>
                <div class="metric-change positive">
                    <svg width="12" height="12" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 7.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 5.414V17a1 1 0 11-2 0V5.414L6.707 7.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                    </svg>
                    +23% from yesterday
                </div>
            </div>
            <div class="metric-icon" style="background: rgba(34, 197, 94, 0.1); color: #22c55e;">
                💰
            </div>
        </div>
    </div>

    <div class="metric-card">
        <div class="metric-header">
            <div>
                <div class="metric-label">Reservations</div>
                <div class="metric-value">12</div>
                <div class="metric-change positive">
                    <svg width="12" height="12" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 7.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 5.414V17a1 1 0 11-2 0V5.414L6.707 7.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                    </svg>
                    +8% from yesterday
                </div>
            </div>
            <div class="metric-icon" style="background: rgba(59, 130, 246, 0.1); color: #3b82f6;">
                📅
            </div>
        </div>
    </div>

    <div class="metric-card">
        <div class="metric-header">
            <div>
                <div class="metric-label">Avg. Order Value</div>
                <div class="metric-value">$59.31</div>
                <div class="metric-change negative">
                    <svg width="12" height="12" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M14.707 12.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 14.586V3a1 1 0 012 0v11.586l2.293-2.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                    -3% from yesterday
                </div>
            </div>
            <div class="metric-icon" style="background: rgba(245, 158, 11, 0.1); color: var(--color-warning);">
                📊
            </div>
        </div>
    </div>
</div>

<!-- Content Grid -->
<div class="content-grid">
    <!-- Recent Orders -->
    <div class="recent-section">
        <div class="section-header">
            <h2 class="section-title">Recent Orders</h2>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary" style="font-size: 0.875rem; padding: 0.5rem 1rem;">
                View All
            </a>
        </div>
        <div class="section-body">
            <div class="activity-item">
                <div class="activity-icon" style="background: rgba(255, 107, 53, 0.1); color: var(--color-accent);">
                    🍔
                </div>
                <div class="activity-content">
                    <div class="activity-title">Order #ORD-4829</div>
                    <div class="activity-meta">John Doe • Delivery • $67.50</div>
                </div>
                <div class="activity-time">2 min ago</div>
            </div>

            <div class="activity-item">
                <div class="activity-icon" style="background: rgba(16, 185, 129, 0.1); color: var(--color-success);">
                    🍕
                </div>
                <div class="activity-content">
                    <div class="activity-title">Order #ORD-4828</div>
                    <div class="activity-meta">Sarah Smith • Dine-in • $124.00</div>
                </div>
                <div class="activity-time">15 min ago</div>
            </div>

            <div class="activity-item">
                <div class="activity-icon" style="background: rgba(245, 158, 11, 0.1); color: var(--color-warning);">
                    🥗
                </div>
                <div class="activity-content">
                    <div class="activity-title">Order #ORD-4827</div>
                    <div class="activity-meta">Mike Johnson • Takeaway • $42.30</div>
                </div>
                <div class="activity-time">32 min ago</div>
            </div>

            <div class="activity-item">
                <div class="activity-icon" style="background: rgba(59, 130, 246, 0.1); color: #3b82f6;">
                    🍜
                </div>
                <div class="activity-content">
                    <div class="activity-title">Order #ORD-4826</div>
                    <div class="activity-meta">Emily Davis • Delivery • $89.99</div>
                </div>
                <div class="activity-time">1 hour ago</div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions-grid">
        <div class="recent-section">
            <div class="section-header">
                <h2 class="section-title">Quick Actions</h2>
            </div>
            <div class="section-body" style="padding: 1rem;">
                <a href="{{ route('admin.menu-items.create') }}" class="quick-action-card">
                    <div class="quick-action-icon" style="background: rgba(255, 107, 53, 0.1); color: var(--color-accent);">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <div class="quick-action-content">
                        <h4>Add Menu Item</h4>
                        <p>Create new dish</p>
                    </div>
                </a>

                <a href="{{ route('admin.reservations.create') }}" class="quick-action-card">
                    <div class="quick-action-icon" style="background: rgba(59, 130, 246, 0.1); color: #3b82f6;">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="quick-action-content">
                        <h4>New Reservation</h4>
                        <p>Book a table</p>
                    </div>
                </a>

                <a href="{{ route('admin.categories.create') }}" class="quick-action-card">
                    <div class="quick-action-icon" style="background: rgba(16, 185, 129, 0.1); color: var(--color-success);">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </div>
                    <div class="quick-action-content">
                        <h4>Add Category</h4>
                        <p>Create category</p>
                    </div>
                </a>

                <a href="{{ route('admin.tables.create') }}" class="quick-action-card">
                    <div class="quick-action-icon" style="background: rgba(245, 158, 11, 0.1); color: var(--color-warning);">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                    <div class="quick-action-content">
                        <h4>Add Table</h4>
                        <p>Configure seating</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
