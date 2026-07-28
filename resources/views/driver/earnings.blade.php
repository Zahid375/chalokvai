<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Earnings - Chalok Vai</title>
    <link rel="stylesheet" href="{{ asset('assets/css/driver-styles.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    @include('partials.pwa_tags')
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ffffff;
            margin: 0;
            padding: 75px 0 0 0;
        }

        /* Standardized Header Styles */
        .header {
            background: #000000;
            color: #fff;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            min-height: 75px;
        }

        .header h1 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            color: #fff;
        }

        @media (max-width: 768px) {
            .header-title {
                display: none !important;
            }
        }

        /* Language Dropdown */
        .language-dropdown {
            position: absolute;
            right: 20px;
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .language-dropdown .globe-icon {
            color: #ffffff;
            font-size: 24px;
            transition: color 0.3s;
        }

        .language-dropdown:hover .globe-icon {
            color: #cccccc;
        }

        .language-menu {
            position: absolute;
            top: 100%;
            right: 0;
            margin-top: 10px;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            min-width: 150px;
            display: none;
            z-index: 1000;
        }

        .language-menu.show {
            display: block;
        }

        .language-menu-item {
            padding: 12px 16px;
            cursor: pointer;
            transition: background 0.2s;
            color: #333;
            font-size: 14px;
            border-bottom: 1px solid #f0f0f0;
        }

        .language-menu-item:last-child {
            border-bottom: none;
        }

        .language-menu-item:hover {
            background: #f5f5f5;
        }

        .language-menu-item.active {
            background: #f0f0f0;
            font-weight: 600;
            color: #000;
        }

        /* Elevation and hover effects for cards */
        .earnings-card,
        .bonus-card {
            position: relative;
            transition: transform 220ms cubic-bezier(.2, .9, .2, 1), box-shadow 220ms cubic-bezier(.2, .9, .2, 1), border-color 220ms;
            will-change: transform, box-shadow;
            box-shadow:
                0 6px 12px rgba(15, 23, 42, 0.06),
                0 2px 4px rgba(15, 23, 42, 0.04);
            border: 1px solid rgba(15, 23, 42, 0.03);
            overflow: visible;
        }

        /* Stronger hover elevation for bonus cards (only when not credited) */
        .bonus-card:not(.credited):hover {
            transform: translateY(-10px) scale(1.035);
            box-shadow:
                0 20px 40px rgba(15, 23, 42, 0.18),
                0 6px 12px rgba(15, 23, 42, 0.08);
            border-color: rgba(15, 23, 42, 0.06);
        }

        /* Subtle hover for generic earnings cards */
        .earnings-card:hover {
            transform: translateY(-6px) scale(1.015);
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.12);
            border-color: rgba(15, 23, 42, 0.05);
        }

        .bonus-card.credited {
            pointer-events: none;
        }

        /* subtle top highlight to give card depth */
        .earnings-card::after,
        .bonus-card::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            height: 18%;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.85), rgba(255, 255, 255, 0.0));
            pointer-events: none;
            opacity: 0.6;
            mix-blend-mode: overlay;
        }

        /* Mobile UI Refinements */
        @media (max-width: 639px) {
            .period-selector {
                padding: 12px 10px;
                gap: 8px;
                overflow-x: auto;
                flex-wrap: nowrap;
                justify-content: center;
                -webkit-overflow-scrolling: touch;
                margin-bottom: 12px;
            }

            .period-btn {
                flex: 0 0 auto;
                padding: 6px 12px;
                font-size: 13px;
                min-width: 90px;
            }

            .earnings-row {
                flex-wrap: nowrap !important;
                gap: 10px !important;
                padding: 0 10px;
                margin-bottom: 0 !important;
            }

            .earnings-card {
                flex: 1 1 0 !important;
                min-width: 0 !important;
                margin-bottom: 0 !important;
            }

            .earnings-card>div {
                padding: 12px 8px !important;
                gap: 8px !important;
            }

            .earnings-card i {
                font-size: 16px !important;
            }

            .earnings-card h2 {
                font-size: 16px !important;
            }

            .earnings-card p {
                font-size: 12px !important;
            }

            .btn-pay {
                padding: 8px 0 !important;
                font-size: 13px !important;
            }

            .earnings-stats {
                display: grid !important;
                grid-template-columns: repeat(2, 1fr) !important;
                padding: 0 10px;
                gap: 8px !important;
                overflow-x: hidden !important;
            }

            .stat-item {
                flex: 1 1 0 !important;
                min-width: 0 !important;
                padding: 12px 8px !important;
            }

            .stat-value {
                font-size: 18px !important;
            }

            .stat-label {
                font-size: 11px !important;
            }

            .your-earning-card div[style*="width:44px"] {
                width: 36px !important;
                height: 36px !important;
            }

            .outstanding-card div[style*="width:44px"] {
                width: 36px !important;
                height: 36px !important;
            }

            .next-payout {
                padding-bottom: 0 !important;
                margin-top: 10px !important;
            }

            .earnings-overview {
                flex-wrap: nowrap !important;
                padding-top: 0 !important;
                padding-bottom: 0 !important;
            }

            .earnings-stats {
                overflow-x: hidden !important;
            }

            .stat-item {
                flex: 1 1 0 !important;
                min-width: 0 !important;
            }
        }
    </style>
