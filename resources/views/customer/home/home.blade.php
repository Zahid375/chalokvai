@extends('customer.layouts.main')

@push('head')
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .premium-cards-container {
            font-family: 'Poppins', sans-serif;
            margin-bottom: 24px;
        }

        .service-cards,
        .trip-cards {
            display: flex;
            gap: 16px;
            justify-content: center;
            align-items: stretch;
            margin-top: 12px;
            flex-wrap: wrap;
        }

        .service-card,
        .trip-card {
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

        .service-card::before,
        .trip-card::before {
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

        .service-card:hover,
        .trip-card:hover {
            transform: translateY(-8px) scale(1.02);
            background: #000;
            border-color: rgba(255, 107, 53, 0.3);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        .service-card.selected,
        .trip-card.selected {
            background: #000;
            border-color: #ff6b35;
            box-shadow: 0 0 20px rgba(255, 107, 53, 0.25);
            border-width: 2px;
        }

        .service-card:hover::before,
        .trip-card:hover::before,
        .service-card.selected::before,
        .trip-card.selected::before {
            opacity: 1;
        }

        .service-card:active,
        .trip-card:active {
            transform: scale(0.96);
        }

        .service-icon,
        .icon-wrap {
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
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        /* Specific icon backgrounds */
        .service-hourly .service-icon { background: rgba(255, 107, 53, 0.12); }
        .service-daily .service-icon { background: rgba(239, 68, 68, 0.12); }
        .service-outstation .service-icon { background: rgba(16, 185, 129, 0.12); }
        .trip-round .icon-wrap { background: rgba(139, 92, 246, 0.12); }
        .trip-oneway .icon-wrap { background: rgba(59, 130, 246, 0.12); }

        .service-card:hover .service-icon,
        .service-card.selected .service-icon,
        .trip-card:hover .icon-wrap,
        .trip-card.selected .icon-wrap {
            transform: rotate(8deg) scale(1.1);
            box-shadow: 0 0 15px rgba(255, 107, 53, 0.4);
        }

        /* Hover icon colors */
        .service-hourly:hover .service-icon, .service-hourly.selected .service-icon { background: #ff6b35; }
        .service-daily:hover .service-icon, .service-daily.selected .service-icon { background: #ef4444; }
        .service-outstation:hover .service-icon, .service-outstation.selected .service-icon { background: #10b981; }
        .trip-round:hover .icon-wrap, .trip-round.selected .icon-wrap { background: #8b5cf6; }
        .trip-oneway:hover .icon-wrap, .trip-oneway.selected .icon-wrap { background: #3b82f6; }

        .service-icon svg,
        .icon-wrap svg,
        .icon-wrap i {
            width: 26px;
            height: 26px;
            transition: all 0.3s ease;
        }

        .service-card:hover svg,
        .service-card.selected svg,
        .trip-card:hover svg,
        .trip-card.selected svg,
        .trip-card:hover i,
        .trip-card.selected i {
            stroke: #fff !important;
            color: #fff !important;
        }

        .service-card .label,
        .trip-card .label {
            font-size: 1.05rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.85);
            transition: color 0.3s ease;
            margin: 0;
        }

        .service-card:hover .label,
        .service-card.selected .label,
        .trip-card:hover .label,
        .trip-card.selected .label {
            color: #fff;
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
            white-space: nowrap;
        }

        .service-card:hover .select-hint,
        .trip-card:hover .select-hint {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        @media (max-width: 768px) {
            .service-cards, .trip-cards {
                gap: 12px;
            }
            .service-card, .trip-card {
                flex: 1 1 calc(50% - 6px);
                min-width: 0;
                padding: 20px 12px;
                aspect-ratio: auto;
                min-height: 140px;
                border-radius: 16px;
            }
            .service-icon, .icon-wrap {
                width: 44px;
                height: 44px;
                margin-bottom: 8px;
            }
            .service-card .label, .trip-card .label {
                font-size: 0.9rem;
            }
            .select-hint { display: none; }
        }
    </style>
@endpush


@section('title', 'Home')

@section('headerTitle')
    Welcome back!
@endsection

@section('headerSubtitle')
    {{ now()->format('l, F j, Y') }}
@endsection

@section('header-actions')
    <div class="header-actions-group">
        @unless (!empty($hasActiveBooking) && $hasActiveBooking)
            <a href="{{ url('/booking') }}" class="header-action-btn btn-new-booking">
                <i class="fas fa-plus"></i>
                <span>New Booking</span>
            </a>
        @endunless

        <div class="dropdown">
            <button class="header-action-btn btn-help-dropdown dropdown-toggle" type="button" id="helpDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-question-circle"></i>
                <span>Need Help?</span>
            </button>
            <div class="dropdown-menu dropdown-menu-right shadow-sm border-0" aria-labelledby="helpDropdown" style="border-radius: 12px; margin-top: 8px;">
                <a class="dropdown-item d-flex justify-content-between align-items-center py-2" href="{{ url('/customer/support') }}">
                    Report Issue 
                    <i class="fas fa-exclamation-triangle text-muted ml-3"></i>
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item d-flex justify-content-between align-items-center py-2" href="tel:+880173613403">
                    Contact Support 
                    <i class="fas fa-phone-alt text-muted ml-3"></i>
                </a>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <!-- New Booking -->
    <div class="section-header">
        <h2 style="font-weight: 700; color: #1a1a1a;">Book your driver</h2>
    </div>

    <!-- Booking Initiation Card -->
    <div class="premium-cards-container">
        <div style="background:#fff;border-radius:24px;box-shadow:0 10px 40px rgba(0,0,0,0.06);border:1px solid rgba(0,0,0,0.04);overflow:hidden;padding:24px;">
            <!-- Choose your service -->
            <div id="service-section">
                <h2 id="service-title" style="margin:0 0 20px;text-align:left;font-size:1.25rem;font-weight:700;color:#1a1a1a;letter-spacing:-0.5px;">Choose Your Service</h2>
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
                <div id="service-error" style="display:none;color:#dc2626;margin-top:16px;font-weight:600;text-align:center;">Please choose a service!</div>
            </div>

            <!-- Choose your trip type -->
            <section id="trip-section" style="display:none;margin-top:24px;">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:18px;">
                    <button id="initiate-back-btn" aria-label="Back to services" style="display:none;background:rgba(0,0,0,0.05);border:none;padding:10px;border-radius:50%;cursor:pointer;transition:all 0.2s;display:flex;align-items:center;justify-content:center;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#1a1a1a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 12H5" />
                            <path d="M12 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <h3 id="trip-title" style="margin:0;font-size:1.25rem;font-weight:700;color:#1a1a1a;letter-spacing:-0.5px;">Choose Trip Type</h3>
                </div>
                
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
                <div id="trip-error" style="display:none;color:#dc2626;margin-top:16px;font-weight:600;text-align:center;">Please choose a trip type!</div>
            </section>

            <!-- Next Step Trigger -->
            <div id="location-section" style="display:none;margin-top:32px;">
                 <button id="pickup" class="btn btn-primary btn-lg" style="width:100%;border-radius:16px;font-weight:700;padding:18px;font-size:1.1rem;box-shadow:0 10px 25px rgba(255,107,53,0.35);border:none;background:linear-gradient(135deg, #FF6B35 0%, #F7931E 100%);color:#fff;">Next: Setup Booking &rarr;</button>
            </div>
        </div>
    </div>




    <!-- History -->
    <div class="section-header">
        <h2>Recent Bookings</h2>
        <a href="{{ route('customer.bookings') }}" class="btn-outline" style="text-decoration:none;">View All →</a>
    </div>

    <!-- Recent bookings list -->
    @if (!empty($recentBookings) && $recentBookings->count())
        <div id="recentBookingsList">
            @foreach ($recentBookings as $booking)
                <div class="trip-ticket-card" onclick="window.location.href='{{ route('customer.booking-details', ['id' => $booking->id]) }}'">
                    @php
                        $statusColors = [
                            'pending'     => ['color' => '#f97316', 'text' => 'PENDING'],
                            'confirmed'   => ['color' => '#3b82f6', 'text' => 'CONFIRMED'],
                            'accepted'    => ['color' => '#3b82f6', 'text' => 'ACCEPTED'],
                            'picked_up'   => ['color' => '#8b5cf6', 'text' => 'ON TRIP'],
                            'in_progress' => ['color' => '#8b5cf6', 'text' => 'ON TRIP'],
                            'completed'   => ['color' => '#10b981', 'text' => 'DONE'],
                            'cancelled'   => ['color' => '#ef4444', 'text' => 'X'],
                        ];
                        $sc = $statusColors[strtolower($booking->booking_status)] ?? ['color' => '#6b7280', 'text' => strtoupper($booking->booking_status)];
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
                                <span class="ticket-link">View Details <i class="fas fa-chevron-right" style="font-size: 0.6rem;"></i></span>
                            </div>
                        </div>
                        
                        <div class="ticket-price-actions">
                            <div class="ticket-fare">৳{{ number_format($booking->estimated_fare ?? ($booking->actual_fare ?? 0), 0) }}</div>
                            <div class="ticket-buttons" onclick="event.stopPropagation();">
                                <a href="{{ route('customer.tickets.create', ['booking_id' => $booking->id]) }}" class="ticket-btn-text report">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <span>Report</span>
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
        </div>
    @else
        <div class="empty-state">
            <p>No bookings yet</p>
            <a href="{{ url('/booking') }}" class="btn btn-primary" style="margin-top: 1rem;">Create First
                Booking</a>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        function toggleHelpDropdown() {
            const menu = document.getElementById('helpDropdown');
            if (!menu) return;
            menu.classList.toggle('active');
        }

        function createTicket() {
            // placeholder action — open ticket modal or route in future
            alert('Create Ticket clicked');
            document.getElementById('helpDropdown')?.classList.remove('active');
        }

        function callSupport() {
            alert('Call support clicked');
            document.getElementById('helpDropdown')?.classList.remove('active');
        }

        document.addEventListener('click', function(e) {
            const menu = document.getElementById('helpDropdown');
            const btn = document.querySelector('.help-btn');
            if (!menu || !btn) return;
            if (!menu.contains(e.target) && !btn.contains(e.target)) {
                menu.classList.remove('active');
            }
        });
    </script>

    <script>
        // Google Places Autocomplete removed as per request
        // Dropdown + recent locations + localStorage handling
        (function() {
            function saveRecentLocation(payload) {
                try {
                    const key = 'recent_locations';
                    let arr = JSON.parse(localStorage.getItem(key) || '[]');
                    arr = arr.filter(r => !(r.lat == payload.lat && r.lng == payload.lng));
                    arr.unshift(payload);
                    if (arr.length > 10) arr = arr.slice(0, 10);
                    localStorage.setItem(key, JSON.stringify(arr));
                } catch (e) {
                    console.warn(e);
                }
            }

            function renderRecentList(target) {
                const listEl = document.getElementById(target + '_recent_list');
                if (!listEl) return;
                listEl.innerHTML = '';
                const arr = JSON.parse(localStorage.getItem('recent_locations') || '[]');
                if (!arr.length) {
                    listEl.innerHTML = '<div style="padding:10px;color:#777">No recent locations</div>';
                    return;
                }
                arr.forEach(item => {
                    const el = document.createElement('div');
                    el.className = 'dropdown-item';
                    el.style.padding = '10px 12px';
                    el.style.cursor = 'pointer';
                    el.style.borderBottom = '1px solid #f6f6f6';
                    el.textContent = item.address || (item.lat + ', ' + item.lng);
                    el.addEventListener('click', function() {
                        document.getElementById(target).value = item.address || '';
                        document.getElementById(target + '_lat').value = item.lat || '';
                        document.getElementById(target + '_lng').value = item.lng || '';
                        closeDropdowns();
                    });
                    listEl.appendChild(el);
                });
            }

            function openDropdown(target) {
                closeDropdowns();
                const dd = document.getElementById(target + '_dropdown');
                if (!dd) return;
                dd.style.display = 'block';
                renderRecentList(target);
                localStorage.setItem('last_opened', target);
            }

            function closeDropdowns() {
                document.querySelectorAll('.location-dropdown').forEach(d => d.style.display = 'none');
            }

            // Delegate clicks inside dropdowns
            document.addEventListener('click', function(e) {
                const action = e.target.closest && e.target.closest('[data-action]');
                if (action && action.dataset.action === 'current') {
                    const target = action.dataset.target || 'pickup';
                    // Save current form state so the other field is preserved after navigation
                    try {
                        const formCache = {
                            pickup: {
                                address: document.getElementById('pickup')?.textContent === 'Get a driver' ?
                                    '' : (document.getElementById('pickup')?.textContent || ''),
                                lat: document.getElementById('pickup_lat')?.value || '',
                                lng: document.getElementById('pickup_lng')?.value || ''
                            }
                        };
                        localStorage.setItem('location_form_cache', JSON.stringify(formCache));
                    } catch (e) {
                        console.warn('Failed to save form cache', e);
                    }

                    localStorage.setItem('location_target', target);
                    // navigate to map picker page
                    window.location.href = '/customer/select-location';
                    return;
                }

                // If clicking inside an input or dropdown, keep open
                if (e.target.closest('.location-row') || e.target.closest('.location-dropdown')) return;
                closeDropdowns();
            });
            // Back button handler for initiate flow (attach immediately if DOM already loaded)
            (function() {
                function initBack() {
                    const backBtn = document.getElementById('initiate-back-btn');
                    if (!backBtn) return;
                    backBtn.addEventListener('click', function() {
                        try {
                            // hide trip and location sections
                            const trip = document.getElementById('trip-section');
                            if (trip && trip.style) trip.style.display = 'none';
                            const loc = document.getElementById('location-section');
                            if (loc && loc.style) loc.style.display = 'none';
                            // show services and title
                            const svc = document.getElementById('service-section');
                            if (svc && svc.style) svc.style.display = '';
                            const svcTitle = document.getElementById('service-title');
                            if (svcTitle && svcTitle.style) svcTitle.style.display = '';
                            // hide back button
                            backBtn.style.display = 'none';
                            // persist stage
                            localStorage.setItem('initiate_stage', 'service');
                        } catch (e) {
                            console.warn(e);
                        }
                    });
                }
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initBack);
                } else {
                    initBack();
                }
            })();

            // On page load, check if we have a selected_location returned from picker
            document.addEventListener('DOMContentLoaded', function() {
                // Attach click listener for the 'Get a driver' button
                document.getElementById('pickup')?.addEventListener('click', function() {
                    try {
                        const selectedService = document.getElementById('selected_service_initiate')
                            ?.value || localStorage.getItem('selected_service') || '';
                        const selectedTripType = document.getElementById('selected_trip_type_initiate')
                            ?.value || localStorage.getItem('selected_trip_type') || '';

                        // Clear previous errors
                        const svcErr = document.getElementById('service-error');
                        const tripErr = document.getElementById('trip-error');
                        if (svcErr) svcErr.style.display = 'none';
                        if (tripErr) tripErr.style.display = 'none';

                        // Validate service selection
                        if (!selectedService || selectedService === '') {
                            if (svcErr) svcErr.style.display = '';
                            document.getElementById('service-section')?.scrollIntoView({
                                behavior: 'smooth',
                                block: 'center'
                            });
                            return;
                        }

                        // Validate trip type selection
                        if (!selectedTripType || selectedTripType === '') {
                            // Ensure trip section visible and show error
                            const svc = document.getElementById('service-section');
                            if (svc && svc.style) svc.style.display = 'none';
                            const svcTitle = document.getElementById('service-title');
                            if (svcTitle && svcTitle.style) svcTitle.style.display = 'none';
                            const trip = document.getElementById('trip-section');
                            if (trip && trip.style) trip.style.display = '';
                            const loc = document.getElementById('location-section');
                            if (loc && loc.style) loc.style.display = '';
                            if (tripErr) tripErr.style.display = '';
                            const backBtn = document.getElementById('initiate-back-btn');
                            if (backBtn && backBtn.style) backBtn.style.display = '';
                            try {
                                localStorage.setItem('initiate_stage', 'trip');
                            } catch (e) {}
                            document.getElementById('trip-section')?.scrollIntoView({
                                behavior: 'smooth',
                                block: 'center'
                            });
                            return;
                        }

                        // All validations passed — persist and continue
                        localStorage.setItem('selected_service', selectedService);
                        localStorage.setItem('selected_trip_type', selectedTripType);
                        window.location.href = '{{ route('customer.booking.services') }}';
                    } catch (e) {
                        console.warn('Failed to save selections', e);
                    }
                });

                try {
                    const raw = localStorage.getItem('selected_location');
                    if (raw) {
                        const payload = JSON.parse(raw);
                        if (payload && payload.target) {
                            const t = payload.target;
                            const addr = payload.address || '';
                            const lat = payload.lat || '';
                            const lng = payload.lng || '';
                            const input = document.getElementById(t);
                            // Only set if we have an address
                            if (input && addr) {
                                if (input.tagName === 'INPUT') input.value = addr;
                                else input.textContent = addr;
                            }
                            const latEl = document.getElementById(t + '_lat');
                            const lngEl = document.getElementById(t + '_lng');
                            if (latEl && lat !== '') latEl.value = lat;
                            if (lngEl && lng !== '') lngEl.value = lng;
                            // Save to recent
                            if (addr || (lat !== '' && lng !== '')) {
                                saveRecentLocation({
                                    address: addr,
                                    lat: lat,
                                    lng: lng
                                });
                            }
                        }
                        localStorage.removeItem('selected_location');
                    }
                } catch (e) {
                    console.warn(e);
                }
            });
        })();
    </script>

    <script>
        (function() {
            function setSelected(service, fromUserClick = false) {
                const cards = document.querySelectorAll('.service-card[data-service]');
                const hidden = document.getElementById('selected_service_initiate');
                cards.forEach(c => {
                    const is = c.dataset.service === service;
                    c.classList.toggle('selected', is);
                    c.setAttribute('aria-pressed', is ? 'true' : 'false');
                });
                if (hidden) hidden.value = service;
                localStorage.setItem('selected_service', service);
                // If this selection came from a user click, switch views:
                if (fromUserClick) {
                    // hide services and its title, show trip selector + location inputs
                    const svc = document.getElementById('service-section');
                    if (svc && svc.style) svc.style.display = 'none';
                    const svcTitle = document.getElementById('service-title');
                    if (svcTitle && svcTitle.style) svcTitle.style.display = 'none';
                    const trip = document.getElementById('trip-section');
                    if (trip && trip.style) trip.style.display = '';
                    const loc = document.getElementById('location-section');
                    if (loc && loc.style) loc.style.display = '';
                    // Persist UI stage so reload keeps the same view
                    try {
                        localStorage.setItem('initiate_stage', 'trip');
                    } catch (e) {}
                    // Show back button
                    const backBtn = document.getElementById('initiate-back-btn');
                    if (backBtn && backBtn.style) backBtn.style.display = '';
                }
            }
            document.addEventListener('click', function(e) {
                const card = e.target.closest && e.target.closest('.service-card[data-service]');
                if (!card) return;
                setSelected(card.dataset.service, true);
            });
            document.addEventListener('keydown', function(e) {
                if (e.key !== 'Enter' && e.key !== ' ') return;
                const active = document.activeElement;
                if (!active || !active.classList.contains('service-card')) return;
                e.preventDefault();
                setSelected(active.dataset.service, true);
            });
            // init
            document.addEventListener('DOMContentLoaded', function() {
                const saved = localStorage.getItem('selected_service') || 'hourly';
                // restore selection but don't auto-navigate to trip/location until user actively picks
                setSelected(saved, false);
                // Restore persisted UI stage if user had navigated to trip view
                try {
                    const stage = localStorage.getItem('initiate_stage') || 'service';
                    if (stage === 'trip') {
                        const svc = document.getElementById('service-section');
                        if (svc && svc.style) svc.style.display = 'none';
                        const svcTitle = document.getElementById('service-title');
                        if (svcTitle && svcTitle.style) svcTitle.style.display = 'none';
                        const trip = document.getElementById('trip-section');
                        if (trip && trip.style) trip.style.display = '';
                        const loc = document.getElementById('location-section');
                        if (loc && loc.style) loc.style.display = '';
                        const backBtn = document.getElementById('initiate-back-btn');
                        if (backBtn && backBtn.style) backBtn.style.display = '';
                    }
                } catch (e) {}
            });
        })();
    </script>

    <script>
        (function() {
            function setTrip(selected) {
                const cards = document.querySelectorAll('.trip-card[data-trip]');
                const hidden = document.getElementById('selected_trip_type_initiate');
                cards.forEach(c => {
                    const is = c.dataset.trip === selected;
                    c.classList.toggle('selected', is);
                    c.setAttribute('aria-pressed', is ? 'true' : 'false');
                });
                if (hidden) hidden.value = selected;
                localStorage.setItem('selected_trip_type', selected);
            }
            document.addEventListener('click', function(e) {
                const card = e.target.closest && e.target.closest('.trip-card[data-trip]');
                if (!card) return;
                setTrip(card.dataset.trip);
            });
            document.addEventListener('keydown', function(e) {
                if (e.key !== 'Enter' && e.key !== ' ') return;
                const active = document.activeElement;
                if (!active || !active.classList.contains('trip-card')) return;
                e.preventDefault();
                setTrip(active.dataset.trip);
            });
            document.addEventListener('DOMContentLoaded', function() {
                const saved = localStorage.getItem('selected_trip_type') || 'round-trip';
                setTrip(saved);
            });
        })();
    </script>
    <script>
        // Immediately navigate to booking services after selecting trip type
        (function() {
            // Override existing setTrip to also redirect after selection
            const originalSetTrip = (function() {
                try {
                    return window.setTrip || null;
                } catch (e) {
                    return null;
                }
            })();

            function redirectToServices() {
                try {
                    // Ensure selections are persisted
                    const svc = document.getElementById('selected_service_initiate')?.value || localStorage.getItem(
                        'selected_service') || 'hourly';
                    localStorage.setItem('selected_service', svc);
                    // Navigate to booking services
                    window.location.href = '{{ route('customer.booking.services') }}';
                } catch (e) {
                    console.warn('Redirect failed', e);
                }
            }

            // Attach delegated listener to trip-cards so clicks redirect immediately
            document.addEventListener('click', function(e) {
                const card = e.target.closest && e.target.closest('.trip-card[data-trip]');
                if (!card) return;
                // allow existing handler to set selection first (microtask)

                setTimeout(redirectToServices, 50);
            });
        })();
    </script>

    @include('customer.includes.rating_modal')

@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Global state for pending rating
            window.pendingRatingData = null;

            // Check for pending rating on load
            fetch('{{ route('customer.booking.pending-rating') }}', {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    console.log('Pending Rating Check:', data); // Debug
                    if (data.success && data.booking) {
                        window.pendingRatingData = data;
                        populateAndShowRatingModal(data);
                    }
                })
                .catch(err => console.error('Error checking ratings:', err));

            function populateAndShowRatingModal(data) {
                document.getElementById('ratingBookingId').value = data.booking.id;
                document.getElementById('ratingDriverName').textContent = data.driver.name;
                if (data.driver.avatar) {
                    document.getElementById('ratingDriverAvatar').src = data.driver.avatar;
                }
                document.getElementById('ratingTripInfo').textContent = data.booking.pickup_location;

                $('#pendingRatingModal').modal('show');
            }

            // Intercept Interactions using Capture Phase to run before existing scripts
            ['click', 'keydown'].forEach(eventType => {
                document.body.addEventListener(eventType, function(e) {
                    if (!window.pendingRatingData) return;

                    // Identify targets that should be blocked:
                    // 1. Service Cards
                    // 2. Trip Cards
                    // 3. New Booking Button
                    const target = e.target;
                    const isServiceCard = target.closest('.service-card');
                    const isTripCard = target.closest('.trip-card');
                    const isBookingBtn = target.closest('a[href*="/booking"]');
                    const isCreateBtn = target.closest(
                        'a.btn-primary[href*="book-driver"]'); // Create First Booking btn
                    const isBottomNav = target.closest('.bottom-nav');

                    if (isBottomNav) return;

                    if (isServiceCard || isTripCard || isBookingBtn || isCreateBtn) {
                        // Check if strictly keydown enter/space for accessibility users
                        if (eventType === 'keydown' && (e.key !== 'Enter' && e.key !== ' ')) return;

                        e.preventDefault();
                        e.stopPropagation(); // Stop propagation to other handlers
                        e.stopImmediatePropagation(); // Stop other handlers on same element

                        // Re-show modal
                        $('#pendingRatingModal').modal('show');

                        // Shake modal to draw attention
                        const modalDialog = document.querySelector(
                            '#pendingRatingModal .modal-dialog');
                        modalDialog.classList.add('animate__animated', 'animate__shakeX');
                        setTimeout(() => {
                            modalDialog.classList.remove('animate__animated',
                                'animate__shakeX');
                        }, 1000);
                    }
                }, true); // Use Capture Phase
            });
        });
    </script>
