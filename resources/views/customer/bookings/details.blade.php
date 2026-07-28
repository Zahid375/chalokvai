@extends('customer.layouts.main')

@section('headerTitle')
    Booking Details
@endsection

@section('headerSubtitle')
    Booking #{{ str_pad($booking->id ?? 0, 6, '0', STR_PAD_LEFT) }}
@endsection

@section('headerLeft')
    <a href="{{ route('customer.bookings') }}" aria-label="Back"
        style="display:inline-flex;align-items:center;color:inherit;text-decoration:none;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M19 12H5" />
            <path d="M12 19l-7-7 7-7" />
        </svg>
    </a>
@endsection

@section('header-actions')
    <div class="header-actions-group">
        @unless(!empty($hasActiveBooking) && $hasActiveBooking)
            <a href="{{ url('/booking') }}" class="header-action-btn btn-new-booking">
                <i class="fas fa-plus"></i>
                <span>New Booking</span>
            </a>
        @endunless
    </div>
@endsection

@push('head')
    <style>
        .cb-page {
            padding: 0 18px;
            max-width: 960px;
            margin: 0 auto 100px;
        }

        .cb-page .tab-bar {
            display: flex;
            gap: 8px;
            background: #fff;
            padding: 6px;
            border-radius: 16px;
            box-shadow: 0 15px 50px rgba(15, 23, 42, 0.05);
            margin: 10px 0 18px;
        }

        .cb-page .tab-bar a {
            flex: 1;
            text-align: center;
            padding: 12px 0;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            color: #64748b;
            text-decoration: none;
        }

        .cb-page .tab-bar a.active {
            background: #6d3ef7;
            color: #fff;
            box-shadow: 0 15px 25px rgba(109, 62, 247, .35);
        }
    </style>
@endpush

