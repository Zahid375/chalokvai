@extends('customer.layouts.main')

@section('title', 'Bookings')

@section('headerTitle')
    My Bookings
@endsection

@section('headerSubtitle')
    Manage all your bookings
@endsection

@section('header-actions')
    <div class="header-actions-group">
        @unless (!empty($hasActiveBooking) && $hasActiveBooking)
            <a href="{{ url('/booking') }}" class="header-action-btn btn-new-booking">
                <i class="fas fa-plus"></i>
                <span>New Booking</span>
            </a>
        @endunless
    </div>
@endsection

@section('content')
    <div class="page-mobile-title">
        <h1 style="margin:0;font-size:1.25rem;font-weight:700;">My Bookings</h1>
        <p style="margin:6px 0 0;color:var(--muted-foreground);font-size:0.95rem;">Manage all your bookings</p>
    </div>

    <!-- Filter Tabs -->
    <div class="filter-tabs" style="margin-top:20px;">
        @php
            $currentStatus = request('status', 'all');
        @endphp
        <div class="status-grid-container">
            <div class="status-sidebar">
                <span>TRIPS</span>
            </div>
            <div class="status-tabs">
                <a href="{{ route('customer.bookings', ['status' => 'all', 'search' => request('search')]) }}" 
                   class="status-tab {{ $currentStatus === 'all' ? 'active' : '' }}">
                    <span class="tab-title">All</span>
                    <span class="tab-sub">History</span>
                </a>
                <a href="{{ route('customer.bookings', ['status' => 'pending', 'search' => request('search')]) }}" 
                   class="status-tab {{ $currentStatus === 'pending' ? 'active' : '' }}">
                    <span class="tab-title">Pending</span>
                    <span class="tab-sub">Requests</span>
                </a>
                <a href="{{ route('customer.bookings', ['status' => 'completed', 'search' => request('search')]) }}" 
                   class="status-tab {{ $currentStatus === 'completed' ? 'active' : '' }}">
                    <span class="tab-title">Done</span>
                    <span class="tab-sub">Finished</span>
                </a>
                <a href="{{ route('customer.bookings', ['status' => 'cancelled', 'search' => request('search')]) }}" 
                   class="status-tab {{ $currentStatus === 'cancelled' ? 'active' : '' }}">
                    <span class="tab-title">X</span>
                    <span class="tab-sub">Cancel</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Search Bar -->
    <form action="{{ route('customer.bookings') }}" method="GET" class="search-bar" style="display:flex; align-items:center;">
        <input type="hidden" name="status" value="{{ request('status', 'all') }}">
        <svg class="search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="16" height="16">
            <circle cx="11" cy="11" r="8" stroke-width="2"></circle>
            <path d="M21 21l-4.35-4.35" stroke-width="2" stroke-linecap="round"></path>
        </svg>
        <input type="text" name="search" class="search-input" value="{{ request('search') }}" 
               placeholder="Search pickup, destination, or service...">
        <button type="submit" style="display:none;">Search</button>
    </form>

    <!-- Bookings List -->
    <div id="bookingsList">
        @if (!empty($bookings) && $bookings->count())
            @foreach ($bookings as $booking)
                <div class="trip-ticket-card" onclick="window.location.href='{{ route('customer.booking-details', ['id' => $booking->id]) }}'">
                    @php
                        $statusColors = [
                            'pending'     => ['color' => '#f97316', 'text' => 'PENDING'],
                            'confirmed'   => ['color' => '#3b82f6', 'text' => 'CONFIRMED'],
                            'accepted'    => ['color' => '#3b82f6', 'text' => 'ACCEPTED'],
                            'in_progress' => ['color' => '#a855f7', 'text' => 'ON TRIP'],
                            'picked_up'   => ['color' => '#a855f7', 'text' => 'PICKED UP'],
                            'completed'   => ['color' => '#22c55e', 'text' => 'COMPLETED'],
                            'cancelled'   => ['color' => '#ef4444', 'text' => 'CANCELLED'],
                        ];
                        $sc = $statusColors[strtolower($booking->booking_status)] ?? ['color' => '#6b7280', 'text' => $booking->booking_status];
                    @endphp

                    <div class="ticket-top">
                        <div class="ticket-point">
                            <span class="location-name">{{ $booking->pickup_location }}</span>
                            <span class="trip-time"><i class="far fa-clock"></i> {{ \Carbon\Carbon::parse($booking->pickup_time)->format('H:i') }}</span>
                        </div>
                        
                        <div class="ticket-journey">
                            <div class="journey-duration">{{ $booking->trip_type ?? 'On-Demand' }}</div>
                            <div class="journey-line">
                                <div class="dot"></div>
                                <div class="line"></div>
                                <i class="fas fa-car journey-icon"></i>
                                <div class="line"></div>
                                <div class="dot"></div>
                            </div>
                            <div class="journey-type" style="color: {{ $sc['color'] }};">{{ $sc['text'] }}</div>
                        </div>

                        <div class="ticket-point align-right">
                            <span class="location-name">{{ $booking->destination ?? 'Arriving...' }}</span>
                            <span class="trip-time">--:--</span>
                        </div>
                    </div>

                    <div class="ticket-divider"></div>

                    <div class="ticket-bottom">
                        <div class="ticket-info">
                            <div class="ticket-meta">
                                <span class="ticket-id">GD-{{ $booking->id }}</span>
                                <span class="ticket-link">Trip Info <i class="fas fa-chevron-right" style="font-size: 0.6rem;"></i></span>
                            </div>
                        </div>

                        <div class="ticket-price-actions">
                            <div class="ticket-fare">৳{{ number_format($booking->estimated_fare ?? ($booking->actual_fare ?? 0), 0) }}</div>
                            <div class="ticket-buttons" onclick="event.stopPropagation();">
                                <a href="{{ route('customer.tickets.create', ['booking_id' => $booking->id]) }}" class="ticket-btn-text report">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <span>Report Issue</span>
                                </a>
                                @if(!in_array(strtolower($booking->booking_status), ['cancelled', 'completed']))
                                    <form class="cancel-booking-form" data-booking-id="{{ $booking->id }}" method="POST" action="{{ route('customer.booking.cancel', ['id' => $booking->id]) }}" style="margin:0;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="ticket-btn-text cancel">
                                            <i class="fas fa-times-circle"></i>
                                            <span>Cancel</span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- Custom Pagination --}}
            {{ $bookings->links('vendor.pagination.customer') }}
        @else
            <div id="emptyState" class="empty-state">
                <p>No bookings found for this filter.</p>
            </div>
        @endif
    </div>
@endsection
