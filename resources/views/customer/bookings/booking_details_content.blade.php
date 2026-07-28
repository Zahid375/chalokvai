@if(empty($booking))
    <div class="info-section"><p>No booking selected.</p></div>
@else
    <div class="status-header" style="margin-bottom:12px;">
        <div>
            <h2 style="margin:0 0 6px 0;">Booking #{{ $booking->id }}</h2>
            <div style="color:var(--muted-foreground)">{{ optional($booking->created_at)->format('M d, Y H:i') }}</div>
        </div>
        <div style="text-align:right;">
            <div class="payment-status status-{{ strtolower($booking->payment_status ?? 'pending') }}">{{ strtoupper($booking->payment_status ?? 'PENDING') }}</div>
            <div class="fare-amount" style="margin-top:8px;">৳{{ number_format($booking->estimated_fare ?? $booking->actual_fare ?? 0, 2) }}</div>
        </div>
    </div>

    @include('customer.bookings.partials.driver_info_card')

    <div class="details-grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:18px;">
        <div class="info-section">
            <h5>Trip</h5>
            <div class="detail-row"><div class="label">Pickup</div><div class="value">{{ $booking->pickup_location }}</div></div>
            <div class="detail-row"><div class="label">Destination</div><div class="value">{{ $booking->destination ?? '—' }}</div></div>
            <div class="detail-row"><div class="label">Pickup Time</div><div class="value">{{ $booking->pickup_time ?? optional($booking->created_at)->format('M d, Y H:i') }}</div></div>
            <div class="detail-row"><div class="label">Service</div><div class="value">{{ ucfirst(str_replace('_',' ',$booking->service_type ?? '')) }}</div></div>
        </div>
        <div class="info-section">
            <h5>Customer</h5>
            <div class="detail-row"><div class="label">Name</div><div class="value">{{ $booking->customer_name ?? ($booking->user->name ?? '') }}</div></div>
            <div class="detail-row"><div class="label">Phone</div><div class="value">{{ $booking->customer_phone ?? ($booking->user->phone ?? '') }}</div></div>
            <div class="detail-row"><div class="label">Status</div><div class="value">{{ ucfirst($booking->booking_status) }}</div></div>
        </div>
        <div class="info-section">
            <h5>Payment</h5>
            <div class="detail-row"><div class="label">Method</div><div class="value">{{ ucfirst($booking->payment_method ?? 'cash') }}</div></div>
            <div class="detail-row"><div class="label">Amount</div><div class="value">৳{{ number_format($booking->actual_fare ?? $booking->estimated_fare ?? 0, 2) }}</div></div>
        </div>
    </div>

    @if(!empty($booking->feedback))
        <div style="margin-top:16px;">
            <h5>Feedback</h5>
            <div class="feedback-text">{{ $booking->feedback }}</div>
        </div>
    @endif
@endif