@section('content')
    <div class="cb-page">
        @php
            $status = strtolower($booking->booking_status ?? 'pending');
            $statusClass = $status;
            if (in_array($status, ['accepted', 'picked_up', 'in_progress'])) $statusClass = 'pending'; // Use orange for active
            
            $statusIcons = [
                'pending' => 'fa-clock',
                'accepted' => 'fa-user-check',
                'picked_up' => 'fa-car-side',
                'in_progress' => 'fa-road',
                'completed' => 'fa-check-circle',
                'cancelled' => 'fa-times-circle'
            ];
            $currentIcon = $statusIcons[$status] ?? 'fa-info-circle';
            
            $statusMsgs = [
                'pending' => 'Looking for a partner driver...',
                'accepted' => 'Driver is on the way!',
                'picked_up' => 'Trip has started.',
                'in_progress' => 'Heading to your destination.',
                'completed' => 'Successfully reached your destination.',
                'cancelled' => 'This booking has been cancelled.'
            ];
        @endphp

        <!-- 1. Compact Hero Status Card -->
        <div class="details-hero-card {{ $statusClass }}">
            <div class="hero-status-row">
                <div class="hero-status-info">
                    <div class="hero-status-icon">
                        <i class="fas {{ $currentIcon }}"></i>
                    </div>
                    <div class="hero-status-content">
                        <h2 class="hero-status-text">{{ str_replace('_', ' ', $status) }}</h2>
                        <p class="hero-status-msg">{{ $statusMsgs[$status] ?? 'Your booking is being processed.' }}</p>
                    </div>
                </div>
                <span class="hero-price">৳{{ number_format($booking->actual_fare ?? $booking->estimated_fare ?? 0, 0) }}</span>
            </div>
            
            <div class="hero-actions">
                <a href="{{ route('customer.tickets.create', ['booking_id' => $booking->id]) }}" class="ticket-btn-text report">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>Report</span>
                </a>
                
                @if($status === 'completed')
                    <button class="ticket-btn-text" style="color: #6d3ef7; border-color: #ddd;" onclick="document.getElementById('ratingModal')?.classList.add('active')">
                        <i class="fas fa-star"></i>
                        <span>Rate</span>
                    </button>
                @endif

                @if(!in_array($status, ['cancelled', 'completed']))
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

        <!-- 2. Journey Visualization -->
        <div class="details-journey-card">
            <div class="ticket-top" style="padding: 0;">
                <div class="ticket-point">
                    <span class="location-name" style="font-size: 0.8rem;">{{ $booking->pickup_location }}</span>
                    <span class="trip-time" style="font-size: 0.75rem;"><i class="far fa-clock"></i> {{ \Carbon\Carbon::parse($booking->pickup_time)->format('H:i') }}</span>
                </div>
                <div class="ticket-journey">
                    <div class="journey-line">
                        <div class="dot"></div>
                        <div class="line"></div>
                        <i class="fas fa-car journey-icon"></i>
                        <div class="line"></div>
                        <div class="dot"></div>
                    </div>
                </div>
                <div class="ticket-point align-right">
                    <span class="location-name" style="font-size: 0.8rem;">{{ $booking->destination ?? 'Arriving...' }}</span>
                    <span class="trip-time" style="font-size: 0.75rem;">--:--</span>
                </div>
            </div>
        </div>

        @include('customer.bookings.partials.driver_info_card')

        <!-- 3. Information Sections -->
        <div class="details-section-card">
            <div class="details-section-title">
                <i class="fas fa-info-circle"></i>
                <span>Service Information</span>
            </div>
            <div class="detail-item-row">
                <span class="detail-label">Service Type</span>
                <span class="detail-value">{{ ucfirst(str_replace('_', ' ', $booking->service_type ?? '')) }}</span>
            </div>
            <div class="detail-item-row">
                <span class="detail-label">Trip Type</span>
                <span class="detail-value">{{ $booking->trip_type ?? '—' }}</span>
            </div>
            <div class="detail-item-row">
                <span class="detail-label">Car Type</span>
                <span class="detail-value">{{ $booking->car_type ?? '—' }}</span>
            </div>
            <div class="detail-item-row">
                <span class="detail-label">Duration</span>
                <span class="detail-value">{{ $booking->duration ?? '—' }}</span>
            </div>
        </div>

        <div class="details-section-card">
            <div class="details-section-title">
                <i class="fas fa-credit-card"></i>
                <span>Payment Summary</span>
            </div>
            <div class="detail-item-row">
                <span class="detail-label">Payment Method</span>
                <span class="detail-value">{{ ucfirst($booking->payment_method ?? 'cash') }}</span>
            </div>
            <div class="detail-item-row">
                <span class="detail-label">Payment Status</span>
                <span class="detail-value" style="color: {{ strtolower($booking->payment_status ?? '') === 'paid' ? '#10b981' : '#f59e0b' }}">
                    {{ ucfirst($booking->payment_status ?? 'pending') }}
                </span>
            </div>
            
            <div class="receipt-divider"></div>
            
            <div class="detail-item-row">
                <span class="detail-label">Estimated Fare</span>
                <span class="detail-value">৳{{ number_format($booking->estimated_fare ?? 0, 0) }}</span>
            </div>
            <div class="receipt-total">
                <span class="receipt-total-label">Final Total</span>
                <span class="receipt-total-value">৳{{ number_format($booking->actual_fare ?? ($booking->estimated_fare ?? 0), 0) }}</span>
            </div>
        </div>

        <div class="details-section-card">
            <div class="details-section-title">
                <i class="fas fa-user-tag"></i>
                <span>Booking Details</span>
            </div>
            <div class="detail-item-row">
                <span class="detail-label">Booking ID</span>
                <span class="detail-value">#{{ str_pad($booking->id ?? 0, 6, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="detail-item-row">
                <span class="detail-label">Booked At</span>
                <span class="detail-value">{{ optional($booking->created_at)->format('M d, Y H:i') }}</span>
            </div>
        </div>
    </div>

    <!-- Rating Modal -->
    <div class="modal" id="ratingModal" aria-hidden="true">
        <div class="modal-content" role="dialog" aria-modal="true" aria-labelledby="rateTitle">
            <div class="modal-header">
                <h3 id="rateTitle">Rate Your Experience</h3>
                <button class="close-btn" type="button" onclick="closeRatingModal()" aria-label="Close">&times;</button>
            </div>
            <div class="modal-body">
                <div class="star-rating" style="display:flex;gap:0.5rem;justify-content:center;margin-bottom:1rem;">
                    <span class="star" data-rating="1">★</span>
                    <span class="star" data-rating="2">★</span>
                    <span class="star" data-rating="3">★</span>
                    <span class="star" data-rating="4">★</span>
                    <span class="star" data-rating="5">★</span>
                </div>
                <textarea id="ratingComments" rows="4" placeholder="Share your experience..."
                    style="width:100%;padding:0.75rem;border:1px solid var(--border);border-radius:8px;"></textarea>
                <div style="display:flex;gap:0.75rem;margin-top:12px;">
                    <button class="btn-outline" style="flex:1;" onclick="closeRatingModal()">Cancel</button>
                    <button class="btn-primary" style="flex:1;" onclick="submitRating()">Submit Rating</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('head')
    <style>
        /* Details page blocks */
        .status-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f8f9fa;
        }

        .detail-row:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .detail-row .label {
            font-weight: 500;
            color: #6c757d;
            min-width: 120px;
        }

        .detail-row .value {
            color: #495057;
            text-align: right;
            flex: 1;
        }

        .payment-status {
            padding: .25rem .75rem;
            border-radius: 20px;
            font-size: .8rem;
            font-weight: 500;
            text-transform: uppercase;
        }

        .payment-status.status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .payment-status.status-paid {
            background: #d4edda;
            color: #155724;
        }

        .payment-status.status-failed {
            background: #f8d7da;
            color: #721c24;
        }

        .fare-amount {
            font-size: 1.2rem;
            font-weight: 600;
            color: #28a745;
        }

        .info-section {
            margin-bottom: 1.5rem;
        }

        .info-section:last-child {
            margin-bottom: 0;
        }

        .info-section h5 {
            margin-bottom: .75rem;
            color: #495057;
            font-weight: 600;
        }

        .info-section p {
            color: #6c757d;
            line-height: 1.6;
            margin: 0;
        }

        .rating-display {
            display: flex;
            align-items: center;
            gap: .5rem;
            margin-bottom: .75rem;
        }

        .rating-display .fas.fa-star {
            color: #ddd;
            font-size: 1.2rem;
        }

        .rating-display .fas.fa-star.filled {
            color: #ffc107;
        }

        .rating-text {
            font-weight: 500;
            color: #495057;
        }

        .feedback-text {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            border-left: 4px solid #667eea;
            font-style: italic;
        }

        .btn-danger {
            background: #dc3545;
            color: #fff;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        .btn-warning {
            background: #ffc107;
            color: #212529;
        }

        .btn-warning:hover {
            background: #e0a800;
        }

        .booking-details-card {
            background: var(--card);
            border-radius: 12px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
        }

        .booking-number {
            font-size: 0.875rem;
            color: var(--muted-foreground);
            margin-top: 6px;
        }

        .status-alert {
            margin: 1.5rem;
            padding: 1.25rem;
            border-radius: 12px;
            display: flex;
            flex-direction: row;
            justify-content: space-between;
            gap: 1.5rem;
            align-items: flex-start;
            background: #fff;
            border: 1px solid rgba(0,0,0,0.05);
            border-left: 5px solid #10B981;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        }

        .status-alert.waiting {
            border-left-color: #f59e0b;
        }

        .status-content {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .status-info h3 {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: -0.01em;
        }

        .status-info p {
            margin: 4px 0 0 0;
            font-size: 0.875rem;
            color: #64748b;
        }

        .status-actions-container {
            display: flex;
            flex-direction: column;
            gap: 12px;
            align-items: flex-end;
            min-width: 200px;
        }

        .status-price {
            font-weight: 800;
            color: #0f172a;
            font-size: 1.4rem;
        }

        .status-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .status-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #10B981;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(16, 185, 129, 0.2);
        }

        .status-alert.waiting .status-icon {
            background: #f59e0b;
            box-shadow: 0 4px 10px rgba(245, 158, 11, 0.2);
        }

        @media (max-width: 640px) {
            .status-alert {
                flex-direction: column;
                align-items: stretch;
                margin: 1rem;
                gap: 1.25rem;
            }

            .status-actions-container {
                align-items: stretch;
                min-width: 0;
                border-top: 1px solid #f1f5f9;
                padding-top: 1.25rem;
            }

            .status-price {
                text-align: center;
                margin-bottom: 4px;
            }

            .status-buttons {
                justify-content: center;
            }

            .status-buttons > * {
                flex: 1;
                min-width: 120px;
            }
        }

        .details-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
            padding: 1.5rem;
        }

        @media (min-width:768px) {
            .details-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        .info-section .section-title {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
            color: var(--primary);
            font-weight: 700;
        }

        .section-icon {
            color: var(--primary);
            stroke: var(--primary);
            flex-shrink: 0;
        }

        .info-box {
            background: #fbfbfb;
            border-radius: 8px;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .info-label {
            margin: 0;
            color: var(--muted-foreground);
            font-size: 0.9rem;
        }

        .info-value {
            margin: 0;
            font-weight: 700;
            color: var(--foreground);
            font-size: 0.95rem;
        }

        .final-fare {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--primary);
        }

        .btn-primary {
            background: var(--primary);
            color: #fff;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-warning {
            background: var(--warning);
            color: #fff;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            cursor: pointer;
        }

        .btn-outline {
            background: transparent;
            color: var(--foreground);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            border: 1px solid var(--border);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: inherit;
        }

        .booking-action-row {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        @media(min-width:600px) {
            .booking-action-row {
                flex-direction: row;
            }
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1050;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, .5);
        }

        .modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: #fff;
            border-radius: 12px;
            width: 90%;
            max-width: 500px;
            overflow: hidden;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            border-bottom: 1px solid #e9ecef;
        }

        .modal-body {
            padding: 1.5rem;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: .5rem;
            padding: 1.5rem;
            border-top: 1px solid #e9ecef;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #6c757d;
        }

        .rating-section {
            margin-bottom: 1.5rem;
        }

        .star-rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: center;
            margin-top: 1rem;
        }

        .star-rating input[type="radio"] {
            display: none;
        }

        .star-rating label {
            font-size: 2rem;
            color: #ddd;
            cursor: pointer;
            transition: color .3s ease;
        }

        .star-rating input[type="radio"]:checked~label,
        .star-rating label:hover,
        .star-rating label:hover~label {
            color: #ffc107;
        }

        @media (max-width:768px) {
            .status-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .details-grid {
                grid-template-columns: 1fr;
            }

            .detail-row {
                flex-direction: column;
                align-items: flex-start;
                gap: .5rem;
            }

            .detail-row .value {
                text-align: left;
            }
        }
    </style>
@endpush

@push('scripts')
    @include('customer.bookings.partials.scripts')
@endpush