</head>

<body>
    <div class="app">
        <!-- Header -->
        <div class="header">
            <img src="{{ asset('assets/website/header_logo_v2.png') }}" alt="Logo"
                style="height:44px; width:auto; position:absolute; left:20px;">
            <h1 class="header-title">
                <i class="fas fa-wallet"></i> <span data-i18n="header_title">Earnings</span>
            </h1>

            <!-- Language Dropdown -->
            <div class="language-dropdown" id="languageDropdown">
                <i class="fas fa-globe globe-icon"></i>
                <div class="language-menu" id="languageMenu">
                    <div class="language-menu-item active" data-lang="en">English</div>
                    <div class="language-menu-item" data-lang="bn">বাংলা</div>
                </div>
            </div>
        </div>

        <!-- Period Selection -->
        <div class="period-selector">
            <button class="period-btn {{ $period === 'today' ? 'active' : '' }}"
                onclick="changePeriod('today')">Today</button>
            <button class="period-btn {{ $period === 'week' ? 'active' : '' }}" onclick="changePeriod('week')">This
                Week</button>
            <button class="period-btn {{ $period === 'month' ? 'active' : '' }}" onclick="changePeriod('month')">This
                Month</button>
            <button class="period-btn {{ $period === 'custom' ? 'active' : '' }}"
                onclick="showCustomDatePicker()">Custom</button>
        </div>

        <!-- Custom Date Range (Hidden by default) -->
        <div id="customDateRange" class="custom-date-range" style="{{ $period === 'custom' ? '' : 'display: none;' }}">
            <div class="date-inputs">
                <div class="date-input-group">
                    <label>From</label>
                    <input type="date" id="startDate" value="{{ request('start_date', now()->toDateString()) }}">
                </div>
                <div class="date-input-group">
                    <label>To</label>
                    <input type="date" id="endDate" value="{{ request('end_date', now()->toDateString()) }}">
                </div>
            </div>
            <button onclick="applyCustomDates()" class="btn-apply">Apply</button>
        </div>
        <!-- Row with two separate cards: Your earning & Outstanding Balance -->
        <div class="earnings-row" style="display:flex;gap:20px;align-items:stretch;flex-wrap:wrap;margin-bottom:12px;">
            <!-- Your earning card -->
            <div class="earnings-card your-earning-card"
                style="flex:1 1 320px;min-width:240px;padding:0;display:flex;flex-direction:column;align-items:stretch;gap:0;background:#fff;border-radius:8px;box-shadow:0 1px 3px rgba(0,0,0,0.06);overflow:hidden;">
                <div style="padding:18px;display:flex;flex-direction:column;align-items:center;gap:12px;">
                    <div
                        style="width:44px;height:44px;border-radius:9999px;background:#2b6cb0;display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-money-bill-wave" style="color:#fff;font-size:18px;"></i>
                    </div>
                    <div class="earnings-content" style="text-align:center;">
                        <h2 style="margin:0">
                            ৳{{ number_format($yourEarning ?? 0, 2) }}
                        </h2>
                        <p style="margin:0;color:#666;" data-i18n="text_your_earnings">Your earnings</p>
                    </div>
                </div>
            </div>



            <!-- Outstanding Balance card (now shows Available Balance) -->
            <div class="earnings-card outstanding-card"
                style="flex:1 1 320px;min-width:240px;padding:0;display:flex;flex-direction:column;align-items:stretch;gap:0;background:#fff;border-radius:8px;box-shadow:0 1px 3px rgba(0,0,0,0.06);overflow:hidden;">
                <div style="padding:18px;display:flex;flex-direction:column;align-items:center;gap:12px;">
                    <div
                        style="width:44px;height:44px;border-radius:9999px;background:#e53e3e;display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-money-bill-wave" style="color:#fff;font-size:18px;"></i>
                    </div>
                    <div class="earnings-content" style="text-align:center;">
                        <h2 style="margin:0;color:{{ $outstandingColor ?? '#111' }}">
                            ৳{{ number_format($outstandingDisplay ?? 0, 2) }}</h2>
                        <p style="margin:0;color:#666;" data-i18n="text_due">Due</p>
                    </div>
                </div>

                <button class="btn-pay" style="border-radius:0;" @if (($totalOutstandingDue ?? 0) <= 0) disabled @endif>
                    Pay Now
                </button>
            </div>
        </div>

        <!-- Earnings Overview -->
        <div class="earnings-overview" style="display:flex;gap:18px;align-items:flex-start;">


            <div class="earnings-stats"
                style="display:flex;gap:12px;flex-wrap:nowrap;align-items:center;overflow-x:auto;flex:1 1 0;">
                <div class="stat-item" style="flex:1 1 0;min-width:140px;">
                    <div class="stat-value">{{ $totalTrips }}</div>
                    <div class="stat-label" data-i18n="text_trips_completed">Trips Completed</div>
                </div>

                <div class="stat-item" style="flex:1 1 0;min-width:140px;">
                    <div class="stat-value">৳0</div>
                    <div class="stat-label" data-i18n="text_bonus_earnings">Bonus Earnings</div>
                </div>
            </div>
        </div>



        <!-- Next Payout Info -->
        <div class="next-payout">
            <div class="payout-info-card"
                style="background:#fff;border-radius:10px;padding:16px;box-shadow:0 8px 24px rgba(15,23,42,0.08);">
                <h4 style="margin:0 0 8px;color:#f56565;font-weight:700;font-size:32px" data-i18n="text_next_payout">
                    Next Payout</h4>
                @php
                    // Use controller-provided values:
                    // - nextPayoutDisplay: amount platform owes driver after settling outstanding dues and subtracting cash already taken
                    // - minWithdraw: minimum amount allowed to withdraw
                    // - canWithdraw: boolean indicating if withdraw is enabled
                    // - payoutBg / payoutColor: CTA styling
                @endphp
                <div class="stat-value" style="font-size:32px;font-weight:700;color:#111;margin-bottom:6px;">
                    ৳{{ number_format($walletBalance ?? 0, 2) }}
                </div>
                <div class="stat-label" style="color:#666;margin-bottom:12px;">Next Payout</div>
                @if (isset($totalOutstandingDue) && $totalOutstandingDue > 0)
                    <div class="stat-note" style="color:#b91c1c;margin-bottom:8px;font-size:12px;">Outstanding dues:
                        ৳{{ number_format($totalOutstandingDue, 2) }} (driver-collected cash commissions)</div>
                @endif
                <div style="display:flex;justify-content:center;">
                    <a href="{{ route('driver.withdraws.create') }}"
                        style="text-decoration:none;display:block;width:90%;">
                        <div class="payout-schedule"
                            style="display:flex;justify-content:center;align-items:center;gap:10px;padding:10px 14px;border-radius:8px;background:{{ $payoutBg ?? 'linear-gradient(135deg,#e2e8f0,#cbd5e1)' }};color:{{ $payoutColor ?? '#6b7280' }};width:100%;text-align:center;"
                            @if (!($canWithdraw ?? false)) aria-disabled="true" onclick="return false;" @endif>
                            <i class="fas fa-wallet" style="color:inherit;font-size:14px;"></i>
                            <span style="font-weight:600;">Withdraw Funds</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Next Payout Info -->
        {{-- <div class="next-payout">
            <div class="payout-info-card">
                <h4>Next Payout</h4>
                <div class="stat-value">
                    ৳{{ number_format($availableBalance ?? ($walletBalance ?? ($yourEarning ?? ($totalEarnings ?? 0))),
                    2) }}
                </div>
                <div class="stat-label">Available Balance</div>
                <p>Weekly payouts are processed every Monday</p>
                <div class="payout-schedule">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Next payout: {{ now()->next('Monday')->format('M d, Y') }}</span>
                </div>
            </div>
        </div> --}}

        <!-- Recent Trips (duplicate view just below transactions) -->
        <!-- Bonus Achievements -->
        @if(isset($bonuses) && count($bonuses) > 0)
            <div class="bonus-achievements" style="margin:20px;">
                <h3 style="margin:0 0 12px 0;color:#1f2937;font-size:20px;" data-i18n="title_bonus_achievements">Bonus
                    Achievements</h3>

                <div style="display:flex;flex-direction:column;gap:18px;">
                    @foreach($bonuses as $b)
                        @php
                            $pct = $b->percent ?? ($b->target ? round(min(100, ($b->current / $b->target) * 100)) : 0);
                            $isEarnings = isset($b->type) && strtolower($b->type) === 'min_earning';
                            $isCredited = isset($b->status) && strtolower($b->status) === 'credited';
                            $cardStyle = $isCredited ? 'filter:grayscale(60%) opacity(0.7);pointer-events:none;' : '';
                        @endphp
                        <div class="bonus-card {{ $isCredited ? 'credited' : '' }}"
                            style="background:#fff;border-radius:8px;padding:16px;box-shadow:0 6px 18px rgba(15,23,42,0.04);display:flex;align-items:flex-start;justify-content:space-between;gap:12px;border:1px solid rgba(15,23,42,0.03);{{ $cardStyle }}">
                            <div style="display:flex;gap:12px;align-items:flex-start;flex:1 1 0;">
                                <div
                                    style="width:56px;height:56px;border-radius:9999px;background:linear-gradient(135deg,#fff7ed,#fff1f2);display:flex;align-items:center;justify-content:center;border:1px solid rgba(0,0,0,0.04);">
                                    <i class="fas fa-bullseye" style="color:#f97316;font-size:20px"></i>
                                </div>
                                <div style="flex:1 1 0;">
                                    <div style="font-weight:700;font-size:16px;color:#111;">{{ $b->title }}</div>
                                    <div style="color:#6b7280;font-size:13px;margin-top:6px;">{{ $b->subtitle }}</div>
                                    <div style="margin-top:12px;">
                                        <div style="font-size:13px;color:#6b7280;margin-bottom:8px;">Progress</div>
                                        <div style="background:#f1f5f9;border-radius:8px;height:12px;overflow:hidden;">
                                            <div
                                                style="width:{{ $pct }}%;height:100%;background:linear-gradient(90deg,#1e3a8a,#2563eb);">
                                            </div>
                                        </div>
                                        @if(!empty($b->expires_at_iso) && !$isCredited)
                                            <div class="expires-timer" data-expires="{{ $b->expires_at_iso }}"
                                                style="font-weight:600;color:#111;margin-top:6px;font-size:13px;">
                                                Expires in: <span class="countdown">Calculating...</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div
                                style="display:flex;flex-direction:column;align-items:flex-end;gap:8px;flex:0 0 160px;min-width:120px;">
                                <div style="font-weight:800;color:#d97706;font-size:20px;white-space:nowrap;">
                                    ৳{{ number_format($b->amount ?? 0) }}</div>
                                @if($isCredited)
                                    <div
                                        style="border:1px solid #c6f6d5;color:#2f855a;padding:6px 10px;border-radius:999px;font-size:12px;white-space:nowrap;">
                                        Complete</div>
                                    @if(!empty($b->reward_transaction_id))
                                        <div style="font-size:12px;color:#4a5568;margin-top:6px;">Credited — Tx
                                            #{{ $b->reward_transaction_id }}</div>
                                    @endif
                                @elseif(!empty($b->tag) && $b->tag === 'Expires Soon')
                                    <div
                                        style="border:1px solid #fed7aa;color:#9a3412;padding:6px 10px;border-radius:999px;font-size:12px;white-space:nowrap;background:#fffaf5;">
                                        {{ $b->tag }}
                                    </div>
                                @endif
                                <div style="font-size:13px;color:#111;font-weight:600;margin-top:6px;white-space:nowrap;">
                                    @if($isEarnings)
                                        ৳{{ number_format($b->current ?? 0, 2) }} / ৳{{ number_format($b->target ?? 0, 2) }}
                                    @else
                                        {{ $b->current }} / {{ $b->target }}
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="recent-trips-section" style="margin:20px;">
            <h3 data-i18n="title_recent_trips">Recent Trips</h3>

            @forelse($recentTransactions as $transaction)
                <div class="transaction-item">
                    <div class="transaction-icon">
                        <i class="fas fa-money-bill-wave" style="color:#fff;font-size:22px;"></i>
                    </div>
                    <div class="transaction-details">
                        <div class="transaction-main"
                            style="display:flex;justify-content:space-between;align-items:flex-end;">
                            <span class="transaction-title">
                                {{ $transaction->customer_name ?? 'Customer' }}</span>
                            <span class="transaction-amount" style="font-size:1.25em;font-weight:700;">৳
                                {{ number_format($transaction->actual_fare ?? ($transaction->estimated_fare ?? 0), 0) }}</span>
                        </div>
                        <div class="transaction-sub"
                            style="display:flex;justify-content:space-between;align-items:flex-start;">
                            <div style="display:flex;flex-direction:column;align-items:flex-start;">
                                <span class="transaction-route">{{ Str::limit($transaction->pickup_location, 20) }} →
                                    {{ Str::limit($transaction->destination, 20) }}</span>
                                <span class="transaction-date" style="margin-top:2px;color:#555;font-size:13px;">
                                    {{ optional($transaction->completed_at)->format('M d, Y h:i A') ?? $transaction->created_at->format('M d, Y h:i A') }}
                                </span>
                            </div>
                            <div style="display:flex;flex-direction:column;align-items:flex-end;">
                                @php
                                    $statusColors = [
                                        'completed' => '#38a169',
                                        'cancelled' => '#e53e3e',
                                        'pending' => '#3182ce',
                                        'in_progress' => '#f6ad55',
                                    ];
                                    $badgeColor =
                                        $statusColors[$transaction->booking_status ?? 'completed'] ?? '#3182ce';
                                @endphp
                                <span class="transaction-status"
                                    style="margin-top:2px;font-size:13px;padding:2px 10px;border-radius:12px;background:{{ $badgeColor }};color:#fff;font-weight:600;display:inline-block;min-width:70px;text-align:center;">
                                    {{ ucfirst($transaction->booking_status ?? 'Completed') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

            @empty
                <div class="empty-transactions">
                    <div class="empty-icon">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <h4>No transactions yet</h4>
                    <p>Your completed trips will appear here</p>
                </div>
            @endforelse
        </div>

        <!-- Payout History -->
        <div class="payout-section">
            <h3 data-i18n="title_payout_history">Payout History</h3>
            <div class="payout-item">
                <div class="payout-details">
                    <span class="payout-date">No payouts yet</span>
                    <span class="payout-status">-</span>
                </div>
                <span class="payout-amount">৳0.00</span>
            </div>
        </div>



        <!-- Bottom Navigation -->
        <nav class="bottom-nav">
            <a href="{{ route('driver.home') }}" class="nav-item" data-page="home">
                <i class="fas fa-home"></i>
                <span>Home</span>
            </a>
            <a href="{{ route('driver.trips') }}" class="nav-item" data-page="trips">
                <i class="fas fa-route"></i>
                <span>Trips</span>
            </a>
            <a href="{{ route('driver.earnings') }}" class="nav-item active" data-page="earnings">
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

        // Translation Logic
        const translations = {
            en: {
                header_title: "Earnings",
                title_bonus_achievements: "Bonus Achievements",
                title_recent_trips: "Recent Trips",
                title_payout_history: "Payout History",
                text_your_earnings: "Your earnings",
                text_due: "Due",
                text_trips_completed: "Trips Completed",
                text_bonus_earnings: "Bonus Earnings",
                text_next_payout: "Next Payout"
            },
            bn: {
                header_title: "উপার্জন",
                title_bonus_achievements: "বোনাস অর্জন",
                title_recent_trips: "সাম্প্রতিক ট্রিপ",
                title_payout_history: "পেমেন্ট ইতিহাস",
                text_your_earnings: "আপনার উপার্জন",
                text_due: "দেনা",
                text_trips_completed: "ট্রিপ সম্পন্ন",
                text_bonus_earnings: "বোনাস উপার্জন",
                text_next_payout: "পরবর্তী পেমেন্ট"
            }
        };

        function translatePage(lang) {
            document.querySelectorAll('[data-i18n]').forEach(el => {
                const key = el.getAttribute('data-i18n');
                if (translations[lang] && translations[lang][key]) {
                    el.textContent = translations[lang][key];
                }
            });
            document.documentElement.lang = lang === 'bn' ? 'bn' : 'en';
        }

        // Language dropdown toggle
        const languageDropdown = document.getElementById('languageDropdown');
        const languageMenu = document.getElementById('languageMenu');

        if (languageDropdown) {
            languageDropdown.addEventListener('click', function (e) {
                e.stopPropagation();
                languageMenu.classList.toggle('show');
            });
        }

        document.addEventListener('click', function () {
            if (languageMenu) {
                languageMenu.classList.remove('show');
            }
        });

        const menuItems = document.querySelectorAll('.language-menu-item');
        menuItems.forEach(item => {
            item.addEventListener('click', function () {
                menuItems.forEach(mi => mi.classList.remove('active'));
                this.classList.add('active');

                const lang = this.getAttribute('data-lang');
                translatePage(lang);
                localStorage.setItem('selectedLang', lang);
                languageMenu.classList.remove('show');
            });
        });

        // Initialize language
        const savedLang = localStorage.getItem('selectedLang') || 'en';
        const activeMenuItem = document.querySelector(`.language-menu-item[data-lang="${savedLang}"]`);
        if (activeMenuItem) {
            menuItems.forEach(mi => mi.classList.remove('active'));
            activeMenuItem.classList.add('active');
            translatePage(savedLang);
        } else {
            translatePage('en');
        }

        function changePeriod(period) {
            // Add loading state
            const periodBtns = document.querySelectorAll('.period-btn');
            periodBtns.forEach(btn => {
                btn.classList.remove('active');
                if (btn.onclick && btn.onclick.toString().includes(period)) {
                    btn.classList.add('active', 'loading');
                }
            });

            const url = new URL(window.location);
            url.searchParams.set('period', period);

            // Remove custom date parameters if not custom period
            if (period !== 'custom') {
                url.searchParams.delete('start_date');
                url.searchParams.delete('end_date');

                // Hide custom date range
                const customRange = document.getElementById('customDateRange');
                if (customRange) customRange.style.display = 'none';
            }

            window.location.href = url.toString();
        }

        function showCustomDatePicker() {
            const customRange = document.getElementById('customDateRange');
            if (customRange) {
                customRange.style.display = 'block';

                // Update button states
                document.querySelectorAll('.period-btn').forEach(btn => btn.classList.remove('active'));
                document.querySelector('[onclick="showCustomDatePicker()"]').classList.add('active');

                // Set default dates if empty
                const startDate = document.getElementById('startDate');
                const endDate = document.getElementById('endDate');

                if (!startDate.value) {
                    startDate.value = new Date().toISOString().split('T')[0];
                }
                if (!endDate.value) {
                    endDate.value = new Date().toISOString().split('T')[0];
                }
            }
        }

        function applyCustomDates() {
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;

            if (!startDate || !endDate) {
                showToast('Please select both start and end dates', 'error');
                return;
            }

            if (new Date(startDate) > new Date(endDate)) {
                showToast('Start date cannot be after end date', 'error');
                return;
            }

            // Add loading state
            const applyBtn = document.querySelector('.btn-apply');
            if (applyBtn) {
                applyBtn.classList.add('loading');
                applyBtn.textContent = 'Loading...';
            }

            const url = new URL(window.location);
            url.searchParams.set('period', 'custom');
            url.searchParams.set('start_date', startDate);
            url.searchParams.set('end_date', endDate);

            window.location.href = url.toString();
        }

        // Initialize date inputs with current values
        document.addEventListener('DOMContentLoaded', function () {
            const urlParams = new URLSearchParams(window.location.search);
            const period = urlParams.get('period');

            if (period === 'custom') {
                document.getElementById('customDateRange').style.display = 'block';
            }
        });
    </script>
    <script>
        // Countdown timers for bonus expiries
        (function () {
            function plural(n, s) { return n + ' ' + s + (n !== 1 ? 's' : ''); }
            function renderCountdown(el) {
                const iso = el.getAttribute('data-expires');
                if (!iso) return;
                const target = new Date(iso);
                function update() {
                    const now = new Date();
                    let diff = Math.floor((target - now) / 1000);
                    if (diff <= 0) {
                        el.querySelector('.countdown').textContent = 'Expired';
                        return;
                    }
                    const days = Math.floor(diff / 86400); diff %= 86400;
                    const hours = Math.floor(diff / 3600); diff %= 3600;
                    const mins = Math.floor(diff / 60); const secs = diff % 60;
                    let parts = [];
                    if (days > 0) parts.push(plural(days, 'day'));
                    if (hours > 0) parts.push(plural(hours, 'hour'));
                    if (mins > 0) parts.push(plural(mins, 'minute'));
                    // always show seconds for a live ticking timer
                    parts.push(plural(secs, 'second'));
                    el.querySelector('.countdown').textContent = parts.join(', ');
                }
                update();
                const iv = setInterval(function () {
                    if (!document.body.contains(el)) { clearInterval(iv); return; }
                    update();
                }, 1000);
            }
            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('.expires-timer').forEach(renderCountdown);
            });
        })();
    </script>
</body>

</html>