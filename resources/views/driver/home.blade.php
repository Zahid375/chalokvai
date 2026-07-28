<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Chalok vai Driver - Dashboard</title>
    <link rel="stylesheet" href="{{ asset('assets/css/driver-styles.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @include('partials.pwa_tags')
    <style>
        /* Responsive layout improvements */
        .header-hero {
            position: relative;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 120px;
            display: flex;
            align-items: flex-end;
        }

        .header-hero .hero-content {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            padding: 14px 20px;
            gap: 16px;
            flex-wrap: wrap;
        }

        /* SweetAlert2 Theme Fixes & Premium Styling */
        .swal2-popup {
            padding: 2rem !important;
            border-radius: 20px !important;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15) !important;
        }
        .swal2-title {
            color: #111827 !important;
            font-size: 1.5rem !important;
            font-weight: 800 !important;
        }
        .swal2-html-container {
            color: #4b5563 !important;
            font-size: 1rem !important;
            line-height: 1.5 !important;
        }
        .swal2-input {
            height: 3.5rem !important;
            border-radius: 12px !important;
            border: 2px solid #e5e7eb !important;
            box-shadow: none !important;
            transition: border-color 0.2s, background-color 0.2s !important;
            font-family: monospace !important;
            font-size: 1.5rem !important;
            letter-spacing: 0.5rem !important;
            text-align: center !important;
            width: 100% !important;
            max-width: 280px !important;
            margin: 1.5rem auto !important;
            box-sizing: border-box !important;
        }
        .swal2-input:focus {
            border-color: #ff9800 !important;
            background: #fffbef !important;
        }
        .swal2-actions {
            margin-top: 1.5rem !important;
            gap: 12px !important;
        }
        .swal2-confirm, .swal2-cancel {
            padding: 12px 30px !important;
            font-weight: 700 !important;
            border-radius: 12px !important;
            font-size: 1rem !important;
        }
        .swal2-confirm {
            background: linear-gradient(90deg, #ff9800 0%, #ff7c1e 100%) !important;
            box-shadow: 0 4px 15px rgba(255, 152, 0, 0.3) !important;
        }

        .header-hero .welcome-text {
            text-align: left;
            max-width: 70%;
        }

        .header-hero .welcome-text h1 {
            margin: 0;
            font-size: 26px;
            color: #fff;
        }

        .header-hero .welcome-text p {
            margin: 4px 0 0 0;
            color: rgba(255, 255, 255, 0.95);
            font-weight: 500;
        }

        .btn-invite,
        .btn-status {
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 16px;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 8px;
            white-space: nowrap;
            color: #fff;
        }

        .btn-invite {
            background-color: #1976d2;
        }

        .btn-status.online {
            background-color: #43a047;
        }

        .btn-status.offline {
            background-color: #ff9800;
        }

        .btn-invite i {
            margin-right: 8px;
            vertical-align: middle;
        }

        .invite-form {
            background: #ffffff;
            border-radius: 10px;
            padding: 16px;
            max-width: 480px;
            color: #000000;
            margin: 0 auto 18px auto;
            box-shadow: 0 1px 4px rgba(16, 24, 40, 0.06);
        }

        .invite-form h3 {
            margin: 0 0 6px 0;
            font-size: 18px;
            color: #111827;
        }

        .invite-form p {
            margin: 0 0 10px 0;
            color: #374151;
        }

        .input-invite {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            background: #ffffff;
            color: #111827;
            margin-bottom: 12px;
            box-sizing: border-box;
        }

        .input-invite::placeholder {
            color: #9ca3af;
        }

        .invite-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .btn-cancel {
            background: transparent;
            color: #111827;
            border: 1px solid #d1d5db;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn-decline:hover {
            background: #ffeaea !important;
            color: #d32f2f !important;
        }

        .btn-accept:hover {
            background: linear-gradient(90deg, #ffa726 0%, #ff9800 100%) !important;
            color: #fff !important;
            box-shadow: 0 2px 8px rgba(255, 152, 0, 0.12);
        }

        .btn-primary {
            background-color: #1976d2;
            color: #fff;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn-primary i {
            margin-right: 8px;
            vertical-align: middle;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        @media (max-width: 900px) {
            .stats-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 12px;
            }

            .header-hero .welcome-text h1 {
                font-size: 22px;
            }

            .header-hero .hero-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }

        @media (max-width: 600px) {
            .header-hero {
                min-height: 90px;
            }

            .header-hero .hero-content {
                padding: 8px 6px;
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }

            .header-hero .welcome-text h1 {
                font-size: 16px;
            }

            .btn-status,
            .btn-invite {
                min-width: 100px;
                font-size: 0.9em;
                padding: 0 10px;
                height: 38px;
            }

            .stats-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 6px;
                padding: 12px 10px;
            }

            .stat-card {
                padding: 8px 4px;
            }

            .stat-card i {
                font-size: 14px;
                margin-bottom: 4px;
            }

            .stat-value {
                font-size: 14px;
            }

            .stat-label {
                font-size: 12px;
            }

            .rating-stars {
                font-size: 11px;
            }

            .stat-card .text-muted {
                font-size: 0.85em;
            }

            .hide-mobile {
                display: none;
            }

            .invite-form {
                padding: 10px;
                max-width: 98vw;
            }
        }

        @media (max-width: 400px) {
            .header-hero {
                min-height: 60px;
            }

            .header-hero .welcome-text h1 {
                font-size: 13px;
            }

            .btn-status,
            .btn-invite {
                min-width: 80px;
                font-size: 0.85em;
                padding: 0 8px;
                height: 34px;
            }

            .stats-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 4px;
                padding: 10px 6px;
            }

            .stat-card {
                padding: 6px 2px;
            }

            .stat-value {
                font-size: 12px;
            }

            .stat-label {
                font-size: 11px;
            }

            .rating-stars {
                font-size: 10px;
            }

            .invite-form {
                padding: 6px;
                max-width: 99vw;
            }
        }

        /* Onboarding / required-info alert under Quick Stats */
        .onboarding-alert {
            margin: 16px 20px 8px 20px;
            width: auto;
            max-width: none;
            background: #fff7ed;
            border-radius: 12px;
            border: 1px solid #fed7aa;
            padding: 14px 16px 12px 16px;
            color: #7c2d12;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.06);
            text-align: left;
        }

        .onboarding-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 10px;
        }

        .onboarding-header-main {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .onboarding-title {
            font-size: 15px;
            font-weight: 700;
            color: #7c2d12;
        }

        .onboarding-subtitle {
            font-size: 13px;
            color: #9a3412;
        }

        .onboarding-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 999px;
            background: linear-gradient(135deg, #fed7aa, #fdba74);
            color: #7c2d12;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .onboarding-badge i {
            font-size: 13px;
        }

        .onboarding-tiles {
            margin-top: 4px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .onboarding-tile {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            background: #fff;
            border: 1px solid #fed7aa;
            text-decoration: none;
            color: inherit;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
            transition: transform 0.12s ease-out, box-shadow 0.12s ease-out;
        }

        .onboarding-tile:hover {
            transform: scale(1.015);
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.12);
        }

        .onboarding-tile-left {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            background: #f97316;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            flex-shrink: 0;
        }

        .onboarding-tile-left i {
            font-size: 15px;
        }

        .onboarding-tile-text {
            flex: 1 1 auto;
            min-width: 0;
        }

        .onboarding-tile-title {
            font-size: 14px;
            font-weight: 600;
            color: #7c2d12;
        }

        .onboarding-tile-subtitle {
            margin-top: 2px;
            font-size: 12px;
            color: #9a3412;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .onboarding-tile-arrow {
            flex-shrink: 0;
            color: #c2410c;
        }

        .onboarding-tile-arrow i {
            font-size: 13px;
        }

        /* Responsive trip cards and actions */
        .trip-request-card,
        .active-trip {
            width: 100%;
            box-sizing: border-box;
        }

        .trip-actions {
            flex-wrap: wrap;
        }

        @media (max-width: 600px) {
            .trip-actions {
                flex-direction: column;
                gap: 8px !important;
            }

            .btn-navigate,
            .btn-accept,
            .btn-icon {
                width: 100% !important;
                min-width: 0 !important;
                font-size: 0.95em !important;
            }
        }

        @media (max-width: 400px) {
            .trip-actions {
                flex-direction: column;
                gap: 6px !important;
            }

            .btn-navigate,
            .btn-accept,
            .btn-icon {
                width: 100% !important;
                min-width: 0 !important;
                font-size: 0.9em !important;
            }
        }

        /* Active Trip responsive overrides - keep desktop layout intact, stack actions on small screens */
        @media (max-width: 900px) {
            #activeTrip.active-trip {
                width: 92% !important;
                max-width: 980px;
                margin-left: auto;
                margin-right: auto;
            }
        }

        @media (max-width: 700px) {

            /* Stack the inner columns and make buttons full width */
            #activeTrip .trip-actions>div {
                flex-direction: column !important;
                align-items: stretch !important;
                gap: 12px !important;
            }

            /* Override inline flex-basis on the three columns */
            #activeTrip .trip-actions>div>div {
                flex-basis: auto !important;
                width: 100% !important;
            }

            /* Make primary and navigation buttons full width */
            #activeTrip .btn-accept,
            #activeTrip .btn-navigate {
                width: 100% !important;
                min-width: 0 !important;
            }

            /* Make the small icon buttons sit next to each other then stack on very small screens */
            #activeTrip .btn-icon {
                width: 48% !important;
                min-width: 0 !important;
            }

            #activeTrip .trip-locations {
                flex-direction: column !important;
                gap: 10px !important;
            }
        }

        @media (max-width: 420px) {

            /* At very small widths make the icon buttons full width as well */
            #activeTrip .btn-icon {
                width: 100% !important;
                display: block !important;
            }

            /* Slightly reduce gaps for very small screens */
            #activeTrip .trip-actions>div {
                gap: 8px !important;
            }
        }
    </style>
