<div class="booking-details-page">
    <div class="booking-topbar">
        <div class="left">
            <a href="{{ route('customer.bookings') }}" class="back-link"><i class="fas fa-arrow-left"></i></a>
            <div class="title">
                <h2>Booking Details</h2>
                <p class="subtitle">Booking #{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</p>
            </div>
        </div>
        <div class="right">
            <a href="/booking" class="btn btn-primary new-booking">+ New Booking</a>
        </div>
    </div>

    <div class="container-centered">
        <div class="status-panel status-{{ $booking->booking_status }}">
            <div class="status-left">
                <div class="status-icon"><i class="fas fa-check-circle"></i></div>
                <div>
                    <div class="status-label">{{ ucfirst($booking->booking_status) }}</div>
                    <div class="status-text">
                        @switch($booking->booking_status)
                            @case('pending') Your booking is awaiting confirmation. We'll contact you soon. @break
                            @case('confirmed') Your booking is confirmed! Driver will contact you before pickup. @break
                            @case('completed') Your ride has been completed successfully. @break
                            @case('cancelled') This booking has been cancelled. @break
                        @endswitch
                    </div>
                </div>
            </div>
            <div class="status-right">
                @if($booking->booking_status === 'completed' && !$booking->ride_rating)
                    <button class="btn btn-rate" onclick="openRatingModal()">⭐ Rate Experience</button>
                @endif
            </div>
        </div>

        <div class="card service-card">
            <div class="card-title"><i class="fas fa-car"></i> Service Information</div>
            <div class="card-body two-col">
                <div>
                    <div class="small-label">Service Type</div>
                    <div class="large-value">{{ ucfirst(str_replace('_', ' ', $booking->service_type)) }}</div>
                </div>
                <div>
                    <div class="small-label">Trip Type</div>
                    <div class="large-value">{{ $booking->trip_type ? ucfirst(str_replace('_',' ',$booking->trip_type)) : '-' }}</div>
                </div>
                <div>
                    <div class="small-label">Car Type</div>
                    <div class="large-value">{{ $booking->car_type ?? '-' }}</div>
                </div>
                <div>
                    <div class="small-label">Duration</div>
                    <div class="large-value">{{ $booking->hours ? $booking->hours . ' hours' : '-' }}</div>
                </div>
            </div>
        </div>

        <div class="card location-card">
            <div class="card-title"><i class="fas fa-map-marker-alt"></i> Location & Time</div>
            <div class="card-body">
                <div class="small-label">City</div>
                <div class="large-value">{{ $booking->city ?? '-' }}</div>
                <hr>
                <div class="small-label">Pickup Location</div>
                <div class="large-value">{{ $booking->pickup_location }}</div>
                @if($booking->destination)
                    <div class="small-label" style="margin-top:12px;">Destination</div>
                    <div class="large-value">{{ $booking->destination }}</div>
                @endif
                @if($booking->pickup_time)
                    <div class="pickup-time">
                        <i class="fas fa-calendar-alt"></i>
                        <div>{{ $booking->pickup_time->format('M d, Y \a\t g:i A') }}</div>
                    </div>
                @endif
            </div>
        </div>

        <div class="card info-row">
            <div class="info-col">
                <div class="card-title"><i class="fas fa-user"></i> Customer Information</div>
                <div class="card-body">
                    <div class="small-label">Name</div>
                    <div class="large-value">{{ $booking->customer_name }}</div>
                    <div class="small-label">Phone</div>
                    <div class="large-value">{{ $booking->customer_phone }}</div>
                    <div class="small-label">Booking Date</div>
                    <div class="large-value">{{ $booking->created_at->format('M d, Y \a\t g:i A') }}</div>
                </div>
            </div>

            <div class="info-col">
                <div class="card-title"><i class="fas fa-credit-card"></i> Payment Information</div>
                <div class="card-body">
                    <div class="small-label">Payment Method</div>
                    <div class="large-value">{{ ucfirst($booking->payment_method ?? 'Not specified') }}</div>
                    <div class="small-label">Payment Status</div>
                    <div class="large-value">{{ ucfirst($booking->payment_status ?? '-') }}</div>

                    <div class="fare-block">
                        @if($booking->estimated_fare)
                            <div class="fare-row">
                                <div>Estimated Fare</div>
                                <div class="muted">৳{{ number_format($booking->estimated_fare,2) }}</div>
                            </div>
                        @endif
                        @if($booking->actual_fare)
                            <div class="fare-row final">
                                <div>Final Fare</div>
                                <div class="final-amount">৳{{ number_format($booking->actual_fare,2) }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @if($booking->special_requests || $booking->feedback || $booking->ride_rating)
            <div class="card">
                <div class="card-title"><i class="fas fa-comment"></i> Additional Information</div>
                <div class="card-body">
                    @if($booking->special_requests)
                        <h5>Special Requests</h5>
                        <p>{{ $booking->special_requests }}</p>
                    @endif
                    @if($booking->ride_rating)
                        <h5>Your Rating</h5>
                        <div class="rating-display">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star {{ $i <= $booking->ride_rating ? 'filled' : '' }}"></i>
                            @endfor
                            <span class="rating-text">({{ $booking->ride_rating }}/5)</span>
                        </div>
                        @if($booking->feedback)
                            <p class="feedback-text">{{ $booking->feedback }}</p>
                        @endif
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>

<style>
/* Page layout to mimic provided design */
.booking-details-page { width: 100%; padding: 24px 0; }
.booking-topbar { display:flex; justify-content:space-between; align-items:center; max-width:1100px; margin:0 auto 24px; padding:0 18px; }
.booking-topbar .left { display:flex; align-items:center; gap:16px; }
.booking-topbar .back-link { color:#333; font-size:18px; text-decoration:none; padding:8px; }
.booking-topbar .title h2 { margin:0; font-size:22px; font-weight:700; }
.booking-topbar .subtitle { margin:0; color:#6c757d; font-size:14px; }
.booking-topbar .right .new-booking { background:#6b46c1; color:white; padding:8px 14px; border-radius:8px; text-decoration:none; }

.container-centered { max-width:1100px; margin:0 auto; display:flex; flex-direction:column; gap:18px; padding:0 18px; }
.status-panel { display:flex; justify-content:space-between; align-items:center; padding:18px; border-radius:10px; border:1px solid #d1e7dd; background:#e9f7ef; }
.status-panel .status-left { display:flex; gap:12px; align-items:center; }
.status-panel .status-icon { width:56px; height:56px; border-radius:50%; background:#2f855a; color:white; display:flex; align-items:center; justify-content:center; font-size:20px; }
.status-panel .status-label { font-weight:700; font-size:18px; }
.status-panel .status-text { color:#285e3b; }
.btn-rate { background:#f6c343; border:none; color:#1a202c; padding:10px 14px; border-radius:8px; font-weight:600; cursor:pointer; }

.card { background:white; border-radius:12px; box-shadow:0 8px 24px rgba(15,23,42,0.06); overflow:hidden; border:1px solid #eef2f6; }
.card-title { padding:18px 22px; font-weight:700; font-size:16px; display:flex; align-items:center; gap:10px; }
.card-body { padding:18px 22px; }
.two-col { display:grid; grid-template-columns:repeat(2,1fr); gap:12px; }
.small-label { color:#6c757d; font-size:13px; margin-bottom:6px; }
.large-value { font-weight:600; color:#111827; margin-bottom:12px; }
.pickup-time { display:flex; gap:10px; align-items:center; margin-top:10px; background:#f8fafc; padding:10px; border-radius:8px; color:#374151; }

.info-row { display:grid; grid-template-columns:1fr 1fr; gap:18px; }
.info-col .card-body .fare-block { margin-top:12px; }
.fare-row { display:flex; justify-content:space-between; align-items:center; padding:10px 0; border-top:1px solid #f1f5f9; }
.fare-row.final { font-weight:700; font-size:16px; }
.final-amount { color:#6b46c1; font-size:20px; font-weight:800; }

.rating-display .fas.fa-star { color:#ddd; margin-right:6px; }
.rating-display .fas.fa-star.filled { color:#f6c343; }
.feedback-text { background:#f8fafc; padding:10px; border-left:4px solid #6b46c1; border-radius:6px; font-style:italic; }

@media (max-width:900px) {
    .two-col { grid-template-columns:1fr; }
    .info-row { grid-template-columns:1fr; }
    .booking-topbar .right { display:none; }
}
</style>



