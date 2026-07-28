{{-- Dashboard Home Tab --}}
<div class="dashboard-header">
    <div>
        <h1 class="dashboard-title">Welcome back, {{ $user->name }}!</h1>
        <p class="dashboard-subtitle">{{ now()->format('l, F j, Y') }}</p>
    </div>
    <div class="header-actions">
        <a href="/booking" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            New Booking
        </a>
    </div>
</div>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-title">Total Bookings</div>
            <div class="stat-icon primary">
                <i class="fas fa-calendar-check"></i>
            </div>
        </div>
        <div class="stat-value">{{ $totalBookings }}</div>
        <div class="stat-change">All time</div>
    </div>

    <div class="stat-card warning">
        <div class="stat-header">
            <div class="stat-title">Pending Bookings</div>
            <div class="stat-icon warning">
                <i class="fas fa-clock"></i>
            </div>
        </div>
        <div class="stat-value">{{ $pendingBookings }}</div>
        <div class="stat-change">Awaiting confirmation</div>
    </div>

    <div class="stat-card success">
        <div class="stat-header">
            <div class="stat-title">Completed Rides</div>
            <div class="stat-icon success">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
        <div class="stat-value">{{ $completedBookings }}</div>
        <div class="stat-change">Successfully completed</div>
    </div>

    <div class="stat-card info">
        <div class="stat-header">
            <div class="stat-title">Total Spent</div>
            <div class="stat-icon info">
                <i class="fas fa-money-bill-wave"></i>
            </div>
        </div>
        <div class="stat-value">৳{{ number_format($totalSpent) }}</div>
        <div class="stat-change">All transactions</div>
    </div>
</div>

<!-- Recent Bookings -->
<div class="content-section">
    <div class="section-header">
        <h2 class="section-title">Recent Bookings</h2>
        <a href="{{ route('customer.bookings') }}" class="btn btn-outline">
            View All
            <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    @if ($recentBookings->count() > 0)
        <div class="booking-list">
            @foreach ($recentBookings as $booking)
                <div class="booking-item">
                    <div class="booking-icon">
                        <i
                            class="fas fa-{{ $booking->service_type === 'hourly' ? 'clock' : ($booking->service_type === 'daily' ? 'calendar' : 'map-marker-alt') }}"></i>
                    </div>
                    <div class="booking-details">
                        <div class="booking-title">
                            {{ ucfirst(str_replace('_', ' ', $booking->service_type)) }} Service
                        </div>
                        <div class="booking-info">
                            {{ $booking->pickup_location }}
                            @if ($booking->destination)
                                → {{ $booking->destination }}
                            @endif
                            • {{ $booking->created_at->format('M d, Y') }}
                        </div>
                    </div>
                    <div class="booking-status status-{{ $booking->booking_status }}">
                        {{ ucfirst($booking->booking_status) }}
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-calendar-times"></i>
            <h3>No bookings yet</h3>
            <p>Start your journey by creating your first booking.</p>
            <a href="/" class="btn btn-primary" style="margin-top: 1rem;">
                <i class="fas fa-plus"></i>
                Create First Booking
            </a>
        </div>
    @endif
</div>
