@extends('customer.layouts.main')

@section('title', 'Initiate Request')

@section('hideHeader')@endsection
@section('hideBottomTabs')@endsection

@section('content')
    @push('head')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        <style>
            .topbar {
                display: flex;
                align-items: center;
                justify-content: center;
                height: 56px;
                border-bottom: 1px solid #eee;
                background: #fff;
                position: relative;
                z-index: 120;
                width: 100vw;
                left: 50%;
                transform: translateX(-50%);
            }

            .topbar .container {
                max-width: 1100px;
                margin: 0 auto;
                padding: 0 18px;
                width: 100%;
                position: relative;
                box-sizing: border-box;
            }

            .topbar .back-btn {
                position: absolute;
                left: 18px;
                top: 50%;
                transform: translateY(-50%);
                background: transparent;
                border: none;
                padding: 8px;
                display: flex;
                align-items: center;
                gap: 8px;
                cursor: pointer;
                color: var(--primary, #ff6b35);
            }

            .topbar h1 {
                margin: 0;
                font-size: 1.125rem;
                font-weight: 700;
                text-align: center;
            }

            /* Premium Cards Styling */
            .initiate-content {
                font-family: 'Poppins', sans-serif;
            }

            .service-cards, .trip-cards {
                display: flex;
                gap: 16px;
                justify-content: center;
                align-items: stretch;
                margin-top: 12px;
                flex-wrap: wrap;
            }

            .service-card, .trip-card {
                flex: 1 1 280px;
                min-width: 250px;
                max-width: 350px;
                aspect-ratio: 16/9;
                background: #111;
                padding: 24px 16px;
                border-radius: 20px;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                border: 1px solid rgba(255, 255, 255, 0.05);
                transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                position: relative;
                z-index: 2;
                overflow: hidden;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
                text-decoration: none !important;
            }

            .service-card::before, .trip-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(135deg, rgba(255, 107, 53, 0.1) 0%, transparent 100%);
                opacity: 0;
                transition: opacity 0.3s ease;
            }

            .service-card:hover, .trip-card:hover {
                transform: translateY(-8px) scale(1.02);
                background: #000;
                border-color: rgba(255, 107, 53, 0.3);
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            }

            .service-card.selected, .trip-card.selected {
                background: #000;
                border-color: #ff6b35;
                box-shadow: 0 0 20px rgba(255, 107, 53, 0.25);
                border-width: 2px;
            }

            .service-card:hover::before, .trip-card:hover::before,
            .service-card.selected::before, .trip-card.selected::before {
                opacity: 1;
            }

            .service-icon, .icon-wrap {
                width: 52px;
                height: 52px;
                margin-bottom: 12px;
                border-radius: 14px;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                position: relative;
                z-index: 1;
            }

            .service-hourly .service-icon { background: rgba(255, 107, 53, 0.12); }
            .service-daily .service-icon { background: rgba(239, 68, 68, 0.12); }
            .service-outstation .service-icon { background: rgba(16, 185, 129, 0.12); }
            .trip-round .icon-wrap { background: rgba(139, 92, 246, 0.12); }
            .trip-oneway .icon-wrap { background: rgba(59, 130, 246, 0.12); }

            .service-card:hover .service-icon, .service-card.selected .service-icon,
            .trip-card:hover .icon-wrap, .trip-card.selected .icon-wrap {
                transform: rotate(8deg) scale(1.1);
                background-color: var(--icon-bg-hover, #ff6b35);
            }

            .service-hourly:hover .service-icon, .service-hourly.selected .service-icon { --icon-bg-hover: #ff6b35; }
            .service-daily:hover .service-icon, .service-daily.selected .service-icon { --icon-bg-hover: #ef4444; }
            .service-outstation:hover .service-icon, .service-outstation.selected .service-icon { --icon-bg-hover: #10b981; }
            .trip-round:hover .icon-wrap, .trip-round.selected .icon-wrap { --icon-bg-hover: #8b5cf6; }
            .trip-oneway:hover .icon-wrap, .trip-oneway.selected .icon-wrap { --icon-bg-hover: #3b82f6; }

            .service-icon svg, .icon-wrap svg {
                width: 26px;
                height: 26px;
                transition: all 0.3s ease;
            }

            .service-card:hover svg, .service-card.selected svg,
            .trip-card:hover svg, .trip-card.selected svg {
                stroke: #fff !important;
            }

            .service-card .label, .trip-card .label {
                font-size: 1.05rem;
                font-weight: 600;
                color: rgba(255, 255, 255, 0.85);
                margin: 0;
            }

            .select-hint {
                position: absolute;
                bottom: 12px;
                left: 50%;
                transform: translateX(-50%) translateY(15px);
                font-size: 0.6rem;
                font-weight: 700;
                color: #ff6b35;
                text-transform: uppercase;
                letter-spacing: 0.8px;
                opacity: 0;
                transition: all 0.3s ease;
            }

            .service-card:hover .select-hint, .trip-card:hover .select-hint {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }

            @media (max-width: 768px) {
                .service-card, .trip-card {
                    flex: 1 1 calc(50% - 8px);
                    min-width: 0;
                    padding: 20px 12px;
                    aspect-ratio: auto;
                    min-height: 140px;
                }
                .select-hint { display: none; }
            }
        </style>
    @endpush
    <div class="topbar" role="banner">
        <div class="container" style="max-width:1100px;margin:0 auto;padding:0 18px;position:relative;">
            @auth
                <a href="{{ route('customer.dashboard') }}" class="back-btn" aria-label="Back"
                    style="position:absolute;left:0;top:50%;transform:translateY(-50%);background:transparent;border:none;padding:8px;text-decoration:none;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" style="color:var(--primary,#ff6b35)">
                        <path d="M15 18l-6-6 6-6" />
                    </svg>
                </a>
            @else
                <a href="/booking" class="back-btn" aria-label="Back"
                    style="position:absolute;left:0;top:50%;transform:translateY(-50%);background:transparent;border:none;padding:8px;text-decoration:none;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" style="color:var(--primary,#ff6b35)">
                        <path d="M15 18l-6-6 6-6" />
                    </svg>
                </a>
            @endauth
            <h1 style="margin:0;font-size:1.125rem;font-weight:700;text-align:center;">Plan your trip</h1>
        </div>
    </div>

    <!-- Choose your service -->
    <main class="initiate-content" style="padding:18px; display: none;">
        <div class="container" style="margin:0 auto;">
            <h2 style="margin:0 0 20px;text-align:left;font-size:1.25rem;font-weight:700;color:#1a1a1a;">Choose Your Service</h2>
            <div class="service-cards" role="tablist" aria-label="Choose your service">
                <input type="hidden" id="selected_service_initiate" name="selected_service_initiate" value="hourly">
                
                <div class="service-card service-hourly" data-service="hourly" role="tab" tabindex="0" aria-pressed="true">
                    <div class="service-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#ff6b35" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                    </div>
                    <div class="label">Hourly Driver</div>
                    <div class="select-hint">Select Service</div>
                </div>

                <div class="service-card service-daily" data-service="daily" role="tab" tabindex="0" aria-pressed="false">
                    <div class="service-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                            <line x1="16" y1="2" x2="16" y2="6" />
                            <line x1="8" y1="2" x2="8" y2="6" />
                            <line x1="3" y1="10" x2="21" y2="10" />
                        </svg>
                    </div>
                    <div class="label">Daily Driver</div>
                    <div class="select-hint">Select Service</div>
                </div>

                <div class="service-card service-outstation" data-service="outstation" role="tab" tabindex="0" aria-pressed="false">
                    <div class="service-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                    </div>
                    <div class="label">Out-station</div>
                    <div class="select-hint">Select Service</div>
                </div>
            </div>
        </div>
    </main>

    <!-- Choose your trip type -->
    <section class="initiate-content" style="padding:0 18px 18px; display: none;">
        <div class="container" style="margin:0 auto;">
            <h3 style="margin:0px 0 20px;font-size:1.25rem;font-weight:700;color:#1a1a1a;">Choose Trip Type</h3>
            <div class="trip-cards" role="tablist" aria-label="Choose trip type">
                <input type="hidden" id="selected_trip_type_initiate" name="selected_trip_type_initiate" value="round-trip">
                <div class="trip-card trip-round" data-trip="round-trip" role="tab" tabindex="0" aria-pressed="true">
                    <div class="icon-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#8b5cf6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M23 4v6h-6"></path>
                            <path d="M1 20v-6h6"></path>
                            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
                        </svg>
                    </div>
                    <div class="label">Round Trip</div>
                    <div class="select-hint">Select Trip</div>
                </div>
                <div class="trip-card trip-oneway" data-trip="one-way" role="tab" tabindex="0" aria-pressed="false">
                    <div class="icon-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </div>
                    <div class="label">One Way Trip</div>
                    <div class="select-hint">Select Trip</div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .location-steps {
            padding: 12px 18px;
        }

        .location-steps .steps-row {
            display: flex;
            gap: 12px;
            align-items: stretch;
        }

        .location-steps .steps-icons {
            width: 36px;
            display: flex;
            flex-direction: column;
            align-items: center;
            box-sizing: border-box;
            padding-top: 6px;
            align-self: stretch;
        }

        .location-steps .marker {
            width: 14px;
            height: 14px;
            background: #000;
            border-radius: 999px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
        }

        .location-steps .marker.end {
            width: 12px;
            height: 12px;
            border-radius: 3px;
        }

        .location-steps .line {
            width: 2px;
            background: #000;
            flex: 1 1 auto;
            margin: 6px 0;
            opacity: 0.9;
        }

        .location-steps .steps-fields {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .location-steps .loc-field {
            background: #efefef;
            /* reduced vertical padding for ~20% height reduction */
            padding: 10px 12px;
            border-radius: 4px;
            /* keep readable size but slightly reduced so text doesn't get zoomed on mobile */
            font-size: 1rem;
            line-height: 1.2;
            color: #0b1228;
            box-shadow: 0 1px 0 rgba(0, 0, 0, 0.03) inset;
            border: none;
            width: 100%;
            display: block;
            outline: none;
            -webkit-appearance: none;
            -webkit-text-size-adjust: 100%;
        }

        @media (max-width:700px) {
            .location-steps {
                padding: 10px 12px;
            }

            .location-steps .loc-field {
                font-size: 0.95rem;
                padding: 8px 10px;
            }
        }
    </style>

    <style>
        .selection-badges {
            display: flex;
            gap: 10px;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }

        .badge-item {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .badge-service {
            background: #fff5eb;
            color: #ff6b35;
            border: 1px solid #ffe8d4;
        }

        .badge-trip {
            background: #eff6ff;
            color: #3b82f6;
            border: 1px solid #dbeafe;
        }

        .badge-item i {
            font-size: 0.9rem;
        }

        .dropdown-wrapper {
            position: relative;
            cursor: pointer;
        }

        .badge-item .caret {
            margin-left: 8px;
            font-size: 0.7rem;
            opacity: 0.7;
            transition: transform 140ms ease;
        }

        .dropdown-wrapper.active .caret {
            transform: rotate(180deg);
        }

        .badge-menu {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border: 1px solid #eee;
            min-width: 160px;
            display: none;
            flex-direction: column;
            padding: 8px;
            z-index: 1000;
            overflow: hidden;
            animation: fadeInDown 140ms ease;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown-wrapper.active .badge-menu {
            display: flex;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            color: #334155;
            transition: all 140ms ease;
        }

        .menu-item:hover {
            background: #f8fafc;
            color: #ff6b35;
        }

        .menu-item.selected {
            background: #fff5eb;
            color: #ff6b35;
        }

        .menu-item i {
            width: 16px;
            text-align: center;
        }

        /* Hide default Google Places dropdown */
        .pac-container {
            display: none !important;
            visibility: hidden !important;
        }
    </style>

    <div class="location-steps" aria-label="Pickup and destination">
        <div class="container" style="max-width:1100px;margin:0 auto;padding:0 18px;">
            <input type="hidden" id="selected_service_initiate" name="selected_service_initiate" value="">
            <input type="hidden" id="selected_trip_type_initiate" name="selected_trip_type_initiate" value="">
            <div id="selection-badges" class="selection-badges">
                <!-- Badges will be populated by JS -->
            </div>
            <div class="steps-row">
                <div class="steps-icons" aria-hidden="true">
                    <div class="marker start" title="Current location"></div>
                    <div class="line" aria-hidden="true"></div>
                    <div class="marker end" title="Destination"></div>
                </div>
                <div class="steps-fields">
                    <input type="text" id="pickup_location" name="pickup_location" class="loc-field"
                        placeholder="Enter pickup location" autocomplete="off" />
                    <input type="text" id="destination_location" name="destination" class="loc-field"
                        placeholder="Enter destination" autocomplete="off" />
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Locations Section -->
    <div id="recent-locations-section" class="recent-locations-section" style="display:none;padding:0 18px 12px;">
        <div class="container" style="max-width:1100px;margin:0 auto;">
            <h3 style="margin:0 0 12px;font-size:0.95rem;font-weight:500;color:#64748b;">Recent Searches</h3>
            <div id="recent-locations-list" class="recent-locations-list">
                <!-- Recent locations will be populated here by JavaScript -->
            </div>
        </div>
    </div>

    <!-- Suggestions Section (Custom Autocomplete) -->
    <div id="suggestions-section" class="recent-locations-section" style="display:none;padding:0 18px 18px;">
        <div class="container" style="max-width:1100px;margin:0 auto;">
            <h3 id="suggestions-title" style="margin:0 0 12px;font-size:0.95rem;font-weight:500;color:#64748b;">
                Suggestions
            </h3>
            <div id="suggestions-list" class="recent-locations-list">
                <!-- Suggestions will be populated here by JavaScript -->
            </div>
        </div>
    </div>

    <!-- Map Selection Option -->
    <div id="map-selection-section" style="padding:0 18px 18px;">
        <div class="container" style="max-width:1100px;margin:0 auto; border-top:1px solid #eee; padding-top:12px;">
            <div class="recent-location-item" id="set-location-on-map-btn" style="cursor:pointer;">
                <div class="recent-location-icon" style="background: rgba(59, 130, 246, 0.1);">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#3b82f6">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" />
                        <circle cx="12" cy="9" r="2.5" fill="#fff" />
                    </svg>
                </div>
                <div class="recent-location-text" style="font-weight: 500;">Set location on map</div>
            </div>
        </div>
    </div>

    <style>
        .recent-locations-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .recent-location-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            cursor: pointer;
            transition: all 140ms ease;
        }

        .recent-location-item:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .recent-location-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255, 107, 53, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .recent-location-icon svg {
            width: 18px;
            height: 18px;
            color: #ff6b35;
        }

        .recent-location-text {
            flex: 1;
            font-size: 0.9rem;
            color: #334155;
            line-height: 1.4;
        }
    </style>


@endsection

@push('scripts')
    <script>
        (function () {
            function setSelected(service) {
                const cards = document.querySelectorAll('.service-card[data-service]');
                const hidden = document.getElementById('selected_service_initiate');
                cards.forEach(c => {
                    const is = c.dataset.service === service;
                    c.classList.toggle('selected', is);
                    c.setAttribute('aria-pressed', is ? 'true' : 'false');
                });
                if (hidden) hidden.value = service;

                // Save to localStorage for badges and persistence
                try {
                    localStorage.setItem('selected_service', service);
                    console.debug('[setSelected] selected_service set to', service);
                } catch (e) {
                    console.warn('[setSelected] failed to set localStorage selected_service', e);
                }
                if (typeof renderSelectionBadges === 'function') {
                    renderSelectionBadges();
                }
            }
            document.addEventListener('click', function (e) {
                const card = e.target.closest && e.target.closest('.service-card[data-service]');
                if (!card) return;
                setSelected(card.dataset.service);
            });
            // init
            document.addEventListener('DOMContentLoaded', function () {
                // Check localStorage for saved selection from home page
                let current = localStorage.getItem('selected_service');
                if (current) {
                    current = current.toLowerCase();
                } else {
                    current = document.getElementById('selected_service_initiate')?.value || 'hourly';
                }
                setSelected(current);
            });

            window.setSelected = setSelected;
        })();
    </script>
    <script>
        (function () {
            function setTrip(selected) {
                const cards = document.querySelectorAll('.trip-card[data-trip]');
                const hidden = document.getElementById('selected_trip_type_initiate');
                cards.forEach(c => {
                    const is = c.dataset.trip === selected;
                    c.classList.toggle('selected', is);
                    c.setAttribute('aria-pressed', is ? 'true' : 'false');
                });
                if (hidden) hidden.value = selected;

                // Save to localStorage for badges and persistence
                localStorage.setItem('selected_trip_type', selected);
                if (typeof renderSelectionBadges === 'function') {
                    renderSelectionBadges();
                }
            }
            document.addEventListener('click', function (e) {
                const card = e.target.closest && e.target.closest('.trip-card[data-trip]');
                if (!card) return;
                setTrip(card.dataset.trip);
            });
            document.addEventListener('DOMContentLoaded', function () {
                // Check localStorage for saved selection from home page
                let current = localStorage.getItem('selected_trip_type');
                if (!current) {
                    current = document.getElementById('selected_trip_type_initiate')?.value || 'round-trip';
                }
                setTrip(current);
            });

            window.setTrip = setTrip;
        })();
    </script>

    <script>
        // Custom Google Places Autocomplete Implementation
        let autocompleteService;
        let placesService;
        let geocoder;
        let savedCityBounds = null; // google.maps.LatLngBounds biased from saved cities
        let savedCitiesList = [];

        function initAutocomplete() {
            // Fetch saved cities to build a biasing bounds
            fetch('/api/saved-cities').then(r => r.json()).then(data => {
                try {
                    if (Array.isArray(data) && data.length > 0) {
                        savedCitiesList = data;
                        if (window.google && google.maps) {
                            let minLat = 90,
                                minLng = 180,
                                maxLat = -90,
                                maxLng = -180;
                            data.forEach(c => {
                                if (c.bbox && c.bbox.sw && c.bbox.ne) {
                                    const sw = c.bbox.sw;
                                    const ne = c.bbox.ne;
                                    minLat = Math.min(minLat, parseFloat(sw.lat));
                                    minLng = Math.min(minLng, parseFloat(sw.lng));
                                    maxLat = Math.max(maxLat, parseFloat(ne.lat));
                                    maxLng = Math.max(maxLng, parseFloat(ne.lng));
                                }
                            });
                            if (minLat <= maxLat && minLng <= maxLng) {
                                savedCityBounds = new google.maps.LatLngBounds(
                                    new google.maps.LatLng(minLat, minLng),
                                    new google.maps.LatLng(maxLat, maxLng)
                                );
                            }
                        }
                    }
                } catch (err) {
                    console.warn('Failed to build saved city bounds', err);
                }
            }).catch(() => {
                // ignore
            });













            if (!window.google || !google.maps || !google.maps.places) {
                console.warn('Google Maps API not loaded');
                return;
            }

            autocompleteService = new google.maps.places.AutocompleteService();
            // PlacesService requires a map or an element
            placesService = new google.maps.places.PlacesService(document.createElement('div'));
            // Geocoder for resolving addresses from recent list
            geocoder = new google.maps.Geocoder();

            const pickupInput = document.getElementById('pickup_location');
            const destinationInput = document.getElementById('destination_location');

            if (!pickupInput || !destinationInput) return;

            const handleInput = (e, target) => {
                const query = e.target.value;
                if (!query || query.trim().length < 2) {
                    hideSuggestions();
                    return;
                }

                const req = {
                    input: query,
                    types: ['geocode'],
                };
                if (savedCityBounds) {
                    req.bounds = savedCityBounds;
                }
                autocompleteService.getPlacePredictions(req, (predictions, status) => {
                    if (status === google.maps.places.PlacesServiceStatus.OK && predictions) {
                        displaySuggestions(predictions, target);
                    } else {
                        hideSuggestions();
                    }
                });
            };

            pickupInput.addEventListener('input', (e) => handleInput(e, 'pickup'));
            destinationInput.addEventListener('input', (e) => handleInput(e, 'destination'));

            // Track active field on focus
            pickupInput.addEventListener('focus', () => localStorage.setItem('location_target', 'pickup'));
            destinationInput.addEventListener('focus', () => localStorage.setItem('location_target', 'destination'));

            // Focus listener to clear suggestions when clicking another field or outside
            document.addEventListener('click', (e) => {
                if (!e.target.closest('.loc-field') && !e.target.closest('#suggestions-section')) {
                    hideSuggestions();
                }
            });
        }

        function displaySuggestions(predictions, target) {
            const section = document.getElementById('suggestions-section');
            const listContainer = document.getElementById('suggestions-list');
            const recentSection = document.getElementById('recent-locations-section');
            const mapSection = document.getElementById('map-selection-section');

            if (!section || !listContainer) return;

            // Hide normal sections
            if (recentSection) recentSection.style.display = 'none';
            if (mapSection) mapSection.style.display = 'none';

            section.style.display = 'block';
            listContainer.innerHTML = '';

            predictions.forEach(prediction => {
                const item = document.createElement('div');
                item.className = 'recent-location-item';
                item.innerHTML = `
                                                    <div class="recent-location-icon" style="background: rgba(255, 107, 53, 0.1);">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                            style="color: #ff6b35;">
                                                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                                            <circle cx="12" cy="10" r="3"></circle>
                                                        </svg>
                                                    </div>
                                                    <div class="recent-location-text">
                                                        <div style="font-weight:600; font-size: 0.95rem;">${prediction.structured_formatting.main_text}</div>
                                                        <div style="font-size:0.8rem; color:#64748b;">${prediction.structured_formatting.secondary_text || ''}</div>
                                                    </div>
                                                `;

                item.addEventListener('mousedown', (e) => {
                    e.preventDefault(); // Prevent blur from firing on the input field
                    console.log('Suggestion selected:', prediction.description);
                    selectPrediction(prediction, target);
                });

                listContainer.appendChild(item);
            });
        }

        function selectPrediction(prediction, target) {
            const inputId = target === 'pickup' ? 'pickup_location' : 'destination_location';
            const input = document.getElementById(inputId);
            const address = prediction.description;

            if (input) {
                console.log('Filling input', inputId, 'with:', address);
                input.value = address;
                input.dispatchEvent(new Event('change', {
                    bubbles: true
                })); // Ensure any change listeners fire
                input.focus();

                // Immediately save to history
                if (typeof window.saveLocationToRecent === 'function') {
                    window.saveLocationToRecent(address);
                }

                // Try to resolve place geometry then validate against saved cities
                if (placesService && prediction.place_id) {
                    placesService.getDetails({
                        placeId: prediction.place_id
                    }, function (place, status) {
                        if (status === google.maps.places.PlacesServiceStatus.OK && place && place.geometry && place
                            .geometry.location) {
                            const lat = place.geometry.location.lat();
                            const lng = place.geometry.location.lng();
                            // CSRF token if available
                            const tokenMeta = document.querySelector('meta[name="csrf-token"]');
                            const headers = {
                                'Content-Type': 'application/json'
                            };
                            if (tokenMeta) headers['X-CSRF-TOKEN'] = tokenMeta.getAttribute('content');

                            fetch('/api/places/validate', {
                                method: 'POST',
                                headers: headers,
                                body: JSON.stringify({
                                    lat: lat,
                                    lng: lng
                                })
                            }).then(r => r.json()).then(json => {
                                // remove prior warning
                                const existing = document.getElementById(inputId + '-outside-warning');
                                if (existing) existing.remove();

                                if (json && json.inside === false) {
                                    // If destination field and outside pickup boundary, auto-select outstation and proceed
                                    if (target === 'destination') {
                                        // Keep the destination value, persist it and switch to Outstation
                                        localStorage.setItem('destination_address', input.value || address);
                                        if (typeof setSelected === 'function') setSelected('outstation');
                                        setTimeout(checkAndRedirect, 100);
                                    } else {
                                        // Build friendly message listing saved city names (comma separated)
                                        let areaNames = 'our service area';
                                        try {
                                            if (Array.isArray(savedCitiesList) && savedCitiesList.length >
                                                0) {
                                                areaNames = savedCitiesList.map(c => c.name).join(' | ');
                                            } else if (json.city) {
                                                areaNames = json.city;
                                            }
                                        } catch (e) {
                                            areaNames = json.city || 'our service area';
                                        }

                                        const note = document.createElement('div');
                                        note.id = inputId + '-outside-warning';
                                        note.style.marginTop = '6px';
                                        note.style.fontSize = '0.9rem';
                                        note.style.color = '#b91c1c';
                                        note.style.fontWeight = '600';
                                        note.textContent =
                                            `Currently we only operate within ${areaNames}.`;

                                        // Clear the field and insert message
                                        input.value = '';
                                        input.parentNode.insertBefore(note, input.nextSibling);
                                        input.focus();
                                        console.warn('Place outside saved service area', json);
                                    }
                                } else if (json && json.inside === true) {
                                    // success: ensure field remains filled and optionally show matched city
                                    // store validation result per target for cross-field logic
                                    window.lastValidatedSavedCity = window.lastValidatedSavedCity || {};
                                    window.lastValidatedSavedCity[target] = {
                                        inside: true,
                                        city: json.city || null,
                                        city_id: json.city_id || null
                                    };

                                    if (json.city) {
                                        const existingOk = document.getElementById(inputId +
                                            '-inside-note');
                                        if (existingOk) existingOk.remove();
                                        const ok = document.createElement('div');
                                        ok.id = inputId + '-inside-note';
                                        ok.style.marginTop = '6px';
                                        ok.style.fontSize = '0.85rem';
                                        ok.style.color = '#065f46';
                                        ok.textContent = `Inside ${json.city}.`;
                                        input.parentNode.insertBefore(ok, input.nextSibling);
                                        setTimeout(() => {
                                            if (ok && ok.parentNode) ok.parentNode.removeChild(ok);
                                        }, 3000);
                                    }

                                    // Ensure pickup validation exists before deciding service.
                                    (async function () {
                                        async function validatePickupIfMissing() {
                                            const validated = window.lastValidatedSavedCity ||
                                                {};
                                            if (validated.pickup) return;
                                            const pickupInput = document.getElementById(
                                                'pickup_location');
                                            if (!pickupInput || !pickupInput.value) return;
                                            if (typeof geocoder !== 'undefined' && geocoder) {
                                                return new Promise((resolve) => {
                                                    geocoder.geocode({
                                                        address: pickupInput
                                                            .value
                                                    }, function (results,
                                                        status) {
                                                        if (status === google
                                                            .maps.GeocoderStatus
                                                            .OK && results &&
                                                            results[0] &&
                                                            results[0]
                                                                .geometry &&
                                                            results[0].geometry
                                                                .location) {
                                                            const loc = results[
                                                                0].geometry
                                                                .location;
                                                            fetch('/api/places/validate', {
                                                                method: 'POST',
                                                                headers: (
                                                                    document
                                                                        .querySelector(
                                                                            'meta[name=\"csrf-token\"]'
                                                                        ) ?
                                                                        {
                                                                            'Content-Type': 'application/json',
                                                                            'X-CSRF-TOKEN': document
                                                                                .querySelector(
                                                                                    'meta[name=\"csrf-token\"]'
                                                                                )
                                                                                .getAttribute(
                                                                                    'content'
                                                                                )
                                                                        } :
                                                                        {
                                                                            'Content-Type': 'application/json'
                                                                        }
                                                                ),
                                                                body: JSON
                                                                    .stringify({
                                                                        lat: loc
                                                                            .lat(),
                                                                        lng: loc
                                                                            .lng()
                                                                    })
                                                            }).then(r => r
                                                                .json())
                                                                .then(res => {
                                                                    if (res &&
                                                                        res
                                                                            .inside ===
                                                                        true
                                                                    ) {
                                                                        window
                                                                            .lastValidatedSavedCity =
                                                                            window
                                                                                .lastValidatedSavedCity ||
                                                                            {};
                                                                        window
                                                                            .lastValidatedSavedCity
                                                                            .pickup = {
                                                                            inside: true,
                                                                            city: res
                                                                                .city ||
                                                                                null,
                                                                            city_id: res
                                                                                .city_id ||
                                                                                null
                                                                        };
                                                                    }
                                                                    resolve
                                                                        ();
                                                                }).catch(() =>
                                                                    resolve());
                                                        } else {
                                                            resolve();
                                                        }
                                                    });
                                                });
                                            }
                                        }

                                        try {
                                            await validatePickupIfMissing();
                                        } catch (e) {
                                            /* ignore */
                                        }

                                        try {
                                            const validated = window.lastValidatedSavedCity || {};
                                            const pickupInfo = validated.pickup || null;
                                            const destInfo = validated.destination || (target ===
                                                'destination' ? {
                                                inside: true,
                                                city_id: json.city_id || null
                                            } : null);
                                            if (pickupInfo && pickupInfo.inside === true) {
                                                if (destInfo && destInfo.inside === true &&
                                                    pickupInfo.city_id && destInfo.city_id) {
                                                    if (String(pickupInfo.city_id) === String(
                                                        destInfo.city_id)) {
                                                        if (typeof setSelected === 'function')
                                                            setSelected('hourly');
                                                    } else {
                                                        if (typeof setSelected === 'function')
                                                            setSelected('outstation');
                                                    }
                                                } else if (destInfo && destInfo.inside === false) {
                                                    // destination validated as outside -> outstation
                                                    if (typeof setSelected === 'function')
                                                        setSelected('outstation');
                                                }
                                                // If destInfo is missing, keep current selection
                                            }
                                        } catch (e) {
                                            console.warn('Auto service selection failed', e);
                                        }

                                        setTimeout(checkAndRedirect, 100);
                                    })();
                                }
                            }).catch(err => {
                                console.warn('Validation request failed', err);
                                // If validation request fails, proceed with existing behavior
                                setTimeout(checkAndRedirect, 100);
                            });
                        }
                    });
                }

                // If we didn't run places validation (because placesService or place_id missing),
                // proceed with existing redirect behavior. Otherwise, checkAndRedirect will be
                // called after successful validation inside the fetch handler (or on fetch error).
                if (!(placesService && prediction.place_id)) {
                    setTimeout(checkAndRedirect, 100);
                }
            }
            hideSuggestions();
        }

        function checkAndRedirect() {
            const pickup = document.getElementById('pickup_location')?.value;
            const destInput = document.getElementById('destination_location');
            const dest = destInput?.value;
            const destVisible = destInput && destInput.style.display !== 'none';

            if (!pickup || pickup.trim() === '') return;

            if (destVisible) {
                if (!dest || dest.trim() === '') return;
            }

            // Save to localStorage for use on booking page
            localStorage.setItem('pickup_address', pickup.trim());
            if (destVisible && dest) {
                localStorage.setItem('destination_address', dest.trim());
            } else {
                localStorage.removeItem('destination_address');
            }

            // If we reached here, required fields are filled
            // Ensure selected_service is persisted before navigation (defensive)
            try {
                const hiddenSvc = document.getElementById('selected_service_initiate');
                const svc = (hiddenSvc && hiddenSvc.value) ? hiddenSvc.value : (localStorage.getItem('selected_service') ||
                    'hourly');
                localStorage.setItem('selected_service', svc);
                console.debug('[checkAndRedirect] persisted selected_service=', svc);
            } catch (e) {
                console.warn('[checkAndRedirect] failed to persist selected_service', e);
            }
            window.location.href = '/booking';
        }

        // Decide service based on validated pickup/destination per rules:
        // - pickup must be inside saved city otherwise blocked elsewhere
        // - if pickup inside and destination inside and same city -> hourly
        // - else if pickup inside -> outstation
        function checkAutoSelectService() {
            try {
                const validated = window.lastValidatedSavedCity || {};
                console.debug('[checkAutoSelectService] validated state:', validated);
                const pickupInfo = validated.pickup || null;
                const destInfo = validated.destination || null;
                if (!pickupInfo || pickupInfo.inside !== true) {
                    // pickup not validated/inside -> do nothing here (pickup handler clears if outside)
                    console.debug('[checkAutoSelectService] pickup not validated or not inside', pickupInfo);
                    return;
                }
                if (destInfo && pickupInfo.city_id) {
                    if (destInfo.inside === true && destInfo.city_id) {
                        if (String(pickupInfo.city_id) === String(destInfo.city_id)) {
                            if (typeof setSelected === 'function') setSelected('hourly');
                        } else {
                            if (typeof setSelected === 'function') setSelected('outstation');
                        }
                    } else if (destInfo.inside === false) {
                        // destination confirmed outside -> outstation
                        if (typeof setSelected === 'function') setSelected('outstation');
                    }
                }
            } catch (e) {
                console.warn('checkAutoSelectService error', e);
            }
        }

        // Validate pickup input by geocoding and calling /api/places/validate if pickup not already validated.
        function validatePickupFromInput() {
            return new Promise((resolve) => {
                try {
                    const pickupInput = document.getElementById('pickup_location');
                    if (!pickupInput || !pickupInput.value) return resolve();
                    const validated = window.lastValidatedSavedCity || {};
                    if (validated.pickup) return resolve();
                    if (typeof geocoder === 'undefined' || !geocoder) return resolve();
                    geocoder.geocode({
                        address: pickupInput.value
                    }, function (results, status) {
                        if (status === google.maps.GeocoderStatus.OK && results && results[0] && results[0]
                            .geometry && results[0].geometry.location) {
                            const loc = results[0].geometry.location;
                            fetch('/api/places/validate', {
                                method: 'POST',
                                headers: (document.querySelector('meta[name=\"csrf-token\"]') ? {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector(
                                        'meta[name=\"csrf-token\"]').getAttribute(
                                            'content')
                                } : {
                                    'Content-Type': 'application/json'
                                }),
                                body: JSON.stringify({
                                    lat: loc.lat(),
                                    lng: loc.lng()
                                })
                            }).then(r => r.json()).then(res => {
                                if (res && res.inside === true) {
                                    window.lastValidatedSavedCity = window.lastValidatedSavedCity ||
                                        {};
                                    window.lastValidatedSavedCity.pickup = {
                                        inside: true,
                                        city: res.city || null,
                                        city_id: res.city_id || null
                                    };
                                } else {
                                    // pickup outside - handled elsewhere when validation performed via normal flow
                                }
                                resolve();
                            }).catch(() => resolve());
                        } else resolve();
                    });
                } catch (e) {
                    resolve();
                }
            });
        }

        // Validate destination input similarly if missing validation
        function validateDestinationFromInput() {
            return new Promise((resolve) => {
                try {
                    const destInput = document.getElementById('destination_location');
                    if (!destInput || !destInput.value) return resolve();
                    const validated = window.lastValidatedSavedCity || {};
                    if (validated.destination) return resolve();
                    if (typeof geocoder === 'undefined' || !geocoder) return resolve();
                    geocoder.geocode({
                        address: destInput.value
                    }, function (results, status) {
                        if (status === google.maps.GeocoderStatus.OK && results && results[0] && results[0]
                            .geometry && results[0].geometry.location) {
                            const loc = results[0].geometry.location;
                            fetch('/api/places/validate', {
                                method: 'POST',
                                headers: (document.querySelector('meta[name=\"csrf-token\"]') ? {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector(
                                        'meta[name=\"csrf-token\"]').getAttribute(
                                            'content')
                                } : {
                                    'Content-Type': 'application/json'
                                }),
                                body: JSON.stringify({
                                    lat: loc.lat(),
                                    lng: loc.lng()
                                })
                            }).then(r => r.json()).then(res => {
                                if (res && res.inside === true) {
                                    window.lastValidatedSavedCity = window.lastValidatedSavedCity ||
                                        {};
                                    window.lastValidatedSavedCity.destination = {
                                        inside: true,
                                        city: res.city || null,
                                        city_id: res.city_id || null
                                    };
                                }
                                resolve();
                            }).catch(() => resolve());
                        } else resolve();
                    });
                } catch (e) {
                    resolve();
                }
            });
        }

        function hideSuggestions() {
            const section = document.getElementById('suggestions-section');
            const recentSection = document.getElementById('recent-locations-section');
            const mapSection = document.getElementById('map-selection-section');

            if (section) section.style.display = 'none';

            // Re-run displayRecentLocations to decide if history should show
            if (typeof displayRecentLocations === 'function') {
                displayRecentLocations();
            }
            if (mapSection) mapSection.style.display = 'block';
        }

        window.initAutocomplete = initAutocomplete;
    </script>

    <script>
        // Recent Locations Management
        (function () {
            function getRecentLocations() {
                try {
                    const locations = localStorage.getItem('recent_locations');
                    return locations ? JSON.parse(locations) : [];
                } catch (e) {
                    console.warn('Failed to retrieve recent locations', e);
                    return [];
                }
            }

            function saveLocationToRecent(address) {
                if (!address || address.trim() === '') return;

                try {
                    let locations = getRecentLocations();

                    // Remove duplicate if exists
                    locations = locations.filter(loc => loc !== address);

                    // Add to beginning
                    locations.unshift(address);

                    // Keep only last 3
                    locations = locations.slice(0, 3);

                    localStorage.setItem('recent_locations', JSON.stringify(locations));

                    // Refresh display
                    displayRecentLocations();
                } catch (e) {
                    console.warn('Failed to save recent location', e);
                }
            }

            function displayRecentLocations() {
                const section = document.getElementById('recent-locations-section');
                const listContainer = document.getElementById('recent-locations-list');

                if (!section || !listContainer) return;

                const locations = getRecentLocations();

                // Hide section if no locations
                if (locations.length === 0) {
                    section.style.display = 'none';
                    return;
                }

                // Show section and populate
                section.style.display = 'block';
                listContainer.innerHTML = '';

                locations.forEach(location => {
                    // Extract address string from either string or object format
                    const addressText = typeof location === 'string' ? location : (location.address || '');

                    // Skip invalid entries
                    if (!addressText || addressText === '[object Object]') return;

                    const item = document.createElement('div');
                    item.className = 'recent-location-item';
                    item.innerHTML = `
                                                                                                            <div class="recent-location-icon">
                                                                                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                                                                                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/>
                                                                                                                    <circle cx="12" cy="9" r="2.5" fill="#fff"/>
                                                                                                                </svg>
                                                                                                            </div>
                                                                                                            <div class="recent-location-text">${addressText}</div>
                                                                                                        `;

                    // Mousedown handler to populate the active field
                    // Using mousedown instead of click prevents the input's blur event from firing and destroying the list before the click registers
                    item.addEventListener('mousedown', function (e) {
                        e.preventDefault();
                        const target = localStorage.getItem('location_target') || 'pickup';
                        const inputId = target === 'pickup' ? 'pickup_location' :
                            'destination_location';
                        const input = document.getElementById(inputId);
                        if (!input) return;

                        // Tentatively fill input while we validate
                        input.value = addressText;
                        input.dispatchEvent(new Event('change', {
                            bubbles: true
                        }));
                        input.focus();

                        // Try to geocode the address and validate against saved cities
                        if (typeof geocoder !== 'undefined' && geocoder) {
                            geocoder.geocode({
                                address: addressText
                            }, function (results, status) {
                                if (status === google.maps.GeocoderStatus.OK && results &&
                                    results[0] && results[0].geometry && results[0].geometry
                                        .location) {
                                    const loc = results[0].geometry.location;
                                    const lat = loc.lat();
                                    const lng = loc.lng();

                                    const tokenMeta = document.querySelector(
                                        'meta[name="csrf-token"]');
                                    const headers = {
                                        'Content-Type': 'application/json'
                                    };
                                    if (tokenMeta) headers['X-CSRF-TOKEN'] = tokenMeta
                                        .getAttribute('content');

                                    fetch('/api/places/validate', {
                                        method: 'POST',
                                        headers: headers,
                                        body: JSON.stringify({
                                            lat: lat,
                                            lng: lng
                                        })
                                    }).then(r => r.json()).then(json => {
                                        // remove prior warning
                                        const existing = document.getElementById(
                                            inputId + '-outside-warning');
                                        if (existing) existing.remove();

                                        if (json && json.inside === false) {
                                            // If destination and outside pickup boundary, auto-select outstation and proceed
                                            if (target === 'destination') {
                                                // Keep destination, persist it and switch to Outstation
                                                localStorage.setItem(
                                                    'destination_address', input
                                                        .value || addressText);
                                                if (typeof setSelected === 'function')
                                                    setSelected('outstation');
                                                setTimeout(checkAndRedirect, 100);
                                            } else {
                                                // Build friendly message listing saved city names (comma separated)
                                                let areaNames = 'our service area';
                                                try {
                                                    if (Array.isArray(
                                                        savedCitiesList) &&
                                                        savedCitiesList.length > 0) {
                                                        areaNames = savedCitiesList.map(
                                                            c =>
                                                                c.name).join(' | ');
                                                    } else if (json.city) {
                                                        areaNames = json.city;
                                                    }
                                                } catch (e) {
                                                    areaNames = json.city ||
                                                        'our service area';
                                                }

                                                const note = document.createElement(
                                                    'div');
                                                note.id = inputId + '-outside-warning';
                                                note.style.marginTop = '6px';
                                                note.style.fontSize = '0.9rem';
                                                note.style.color = '#b91c1c';
                                                note.style.fontWeight = '600';
                                                note.textContent =
                                                    `Currently we only operate within ${areaNames}.`;

                                                // Clear the field and insert message
                                                input.value = '';
                                                input.parentNode.insertBefore(note,
                                                    input
                                                        .nextSibling);
                                                input.focus();
                                                console.warn(
                                                    'Recent place outside saved service area',
                                                    json);
                                            }
                                        } else if (json && json.inside === true) {
                                            // store validation result per target for cross-field logic
                                            const tgt = inputId === 'pickup_location' ?
                                                'pickup' : 'destination';
                                            window.lastValidatedSavedCity = window
                                                .lastValidatedSavedCity || {};
                                            window.lastValidatedSavedCity[tgt] = {
                                                inside: true,
                                                city: json.city || null,
                                                city_id: json.city_id || null
                                            };

                                            // ensure it's saved to recent and proceed
                                            if (typeof window.saveLocationToRecent ===
                                                'function') {
                                                window.saveLocationToRecent(
                                                    addressText);
                                            }
                                            // persist to localStorage and continue
                                            localStorage.setItem('pickup_address',
                                                inputId === 'pickup_location' ?
                                                    addressText : (localStorage.getItem(
                                                        'pickup_address') || ''));
                                            if (inputId === 'destination_location') {
                                                localStorage.setItem(
                                                    'destination_address',
                                                    addressText);
                                            }

                                            // If we have both pickup and destination validated, auto-set service:
                                            try {
                                                const validated = window
                                                    .lastValidatedSavedCity || {};
                                                const pickupInfo = validated.pickup ||
                                                    null;
                                                const destInfo = validated
                                                    .destination || (tgt ===
                                                        'destination' ? {
                                                        inside: true,
                                                        city_id: json.city_id ||
                                                            null
                                                    } : null);
                                                if (pickupInfo && destInfo && pickupInfo
                                                    .inside === true && destInfo
                                                        .inside === true) {
                                                    if (pickupInfo.city_id && destInfo
                                                        .city_id) {
                                                        if (String(pickupInfo
                                                            .city_id) === String(
                                                                destInfo.city_id)) {
                                                            if (typeof setSelected ===
                                                                'function') setSelected(
                                                                    'hourly');
                                                        } else {
                                                            if (typeof setSelected ===
                                                                'function') setSelected(
                                                                    'outstation');
                                                        }
                                                    }
                                                } else {
                                                    // If destination alone and mismatch with pickup, mark outstation
                                                    if (tgt === 'destination' &&
                                                        validated.pickup && validated
                                                            .pickup.city_id && (json
                                                                .city_id && String(validated
                                                                    .pickup.city_id) !==
                                                                String(json.city_id))) {
                                                        if (typeof setSelected ===
                                                            'function') setSelected(
                                                                'outstation');
                                                    }
                                                }
                                            } catch (e) {
                                                console.warn(
                                                    'Auto service selection failed',
                                                    e);
                                            }

                                            setTimeout(checkAndRedirect, 100);
                                        } else {
                                            // validation failed unexpectedly — proceed with original behavior
                                            setTimeout(checkAndRedirect, 100);
                                        }
                                    }).catch(err => {
                                        console.warn(
                                            'Validation request failed for recent item',
                                            err);
                                        setTimeout(checkAndRedirect, 100);
                                    });
                                } else {
                                    // geocode failed — fall back to original behavior
                                    setTimeout(checkAndRedirect, 100);
                                }
                            });
                        } else {
                            // No geocoder — fall back to original behavior
                            setTimeout(checkAndRedirect, 100);
                        }
                    });

                    listContainer.appendChild(item);
                });
            }

            // Display recent locations on page load
            document.addEventListener('DOMContentLoaded', function () {
                displayRecentLocations();

                // Add click listener for 'Set location on map' button
                const setOnMapBtn = document.getElementById('set-location-on-map-btn');
                if (setOnMapBtn) {
                    setOnMapBtn.addEventListener('click', function () {
                        // Save current field values before redirecting
                        const pickupInput = document.getElementById('pickup_location');
                        const destinationInput = document.getElementById('destination_location');

                        const currentValues = {
                            pickup: pickupInput ? pickupInput.value : '',
                            destination: destinationInput ? destinationInput.value : ''
                        };
                        localStorage.setItem('temp_location_fields', JSON.stringify(currentValues));

                        // Check which field was last focused or default to pickup
                        const target = localStorage.getItem('location_target') || 'pickup';
                        // Navigate to map picker page
                        window.location.href = '{{ route('customer.select-location') }}';
                    });
                }
            });

            // Save location when Google Places autocomplete is used
            window.addEventListener('load', function () {
                // Wait a bit for initAutocomplete to run
                setTimeout(function () {
                    const pickupInput = document.getElementById('pickup_location');
                    const destinationInput = document.getElementById('destination_location');

                    if (pickupInput) {
                        pickupInput.addEventListener('focus', function () {
                            localStorage.setItem('location_target', 'pickup');
                        });
                        pickupInput.addEventListener('blur', function () {
                            if (this.value && this.value.trim() !== '') {
                                saveLocationToRecent(this.value.trim());
                            }
                            // Validate pickup on blur and re-evaluate service selection
                            try {
                                validatePickupFromInput().then(() => {
                                    // Also validate destination (if present) before deciding service
                                    validateDestinationFromInput().then(() => {
                                        try {
                                            checkAutoSelectService();
                                        } catch (e) { }
                                    });
                                });
                            } catch (e) { }
                        });
                        // Debounced input handler to cover selection via autocomplete/type
                        let _pickupDebounce = null;
                        pickupInput.addEventListener('input', function () {
                            try {
                                if (_pickupDebounce) clearTimeout(_pickupDebounce);
                                _pickupDebounce = setTimeout(() => {
                                    validatePickupFromInput().then(() => {
                                        validateDestinationFromInput().then(
                                            () => {
                                                try {
                                                    checkAutoSelectService
                                                        ();
                                                } catch (e) { }
                                            });
                                    });
                                }, 300);
                            } catch (e) { }
                        });
                    }

                    if (destinationInput) {
                        destinationInput.addEventListener('focus', function () {
                            localStorage.setItem('location_target', 'destination');
                        });
                        destinationInput.addEventListener('blur', function () {
                            if (this.value && this.value.trim() !== '') {
                                saveLocationToRecent(this.value.trim());
                            }
                        });
                    }
                }, 1000);
            });

            window.displayRecentLocations = displayRecentLocations;
            window.saveLocationToRecent = saveLocationToRecent;
        })();
    </script>

    <script>
        function renderSelectionBadges() {
            const container = document.getElementById('selection-badges');
            if (!container) return;

            const storedService = localStorage.getItem('selected_service');
            const selectedService = storedService ? storedService.toLowerCase() : 'hourly';
            const selectedTripType = localStorage.getItem('selected_trip_type') || 'round-trip';

            const serviceMap = {
                'hourly': {
                    label: 'Hourly',
                    icon: 'fa-regular fa-clock'
                },
                'daily': {
                    label: 'Daily',
                    icon: 'fa-regular fa-sun'
                },
                'outstation': {
                    label: 'Outstation',
                    icon: 'fa-solid fa-map-location-dot'
                }
            };

            const tripMap = {
                'round-trip': {
                    label: 'Round Trip',
                    icon: 'fa-solid fa-arrows-rotate'
                },
                'one-way': {
                    label: 'One Way Trip',
                    icon: 'fa-solid fa-arrow-right'
                }
            };

            const service = serviceMap[selectedService] || serviceMap['hourly'];
            const trip = tripMap[selectedTripType] || tripMap['round-trip'];

            const serviceMenuHtml = Object.keys(serviceMap).map(key => `
                                        <div class="menu-item ${key === selectedService ? 'selected' : ''}" data-value="${key}">
                                            <i class="${serviceMap[key].icon}"></i>
                                            <span>${serviceMap[key].label}</span>
                                        </div>
                                    `).join('');

            const tripMenuHtml = Object.keys(tripMap).map(key => `
                                        <div class="menu-item ${key === selectedTripType ? 'selected' : ''}" data-value="${key}">
                                            <i class="${tripMap[key].icon}"></i>
                                            <span>${tripMap[key].label}</span>
                                        </div>
                                    `).join('');

            container.innerHTML = `
                                        <div class="dropdown-wrapper" id="service-dropdown">
                                            <div class="badge-item badge-service">
                                                <i class="${service.icon}"></i>
                                                <span>${service.label}</span>
                                                <i class="fa-solid fa-chevron-down caret"></i>
                                            </div>
                                            <div class="badge-menu">
                                                ${serviceMenuHtml}
                                            </div>
                                        </div>
                                        <div class="dropdown-wrapper" id="trip-dropdown">
                                            <div class="badge-item badge-trip">
                                                <i class="${trip.icon}"></i>
                                                <span>${trip.label}</span>
                                                <i class="fa-solid fa-chevron-down caret"></i>
                                            </div>
                                            <div class="badge-menu">
                                                ${tripMenuHtml}
                                            </div>
                                        </div>
                                    `;

            // Interaction logic
            document.querySelectorAll('.dropdown-wrapper').forEach(wrapper => {
                wrapper.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const isOpen = this.classList.contains('active');

                    // Close others
                    document.querySelectorAll('.dropdown-wrapper').forEach(w => w.classList.remove(
                        'active'));

                    if (!isOpen) {
                        this.classList.add('active');
                    }
                });
            });

            // Selection Logic
            document.querySelectorAll('#service-dropdown .menu-item').forEach(item => {
                item.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const val = this.dataset.value;
                    if (typeof setSelected === 'function') {
                        setSelected(val);
                    }
                    this.closest('.dropdown-wrapper').classList.remove('active');
                });
            });

            document.querySelectorAll('#trip-dropdown .menu-item').forEach(item => {
                item.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const val = this.dataset.value;
                    if (typeof setTrip === 'function') {
                        setTrip(val);
                    }
                    this.closest('.dropdown-wrapper').classList.remove('active');
                });
            });

            updateLocationVisibility();
        }

        function updateLocationVisibility() {
            // Destination visibility should depend on trip type and service:
            // - outstation OR one-way -> destination shown
            // - hourly/daily round-trip -> destination hidden
            const service = localStorage.getItem('selected_service') || 'hourly';
            const trip = localStorage.getItem('selected_trip_type') || 'round-trip';
            const destInput = document.getElementById('destination_location');
            const endMarker = document.querySelector('.marker.end');
            const line = document.querySelector('.steps-icons .line');

            if (trip === 'one-way' || service === 'outstation') {
                if (destInput) {
                    destInput.style.display = 'block';
                    destInput.setAttribute('required', 'required');
                }
                if (endMarker) endMarker.style.display = 'block';
                if (line) line.style.display = 'block';
            } else {
                if (destInput) {
                    destInput.style.display = 'none';
                    destInput.removeAttribute('required');
                }
                if (endMarker) endMarker.style.display = 'none';
                if (line) line.style.display = 'none';
            }
        }

        // Close dropdowns on outside click
        document.addEventListener('click', () => {
            document.querySelectorAll('.dropdown-wrapper').forEach(w => w.classList.remove('active'));
        });

        // Handle result from Map Picker
        document.addEventListener('DOMContentLoaded', function () {
            // Render selection badges
            renderSelectionBadges();
            updateLocationVisibility();

            const pickupInput = document.getElementById('pickup_location');
            const destinationInput = document.getElementById('destination_location');

            // 1. Restore from localStorage (highest priority for seamless sync)
            const savedPickup = localStorage.getItem('pickup_address');
            const savedDest = localStorage.getItem('destination_address');

            if (savedPickup && pickupInput) pickupInput.value = savedPickup;
            if (savedDest && destinationInput) destinationInput.value = savedDest;

            // 2. Add real-time sync listeners
            if (pickupInput) {
                pickupInput.addEventListener('input', function () {
                    localStorage.setItem('pickup_address', this.value.trim());
                });
            }
            if (destinationInput) {
                destinationInput.addEventListener('input', function () {
                    localStorage.setItem('destination_address', this.value.trim());
                });
            }

            try {
                // Restore any temporary field values (e.g. from map picker return)
                const tempFields = localStorage.getItem('temp_location_fields');

                if (tempFields) {
                    const values = JSON.parse(tempFields);
                    if (pickupInput && values.pickup) {
                        pickupInput.value = values.pickup;
                        localStorage.setItem('pickup_address', values.pickup);
                    }
                    if (destinationInput && values.destination) {
                        destinationInput.value = values.destination;
                        localStorage.setItem('destination_address', values.destination);
                    }
                    localStorage.removeItem('temp_location_fields');
                }

                // Then handle map picker result if exists
                const mapResult = localStorage.getItem('selected_location_picker');
                if (mapResult) {
                    const data = JSON.parse(mapResult);
                    const targetId = data.target === 'destination' ? 'destination_location' : 'pickup_location';
                    const input = document.getElementById(targetId);

                    if (input) {
                        input.value = data.address || '';
                        localStorage.setItem(targetId === 'pickup_location' ? 'pickup_address' :
                            'destination_address', data.address || '');
                        input.focus();
                        setTimeout(checkAndRedirect, 100);
                    }

                    // Clear the result after using it
                    localStorage.removeItem('selected_location_picker');
                } else {
                    // If no map result, handle initial auto-focus based on the field they clicked
                    const target = localStorage.getItem('location_target');
                    if (target === 'destination' && destinationInput && destinationInput.style.display !== 'none') {
                        destinationInput.focus();
                    } else if (pickupInput) {
                        pickupInput.focus();
                    }
                }
            } catch (e) {
                console.warn('Error handling location results', e);
            }
        });
    </script>

    <!-- Google Maps API -->
    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&libraries=places&callback=initAutocomplete">
        </script>
@endpush