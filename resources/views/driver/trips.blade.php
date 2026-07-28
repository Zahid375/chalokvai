<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>My Trips - Chalok Vai</title>
    <link rel="stylesheet" href="{{ asset('assets/css/driver-styles.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8fafc;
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
    </style>
</head>

<body>
    <div class="app">
        <!-- Header -->
        <div class="header">
            <img src="{{ asset('assets/website/header_logo_v2.png') }}" alt="Logo"
                style="height:50px; width:auto; position:absolute; left:20px;">
            <h1 class="header-title">
                <i class="fas fa-route"></i> <span data-i18n="header_title">My Trips</span>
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

        <!-- Tab Navigation -->
        <div class="tab-navigation">
            <button class="tab-button active" data-tab="completed">
                <span data-i18n="tab_completed">Completed</span>
                <span class="tab-count">{{ $completedTrips->total() }}</span>
            </button>
            <button class="tab-button" data-tab="upcoming">
                <span data-i18n="tab_upcoming">Upcoming</span>
                <span class="tab-count">{{ $upcomingTrips->count() }}</span>
            </button>
        </div>

        <!-- Completed Trips Tab -->
        <div id="completedTab" class="tab-content active">
            <style>
                /* Scoped styles for the completed trip history card */
                .history-card {
                    background: #fff;
                    border: 1px solid #e6e8f0;
                    border-radius: 12px;
                    padding: 16px 20px;
                    box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
                    margin-bottom: 16px;
                }

                /* Hover zoom for cards (completed + upcoming) */
                .history-card,
                .trip-card {
                    transition: transform 120ms ease, box-shadow 200ms ease;
                    transform-origin: center;
                    will-change: transform;
                }

                .history-card:hover,
                .trip-card:hover {
                    transform: scale(1.01);
                    box-shadow: 0 6px 18px rgba(17, 24, 39, 0.08);
                    position: relative;
                    z-index: 1;
                }

                @media (prefers-reduced-motion: reduce) {

                    .history-card,
                    .trip-card {
                        transition: none;
                    }
                }

                .history-top {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                }

                .avatar-and-meta {
                    display: flex;
                    align-items: center;
                    gap: 16px;
                }

                .avatar {
                    width: 48px;
                    height: 48px;
                    border-radius: 50%;
                    background: #eef2ff;
                    color: #1746a2;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-weight: 700;
                    font-size: 1.25rem;
                    border: 1px solid #e0e3eb;
                }

                .meta {
                    display: flex;
                    flex-direction: column;
                }

                .customer-name {
                    font-weight: 600;
                    color: #1f2937;
                    font-size: 1.15rem;
                }

                .sub-meta {
                    display: flex;
                    align-items: center;
                    gap: 10px;
                    color: #6b7280;
                    font-size: 0.95rem;
                }

                .status-pill {
                    background: #e7f5ec;
                    color: #2e7d32;
                    border: 1px solid #c8ead7;
                    font-weight: 600;
                    font-size: 0.9rem;
                    padding: 6px 12px;
                    border-radius: 999px;
                    text-transform: lowercase;
                }

                .chevron {
                    color: #94a3b8;
                    margin-left: 8px;
                }

                .status-area {
                    display: flex;
                    align-items: center;
                    gap: 8px;
                }

                .loc {
                    margin-top: 14px;
                }

                .loc-row {
                    display: flex;
                    align-items: center;
                    gap: 10px;
                    color: #111827;
                    font-size: 0.98rem;
                    margin: 6px 0;
                }

                .loc-row i {
                    min-width: 18px;
                }

                .loc-row span {
                    flex: 1;
                    min-width: 0;
                    overflow-wrap: anywhere;
                }

                .loc-row .pickup {
                    color: #2e7d32;
                }

                .loc-row .drop {
                    color: #e53935;
                }

                .divider {
                    height: 1px;
                    background: #e6e8f0;
                    margin: 12px 0;
                }

                .bottom-row {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    flex-wrap: nowrap;
                }

                .bottom-left {
                    display: flex;
                    align-items: center;
                    gap: 10px;
                    color: #6b7280;
                    font-size: 0.98rem;
                    flex-wrap: wrap;
                }

                .dot {
                    width: 4px;
                    height: 4px;
                    background: #cbd5e1;
                    border-radius: 50%;
                    display: inline-block;
                }

                .trip-type {
                    border: 1px solid #ffb74d;
                    color: #ff8a00;
                    background: #fff;
                    padding: 4px 10px;
                    border-radius: 20px;
                    font-weight: 600;
                    font-size: 0.92rem;
                }

                .bottom-right {
                    display: flex;
                    align-items: center;
                    gap: 10px;
                }

                .stars {
                    color: #ff9800;
                    font-size: 1.05rem;
                    display: flex;
                    gap: 4px;
                }

                .price {
                    color: #ff8a00;
                    font-weight: 700;
                    font-size: 1.1rem;
                }

                @media (max-width: 480px) {
                    .history-card {
                        padding: 12px;
                    }

                    .history-top {
                        align-items: flex-start;
                        flex-wrap: wrap;
                        gap: 6px;
                    }

                    .avatar {
                        width: 42px;
                        height: 42px;
                        font-size: 1.05rem;
                    }

                    .customer-name {
                        font-size: 1rem;
                    }

                    .sub-meta {
                        font-size: 0.88rem;
                        gap: 6px;
                        flex-wrap: wrap;
                    }

                    .status-area {
                        width: 100%;
                        justify-content: flex-end;
                        margin-top: 6px;
                    }

                    .chevron {
                        display: none;
                    }

                    .loc {
                        margin-top: 10px;
                    }

                    .loc-row {
                        align-items: flex-start;
                        gap: 8px;
                        font-size: 0.95rem;
                    }

                    .bottom-row {
                        flex-wrap: wrap;
                        row-gap: 8px;
                    }

                    .bottom-left {
                        font-size: 0.9rem;
                        gap: 8px;
                    }

                    .trip-type {
                        font-size: 0.88rem;
                        padding: 3px 8px;
                    }

                    .stars {
                        font-size: 1rem;
                    }

                    .price {
                        font-size: 1rem;
                    }

                    .bottom-right {
                        margin-left: auto;
                    }
                }
            </style>

            @forelse($completedTrips as $trip)
                @php
                    $initial = strtoupper(substr($trip->customer_name ?? 'U', 0, 1));
                    $dateStr = optional($trip->created_at)->format('Y-m-d');
                    $timeStr = optional($trip->created_at)->format('H:i');
                    // Duration in minutes (with decimals) if timestamps available
                    $startAt = $trip->picked_up_at ?? $trip->in_progress_at ?? $trip->assigned_at ?? $trip->created_at;
                    $endAt = $trip->completed_at ?? $trip->in_progress_at ?? $trip->picked_up_at;
                    $durationMin = null;
                    $durationText = null;
                    if ($startAt && $endAt) {
                        try {
                            $sec = $startAt->diffInSeconds($endAt);
                            $durationMin = $sec / 60; // may be fractional
                            $durationText = number_format((float) $durationMin, 2);
                        } catch (\Throwable $e) {
                            $durationMin = null;
                            $durationText = null;
                        }
                    }
                    // Destination display rule: round trip uses pickup as destination
                    $normalizedType = strtolower(str_replace(['_', ' '], '-', $trip->trip_type ?? ''));
                    $destinationShown = in_array($normalizedType, ['round-trip', 'roundtrip']) ? ($trip->pickup_location) : ($trip->destination);
                    $tripTypeLabel = $trip->trip_type ? ucwords(str_replace('-', ' ', $trip->trip_type)) : null; // one-way -> One Way
                    $amount = $trip->actual_fare ?? $trip->estimated_fare ?? 0;
                    $rating = (int) floor((float) ($trip->ride_rating ?? 0));
                    $distanceKm = $trip->distance_km ?? null; // render if your schema has it
                @endphp

                <div class="history-card" onclick="window.location='{{ route('driver.trip-details', $trip->id) }}'"
                    style="cursor: pointer;">
                    <div class="history-top">
                        <div class="avatar-and-meta">
                            <div class="avatar">{{ $initial }}</div>
                            <div class="meta">
                                <div class="customer-name">{{ $trip->customer_name ?? 'Unknown' }}</div>
                                <div class="sub-meta">
                                    <span><i class="fas fa-calendar-alt"></i> {{ $dateStr }}</span>
                                    <span class="dot"></span>
                                    <span><i class="fas fa-clock"></i> {{ $timeStr }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="status-area">
                            <span class="status-pill">completed</span>
                            <i class="fas fa-chevron-right chevron"></i>
                        </div>
                    </div>

                    <div class="loc">
                        <div class="loc-row"><i
                                class="fas fa-map-marker-alt pickup"></i><span>{{ $trip->pickup_location }}</span></div>
                        <div class="loc-row"><i class="fas fa-map-marker-alt drop"></i><span>{{ $destinationShown }}</span>
                        </div>
                    </div>

                    <div class="divider"></div>

                    <div class="bottom-row">
                        <div class="bottom-left">
                            @if(!is_null($durationText))
                                <span>{{ $durationText }} min</span>
                                @if($distanceKm)
                                    <span class="dot"></span>
                                @endif
                            @endif
                            @if($distanceKm)
                                <span>{{ (float) $distanceKm }} km</span>
                            @endif
                            @if($tripTypeLabel)
                                @if(!is_null($durationMin) || $distanceKm)
                                    <span class="dot"></span>
                                @endif
                                <span class="trip-type">{{ $tripTypeLabel }}</span>
                            @endif
                        </div>
                        <div class="bottom-right">
                            <div class="stars">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $rating)
                                        <i class="fas fa-star"></i>
                                    @else
                                        <i class="far fa-star" style="color:#ffcc80"></i>
                                    @endif
                                @endfor
                            </div>
                            <div class="price">&#8377;{{ number_format($amount, 0) }}</div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-route"></i>
                    </div>
                    <h3 data-i18n="no_completed">No completed trips yet</h3>
                    <p data-i18n="no_completed_sub">Your completed trips will appear here</p>
                </div>
            @endforelse

            @if($completedTrips->hasPages())
                <div class="pagination-wrapper">
                    {{ $completedTrips->links() }}
                </div>
            @endif
        </div>

        <!-- Upcoming Trips Tab -->
        <div id="upcomingTab" class="tab-content">
            @forelse($upcomingTrips as $trip)
                <div class="trip-card upcoming">
                    <div class="trip-header">
                        <div class="trip-info">
                            <span class="trip-date">{{ $trip->created_at->format('M d, Y') }}</span>
                            <span class="trip-time">{{ $trip->created_at->format('h:i A') }}</span>
                        </div>
                        <div class="trip-amount">৳{{ number_format($trip->actual_fare ?? $trip->estimated_fare ?? 0, 0) }}
                        </div>
                    </div>

                    <div class="trip-locations">
                        <div class="location-item">
                            <i class="fas fa-circle pickup-dot"></i>
                            <div class="location-details">
                                <span class="location-label">Pickup</span>
                                <span class="location-address">{{ $trip->pickup_location }}</span>
                            </div>
                        </div>
                        <div class="route-line"></div>
                        <div class="location-item">
                            <i class="fas fa-map-marker-alt drop-marker"></i>
                            <div class="location-details">
                                <span class="location-label">Drop</span>
                                @php
                                    $normalizedType = strtolower(str_replace(['_', ' '], '-', $trip->trip_type ?? ''));
                                    $destinationShown = in_array($normalizedType, ['round-trip', 'roundtrip']) ? ($trip->pickup_location) : ($trip->destination);
                                @endphp
                                <span class="location-address">{{ $destinationShown }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="trip-details">
                        <div class="detail-item">
                            <i class="fas fa-user"></i>
                            <span>{{ $trip->customer_name }}</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-phone"></i>
                            <span>{{ $trip->customer_phone }}</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-clock"></i>
                            <span>{{ $trip->created_at->diffForHumans() }}</span>
                        </div>
                    </div>

                    <div class="trip-status">
                        <span class="status-badge {{ $trip->booking_status }}">
                            @if($trip->booking_status === 'accepted')
                                <i class="fas fa-check"></i>
                                Accepted
                            @elseif($trip->booking_status === 'picked_up')
                                <i class="fas fa-car"></i>
                                Picked Up
                            @elseif($trip->booking_status === 'in_progress')
                                <i class="fas fa-road"></i>
                                In Progress
                            @endif
                        </span>
                    </div>

                    <div class="trip-actions">
                        <button class="btn-navigate"
                            onclick="openNavigation('{{ $trip->pickup_location }}', '{{ $destinationShown }}')">
                            <i class="fas fa-route"></i>
                            Navigate
                        </button>
                        <button class="btn-call" onclick="callCustomer('{{ $trip->customer_phone }}')">
                            <i class="fas fa-phone"></i>
                            Call
                        </button>

                        @if($trip->booking_status === 'accepted')
                            <button class="btn-status" onclick="updateTripStatus({{ $trip->id }}, 'picked_up')">
                                Mark Picked Up
                            </button>
                        @elseif($trip->booking_status === 'picked_up')
                            <button class="btn-status" onclick="updateTripStatus({{ $trip->id }}, 'in_progress')">
                                Start Trip
                            </button>
                        @elseif($trip->booking_status === 'in_progress')
                            <button class="btn-status" onclick="updateTripStatus({{ $trip->id }}, 'completed')">
                                Complete Trip
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h3 data-i18n="no_upcoming">No upcoming trips</h3>
                    <p data-i18n="no_upcoming_sub">Your accepted trips will appear here</p>
                </div>
            @endforelse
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

        <!-- Toast -->
        <div id="toast" class="toast"></div>
    </div>

    <script>
        // Set up CSRF token for AJAX requests
        window.csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        function showToast(message, type = 'info') {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.className = `toast show ${type}`;

            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // Translation Logic
        const translations = {
            en: {
                header_title: "My Trips",
                tab_completed: "Completed",
                tab_upcoming: "Upcoming",
                no_completed: "No completed trips yet",
                no_completed_sub: "Your completed trips will appear here",
                no_upcoming: "No upcoming trips",
                no_upcoming_sub: "Your accepted trips will appear here"
            },
            bn: {
                header_title: "আমার ট্রিপস",
                tab_completed: "সম্পন্ন",
                tab_upcoming: "আসন্ন",
                no_completed: "এখনও কোনও সম্পন্ন ট্রিপ নেই",
                no_completed_sub: "আপনার সম্পন্ন ট্রিপগুলি এখানে প্রদর্শিত হবে",
                no_upcoming: "কোনও আসন্ন ট্রিপ নেই",
                no_upcoming_sub: "আপনার গৃহীত ট্রিপগুলি এখানে প্রদর্শিত হবে"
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

        // Tab switching functionality
        document.addEventListener('DOMContentLoaded', function () {
            const tabButtons = document.querySelectorAll('.tab-button');
            const tabContents = document.querySelectorAll('.tab-content');

            tabButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const targetTab = this.getAttribute('data-tab');

                    // Remove active class from all buttons and contents
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    tabContents.forEach(content => content.classList.remove('active'));

                    // Add active class to clicked button and corresponding content
                    this.classList.add('active');
                    document.getElementById(targetTab + 'Tab').classList.add('active');
                });
            });
        });

        function openNavigation(pickup, drop) {
            const url = `https://www.google.com/maps/dir/${encodeURIComponent(pickup)}/${encodeURIComponent(drop)}`;
            window.open(url, '_blank');
        }

        function callCustomer(phone) {
            if (phone) {
                window.location.href = `tel:${phone}`;
            } else {
                showToast('Customer phone number not available', 'error');
            }
        }

        function updateTripStatus(tripId, status) {
            // Add loading state to button
            const button = event.target;
            const originalText = button.textContent;
            button.disabled = true;
            button.textContent = 'Updating...';
            button.classList.add('loading');

            fetch(`/driver/trip/${tripId}/status`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken
                },
                body: JSON.stringify({ status: status })
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    } else {
                        showToast(data.message || 'Failed to update trip status', 'error');
                        // Restore button state
                        button.disabled = false;
                        button.textContent = originalText;
                        button.classList.remove('loading');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Something went wrong. Please try again.', 'error');
                    // Restore button state
                    button.disabled = false;
                    button.textContent = originalText;
                    button.classList.remove('loading');
                });
        }
    </script>
</body>

</html>