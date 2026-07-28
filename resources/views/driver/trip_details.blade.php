<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Trip Details - Chalok Vai</title>
    <link rel="stylesheet" href="{{ asset('assets/css/driver-styles.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Header */
        .topbar { background: linear-gradient(90deg, #123aab 0%, #1f67f0 100%); color:#fff; padding:14px 16px; }
        .topbar .row { display:flex; align-items:center; gap:10px; }
        .topbar a { color:#e8efff; text-decoration:none; display:flex; align-items:center; gap:8px; }
        .topbar h1 { font-size: 1.05rem; margin:0; font-weight:700; }
        .sub { font-size: .8rem; opacity:.9; }

        .page { padding: 14px 16px; }
        .card { background:#fff; border:1px solid #e8ebf3; border-radius: 12px; padding: 16px; }
        .card + .card { margin-top: 12px; }
        .muted { color:#6b7280; }
        .soft { color:#94a3b8; }
        .pill { background:#e8f7ee; color:#2e7d32; border:1px solid #cdebd7; padding: 4px 10px; border-radius:999px; font-weight:600; font-size:.9rem; }
        .amount { color:#ff8a00; font-weight:700; font-size:1.1rem; }
        .row-sb { display:flex; justify-content:space-between; align-items:center; }
        .meta-line { display:flex; align-items:center; gap:14px; color:#6b7280; margin-top:10px; }
        .meta-line i { color:#94a3b8; }

        /* Customer */
        .avatar { width:40px; height:40px; border-radius:50%; background:#eef2ff; color:#1746a2; display:flex; align-items:center; justify-content:center; font-weight:700; border:1px solid #e0e3eb; }
        .stars { color:#ff9800; }
        .cta { display:flex; gap:10px; }
        .icon-btn { width:36px; height:36px; border-radius:8px; background:#fff; border:1px solid #e8ebf3; display:flex; align-items:center; justify-content:center; color:#1746a2; }

        /* Route */
        .route-row { display:flex; gap:12px; }
        .route-dot { width:10px; height:10px; border-radius:50%; margin-top:3px; }
        .pickup { background:#2e7d32; }
        .drop { background:#e53935; }
        .addr-title { font-weight:600; color:#111827; }
        .addr-sub { font-size:.86rem; color:#6b7280; }
        .chip { border:1px solid #ffb74d; color:#ff8a00; background:#fff; padding: 2px 10px; border-radius:18px; font-weight:600; font-size:.85rem; }
        .route-footer { display:flex; justify-content:space-between; align-items:center; margin-top:8px; }
        .btn-ghost { background:#fff; border:1px solid #e8ebf3; color:#1746a2; border-radius:8px; padding:6px 12px; display:flex; align-items:center; gap:8px; }

        /* Fare */
        .fare-row { display:flex; justify-content:space-between; align-items:center; padding:6px 0; }
        .fare-title { font-weight:600; color:#1f2937; margin-bottom:8px; }
        .fare-pos { color:#22c55e; }

        /* Feedback */
        .feedback-box { background:#fbfbfd; border:1px solid #eef1f7; border-radius:10px; padding:10px 12px; color:#6b7280; }

        /* Footer actions */
        .action-row { display:flex; gap:10px; margin-top:14px; }
        .btn-outline { border:1px solid #e8ebf3; background:#fff; color:#1746a2; border-radius:8px; padding:10px 12px; flex:1; }

        @media (max-width: 480px) {
            .meta-line { flex-wrap:wrap; gap:10px; }
            .route-footer { flex-wrap:wrap; gap:10px; }
        }
    </style>
</head>
<body>
@php
    $customerName = $booking->customer_name ?? 'Unknown';
    $initial = strtoupper(substr($customerName, 0, 1));
    $dateStr = optional($booking->created_at)->format('Y-m-d');
    $startAt = $booking->picked_up_at ?? $booking->in_progress_at ?? $booking->assigned_at ?? $booking->created_at;
    $endAt = $booking->completed_at ?? $booking->in_progress_at ?? $booking->picked_up_at;
    $startTime = $startAt ? $startAt->format('H:i') : '--:--';
    $endTime = $endAt ? $endAt->format('H:i') : '--:--';
    $duration = null;
    if ($startAt && $endAt) {
        try { $duration = number_format($startAt->diffInSeconds($endAt) / 60, 2); } catch (\Throwable $e) { $duration = null; }
    }
    $normalizedType = strtolower(str_replace(['_', ' '], '-', $booking->trip_type ?? ''));
    $tripTypeLabel = $booking->trip_type ? ucwords(str_replace('-', ' ', $booking->trip_type)) : null;
    $destinationShown = in_array($normalizedType, ['round-trip','roundtrip']) ? ($booking->pickup_location) : ($booking->destination);
    $distanceKm = $booking->distance_km ?? null;
    $total = $booking->actual_fare ?? $booking->estimated_fare ?? 0;
    $baseFare = $total; $bonus = 0;
    $rating = (int) floor((float) ($booking->ride_rating ?? 0));
@endphp
    <div class="topbar">
        <div class="row">
            <a href="{{ route('driver.trips') }}"><i class="fas fa-chevron-left"></i><span>Trip Details</span></a>
        </div>
        <div class="sub">Trip #{{ $booking->id }}</div>
    </div>

    <div class="page">
        <!-- Summary -->
        <div class="card">
            <div class="row-sb">
                <div class="pill">Trip Completed</div>
                <div style="text-align:right">
                    <div class="amount">&#8377;{{ number_format($total, 0) }}</div>
                    <div class="soft" style="font-size:.8rem;">Total Earnings</div>
                </div>
            </div>
            <div class="meta-line">
                <span><i class="fas fa-calendar-alt"></i> {{ $dateStr }}</span>
                <span><i class="fas fa-clock"></i> {{ $startTime }} - {{ $endTime }}</span>
                <span><i class="fas fa-hourglass-half"></i> {{ $duration ? ($duration.' min') : '--' }}</span>
            </div>
        </div>

        <!-- Customer -->
        <div class="card">
            <div class="row-sb">
                <div style="display:flex; align-items:center; gap:12px;">
                    <div class="avatar">{{ $initial }}</div>
                    <div>
                        <div style="font-weight:600;">{{ $customerName }}</div>
                        <div class="stars" style="font-size:.95rem;">
                            @for($i=1;$i<=5;$i++)
                                @if($i <= $rating)
                                    <i class="fas fa-star"></i>
                                @else
                                    <i class="far fa-star" style="color:#ffcc80"></i>
                                @endif
                            @endfor
                            <span class="soft" style="margin-left:6px;">{{ number_format((float)($booking->ride_rating ?? 0), 1) }}</span>
                        </div>
                    </div>
                </div>
                <div class="cta">
                    @if($booking->customer_phone)
                        <a class="icon-btn" href="tel:{{ $booking->customer_phone }}" title="Call"><i class="fas fa-phone"></i></a>
                        <a class="icon-btn" href="sms:{{ $booking->customer_phone }}" title="Message"><i class="fas fa-comment"></i></a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Trip Route -->
        <div class="card">
            <div style="font-weight:700; color:#1f2937; margin-bottom:10px;">Trip Route</div>
            <div class="route-row" style="margin-bottom:10px;">
                <div class="route-dot pickup"></div>
                <div>
                    <div class="addr-title">Pickup Location</div>
                    <div class="addr-sub">{{ $booking->pickup_location }}</div>
                </div>
            </div>
            <div class="route-row">
                <div class="route-dot drop"></div>
                <div>
                    <div class="addr-title">Drop Location</div>
                    <div class="addr-sub">{{ $destinationShown }}</div>
                </div>
            </div>
            <div class="route-footer">
                <div style="display:flex; align-items:center; gap:10px; color:#6b7280;">
                    @if($distanceKm)
                        <span><i class="fas fa-road soft"></i> {{ (float)$distanceKm }} km</span>
                    @endif
                    @if($tripTypeLabel)
                        <span class="chip">{{ $tripTypeLabel }}</span>
                    @endif
                </div>
                <button class="btn-ghost" onclick="openRoute('{{ $booking->pickup_location }}', '{{ $destinationShown }}')"><i class="fas fa-paper-plane"></i> View Route</button>
            </div>
        </div>

        <!-- Fare Breakdown -->
        <div class="card">
            <div class="fare-title">Fare Breakdown</div>
            <div class="fare-row"><span>Base Fare</span><span>&#8377;{{ number_format($baseFare, 0) }}</span></div>
            <div class="fare-row"><span class="soft">Peak Hour Bonus</span><span class="fare-pos">+&#8377;{{ number_format($bonus, 0) }}</span></div>
            <div class="divider" style="height:1px;background:#e8ebf3;margin:8px 0"></div>
            <div class="fare-row" style="font-weight:700;"><span>Total Earnings</span><span class="amount">&#8377;{{ number_format($total, 0) }}</span></div>
        </div>

        <!-- Customer Feedback -->
        <div class="card">
            <div style="font-weight:700; color:#1f2937; margin-bottom:6px;">Customer Feedback</div>
            <div class="stars" style="margin-bottom:6px;">
                @for($i=1;$i<=5;$i++)
                    @if($i <= $rating)
                        <i class="fas fa-star"></i>
                    @else
                        <i class="far fa-star" style="color:#ffcc80"></i>
                    @endif
                @endfor
                <span class="soft" style="margin-left:6px;">Your Rating</span>
            </div>
            @if($booking->feedback)
                <div class="feedback-box">{{ $booking->feedback }}</div>
            @else
                <div class="feedback-box">No feedback provided.</div>
            @endif
        </div>

        <!-- Vehicle Used -->
        <div class="card">
            <div style="display:flex; align-items:center; gap:10px; color:#1f2937;">
                <i class="fas fa-location-arrow soft"></i>
                <div>
                    <div style="font-weight:600;">Vehicle Used</div>
                    <div class="soft">{{ optional(auth()->user()->driverProfile)->preferred_city ? (auth()->user()->driverProfile->preferred_city) : 'N/A' }}</div>
                </div>
            </div>
        </div>

        <div class="action-row">
            <button class="btn-outline" onclick="reportIssue()">Report Issue</button>
            <a class="btn-outline" style="text-align:center; text-decoration:none;" href="{{ route('driver.trips') }}">Back to Trips</a>
        </div>
    </div>

    <!-- Bottom Navigation -->
    <nav class="bottom-nav">
        <a href="{{ route('driver.home') }}" class="nav-item" data-page="home">
            <i class="fas fa-home"></i>
            <span>Home</span>
        </a>
        <a href="{{ route('driver.trips') }}" class="nav-item active" data-page="trips">
            <i class="fas fa-route"></i>
            <span>Trips</span>
        </a>
        <a href="{{ route('driver.earnings') }}" class="nav-item" data-page="earnings">
            <i class="fas fa-wallet"></i>
            <span>Earnings</span>
        </a>
        <a href="{{ route('driver.profile') }}" class="nav-item" data-page="profile">
            <i class="fas fa-user"></i>
            <span>Profile</span>
        </a>
    </nav>

    <script>
        function openRoute(pickup, drop) {
            const url = `https://www.google.com/maps/dir/${encodeURIComponent(pickup)}/${encodeURIComponent(drop)}`;
            window.open(url, '_blank');
        }
        function reportIssue() {
            alert('Thanks! Reporting flow to be implemented.');
        }
    </script>
</body>
</html>
