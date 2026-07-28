@extends('customer.layouts.main')

@section('title', 'Booking Confirmed')

@section('hideBottomTabs')@endsection
@section('hideHeader')@endsection

@push('head')
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #FFF5F0 0%, #FFE8DC 100%);
            min-height: 100vh;
            padding: 0;
            margin: 0;
        }

        .invoice-wrapper {
            min-height: 100vh;
            padding: 30px 16px 60px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
        }

        .invoice-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .invoice-header img {
            height: 50px;
            margin-bottom: 10px;
        }

        .invoice-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            max-width: 700px;
            width: 100%;
            overflow: hidden;
            position: relative;
        }

        /* Scalloped border effect at bottom of main content */
        .invoice-card::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            height: 20px;
            background:
                radial-gradient(circle at 10px 0, transparent 10px, #fff 10px) repeat-x;
            background-size: 20px 20px;
            bottom: -10px;
        }

        .invoice-content {
            padding: 40px 40px 30px;
            display: flex;
            gap: 30px;
            align-items: flex-start;
        }

        .invoice-left {
            flex: 1;
        }

        .invoice-right {
            flex: 0 0 180px;
        }

        .invoice-title {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 600;
            color: #FF6B35;
            margin: 0 0 20px 0;
            letter-spacing: -0.5px;
        }

        .greeting-text {
            font-size: 15px;
            color: #333;
            margin-bottom: 24px;
            line-height: 1.5;
        }

        .greeting-text strong {
            color: #FF6B35;
            font-size: 18px;
        }

        .service-title {
            font-size: 18px;
            font-weight: 700;
            color: #1a1a1a;
            margin: 0 0 6px 0;
        }

        .service-subtitle {
            font-size: 14px;
            color: #666;
            margin: 0 0 20px 0;
        }

        .detail-row {
            font-size: 14px;
            color: #333;
            margin-bottom: 8px;
        }

        .detail-row strong {
            font-weight: 600;
        }

        /* Right side date card */
        .date-card {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            border: 1px solid #e8e8e8;
            position: relative;
        }

        .date-card::before {
            content: '★';
            position: absolute;
            top: -12px;
            right: -8px;
            width: 28px;
            height: 28px;
            background: #FF6B35;
            color: #fff;
            border-radius: 50%;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .date-day {
            font-size: 48px;
            font-weight: 700;
            color: #FF6B35;
            line-height: 1;
            margin-bottom: 4px;
        }

        .date-month {
            font-size: 18px;
            color: #FF6B35;
            margin-bottom: 8px;
        }

        .date-time {
            font-size: 14px;
            color: #666;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px dashed #ddd;
        }

        .reference-label {
            font-size: 11px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }

        .reference-value {
            font-size: 16px;
            font-weight: 700;
            color: #FF6B35;
            font-family: 'Courier New', monospace;
        }

        /* Bottom notice / promo section */
        .invoice-notice {
            background: linear-gradient(135deg, #FF6B35 0%, #E55A2B 100%);
            padding: 20px 40px;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            position: relative;
        }

        /* Scalloped border at top of notice */
        .invoice-notice::before {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            top: -10px;
            height: 20px;
            background:
                radial-gradient(circle at 10px 10px, #fff 10px, transparent 10px) repeat-x;
            background-size: 20px 20px;
        }

        .notice-badge {
            background: #ffd700;
            color: #333;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            position: absolute;
            top: -14px;
            left: 40px;
        }

        .notice-left h4 {
            font-size: 22px;
            margin: 0 0 4px 0;
            font-weight: 700;
        }

        .notice-left p {
            margin: 0;
            font-size: 13px;
            opacity: 0.9;
        }

        .notice-right {
            text-align: center;
            background: #fff;
            padding: 12px 20px;
            border-radius: 8px;
            color: #333;
        }

        .notice-right .code-label {
            font-size: 10px;
            color: #888;
            text-transform: uppercase;
            margin-bottom: 4px;
            letter-spacing: 1px;
        }

        .notice-right .code-value {
            font-size: 18px;
            font-weight: 700;
            color: #FF6B35;
            font-family: 'Courier New', monospace;
        }

        /* Actions section */
        .invoice-actions {
            background: #fff;
            padding: 24px 40px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .btn-action {
            padding: 14px 28px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            border: none;
            transition: all 0.2s ease;
        }

        .btn-track {
            background: #FF6B35;
            color: #fff;
            flex: 1;
            justify-content: center;
            min-height: 52px;
            font-size: 15px;
        }

        .btn-track:hover {
            background: #E55A2B;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 107, 53, 0.3);
        }

        .btn-reschedule {
            background: #fff;
            color: #FF6B35;
            border: 2px solid #FF6B35;
            min-height: 52px;
            font-size: 15px;
        }

        .btn-reschedule:hover {
            background: #FFF5F0;
        }

        .btn-cancel {
            background: #fff;
            border: 2px solid #e5e7eb;
            color: #888;
            min-height: 52px;
            font-size: 15px;
        }

        .btn-cancel:hover {
            background: #fef2f2;
            border-color: #dc2626;
            color: #dc2626;
        }

        /* Footer */
        .invoice-footer {
            text-align: center;
            padding: 20px;
            font-size: 12px;
            color: #666;
        }

        .invoice-footer a {
            color: #FF6B35;
            font-weight: 600;
        }

        /* Cancellation policy box */
        .cancellation-box {
            background: #fff5f5;
            border-left: 4px solid #dc2626;
            padding: 12px 16px;
            border-radius: 0 8px 8px 0;
            font-size: 12px;
            color: #7f1d1d;
            margin-top: 20px;
            line-height: 1.5;
        }

        .cancellation-box strong {
            color: #dc2626;
        }

        /* Mobile responsive */
        @media (max-width: 640px) {
            .invoice-wrapper {
                padding: 16px 12px 40px;
            }

            .invoice-content {
                flex-direction: column;
                padding: 24px 20px 20px;
                gap: 24px;
            }

            .invoice-right {
                flex: 1;
                width: 100%;
            }

            .date-card {
                display: flex;
                align-items: center;
                justify-content: space-between;
                text-align: left;
                padding: 16px;
            }

            .date-card::before {
                top: -10px;
                right: 10px;
            }

            .date-info {
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .date-day {
                font-size: 36px;
                line-height: 1;
            }

            .date-month-time {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
            }

            .date-month {
                font-size: 14px;
                margin-bottom: 2px;
                line-height: 1.2;
            }

            .date-time {
                margin: 0;
                padding: 0;
                border: none;
                font-size: 12px;
                color: #888;
            }

            .reference-info {
                display: flex;
                flex-direction: column;
                align-items: flex-end;
                text-align: right;
            }

            .reference-label {
                font-size: 10px;
                margin-bottom: 2px;
            }

            .reference-value {
                font-size: 14px;
            }

            .invoice-title {
                font-size: 26px;
            }

            .invoice-notice {
                flex-direction: column;
                padding: 24px 20px;
                text-align: center;
            }

            .notice-badge {
                left: 50%;
                transform: translateX(-50%);
            }

            .invoice-actions {
                flex-direction: column;
                padding: 20px;
            }

            .btn-action {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
@endpush

@section('content')
    <div class="invoice-wrapper">
        <div class="invoice-card">
            <div class="invoice-content">
                <div class="invoice-left">
                    <h1 class="invoice-title">Booking Confirmation</h1>

                    <p class="greeting-text">
                        Dear <strong>{{ $booking->customer_name }}</strong>, your booking has been confirmed!
                    </p>

                    <h3 class="service-title">
                        {{ ucfirst(str_replace('_', ' ', $booking->service_type ?? 'Driver Service')) }}
                        @if($booking->trip_type)
                            <span
                                style="font-size:14px;font-weight:500;color:#666;margin-left:8px;">({{ ucfirst(str_replace('_', ' ', $booking->trip_type)) }})</span>
                        @endif
                    <div class="booking-highlight"
                        style="display: flex; gap: 24px; margin: 20px 0; padding: 16px; background: #fffcfb; border-radius: 12px; border: 1px solid #ffe8dc;">
                        @php
                            $displayDuration = $booking->hours ?? ($booking->daily_hours ? $booking->daily_hours . ' hr/day' : null);
                        @endphp
                        @if ($displayDuration)
                            <div class="highlight-item" style="display: flex; align-items: center; gap: 10px;">
                                <div
                                    style="background: #FFF5F0; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #FF6B35;">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div>
                                    <div
                                        style="font-size: 14px; color: #888; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">
                                        Duration</div>
                                    <div style="font-size: 14px; font-weight: 700; color: #333;">{{ $displayDuration }}
                                        {{ is_numeric($displayDuration) ? 'Hours' : '' }}</div>
                                </div>
                            </div>
                        @endif

                        <div class="highlight-item" style="display: flex; align-items: center; gap: 10px;">
                            <div
                                style="background: #FFF5F0; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #FF6B35; font-size: 18px; font-weight: 700;">
                                ৳
                            </div>
                            <div>
                                <div
                                    style="font-size: 14px; color: #888; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">
                                    Estimated Fare</div>
                                <div style="font-size: 14px; font-weight: 800; color: #FF6B35;">
                                    ৳{{ number_format($booking->estimated_fare, 0) }}</div>
                            </div>
                        </div>
                    </div>

                    <p class="service-subtitle" style="margin-top:0;">{{ $booking->pickup_location }}</p>

                    @if ($booking->destination)
                        <div class="detail-row"><strong>Destination:</strong> {{ $booking->destination }}</div>
                    @endif

                    <div class="detail-row"><strong>Phone:</strong> {{ $booking->customer_phone }}</div>

                    @if($booking->customer_email)
                        <div class="detail-row"><strong>Email:</strong> {{ $booking->customer_email }}</div>
                    @endif

                    @if (!empty($cancellation) && !empty($cancellation->content))
                        @php
                            $cContent = $cancellation->content;
                            // Search and replace with bold version if not already bolded
                            $toBold = ['100tk', '3tk/min', '200tk', '00:00', '5:59am', '5:59 AM'];
                            foreach($toBold as $val) {
                                // Simple string case-insensitive replace. str_ireplace can work, but we avoid double bolding with a basic regex.
                                $cContent = preg_replace("/(?<!<strong>)".preg_quote($val, '/')."(?!<\/strong>)/i", "<strong>$0</strong>", $cContent);
                            }
                        @endphp
                        <div class="cancellation-box">{!! $cContent !!}</div>
                    @else
                        <div class="cancellation-box">
                            Free cancellation up to one hour before the scheduled time. Otherwise, a cancellation fee of
                            <strong>100tk</strong> will apply. Overtime rates: <strong>3tk/min</strong>. Night charges
                            <strong>200tk</strong> applicable if any trip starts or ends between <strong>00:00</strong> and <strong>5:59am</strong>.
                        </div>
                    @endif
                </div>

                <div class="invoice-right">
                    <div class="date-card">
                        @php
                            $pickupDate = $booking->pickup_time ? \Carbon\Carbon::parse($booking->pickup_time) : now();
                        @endphp
                        <div class="date-info">
                            <div class="date-day">{{ $pickupDate->format('d') }}</div>
                            <div class="date-month-time">
                                <div class="date-month">{{ $pickupDate->format('F') }}</div>
                                <div class="date-time">{{ $pickupDate->format('g:i A') }}</div>
                            </div>
                        </div>

                        <div class="reference-info">
                            <div class="reference-label">Booking ID:</div>
                            <div class="reference-value">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="invoice-notice">
                <span class="notice-badge">CONFIRMED</span>
                <div class="notice-left">
                    <h4>GoDriver</h4>
                    <p>Your professional driver is on the way!</p>
                </div>
                <div class="notice-right" style="background:transparent;padding:0;">
                    <a href="{{ route('customer.booking-details', ['id' => $booking->id]) }}"
                        style="display:inline-flex;align-items:center;gap:8px;background:#fff;color:#FF6B35;padding:14px 24px;border-radius:8px;font-weight:700;font-size:14px;text-decoration:none;box-shadow:0 2px 8px rgba(0,0,0,0.1);transition:all 0.2s ease;">
                        <i class="fas fa-map-marker-alt"></i> Track Booking
                    </a>
                </div>
            </div>

            <div class="invoice-actions" style="justify-content:center;">
                @php $isCancelled = strtolower($booking->booking_status) === 'cancelled'; @endphp

                <a href="{{ route('customer.dashboard') }}"
                    class="btn-action btn-reschedule"
                    style="min-width:160px;">
                    <i class="fas fa-th-large"></i> Dashboard
                </a>

                <form id="cancel-booking-form" class="cancel-booking-form" data-booking-id="{{ $booking->id }}" method="POST"
                    action="{{ Auth::check() ? route('customer.booking.cancel', ['id' => $booking->id]) : route('customer.booking.cancel.guest', ['id' => $booking->id]) }}"
                    style="margin:0;">
                    @csrf
                    @method('PATCH')
                    <button id="cancel-booking-btn" type="submit" class="btn-action btn-cancel" style="min-width:160px;">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                </form>
            </div>
        </div>

        <div class="invoice-footer">
            Need help? Contact us: <a href="mailto:support@chalokvai.com">support@chalokvai.com</a> or call <a
                href="tel:+880173613403">+880 1736 13403</a>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function showToast(title, description, type = 'success') {
            const c = document.getElementById('toast-container');
            if (!c) return;
            const t = document.createElement('div');
            t.style.padding = '14px 18px';
            t.style.borderRadius = '10px';
            t.style.minWidth = '260px';
            t.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
            t.style.background = type === 'error' ? '#fee2e2' : '#ecfdf5';
            t.style.border = '1px solid ' + (type === 'error' ? '#dc2626' : '#059669');
            t.style.color = type === 'error' ? '#7f1d1d' : '#065f46';
            t.style.pointerEvents = 'auto';
            t.innerHTML =
                `<strong style="display:block;margin-bottom:4px;font-size:15px;">${title}</strong><span style="font-size:13px;line-height:1.4;">${description}</span>`;
            c.appendChild(t);
            setTimeout(() => {
                t.style.opacity = '0';
                t.style.transition = 'opacity .4s';
                setTimeout(() => t.remove(), 400);
            }, 4000);
             // The cancel-booking-form is now handled by a global listener in main.blade.php
        // to ensure the 1-hour penalty check and confirmation work correctly.     }
    </script>
@endpush