</head>

<body>
    <div class="app">
        <!-- Header with Hero Image -->
        <div class="header-hero" style="background-image: url('{{ asset('assets/bg/driver_header_bg.jpg') }}');">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <div class="welcome-text">
                    <h1 id="driverWelcome">Welcome, {{ $driver->name }}</h1>
                    <p>Ready to drive?</p>
                </div>
                <div style="text-align:right;">
                    <div style="display: flex; gap: 12px; align-items: center; justify-content: flex-end;">
                        <button id="inviteFriendBtn" class="btn-invite" onclick="showInviteForm()">
                            <i class="fas fa-paper-plane" aria-hidden="true"></i>
                            Invite Friend
                        </button>
                        <button id="statusToggle"
                            class="btn-status {{ $profile->online_status ? 'online' : 'offline' }}">
                            <span id="statusIcon">
                                @if ($profile->online_status)
                                    <i class="fas fa-check-circle" style="color:#fff;"></i>
                                @else
                                    <i class="fas fa-times-circle" style="color:#fff;"></i>
                                @endif
                            </span>
                            <span id="statusText">{{ $profile->online_status ? 'Go Offline' : 'Go Online' }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                @php
                    $avg = $avgRating !== null ? floatval($avgRating) : 0;
                    $filled = floor($avg);
                    $half = $avg - $filled >= 0.5 ? 1 : 0;
                    $empty = 5 - $filled - $half;
                @endphp
                <span class="rating-stars">
                    @for ($i = 0; $i < $filled; $i++)
                        <i class="fas fa-star" style="color:#ff9800;"></i>
                    @endfor
                    @if ($half)
                        <i class="fas fa-star-half-alt" style="color:#ff9800;"></i>
                    @endif
                    @for ($i = 0; $i < $empty; $i++)
                        <i class="far fa-star" style="color:#ff9800;"></i>
                    @endfor
                </span>
                <span class="stat-value" id="driverRating" style="margin-left:6px; color:#1746a2;">
                    {{ $avgRating !== null ? number_format($avgRating, 2) : 'N/A' }}
                    @if ($ratingsCount > 0)
                        <small class="text-muted" style="font-size:0.95em;">({{ $ratingsCount }})</small>
                    @endif
                </span>
                <span class="stat-label">Rating</span>
            </div>
            <div class="stat-card">
                <i class="fas fa-route" style="color:#43a047;"></i>
                <span class="stat-value" id="totalTrips" style="color:#1746a2;">{{ $totalTrips }}</span>
                <span class="stat-label"><span class="hide-mobile">Total </span>Trips</span>
            </div>
            <div class="stat-card">
                <i class="fas fa-dollar-sign" style="color:#ffd600;"></i>
                <span class="stat-value" id="todaysEarnings"
                    style="color:#1746a2;">৳{{ number_format($todaysEarnings, 0) }}</span>
                <span class="stat-label">Today</span>
            </div>
        </div>

        {{-- Onboarding / required info links (rendered immediately below Quick Stats) --}}
        <div id="onboardingAlertContainer">
            @if(isset($onboardingStatus) && !$onboardingStatus['is_complete'])
                @php
                    $requiredCount = isset($onboardingStatus['sections']) ? count($onboardingStatus['sections']) : 0;
                @endphp
                <div class="onboarding-alert">
                    <div class="onboarding-header">
                        <div class="onboarding-header-main">
                            <div class="onboarding-title">Unable to go online</div>
                            <div class="onboarding-subtitle">Go online when these are resolved.</div>
                        </div>
                        <div class="onboarding-badge">
                            <i class="fas fa-exclamation-circle" aria-hidden="true"></i>
                            <span>Required actions ({{ $requiredCount }})</span>
                        </div>
                    </div>

                    <div class="onboarding-tiles">
                        @foreach($onboardingStatus['sections'] as $section)
                            @php
                                $key = $section['key'] ?? '';
                                $title = $section['label'] ?? '';
                                if ($key === 'register') {
                                    $title = 'Profile information';
                                } elseif ($key === 'driving_info') {
                                    $title = 'Driving information';
                                } elseif ($key === 'documents') {
                                    $title = 'Upload documents';
                                }
                                $missing = !empty($section['missing_fields']) ? implode(', ', $section['missing_fields']) : 'Missing details';
                            @endphp
                            <a href="{{ $section['url'] }}" class="onboarding-tile">
                                <div class="onboarding-tile-left">
                                    <i class="fas fa-exclamation-triangle" aria-hidden="true"></i>
                                </div>
                                <div class="onboarding-tile-text">
                                    <div class="onboarding-tile-title">{{ $title }}</div>
                                    <div class="onboarding-tile-subtitle">{{ $missing }}</div>
                                </div>
                                <div class="onboarding-tile-arrow">
                                    <i class="fas fa-chevron-right" aria-hidden="true"></i>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Invite Form (hidden by default) -->
        <div id="inviteForm" class="invite-form" style="display:none;">
            <h3>Invite a Friend</h3>
            <p>Enter your friend's phone number to send an invitation.</p>
            <input id="invitePhone" class="input-invite" type="tel" placeholder="01XXXXXXXXX" />
            <div class="invite-actions">
                <button class="btn-cancel" onclick="hideInviteForm()">Cancel</button>
                <button class="btn-primary" onclick="sendInvitation()">
                    <i class="fas fa-paper-plane" aria-hidden="true"></i>
                    Send Invitation
                </button>
            </div>
        </div>

        <!-- Active Trip -->
        @if ($activeTrip)
            <div id="activeTrip" class="active-trip" style="width: 97%; margin: 0 auto;">
                <div class="trip-header">
                    <h3>Active Trip</h3>
                    @php
                        $awaitingPayment = ($activeTrip->booking_status === 'completed') && (($activeTrip->payment_status ?? null) === 'pending');
                    @endphp
                    @if ($awaitingPayment)
                        <span class="badge in-progress">Awaiting Payment</span>
                    @else
                        <span class="badge in-progress">{{ ucfirst($activeTrip->booking_status) }}</span>
                    @endif
                </div>
                <div class="trip-locations">
                    <div class="location-item">
                        <i class="fas fa-map-marker-alt pickup-icon"></i>
                        <div>
                            <p class="location-label">Pickup</p>
                            <p class="location-address" id="activePickup">{{ $activeTrip->pickup_location }}</p>
                        </div>
                    </div>
                    <div class="location-item">
                        <i class="fas fa-map-marker-alt drop-icon"></i>
                        <div>
                            <p class="location-label">Drop</p>
                            <p class="location-address" id="activeDrop">{{ $activeTrip->destination }}</p>
                        </div>
                    </div>
                </div>
                <div class="trip-actions" style="display: flex; gap: 10px; align-items: center; margin-top: 12px;">
                    <div style="display: flex; width: 100%; gap: 16px; align-items: center; margin-top: 12px;">
                        <div style="flex-basis: 67%;">
                            @if ($awaitingPayment)
                                @if (($activeTrip->payment_method ?? 'cash') === 'cash')
                                    <button class="btn-accept"
                                        style="width: 100%; height: 48px; background: linear-gradient(90deg, #ff9800 0%, #ff7c1e 100%); color: #fff; border: none; border-radius: 10px; font-size: 1em; display: flex; align-items: center; justify-content: center; gap: 10px;"
                                        onclick="completePayment({{ $activeTrip->id }})">
                                        <i class="fas fa-money-bill" style="color: #fff; font-size: 1.1em;"></i>
                                        Complete Payment
                                    </button>
                                @else
                                    <button class="btn-accept" disabled
                                        style="width: 100%; height: 48px; background: #e0e3eb; color: #6b7280; border: none; border-radius: 10px; font-size: 1em; display: flex; align-items: center; justify-content: center; gap: 10px; cursor: not-allowed;">
                                        <i class="fas fa-clock" style="color: #6b7280; font-size: 1.1em;"></i>
                                        Payment Pending — Please wait
                                    </button>
                                @endif
                            @elseif ($activeTrip->booking_status === 'accepted')
                                <button class="btn-accept"
                                    style="width: 100%; height: 48px; background: linear-gradient(90deg, #ff9800 0%, #ff7c1e 100%); color: #fff; border: none; border-radius: 10px; font-size: 1em; display: flex; align-items: center; justify-content: center; gap: 10px;"
                                    onclick="updateTripStatus({{ $activeTrip->id }}, 'picked_up')">
                                    <i class="fas fa-paper-plane" style="color: #fff; font-size: 1.1em;"></i>
                                    Mark as Picked Up
                                </button>
                            @elseif($activeTrip->booking_status === 'picked_up')
                                <button class="btn-accept"
                                    style="width: 100%; height: 48px; background: linear-gradient(90deg, #ff9800 0%, #ff7c1e 100%); color: #fff; border: none; border-radius: 10px; font-size: 1em; display: flex; align-items: center; justify-content: center; gap: 10px;"
                                    onclick="updateTripStatus({{ $activeTrip->id }}, 'in_progress')">
                                    <i class="fas fa-paper-plane" style="color: #fff; font-size: 1.1em;"></i>
                                    Start Trip
                                </button>
                            @elseif($activeTrip->booking_status === 'in_progress')
                                <button class="btn-accept"
                                    style="width: 100%; height: 48px; background: linear-gradient(90deg, #ff9800 0%, #ff7c1e 100%); color: #fff; border: none; border-radius: 10px; font-size: 1em; display: flex; align-items: center; justify-content: center; gap: 10px;"
                                    onclick="updateTripStatus({{ $activeTrip->id }}, 'completed')">
                                    <i class="fas fa-paper-plane" style="color: #fff; font-size: 1.1em;"></i>
                                    Complete Trip
                                </button>
                            @endif
                            <button class="btn-accept"
                                style="width: 100%; height: 44px; background: transparent; color: #ef4444; border: 1px solid #ef4444; border-radius: 10px; font-size: 0.9em; display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 10px; font-weight: 500;"
                                onclick="cancelTrip({{ $activeTrip->id }})">
                                <i class="fas fa-times"></i>
                                Cancel Trip
                            </button>
                        </div>
                        <div style="flex-basis: 15%;">
                            <button class="btn-navigate"
                                style="width: 100%; height: 48px; background: #1976d2; color: #fff; border: none; border-radius: 10px; font-size: 1em; display: flex; align-items: center; justify-content: center; gap: 6px; font-weight: 600;"
                                onclick="openNavigation('{{ $activeTrip->pickup_location }}', '{{ $activeTrip->destination }}')">
                                <i class="fas fa-route" style="color: #fff; font-size: 1.1em; margin-right: 8px;"></i>
                                Navigate
                            </button>
                        </div>
                        <div style="flex-basis: 9%; display: flex; gap: 8px;">
                            <button class="btn-icon"
                                style="width: 50%; height: 48px; background: #fff; color: #1976d2; border: 1px solid #e0e3eb; border-radius: 10px; font-size: 1em; display: flex; align-items: center; justify-content: center;"
                                onclick="callCustomer('{{ $activeTrip->customer_phone ?? '' }}')">
                                <i class="fas fa-phone"></i>
                            </button>
                            <button class="btn-icon"
                                style="width: 50%; height: 48px; background: #fff; color: #1976d2; border: 1px solid #e0e3eb; border-radius: 10px; font-size: 1em; display: flex; align-items: center; justify-content: center;"
                                onclick="messageCustomer('{{ $activeTrip->customer_phone ?? '' }}')">
                                <i class="fas fa-comment"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Trip Requests -->
        <div id="tripRequestsSection"
            style="{{ $profile->online_status && $tripRequests->count() > 0 ? '' : 'display: none;' }}">
            <h2>New Requests</h2>
            <div id="requestsList">
                @foreach ($tripRequests as $request)
                    <div class="trip-request-card new-design" data-trip-id="{{ $request->id }}"
                        style="box-shadow: 0 2px 8px rgba(23,70,162,0.04); margin-bottom: 24px; position: relative; background: #fff;">
                        <!-- Trip type badge -->
                        @if ($request->trip_type === 'round-trip')
                            <span
                                style="position: absolute; top: 20px; right: 24px; background: #fff; border: 2px solid #ff9800; color: #ff9800; border-radius: 24px; padding: 1px 18px; font-weight: 400; font-size: 1em;">Roundtrip</span>
                        @else
                            <span
                                style="position: absolute; top: 20px; right: 24px; background: #fff; border: 2px solid #1746a2; color: #1746a2; border-radius: 24px; padding: 1px 18px; font-weight: 400; font-size: 1em;">One
                                Way</span>
                        @endif
                        <div style="display: flex; align-items: flex-start; gap: 20px;">
                            <!-- Avatar -->
                            <div
                                style="width: 64px; height: 64px; border-radius: 50%; background: #fff; display: flex; align-items: center; justify-content: center; font-size: 2em; font-weight: 700; color: #1746a2; margin-right: 8px; border: 1px solid #e0e3eb;">
                                {{ strtoupper(substr($request->customer_name ?? 'U', 0, 1)) }}
                            </div>
                            <div style="flex: 1;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <span
                                        style="font-size: 1.18em; font-weight: 600; color: #232b39;">{{ $request->customer_name ?? 'Unknown' }}</span>
                                </div>
                                <div style="display: flex; align-items: center; gap: 12px; margin-top: 2px;">
                                    <span
                                        style="display: flex; align-items: center; gap: 4px; font-size: 1em; color: #232b39;">
                                        <i class="fas fa-star" style="color: #ff9800; font-size: 1em;"></i>
                                        {{ number_format($request->customer_rating ?? 4.9, 1) }}
                                    </span>
                                    <span style="color: #7a869a; font-size: 1em;">•
                                        {{ $request->created_at->diffForHumans() }}</span>
                                </div>
                                <div style="margin-top: 6px; border-bottom: 1px solid #e0e3eb; width: 100%;"></div>
                                <div style="margin-top: 10px;">
                                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px;">
                                        <i class="fas fa-map-marker-alt" style="color: #43a047; font-size: 1.1em;"></i>
                                        <span style="color: #7a869a; font-weight: 500; font-size: 1em;">Pickup:</span>
                                        <span
                                            style="color: #232b39; font-weight: 400; font-size: 1em;">{{ $request->pickup_location }}</span>
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px;">
                                        <i class="fas fa-calendar-alt" style="color: #1746a2; font-size: 1.1em;"></i>
                                        <span style="color: #7a869a; font-weight: 500; font-size: 1em;">Pickup
                                            time:</span>
                                        <span
                                            style="color: #232b39; font-weight: 400; font-size: 1em;">{{ $request->pickup_time ?? 'N/A' }}</span>
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <i class="fas fa-link" style="color: #1746a2; font-size: 1.1em;"></i>
                                        <span style="color: #7a869a; font-weight: 500; font-size: 1em;">Duration:</span>
                                        <span
                                            style="color: #232b39; font-weight: 400; font-size: 1em;">{{ $request->duration ?? 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="margin-top: 18px; display: flex; align-items: center; gap: 18px;">
                            <span
                                style="display: flex; align-items: center; gap: 6px; font-size: 1.3em; color: #ff9800; font-weight: 700;">
                                <i class="fas fa-dollar-sign" style="color: #ff9800; font-size: 1.1em;"></i>
                                {{ number_format($request->estimated_fare ?? 0, 0) }}
                            </span>
                        </div>
                        <div style="margin-top: 18px; display: flex; gap: 0;">
                            <button class="btn-decline" onclick="declineTrip({{ $request->id }})"
                                style="flex: 1; background: #f7f7f7; color: #232b39; border: none; border-radius: 10px; padding: 5px 0; font-size: 1.15em; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 10px; margin-right: 12px; border-top-right-radius: 0; border-bottom-right-radius: 0; min-width: 0;">
                                <i class="fas fa-times" style="color: #7a869a; font-size: 1.1em;"></i>
                                Decline
                            </button>
                            <button class="btn-accept" onclick="acceptTrip({{ $request->id }})"
                                style="flex: 1; background: linear-gradient(90deg, #ff9800 0%, #ff7c1e 100%); color: #fff; border: none; border-radius: 10px; padding: 5px 0; font-size: 1.15em; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 10px; border-top-left-radius: 0; border-bottom-left-radius: 0; min-width: 0;">
                                <i class="fas fa-check-circle" style="color: #fff; font-size: 1.1em;"></i>
                                Accept
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Offline State -->
        <div id="offlineState" class="offline-card" style="{{ $profile->online_status ? 'display: none;' : '' }}">
            <div class="offline-icon">
                <i class="fas fa-car"></i>
            </div>
            <div class="offline-content">
                <h3>You're Offline</h3>
                <p>Go online to start receiving trip requests</p>
            </div>
            <button id="goOnlineBtn" class="btn-online" onclick="toggleOnlineStatus()">Go Online</button>
        </div>

        <!-- Bottom Navigation -->
        <nav class="bottom-nav">
            <a href="{{ route('driver.home') }}" class="nav-item active" data-page="home">
                <i class="fas fa-home"></i>
                <span>Home</span>
            </a>
            <a href="{{ route('driver.trips') }}" class="nav-item" data-page="trips">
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

        <!-- Toast -->
        <div id="toast" class="toast"></div>
    </div>

    <script>
        // Set up CSRF token for AJAX requests
        window.csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        let isOnline = {{ $profile->online_status ? 'true' : 'false' }};

        function showToast(message, type = 'info') {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.className = `toast show ${type}`;

            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        function toggleOnlineStatus() {
            fetch('{{ route('driver.toggle-online-status') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        isOnline = data.online_status;
                        updateUIForStatusChange(data.online_status);
                        showToast(data.message, 'success');
                    } else {
                        // Surface backend validation / onboarding message when present
                        const msg = (data && data.message) ? data.message : 'Failed to update status';
                        showToast(msg, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Something went wrong', 'error');
                });
        }

        function showInviteForm() {
            const stats = document.querySelector('.stats-grid');
            const form = document.getElementById('inviteForm');
            if (stats) stats.style.display = 'none';
            if (form) form.style.display = 'block';
            // focus the input
            const phone = document.getElementById('invitePhone');
            if (phone) phone.focus();
        }

        function hideInviteForm() {
            const stats = document.querySelector('.stats-grid');
            const form = document.getElementById('inviteForm');
            if (form) form.style.display = 'none';
            // Clear inline display so CSS controls layout (handles grid/flex)
            if (stats) stats.style.display = '';
        }

        function sendInvitation() {
            const phoneEl = document.getElementById('invitePhone');
            const phone = phoneEl ? phoneEl.value.trim() : '';
            if (!phone) {
                showToast('Please enter a phone number', 'error');
                return;
            }

            fetch('{{ route('driver.invite') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken
                },
                body: JSON.stringify({
                    phone: phone
                })
            })
                .then(res => res.json())
                .then(data => {
                    if (data && data.success) {
                        showToast('Invitation recorded', 'success');
                        if (phoneEl) phoneEl.value = '';
                        hideInviteForm();
                        // After inviting, navigate to Profile -> Referrals tab
                        setTimeout(function () {
                            window.location.href = '{{ route('driver.profile') }}#referrals';
                        }, 600);
                    } else {
                        showToast((data && data.message) ? data.message : 'Failed to send invitation', 'error');
                    }
                })
                .catch(err => {
                    console.error('Invite error', err);
                    showToast('Failed to send invitation', 'error');
                });
        }

        function updateUIForStatusChange(onlineStatus) {
            const statusToggle = document.getElementById('statusToggle');
            const statusIcon = document.getElementById('statusIcon');
            const statusText = document.getElementById('statusText');
            const offlineState = document.getElementById('offlineState');
            const tripRequestsSection = document.getElementById('tripRequestsSection');

            if (onlineStatus) {
                statusToggle.style.backgroundColor = '#43a047';
                statusToggle.className = 'btn-status online';
                if (statusIcon) statusIcon.innerHTML = '<i class="fas fa-check-circle" style="color:#fff;"></i>';
                if (statusText) statusText.textContent = 'Go Offline';
                if (offlineState) offlineState.style.display = 'none';
                loadDashboardData();
            } else {
                statusToggle.style.backgroundColor = '#ff9800';
                statusToggle.className = 'btn-status offline';
                if (statusIcon) statusIcon.innerHTML = '<i class="fas fa-times-circle" style="color:#fff;"></i>';
                if (statusText) statusText.textContent = 'Go Online';
                if (offlineState) offlineState.style.display = 'block';
                if (tripRequestsSection) tripRequestsSection.style.display = 'none';
            }
        }

        function acceptTrip(tripId) {
            fetch(`/driver/accept-trip/${tripId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    } else {
                        showToast(data.message || 'Failed to accept trip', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Something went wrong', 'error');
                });
        }

        function declineTrip(tripId) {
            // Remove the trip request card from UI
            const tripCard = document.querySelector(`[data-trip-id="${tripId}"]`);
            if (tripCard) {
                tripCard.remove();
            }
            showToast('Trip request declined', 'info');
        }

        async function updateTripStatus(tripId, status) {
            let pin = null;

            // Prompt for PIN when starting the trip
            if (status === 'in_progress') {
                const { value: verificationPin } = await Swal.fire({
                    title: 'Enter Start PIN',
                    text: 'Please ask the customer for the 6-digit Start PIN shown on their screen.',
                    input: 'text',
                    inputAttributes: {
                        maxlength: 6,
                        autocapitalize: 'off',
                        autocorrect: 'off'
                    },
                    showCancelButton: true,
                    confirmButtonText: 'Start Trip',
                    confirmButtonColor: '#ff9800',
                    inputValidator: (value) => {
                        if (!value || value.length !== 6) {
                            return 'You must enter a 6-digit PIN';
                        }
                    }
                });

                if (!verificationPin) return; // User cancelled
                pin = verificationPin;
            }

            fetch(`/driver/trip/${tripId}/status`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken
                },
                body: JSON.stringify({
                    status: status,
                    verification_pin: pin
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    } else {
                        // If it's a verification error, show a nicer alert
                        if (data.message && data.message.includes('Invalid')) {
                            Swal.fire('Error', data.message, 'error');
                        } else {
                            showToast(data.message || 'Failed to update trip status', 'error');
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Something went wrong', 'error');
                });
        }

        async function cancelTrip(tripId) {
            const reasons = @json($cancellationReasons->pluck('reason'));
            let reasonOptions = {};
            reasons.forEach(r => {
                reasonOptions[r] = r;
            });
            reasonOptions['Others'] = 'Others';

            const { value: reason } = await Swal.fire({
                title: 'Cancellation Reason',
                input: 'select',
                inputOptions: reasonOptions,
                inputPlaceholder: 'Select a reason',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                inputValidator: (value) => {
                    return new Promise((resolve) => {
                        if (value) {
                            resolve();
                        } else {
                            resolve('You need to select a reason');
                        }
                    });
                }
            });

            if (reason) {
                let comment = '';
                if (reason === 'Others') {
                    const { value: text } = await Swal.fire({
                        title: 'Please specify',
                        input: 'textarea',
                        inputPlaceholder: 'Type your reason here...',
                        showCancelButton: true
                    });
                    if (!text) return;
                    comment = text;
                }

                // Check for penalty
                const checkRes = await fetch(`/driver/trip/${tripId}/check-cancellation?reason=${encodeURIComponent(reason)}`);
                const checkData = await checkRes.json();

                if (!checkData.is_free) {
                    const confirmPenalty = await Swal.fire({
                        title: 'Penalty Warning',
                        text: `Cancelling now with this reason will incur a penalty of ৳${checkData.penalty_amount}. Do you want to proceed?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        confirmButtonText: 'Yes, Cancel & Pay Penalty'
                    });
                    if (!confirmPenalty.isConfirmed) return;
                } else {
                    const confirm = await Swal.fire({
                        title: 'Are you sure?',
                        text: "Do you really want to cancel this trip?",
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        confirmButtonText: 'Yes, Cancel'
                    });
                    if (!confirm.isConfirmed) return;
                }

                fetch(`/driver/trip/${tripId}/cancel`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': window.csrfToken
                    },
                    body: JSON.stringify({
                        cancellation_reason: reason,
                        cancellation_comment: comment
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        showToast(data.message || 'Failed to cancel trip', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Something went wrong', 'error');
                });
            }
        }

        function openNavigation(pickup, drop) {
            const url = `https://www.google.com/maps/dir/${encodeURIComponent(pickup)}/${encodeURIComponent(drop)}`;
            window.open(url, '_blank');
        }
        async function completePayment(tripId) {
            const result = await Swal.fire({
                title: 'Complete Payment?',
                text: 'Are you sure you have received the cash payment from the customer?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, Payment Received',
                confirmButtonColor: '#43a047',
                cancelButtonText: 'Not yet'
            });

            if (!result.isConfirmed) return;

            fetch(`/driver/trip/${tripId}/payment`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken
                },
                body: JSON.stringify({
                    // verification_pin removed as per requirements
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    } else {
                        if (data.message && data.message.includes('Invalid')) {
                            Swal.fire('Error', data.message, 'error');
                        } else {
                            showToast(data.message || 'Failed to complete payment', 'error');
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Something went wrong', 'error');
                });
        }

        function callCustomer(phone) {
            if (phone) {
                window.location.href = `tel:${phone}`;
            } else {
                showToast('Customer phone number not available', 'error');
            }
        }

        function messageCustomer(phone) {
            if (phone) {
                window.location.href = `sms:${phone}`;
            } else {
                showToast('Customer phone number not available', 'error');
            }
        }

        function loadDashboardData() {
            fetch('{{ route('driver.api.dashboard-data') }}')
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    // Update earnings
                    const earningsElement = document.getElementById('todaysEarnings');
                    if (earningsElement) {
                        earningsElement.textContent = `৳${Math.floor(data.today_earnings || 0)}`;
                    }

                    // Update trip requests
                    const tripRequestsSection = document.getElementById('tripRequestsSection');
                    const requestsList = document.getElementById('requestsList');

                    if (data.online_status && data.trip_requests && data.trip_requests.length > 0) {
                        if (tripRequestsSection) tripRequestsSection.style.display = 'block';

                        // Update trip requests list
                        if (requestsList) {
                            requestsList.innerHTML = '';
                            data.trip_requests.forEach(request => {
                                const requestCard = createTripRequestCard(request);
                                requestsList.appendChild(requestCard);
                            });
                        }
                    } else {
                        if (tripRequestsSection) tripRequestsSection.style.display = 'none';
                    }

                    // Update active trip
                    if (data.active_trip) {
                        updateActiveTripUI(data.active_trip);
                    }
                })
                .catch(error => {
                    console.error('Error loading dashboard data:', error);
                    showToast('Failed to load dashboard data', 'error');
                });
        }

        function createTripRequestCard(request) {
            const cardDiv = document.createElement('div');
            cardDiv.className = 'trip-request-card';
            cardDiv.setAttribute('data-trip-id', request.id);

            cardDiv.innerHTML = `
                <div class="new-design" style="box-shadow: 0 2px 8px rgba(23,70,162,0.04); margin-bottom: 24px; position: relative; background: #fff;">
                    <!-- Trip type badge -->
                    <span style="position: absolute; top: 20px; right: 24px; background: #fff; border: 2px solid ${request.trip_type === 'round-trip' ? '#ff9800' : '#1746a2'}; color: ${request.trip_type === 'round-trip' ? '#ff9800' : '#1746a2'}; border-radius: 24px; padding: 1px 18px; font-weight: 400; font-size: 1em;">${request.trip_type === 'round-trip' ? 'Roundtrip' : 'One Way'}</span>
                    <div style="display: flex; align-items: flex-start; gap: 20px;">
                        <!-- Avatar -->
                        <div style="width: 64px; height: 64px; border-radius: 50%; background: #fff; display: flex; align-items: center; justify-content: center; font-size: 2em; font-weight: 700; color: #1746a2; margin-right: 8px; border: 1px solid #e0e3eb;">
                            ${(request.customer_name ? request.customer_name.charAt(0).toUpperCase() : 'U')}
                        </div>
                        <div style="flex: 1;">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <span style="font-size: 1.18em; font-weight: 600; color: #232b39;">${request.customer_name || 'Unknown'}</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 12px; margin-top: 2px;">
                                <span style="display: flex; align-items: center; gap: 4px; font-size: 1em; color: #232b39;">
                                    <i class="fas fa-star" style="color: #ff9800; font-size: 1em;"></i>
                                    ${(request.customer_rating ? Number(request.customer_rating).toFixed(1) : '4.9')}
                                </span>
                                <span style="color: #7a869a; font-size: 1em;">• ${timeAgo(request.created_at)}</span>
                            </div>
                            <div style="margin-top: 6px; border-bottom: 1px solid #e0e3eb; width: 100%;"></div>
                            <div style="margin-top: 10px;">
                                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px;">
                                    <i class="fas fa-map-marker-alt" style="color: #43a047; font-size: 1.1em;"></i>
                                    <span style="color: #7a869a; font-weight: 500; font-size: 1em;">Pickup:</span>
                                    <span style="color: #232b39; font-weight: 400; font-size: 1em;">${request.pickup_location}</span>
                                </div>
                                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px;">
                                    <i class="fas fa-calendar-alt" style="color: #1746a2; font-size: 1.1em;"></i>
                                    <span style="color: #7a869a; font-weight: 500; font-size: 1em;">Pickup time:</span>
                                    <span style="color: #232b39; font-weight: 400; font-size: 1em;">${request.pickup_time || 'N/A'}</span>
                                </div>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <i class="fas fa-link" style="color: #1746a2; font-size: 1.1em;"></i>
                                    <span style="color: #7a869a; font-weight: 500; font-size: 1em;">Duration:</span>
                                    <span style="color: #232b39; font-weight: 400; font-size: 1em;">${request.duration || 'N/A'}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div style="margin-top: 18px; display: flex; align-items: center; gap: 18px;">
                        <span style="display: flex; align-items: center; gap: 6px; font-size: 1.3em; color: #ff9800; font-weight: 700;">
                            <i class="fas fa-dollar-sign" style="color: #ff9800; font-size: 1.1em;"></i>
                            ${Math.floor(request.estimated_fare || 0)}
                        </span>
                    </div>
                    <div style="margin-top: 18px; display: flex; gap: 12px;">
                        <button class="btn-decline" onclick="declineTrip(${request.id})" style="flex: 1; background: #f7f7f7; color: #232b39; border: none; border-radius: 10px; padding: 5px 0; font-size: 1.15em; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 10px; margin-right: 0; border-top-right-radius: 0; border-bottom-right-radius: 0; min-width: 0;">
                            <i class="fas fa-times" style="color: #7a869a; font-size: 1.1em;"></i>
                            Decline
                        </button>
                        <button class="btn-accept" onclick="acceptTrip(${request.id})" style="flex: 1; background: linear-gradient(90deg, #ff9800 0%, #ff7c1e 100%); color: #fff; border: none; border-radius: 10px; padding: 5px 0; font-size: 1.15em; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 10px; border-top-left-radius: 0; border-bottom-left-radius: 0; min-width: 0;">
                            <i class="fas fa-check-circle" style="color: #fff; font-size: 1.1em;"></i>
                            Accept
                        </button>
                    </div>
                </div>
            `;

            return cardDiv;
        }

        function timeAgo(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const diffMs = now - date;
            const diffMins = Math.floor(diffMs / 60000);

            if (diffMins < 1) return 'Just now';
            if (diffMins < 60) return `${diffMins}m ago`;

            const diffHours = Math.floor(diffMins / 60);
            if (diffHours < 24) return `${diffHours}h ago`;

            const diffDays = Math.floor(diffHours / 24);
            return `${diffDays}d ago`;
        }

        function updateActiveTripUI(activeTrip) {
            const activeTripElement = document.getElementById('activeTrip');
            if (activeTripElement && activeTrip) {
                activeTripElement.style.display = 'block';
                // Update active trip details here if needed
            }
        }

        // Set up event listeners
        document.getElementById('statusToggle').addEventListener('click', toggleOnlineStatus);

        // Refresh dashboard data every 30 seconds if online
        setInterval(() => {
            if (isOnline) {
                loadDashboardData();
            }
        }, 30000);

        // Load initial data
        document.addEventListener('DOMContentLoaded', function () {
            if (isOnline) {
                loadDashboardData();
            }
        });
    </script>
    @include('partials.pwa_scripts')
</body>

</html>