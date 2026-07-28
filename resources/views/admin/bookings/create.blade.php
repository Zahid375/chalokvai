@extends('admin.layouts.main')

@section('title', 'New Booking')

@section('content')
    <div class="container-fluid">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-2">
            <div class="d-flex align-items-center mb-3 mb-md-0">
                <a href="{{ route('admin.ride-history.index') }}" class="btn btn-link text-gray-800 p-0 mr-3"
                    title="Back to Ride History">
                    <i class="fas fa-arrow-left fa-lg"></i>
                </a>
                <div>
                    <h2 class="booking-heading mb-1 text-gray-800">Create New Bookings</h2>
                </div>
            </div>
        </div>

        <!-- Main Booking Form (exact from customer panel) -->
        <div class="booking-form-container">
            <!-- Global Dropdowns Container -->
            <div style="display: flex; gap: 12px; align-items: flex-start;">
                <!-- Service Type Dropdown -->
                <div class="service-dropdown" id="service-dropdown">
                    <button class="service-dropdown-trigger" id="service-dropdown-trigger" type="button">
                        <span id="service-dropdown-label">
                            <i class="fas fa-clock"></i> Hourly Driver
                        </span>
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                    </button>
                    <div class="service-dropdown-menu" id="service-dropdown-menu">
                        <button type="button" class="dropdown-item active" data-tab="hourly">
                            <i class="fas fa-clock"></i>
                            Hourly Driver
                            <i class="fas fa-check check-icon"></i>
                        </button>
                        <button type="button" class="dropdown-item" data-tab="daily">
                            <i class="fas fa-calendar"></i>
                            Daily Driver
                            <i class="fas fa-check check-icon"></i>
                        </button>
                        <button type="button" class="dropdown-item" data-tab="outstation">
                            <i class="fas fa-map-marker-alt"></i>
                            Out-Station
                            <i class="fas fa-check check-icon"></i>
                        </button>
                    </div>
                </div>

                <!-- Global Trip Type Dropdown -->
                <div class="service-dropdown" id="global-trip-dropdown">
                    <div class="service-dropdown-trigger" id="global-trip-trigger" data-selected="round-trip">
                        <span><i class="fas fa-undo"></i> Round Trip</span>
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                    </div>
                    <div class="service-dropdown-menu" id="global-trip-menu">
                        <button type="button" class="dropdown-item active" data-trip="round-trip">
                            <i class="fas fa-undo"></i> Round Trip
                            <i class="fas fa-check check-icon"></i>
                        </button>
                        <button type="button" class="dropdown-item" data-trip="one-way">
                            <i class="fas fa-route"></i> One Way
                            <i class="fas fa-check check-icon"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Global Location Fields -->
            <div id="global-location-section" style="margin-bottom: 12px;">
                <div class="form-row">
                    <div class="form-group">
                        <label for="global-pickup">Pickup Location <span class="required">*</span></label>
                        <div class="suggestions-wrapper">
                            <div class="location-input">
                                <input type="text" id="global-pickup" placeholder="Enter pickup point" required
                                    autocomplete="off">
                                <span class="maps-indicator" id="pickup-map-trigger">Maps</span>
                            </div>
                            <div id="pickup-suggestions" class="suggestions-section">
                                <div class="recent-locations-list" id="pickup-suggestions-list"></div>
                            </div>
                        </div>
                        <input type="hidden" name="pickup_lat" id="pickup_lat">
                        <input type="hidden" name="pickup_lng" id="pickup_lng">
                    </div>
                    <div class="form-group" id="global-destination-group" style="display: none;">
                        <label for="global-destination">Destination <span class="required">*</span></label>
                        <div class="suggestions-wrapper">
                            <div class="location-input">
                                <input type="text" id="global-destination" placeholder="Enter destination"
                                    autocomplete="off">
                                <span class="maps-indicator" id="destination-map-trigger">Maps</span>
                            </div>
                            <div id="destination-suggestions" class="suggestions-section">
                                <div class="recent-locations-list" id="destination-suggestions-list"></div>
                            </div>
                        </div>
                        <input type="hidden" name="destination_lat" id="destination_lat">
                        <input type="hidden" name="destination_lng" id="destination_lng">
                    </div>
                </div>
            </div>

            <!-- Hourly Driver Form -->
            <div class="tab-content active" id="hourly-tab">
                <div class="form-card">
                    <form method="POST" action="{{ route('customer.book-driver') }}" class="booking-form" id="hourly-form">
                        @csrf
                        <input type="hidden" name="car_type_transmission" value="manual">
                        <input type="hidden" name="car_type_category" value="sedan">
                        <input type="hidden" name="pricing_tier" value="classic">
                        <input type="hidden" name="from_admin" value="1">
                        <input type="hidden" name="admin_redirect" value="{{ route('admin.ride-history.index') }}">
                        <input type="hidden" name="city" value="Dhaka">

                        <!-- Pickup Time, Hours, and Car Type -->
                        <div class="form-row form-row-3">
                            <div class="form-group">
                                <label>Pickup Time</label>
                                <button type="button" class="time-picker-btn" id="hourly-time-picker">
                                    <span id="hourly-selected-time">Select pickup time</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <input type="hidden" id="hourly-pickup-time" name="pickup_time">
                            </div>
                            <div class="form-group">
                                <label for="hourly-hours">Hours</label>
                                <select id="hourly-hours" name="hours">
                                    <option value="">Select hours</option>
                                    @for ($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ $i == 4 ? 'selected' : '' }}>{{ $i }}
                                            hour{{ $i > 1 ? 's' : '' }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Car Type</label>
                                <button type="button" class="car-type-btn" id="hourly-car-type">
                                    <span id="hourly-selected-car">Manual Sedan</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Customer Details and Driver -->
                        <div class="form-row form-row-3">
                            <div class="form-group">
                                <label for="hourly-name">Full Name <span class="required">*</span></label>
                                <input type="text" id="hourly-name" name="customer_name" placeholder="Enter name" required>
                            </div>
                            <div class="form-group">
                                <label for="hourly-phone">Phone Number <span class="required">*</span></label>
                                <input type="tel" id="hourly-phone" name="customer_phone" placeholder="Enter phone"
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="hourly-driver">Assign Driver (optional)</label>
                                <select id="hourly-driver" name="driver_id">
                                    <option value="">-- Select driver --</option>
                                    @isset($drivers)
                                        @foreach ($drivers as $d)
                                            <option value="{{ $d->id }}" data-active="{{ $d->active_trips_count }}"
                                                data-drive="{{ $d->on_drive_count }}">{{ $d->name }} ({{ $d->phone }})</option>
                                        @endforeach
                                    @endisset
                                </select>
                            </div>
                        </div>

                        <!-- Pricing Display -->
                        <div class="pricing-card" id="hourly-pricing" style="display: block; margin-bottom: 10px;">
                            <div class="pricing-options">
                                <div class="pricing-card-large pricing-classic active" data-tier="classic">
                                    <div class="pricing-top-row">
                                        <h2 class="pricing-title">Go Driver Classic</h2>
                                        <div class="pricing-badge">Standard</div>
                                    </div>
                                    <div class="pricing-right">
                                        <div class="price-large">৳<span id="hourly-classic-price">—</span></div>
                                        <div class="price-sub" id="hourly-classic-sub">For 4 hours</div>
                                    </div>
                                    <div class="pricing-left">
                                        <ul class="pricing-features">
                                            <li><i class="fas fa-shield-alt text-success"></i> Professional drivers</li>
                                            <li><i class="fas fa-clock text-success"></i> On-time guarantee</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="pricing-card-large pricing-plus" data-tier="plus">
                                    <div class="pricing-top-row">
                                        <h2 class="pricing-title">My Driver Plus</h2>
                                        <div class="pricing-badge muted"><i class="fas fa-star"
                                                style="margin-right:6px;font-size:11px"></i>Premium</div>
                                    </div>
                                    <div class="pricing-right">
                                        <div class="price-large">৳<span id="hourly-plus-price">—</span></div>
                                        <div class="price-sub" id="hourly-plus-sub">For 4 hours</div>
                                    </div>
                                    <div class="pricing-left">
                                        <ul class="pricing-features">
                                            <li><i class="fas fa-star text-primary"></i> Top-rated drivers</li>
                                            <li><i class="fas fa-shield-alt text-success"></i> Premium service</li>
                                            <li><i class="fas fa-clock text-success"></i> Priority booking</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>



                        <!-- Payment Method and Offers -->
                        <div class="form-row">
                            <div class="form-group">
                                <label>Payment Method</label>
                                <button type="button" class="payment-btn" id="hourly-payment">
                                    <span id="hourly-selected-payment">Cash</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="form-group">
                                <label>Select Offers</label>
                                <button type="button" class="coupon-btn" id="hourly-coupon">
                                    <span id="hourly-selected-coupon">No Discount</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="book-now-btn" id="hourly-book-btn">Book Now</button>
                    </form>
                </div>
            </div>

            <!-- Daily Driver Form -->
            <div class="tab-content" id="daily-tab">
                <div class="form-card">
                    <form method="POST" action="{{ route('customer.book-driver') }}" class="booking-form" id="daily-form">
                        @csrf
                        <input type="hidden" name="car_type_transmission" value="manual">
                        <input type="hidden" name="car_type_category" value="sedan">
                        <input type="hidden" name="pricing_tier" value="classic">
                        <input type="hidden" name="from_admin" value="1">
                        <input type="hidden" name="admin_redirect" value="{{ route('admin.ride-history.index') }}">
                        <input type="hidden" name="city" value="Dhaka">

                        <!-- Hours, Pickup Time, and Driver -->
                        <div class="form-row form-row-3">
                            <div class="form-group">
                                <label for="daily-hours">Daily Hours</label>
                                <select id="daily-hours" name="daily_hours">
                                    <option value="">Select hours</option>
                                    @for ($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ $i == 4 ? 'selected' : '' }}>{{ $i }}
                                            hr/day</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="daily-pickup-time">Pickup Time</label>
                                <select id="daily-pickup-time" name="pickup_time">
                                    <option value="">Select pickup time</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="daily-driver">Assign Driver</label>
                                <select id="daily-driver" name="driver_id">
                                    <option value="">-- Select driver --</option>
                                    @isset($drivers)
                                        @foreach ($drivers as $d)
                                            <option value="{{ $d->id }}" data-active="{{ $d->active_trips_count }}"
                                                data-drive="{{ $d->on_drive_count }}">{{ $d->name }} ({{ $d->phone }})</option>
                                        @endforeach
                                    @endisset
                                </select>
                            </div>
                        </div>

                        <!-- Date Selection -->
                        <div class="form-group">
                            <label>Select Dates</label>
                            <div class="date-grid" id="daily-date-grid"></div>
                            <button type="button" class="custom-range-btn" id="daily-custom-range">
                                <i class="fas fa-calendar-alt"></i> Custom Range
                            </button>
                        </div>

                        <!-- Car Type, Name, and Phone -->
                        <div class="form-row form-row-3">
                            <div class="form-group">
                                <label>Car Type</label>
                                <button type="button" class="car-type-btn" id="daily-car-type">
                                    <span id="daily-selected-car">Manual Sedan</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="form-group">
                                <label for="daily-name">Full Name <span class="required">*</span></label>
                                <input type="text" id="daily-name" name="customer_name" placeholder="Enter name" required>
                            </div>
                            <div class="form-group">
                                <label for="daily-phone">Phone Number <span class="required">*</span></label>
                                <input type="tel" id="daily-phone" name="customer_phone" placeholder="Enter phone" required>
                            </div>
                        </div>

                        <!-- Pricing Display -->
                        <div class="pricing-card" id="daily-pricing" style="display: block; margin-bottom: 10px;">
                            <div class="pricing-options">
                                <div class="pricing-card-large pricing-classic active" data-tier="classic">
                                    <div class="pricing-top-row">
                                        <h2 class="pricing-title">Go Driver Classic</h2>
                                        <div class="pricing-badge">Standard</div>
                                    </div>
                                    <div class="pricing-right">
                                        <div class="price-large">৳<span id="daily-classic-price">—</span></div>
                                        <div class="price-sub" id="daily-classic-sub">For 1 day</div>
                                    </div>
                                    <div class="pricing-left">
                                        <ul class="pricing-features">
                                            <li><i class="fas fa-check"></i> Professional Driver</li>
                                            <li><i class="fas fa-check"></i> Fuel Included</li>
                                            <li><i class="fas fa-check"></i> 24/7 Support</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="pricing-card-large pricing-plus" data-tier="plus">
                                    <div class="pricing-top-row">
                                        <h2 class="pricing-title">My Driver Plus</h2>
                                        <div class="pricing-badge muted"><i class="fas fa-star"
                                                style="margin-right:6px;font-size:11px"></i>Premium</div>
                                    </div>
                                    <div class="pricing-right">
                                        <div class="price-large">৳<span id="daily-plus-price">—</span></div>
                                        <div class="price-sub" id="daily-plus-sub">For 1 day</div>
                                    </div>
                                    <div class="pricing-left">
                                        <ul class="pricing-features">
                                            <li><i class="fas fa-check"></i> Premium Vehicle</li>
                                            <li><i class="fas fa-check"></i> Experienced Driver</li>
                                            <li><i class="fas fa-check"></i> Priority Support</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Payment and Offers -->
                        <div class="form-row">
                            <div class="form-group">
                                <label>Payment Method</label>
                                <button type="button" class="payment-btn" id="daily-payment">
                                    <span id="daily-selected-payment">Cash</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="form-group">
                                <label>Select Offers</label>
                                <button type="button" class="coupon-btn" id="daily-coupon">
                                    <span id="daily-selected-coupon">No Discount</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="book-now-btn" id="daily-book-btn">Book Now</button>
                    </form>
                </div>
            </div>

            <!-- Outstation Driver Form -->
            <div class="tab-content" id="outstation-tab">
                <div class="form-card">
                    <form method="POST" action="{{ route('customer.book-driver') }}" class="booking-form"
                        id="outstation-form">
                        @csrf
                        <input type="hidden" name="car_type_transmission" value="manual">
                        <input type="hidden" name="car_type_category" value="sedan">
                        <input type="hidden" name="pricing_tier" value="classic">
                        <input type="hidden" name="from_admin" value="1">
                        <input type="hidden" name="admin_redirect" value="{{ route('admin.ride-history.index') }}">
                        <input type="hidden" name="city" value="Dhaka">

                        <!-- Departure, Arrival, and Pickup Time -->
                        <div class="form-row form-row-3">
                            <div class="form-group">
                                <label>Departure</label>
                                <button type="button" class="date-picker-btn" id="outstation-departure">
                                    <span id="outstation-departure-date">Select date</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="form-group">
                                <label>Arrival</label>
                                <button type="button" class="date-picker-btn" id="outstation-arrival">
                                    <span id="outstation-arrival-date">Select date</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="form-group">
                                <label>Pickup Time</label>
                                <button type="button" class="time-picker-btn" id="outstation-time-picker">
                                    <span id="outstation-selected-time">Select time</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <input type="hidden" id="outstation-pickup-time" name="pickup_time">
                            </div>
                        </div>

                        <!-- Car Type, Driver, and Name -->
                        <div class="form-row form-row-3">
                            <div class="form-group">
                                <label>Car Type</label>
                                <button type="button" class="car-type-btn" id="outstation-car-type">
                                    <span id="outstation-selected-car">Manual Sedan</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="form-group">
                                <label for="outstation-driver">Assign Driver</label>
                                <select id="outstation-driver" name="driver_id">
                                    <option value="">-- Select --</option>
                                    @isset($drivers)
                                        @foreach ($drivers as $d)
                                            <option value="{{ $d->id }}" data-active="{{ $d->active_trips_count }}"
                                                data-drive="{{ $d->on_drive_count }}">
                                                {{ $d->name }}
                                            </option>
                                        @endforeach
                                    @endisset
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="outstation-name">Full Name <span class="required">*</span></label>
                                <input type="text" id="outstation-name" name="customer_name" placeholder="Enter name"
                                    required>
                            </div>
                        </div>

                        <!-- Phone, Payment, and Offers -->
                        <div class="form-row form-row-3">
                            <div class="form-group">
                                <label for="outstation-phone">Phone Number <span class="required">*</span></label>
                                <input type="tel" id="outstation-phone" name="customer_phone" placeholder="Enter phone"
                                    required>
                            </div>
                            <div class="form-group">
                                <label>Payment Method</label>
                                <button type="button" class="payment-btn" id="outstation-payment">
                                    <span id="outstation-selected-payment">Cash</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="form-group">
                                <label>Select Offers</label>
                                <button type="button" class="coupon-btn" id="outstation-coupon">
                                    <span id="outstation-selected-coupon">No Discount</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Pricing Display -->
                        <div class="pricing-card" id="outstation-pricing" style="display: none; margin-bottom: 10px;">
                            <div class="pricing-options">
                                <div class="pricing-card-large pricing-classic active" data-tier="classic">
                                    <div class="pricing-top-row">
                                        <h2 class="pricing-title">Go Driver Classic</h2>
                                        <div class="pricing-badge">Standard</div>
                                    </div>
                                    <div class="pricing-right">
                                        <div>
                                            <div class="price-large">৳<span id="outstation-classic-price">1200</span></div>
                                            <div class="price-sub" id="outstation-classic-sub">For 1 day</div>
                                            <div class="overtime-note-inline" id="outstation-classic-overtime"
                                                style="display:none;">For more than 12 hours, 3 taka/min applicable for
                                                overtime</div>
                                        </div>
                                        <div class="outstation-mini" id="outstation-classic-mini">
                                            <div class="mini-amount" id="outstation-classic-mini-amount">—</div>
                                            <div class="mini-sub">Upto 12 hours</div>
                                        </div>
                                    </div>
                                    <div class="pricing-left">
                                        <ul class="pricing-features">
                                            <li><i class="fas fa-check"></i> Professional Driver</li>
                                            <li><i class="fas fa-check"></i> Fuel Included</li>
                                            <li><i class="fas fa-check"></i> 24/7 Support</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="pricing-card-large pricing-plus" data-tier="plus">
                                    <div class="pricing-top-row">
                                        <h2 class="pricing-title">My Driver Plus</h2>
                                        <div class="pricing-badge muted"><i class="fas fa-star"
                                                style="margin-right:6px;font-size:11px"></i>Premium</div>
                                    </div>
                                    <div class="pricing-right">
                                        <div>
                                            <div class="price-large">৳<span id="outstation-plus-price">1320</span></div>
                                            <div class="price-sub" id="outstation-plus-sub">For 1 day</div>
                                            <div class="overtime-note-inline" id="outstation-plus-overtime"
                                                style="display:none;">For more than 12 hours, 3 taka/min applicable for
                                                overtime</div>
                                        </div>
                                        <div class="outstation-mini" id="outstation-plus-mini">
                                            <div class="mini-amount" id="outstation-plus-mini-amount">—</div>
                                            <div class="mini-sub">Upto 12 hours</div>
                                        </div>
                                    </div>
                                    <div class="pricing-left">
                                        <ul class="pricing-features">
                                            <li><i class="fas fa-check"></i> Premium Vehicle</li>
                                            <li><i class="fas fa-check"></i> Experienced Driver</li>
                                            <li><i class="fas fa-check"></i> Priority Support</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div id="outstation-note" class="outstation-note" style="display:none;"></div>
                        </div>

                        <!-- Customer Details -->
                        <div class="form-row">
                            <div class="form-group">
                                <label for="outstation-name">Full Name <span class="required">*</span></label>
                                <input type="text" id="outstation-name" name="customer_name"
                                    placeholder="Enter customer's full name" required>
                            </div>
                            <div class="form-group">
                                <label for="outstation-phone">Phone Number <span class="required">*</span></label>
                                <input type="tel" id="outstation-phone" name="customer_phone"
                                    placeholder="Enter customer's phone number" required>
                            </div>
                        </div>

                        <!-- Assign Driver -->
                        <div class="form-row">
                            <div class="form-group">
                                <label for="outstation-driver">Assign Driver (optional)</label>
                                <select id="outstation-driver" name="driver_id">
                                    <option value="">-- Select driver --</option>
                                    @isset($drivers)
                                        @foreach ($drivers as $d)
                                            <option value="{{ $d->id }}" data-active="{{ $d->active_trips_count }}"
                                                data-drive="{{ $d->on_drive_count }}">{{ $d->name }} ({{ $d->phone }})</option>
                                        @endforeach
                                    @endisset
                                </select>
                            </div>
                        </div>

                        <!-- Payment and Offers -->
                        <div class="form-row">
                            <div class="form-group">
                                <label>Payment Method</label>
                                <button type="button" class="payment-btn" id="outstation-payment">
                                    <span id="outstation-selected-payment">Cash</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="form-group">
                                <label>Select Offers</label>
                                <button type="button" class="coupon-btn" id="outstation-coupon">
                                    <span id="outstation-selected-coupon">No Discount</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="book-now-btn" id="outstation-book-btn">Book Now</button>
                    </form>
                </div>
            </div>
        </div>
        <!-- Modals -->
        <div class="modal" id="time-modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Please select your pickup time</h3>
                    <button class="close-btn" data-modal="time-modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="time-picker-container">
                        <div class="date-time-columns">
                            <div class="date-column">
                                <div class="column-header">Date</div>
                                <div class="date-list" id="date-list"></div>
                            </div>
                            <div class="time-column">
                                <div class="column-header">Time</div>
                                <div class="time-list" id="time-list"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="confirm-btn" id="confirm-time">Set Pickup Time</button>
                </div>
            </div>
        </div>

        <div class="modal" id="car-modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Select Car Type</h3>
                    <button class="close-btn" data-modal="car-modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="transmission-tabs">
                        <button class="transmission-tab active" data-transmission="manual">Manual</button>
                        <button class="transmission-tab" data-transmission="automatic">Automatic</button>
                    </div>
                    <div class="car-types" id="car-types">
                        <div class="car-type-option active" data-category="sedan">
                            <img src="https://via.placeholder.com/200x120/f0f0f0/666?text=Sedan" alt="Sedan">
                            <h4>Sedan</h4>
                            <p>Comfortable and economical</p>
                        </div>
                        <div class="car-type-option" data-category="suv">
                            <img src="https://via.placeholder.com/200x120/f0f0f0/666?text=SUV" alt="SUV">
                            <h4>SUV</h4>
                            <p>Spacious and reliable</p>
                        </div>
                        <div class="car-type-option" data-category="luxury">
                            <img src="https://via.placeholder.com/200x120/f0f0f0/666?text=Luxury" alt="Luxury">
                            <h4>Luxury</h4>
                            <p>Premium comfort and style</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="confirm-btn" id="confirm-car">Confirm Selection</button>
                </div>
            </div>
        </div>

        <div class="modal" id="payment-modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Select Payment Method</h3>
                    <button class="close-btn" data-modal="payment-modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="payment-methods">
                        <div class="payment-option active" data-method="cash">
                            <i class="fas fa-money-bill-wave"></i>
                            <div>
                                <h4>Cash</h4>
                                <p>Pay with cash on ride</p>
                            </div>
                        </div>
                        <div class="payment-option" data-method="bkash">
                            <i class="fas fa-mobile-alt"></i>
                            <div>
                                <h4>Bkash</h4>
                                <p>Pay securely with Bkash</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal" id="coupon-modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Select Offers</h3>
                    <button class="close-btn" data-modal="coupon-modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="coupon-options">
                        <div class="coupon-option active" data-coupon="No Discount">
                            <h4>No Discount</h4>
                            <p>Regular pricing</p>
                        </div>
                        <div class="coupon-option" data-coupon="First Time User (10%)">
                            <h4>First Time User (10%)</h4>
                            <p>10% off for new customers</p>
                        </div>
                        <div class="coupon-option" data-coupon="Student Discount (5%)">
                            <h4>Student Discount (5%)</h4>
                            <p>5% discount for students</p>
                        </div>
                        <div class="coupon-option" data-coupon="Senior Citizen (15%)">
                            <h4>Senior Citizen (15%)</h4>
                            <p>15% off for senior citizens</p>
                        </div>
                        <div class="coupon-option" data-coupon="Corporate (20%)">
                            <h4>Corporate (20%)</h4>
                            <p>20% discount for corporate</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal" id="date-modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 id="date-modal-title">Select Date</h3>
                    <button class="close-btn" data-modal="date-modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="calendar-container">
                        <div class="calendar-header">
                            <button class="calendar-nav" id="prev-month">&lt;</button>
                            <h4 id="calendar-month-year"></h4>
                            <button class="calendar-nav" id="next-month">&gt;</button>
                        </div>
                        <div class="calendar-grid" id="calendar-grid"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="confirm-btn" id="confirm-date">Confirm Date</button>
                </div>
            </div>
        </div>

        <div class="modal" id="date-range-modal">
            <div class="modal-content date-range-modal">
                <div class="modal-header">
                    <h3>Select Date Range</h3>
                    <button class="close-btn" data-modal="date-range-modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="quick-select-section">
                        <div class="quick-select-pills">
                            <button class="quick-select-pill" data-days="1">1 Day</button>
                            <button class="quick-select-pill" data-days="3">3 Days</button>
                            <button class="quick-select-pill" data-days="7">1 Week</button>
                            <button class="quick-select-pill" data-days="14">2 Weeks</button>
                            <button class="quick-select-pill" data-days="30">1 Month</button>
                        </div>
                    </div>
                    <div class="selected-range-display">
                        <div class="range-dates">
                            <span id="range-start-date">Pick a date</span>
                            <span class="range-separator"> - </span>
                            <span id="range-end-date"></span>
                        </div>
                    </div>
                    <div class="date-range-calendar-container">
                        <div class="dual-calendar">
                            <div class="calendar-month">
                                <div class="calendar-header">
                                    <button class="calendar-nav" id="range-prev-month">‹</button>
                                    <h4 id="range-calendar-month-year-1"></h4>
                                </div>
                                <div class="calendar-weekdays">
                                    <div class="weekday">Sun</div>
                                    <div class="weekday">Mon</div>
                                    <div class="weekday">Tue</div>
                                    <div class="weekday">Wed</div>
                                    <div class="weekday">Thu</div>
                                    <div class="weekday">Fri</div>
                                    <div class="weekday">Sat</div>
                                </div>
                                <div class="calendar-grid" id="range-calendar-grid-1"></div>
                            </div>
                            <div class="calendar-month">
                                <div class="calendar-header">
                                    <h4 id="range-calendar-month-year-2"></h4>
                                    <button class="calendar-nav" id="range-next-month">›</button>
                                </div>
                                <div class="calendar-weekdays">
                                    <div class="weekday">Sun</div>
                                    <div class="weekday">Mon</div>
                                    <div class="weekday">Tue</div>
                                    <div class="weekday">Wed</div>
                                    <div class="weekday">Thu</div>
                                    <div class="weekday">Fri</div>
                                    <div class="weekday">Sat</div>
                                </div>
                                <div class="calendar-grid" id="range-calendar-grid-2"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="cancel-btn" id="cancel-range">Cancel</button>
                    <button class="confirm-btn" id="confirm-range" disabled>Confirm Range</button>
                </div>
            </div>
        </div>

        <div class="toast-container" id="toast-container"></div>
@endsection

    @push('styles')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link rel="stylesheet" href="{{ asset('assets/css/booking-styles.css') }}">
        <style>
            .booking-heading {
                font-weight: 800;
                letter-spacing: -0.02em;
            }

            .booking-subheading {
                font-size: 1.05rem;
            }

            /* Bottom-sheet date list for outstation quick select (single-select rows + fixed footer) */
            .modal .modal-content.bottom-sheet {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                width: 100vw;
                max-width: 100vw;
                margin: 0;
                border-top-left-radius: 12px;
                border-top-right-radius: 12px;
                max-height: 78vh;
                overflow: auto;
                padding: 0;
                box-sizing: border-box;
                background: #fff;
            }

            .bottom-date-list {
                display: block;
                width: 100%;
                box-sizing: border-box;
                margin: 0;
            }

            .bottom-date-item {
                display: block;
                width: 100%;
                margin: 0;
                padding: 20px 22px;
                background: transparent;
                border: none;
                border-bottom: 1px solid #eef2f6;
                text-align: left;
                transition: background-color 120ms ease;
                cursor: pointer;
            }

            .bottom-date-item:hover {
                background-color: #f3e8ff;
            }

            .bottom-date-item.row-item {
                background: transparent;
            }

            .bottom-date-item .left-col {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                gap: 4px;
            }

            .bottom-date-title {
                font-weight: 700;
                font-size: 18px;
                color: #111827;
                margin: 0;
                line-height: 1.1;
            }

            .bottom-date-sub {
                font-size: 15px;
                color: #6c757d;
                margin: 0;
            }

            .right-col {
                display: none;
            }

            .radio-dot {
                display: none;
            }

            .modal .modal-content.bottom-sheet .modal-header {
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 22px 20px;
                border-bottom: 1px solid rgba(0, 0, 0, 0.04);
                background: #fff;
            }

            .modal .modal-content.bottom-sheet .modal-footer {
                display: none !important;
            }

            .select-date-btn {
                display: none !important;
            }

            .bottom-date-item.selected {
                background: #f3e8ff;
            }

            .bottom-date-item.selected .bottom-date-title,
            .bottom-date-item:hover .bottom-date-title {
                color: #7c3aed;
            }

            .calendar-container {
                max-width: 80% !important;
                width: 100% !important;
                padding: 0 20px;
                box-sizing: border-box;
            }

            .calendar-grid {
                display: block !important;
                grid-template-columns: none !important;
                gap: 0 !important;
            }

            .pricing-options {
                display: flex;
                gap: 12px;
                align-items: stretch;
                margin: 8px 0 12px 0;
                flex-direction: column;
            }

            .pricing-card-large {
                display: grid;
                grid-template-columns: 1fr auto;
                grid-template-rows: auto auto;
                gap: 6px 10px;
                padding: 10px;
                border-radius: 8px;
                border: 1px solid rgba(59, 130, 246, 0.10);
                background: #fff;
                box-shadow: 0 1px 4px rgba(11, 22, 40, 0.03);
                min-height: 56px;
                box-sizing: border-box;
                position: relative;
                align-items: center;
                transition: transform .18s ease, box-shadow .18s ease, border-color .12s ease;
                transform-origin: center;
                will-change: transform, box-shadow;
            }

            .pricing-card-large:hover,
            .pricing-card-large:focus {
                transform: translateY(-6px) scale(1.03);
                box-shadow: 0 12px 30px rgba(11, 22, 40, 0.12);
                z-index: 5;
            }

            .pricing-card-large.active {
                border-color: #2563eb;
                box-shadow: 0 8px 26px rgba(37, 99, 235, 0.12);
                transform: translateY(-6px);
            }

            .pricing-card-large.pricing-plus {
                display: none !important;
                background: #fff;
                border-color: rgba(99, 102, 241, 0.10);
            }

            .pricing-card-large .pricing-left {
                grid-column: 1 / 2;
                grid-row: 2 / 3;
                box-sizing: border-box;
                padding: 0;
                display: flex;
                flex-direction: column;
                gap: 4px;
                min-width: 0;
            }

            .pricing-card-large .pricing-title {
                font-size: 15px;
                margin: 0;
                font-weight: 700;
                color: #0f1724;
                display: inline-block;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .pricing-card-large .pricing-features {
                list-style: none;
                padding: 0;
                margin: 0;
                display: flex;
                gap: 10px;
                flex-wrap: nowrap;
                align-items: center;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .pricing-card-large .pricing-features li {
                color: #374151;
                font-size: 12px;
                display: flex;
                align-items: center;
                gap: 6px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            @media (max-width: 700px) {
                .pricing-card-large .pricing-features {
                    gap: 8px;
                    flex-wrap: wrap;
                    align-items: flex-start;
                }

                .pricing-card-large .pricing-features li {
                    flex: 0 0 calc(50% - 6px);
                    max-width: calc(50% - 6px);
                    white-space: normal;
                }

                .pricing-card-large .pricing-right {
                    min-width: 76px;
                }
            }

            .pricing-card-large .pricing-top-row {
                grid-column: 1 / 2;
                grid-row: 1 / 2;
                display: flex;
                align-items: center;
                justify-content: flex-start;
                gap: 8px;
                width: 100%;
            }

            .pricing-card-large .pricing-right {
                grid-column: 2 / 3;
                grid-row: 1 / 3;
                text-align: right;
                min-width: 92px;
                pointer-events: none;
                display: flex;
                flex-direction: column;
                align-items: flex-end;
                justify-content: center;
                gap: 2px;
            }

            .price-large {
                font-size: 18px;
                font-weight: 800;
                color: #0b60ff;
                margin-bottom: 0;
            }

            .price-sub {
                color: #6b7280;
                font-size: 11px;
            }

            .pricing-badge {
                display: inline-block;
                background: #ffffff;
                color: #374151;
                padding: 4px 8px;
                border-radius: 14px;
                font-weight: 600;
                box-shadow: 0 1px 0 rgba(0, 0, 0, 0.02);
                font-size: 12px;
                pointer-events: auto;
            }

            .pricing-badge.active {
                background: #2563eb;
                color: #ffffff;
            }

            .pricing-badge.muted {
                opacity: 0.35;
            }

            .outstation-note {
                background: #f59e0b;
                border: 1px solid rgba(245, 158, 11, 0.20);
                color: #111827;
                font-weight: 700;
                border-radius: 8px;
                margin-top: 10px;
                padding: 12px 16px;
                text-align: center;
                font-size: 13.65px;
            }

            #outstation-pricing .pricing-right {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 12px;
            }

            #outstation-pricing .outstation-mini {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding-left: 12px;
                margin-left: 12px;
                border-left: 1px solid rgba(15, 23, 36, 0.06);
                min-width: 110px;
                pointer-events: none;
            }

            #outstation-pricing .pricing-right .price-large,
            #outstation-pricing .outstation-mini .mini-amount {
                font-weight: 800;
                font-size: 34px;
                color: #0b60ff;
                line-height: 1;
                margin: 0 0 6px 0;
                text-align: center;
            }

            #outstation-pricing .pricing-right .price-sub,
            #outstation-pricing .outstation-mini .mini-sub {
                font-size: 13px;
                color: #6b7280;
                margin: 0;
                line-height: 1.2;
                text-align: center;
            }

            .overtime-note-inline {
                display: block;
                font-size: 13px;
                color: #6b7280;
                margin-top: 6px;
                line-height: 1.2;
                font-weight: 600;
                text-align: center;
                pointer-events: none;
            }

            .outstation-note .note-amount {
                display: inline-block;
                font-size: 200%;
                font-weight: 900;
                margin-left: 8px;
                vertical-align: middle;
            }

            .text-success {
                color: #10b981;
            }

            .text-primary {
                color: #2563eb;
            }

            .service-dropdown {
                position: relative;
                margin-bottom: 20px;
                width: auto;
                display: inline-block;
            }

            .service-dropdown-trigger {
                width: auto;
                min-width: 180px;
                display: inline-flex;
                align-items: center;
                justify-content: space-between;
                padding: 8px 18px;
                height: 42px;
                white-space: nowrap;
                box-sizing: border-box;
                background: #fff;
                border: 1.5px solid #e2e8f0;
                border-radius: 50px;
                font-size: 0.88rem;
                font-weight: 500;
                color: #64748b;
                cursor: pointer;
                transition: all 0.2s;
            }

            .service-dropdown-trigger[data-selected="hourly"] {
                background: #fff8f3;
                border-color: #ffedd5;
                color: #ff6b35;
                font-weight: 600;
            }

            .service-dropdown-trigger[data-selected="daily"] {
                background: #f0fdf4;
                border-color: #dcfce7;
                color: #16a34a;
                font-weight: 600;
            }

            .service-dropdown-trigger[data-selected="outstation"] {
                background: #fefce8;
                border-color: #fef9c3;
                color: #ca8a04;
                font-weight: 600;
            }

            .service-dropdown-trigger[data-selected="round-trip"] {
                background: #eff6ff;
                border-color: #dbeafe;
                color: #3b82f6;
                font-weight: 600;
            }

            .service-dropdown-trigger[data-selected="one-way"] {
                background: #fdf4ff;
                border-color: #fae8ff;
                color: #a855f7;
                font-weight: 600;
            }

            .service-dropdown-trigger:hover {
                opacity: 0.95;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.03);
            }

            .service-dropdown-trigger i:not(.dropdown-arrow) {
                margin-right: 8px;
                color: inherit;
            }

            .service-dropdown-trigger .dropdown-arrow {
                color: #94a3b8;
                transition: transform 0.2s;
                margin-left: 12px;
                font-size: 0.8em;
            }

            .service-dropdown-trigger[data-selected] .dropdown-arrow {
                color: inherit;
                opacity: 0.7;
            }

            .service-dropdown.active .service-dropdown-trigger {
                border-color: #ff6b35;
                background: #fff;
                color: #ff6b35;
                font-weight: 700;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                transform: translateY(-1px);
            }

            .service-dropdown.active .service-dropdown-trigger .dropdown-arrow {
                transform: rotate(180deg);
                color: #ff6b35;
            }

            .service-dropdown-menu {
                position: absolute;
                top: 100%;
                left: 0;
                min-width: 200px;
                margin-top: 8px;
                background: #fff;
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
                z-index: 50;
                display: none;
                overflow: hidden;
                flex-direction: column;
                padding: 4px;
            }

            .service-dropdown.active .service-dropdown-menu {
                display: flex;
                animation: fadeIn 0.15s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .dropdown-item {
                display: flex;
                align-items: center;
                width: 100%;
                padding: 10px 14px;
                background: transparent;
                border: none;
                border-radius: 8px;
                text-align: left;
                cursor: pointer;
                font-size: 0.9rem;
                color: #475569;
                transition: all 0.15s;
                margin-bottom: 2px;
            }

            .dropdown-item:hover {
                background: #f1f5f9;
                color: #1e293b;
            }

            .dropdown-item i {
                margin-right: 10px;
                color: #94a3b8;
                width: 18px;
                text-align: center;
            }

            .dropdown-item.active {
                background: #fff7ed;
                color: #c2410c;
                font-weight: 600;
            }

            .dropdown-item.active i {
                color: #ff6b35;
            }

            .dropdown-item .check-icon {
                margin-left: auto;
                margin-right: 0;
                color: #ff6b35;
                display: none;
            }

            .dropdown-item.active .check-icon {
                display: block;
            }

            /* Typeahead styles for customer name inputs */
            .typeahead-wrapper {
                position: relative;
            }

            .typeahead-list {
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                z-index: 1050;
                background: #fff;
                border: 1px solid #e5e7eb;
                border-radius: 8px;
                max-height: 220px;
                overflow: auto;
                box-shadow: 0 6px 24px rgba(0, 0, 0, .08);
            }

            .typeahead-item {
                padding: 8px 12px;
                cursor: pointer;
                display: flex;
                justify-content: space-between;
                gap: 8px;
            }

            .typeahead-item:hover,
            .typeahead-item.active {
                background: #f3f4f6;
            }

            .typeahead-empty {
                padding: 8px 12px;
                color: #6b7280;
            }

            @keyframes fadeIn {
                from {
                    opacity: 0;
                    transform: translateY(-4px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            /* Select2 Custom Styles */
            .select2-container--bootstrap4 .select2-selection {
                border-radius: 12px;
                border: 1px solid #e2e8f0;
                height: auto;
                min-height: 48px;
                display: flex;
                align-items: center;
                padding-left: 8px;
            }
            .select2-container--bootstrap4 .select2-selection__rendered {
                padding-left: 0;
                line-height: normal;
            }
            .select2-results__option {
                padding: 10px 14px;
            }
            .badge-active {
                background-color: #4e73df;
                color: white;
                font-size: 0.75rem;
                padding: 4px 8px;
                border-radius: 6px;
                font-weight: 600;
            }
            .badge-on-drive {
                background-color: #f6c23e;
                color: #5a5c69;
                font-size: 0.75rem;
                padding: 4px 8px;
                border-radius: 6px;
                font-weight: 600;
            }
            .driver-option-container {
                display: flex;
                justify-content: space-between;
                align-items: center;
                width: 100%;
            }
            .driver-badges {
                display: flex;
                gap: 6px;
                flex-shrink: 0;
            }
        </style>
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.6.3/dist/select2-bootstrap4.min.css" rel="stylesheet" />
    @endpush

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            let autocompleteService;
            let placesService;
            let geocoder;
            let savedCityBounds = null;

            function initAutocomplete() {
                if (!window.google || !google.maps || !google.maps.places) {
                    console.warn('Google Maps API not loaded');
                    return;
                }

                autocompleteService = new google.maps.places.AutocompleteService();
                placesService = new google.maps.places.PlacesService(document.createElement('div'));
                geocoder = new google.maps.Geocoder();

                // Fetch saved cities for biasing (optional but good)
                fetch('/api/saved-cities').then(r => r.json()).then(data => {
                    if (data && data.length > 0) {
                        const bounds = new google.maps.LatLngBounds();
                        data.forEach(city => {
                            if (city.lat && city.lng) {
                                bounds.extend({ lat: parseFloat(city.lat), lng: parseFloat(city.lng) });
                            }
                        });
                        savedCityBounds = bounds;
                    }
                }).catch(() => { });

                const pickupInput = document.getElementById('global-pickup');
                const destinationInput = document.getElementById('global-destination');

                if (pickupInput) {
                    pickupInput.addEventListener('input', (e) => handleLocationInput(e, 'pickup'));
                    pickupInput.addEventListener('focus', () => {
                        localStorage.setItem('location_target', 'pickup');
                        showRecentIfEmpty(pickupInput, 'pickup');
                    });
                }

                if (destinationInput) {
                    destinationInput.addEventListener('input', (e) => handleLocationInput(e, 'destination'));
                    destinationInput.addEventListener('focus', () => {
                        localStorage.setItem('location_target', 'destination');
                        showRecentIfEmpty(destinationInput, 'destination');
                    });
                }

                // Close suggestions on outside click
                document.addEventListener('click', (e) => {
                    if (!e.target.closest('.suggestions-wrapper')) {
                        hideAllSuggestions();
                    }
                });

                // Map Triggers
                document.getElementById('pickup-map-trigger')?.addEventListener('click', () => {
                    localStorage.setItem('location_target', 'pickup');
                    saveCurrentBookingToCache();
                    window.location.href = "{{ route('customer.select-location') }}";
                });

                document.getElementById('destination-map-trigger')?.addEventListener('click', () => {
                    localStorage.setItem('location_target', 'destination');
                    saveCurrentBookingToCache();
                    window.location.href = "{{ route('customer.select-location') }}";
                });

                // Handle return from map picker
                handleMapPickerReturn();
            }

            function handleLocationInput(e, target) {
                const query = e.target.value;
                if (!query || query.trim().length < 2) {
                    hideSuggestions(target);
                    showRecentIfEmpty(e.target, target);
                    return;
                }

                const req = {
                    input: query,
                    types: ['geocode'],
                };
                if (savedCityBounds) req.bounds = savedCityBounds;

                autocompleteService.getPlacePredictions(req, (predictions, status) => {
                    let allResults = [];
                    if (status === google.maps.places.PlacesServiceStatus.OK && predictions) {
                        allResults = predictions.map(p => ({ ...p, type: 'google' }));
                    }

                    // Add matching recent searches
                    try {
                        const recent = JSON.parse(localStorage.getItem('recent_locations') || '[]');
                        const filteredRecent = recent.filter(addr =>
                            addr.toLowerCase().includes(query.toLowerCase()) &&
                            !allResults.some(p => p.description === addr)
                        );

                        filteredRecent.forEach(addr => {
                            allResults.push({
                                description: addr,
                                type: 'recent',
                                structured_formatting: { main_text: addr, secondary_text: 'Recent Search' }
                            });
                        });
                    } catch (e) { }

                    if (allResults.length > 0) {
                        displaySuggestions(allResults, target);
                    } else {
                        hideSuggestions(target);
                    }
                });
            }

            function displaySuggestions(items, target) {
                const list = document.getElementById(target + '-suggestions-list');
                const section = document.getElementById(target + '-suggestions');
                if (!list || !section) return;

                section.style.display = 'block';
                list.innerHTML = '';

                items.forEach(item => {
                    const isRecent = item.type === 'recent';
                    const el = document.createElement('div');
                    el.className = 'recent-location-item';
                    el.innerHTML = `
                                    <div class="recent-location-icon" style="${isRecent ? 'background:rgba(107, 114, 128, 0.1);' : ''}">
                                        ${isRecent ? `
                                            <svg viewBox="0 0 24 24" fill="none" stroke="#6b7280" stroke-width="2">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <polyline points="12 6 12 12 16 14"></polyline>
                                            </svg>
                                        ` : `
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                                <circle cx="12" cy="10" r="3"></circle>
                                            </svg>
                                        `}
                                    </div>
                                    <div class="recent-location-text">
                                        <div style="font-weight:600;">${item.structured_formatting.main_text}</div>
                                        <div style="font-size:0.75rem; color:#64748b;">${item.structured_formatting.secondary_text || ''}</div>
                                    </div>
                                `;
                    el.addEventListener('click', () => {
                        if (isRecent) {
                            selectRecent(item.description, target);
                        } else {
                            selectPrediction(item, target);
                        }
                    });
                    list.appendChild(el);
                });
            }

            function selectRecent(address, target) {
                const input = document.getElementById('global-' + target);
                if (!input) return;

                input.value = address;
                hideSuggestions(target);

                // Sync with BookingState
                const currentTab = window.BookingState?.activeTab || 'hourly';
                if (target === 'pickup') {
                    BookingState.formData[currentTab].pickupLocation = input.value;
                } else {
                    BookingState.formData[currentTab].destination = input.value;
                }

                // Geocode to get lat/lng if possible
                geocoder.geocode({ address: address }, (results, status) => {
                    if (status === 'OK' && results[0]) {
                        const lat = results[0].geometry.location.lat();
                        const lng = results[0].geometry.location.lng();
                        updateCoordinates(target, lat, lng);
                        if (target === 'pickup') {
                            validateArea(target, lat, lng);
                        }
                    }
                });
            }

            function selectPrediction(prediction, target) {
                const input = document.getElementById('global-' + target);
                if (!input) return;

                input.value = prediction.description;
                hideSuggestions(target);

                // Sync with BookingState
                const currentTab = window.BookingState?.activeTab || 'hourly';
                if (target === 'pickup') {
                    BookingState.formData[currentTab].pickupLocation = input.value;
                } else {
                    BookingState.formData[currentTab].destination = input.value;
                }

                // Save to recent
                saveToRecent(input.value);

                // Resolve geometry
                if (prediction.place_id) {
                    placesService.getDetails({ placeId: prediction.place_id }, (place, status) => {
                        if (status === google.maps.places.PlacesServiceStatus.OK && place?.geometry?.location) {
                            const lat = place.geometry.location.lat();
                            const lng = place.geometry.location.lng();
                            updateCoordinates(target, lat, lng);
                            if (target === 'pickup') {
                                validateArea(target, lat, lng);
                            }
                        }
                    });
                }
            }

            function updateCoordinates(target, lat, lng) {
                document.getElementById(target + '_lat').value = lat;
                document.getElementById(target + '_lng').value = lng;
            }

            function validateArea(target, lat, lng) {
                const inputId = 'global-' + target;
                const input = document.getElementById(inputId);

                fetch('/api/places/validate', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                    },
                    body: JSON.stringify({ lat, lng })
                }).then(r => r.json()).then(json => {
                    // Remove existing notes
                    input.parentNode.querySelectorAll('.outside-warning, .inside-note').forEach(n => n.remove());

                    if (json && json.inside === false) {
                        const warn = document.createElement('div');
                        warn.className = 'outside-warning';
                        warn.textContent = "We are currently not operating inside this location.";
                        input.parentNode.appendChild(warn);
                    } else if (json && json.inside === true) {
                        // If city is matched, sync it to BookingState/Form
                        if (json.city_id) {
                            // Find any city hidden input in the active form
                            const currentTab = window.BookingState?.activeTab || 'hourly';
                            const cityInput = document.querySelector(`#${currentTab}-tab input[name="city"]`);
                            if (cityInput) cityInput.value = json.city;
                            BookingState.formData[currentTab].city = json.city;
                        }
                    }
                });
            }

            function saveToRecent(address) {
                try {
                    let recent = JSON.parse(localStorage.getItem('recent_locations') || '[]');
                    recent = recent.filter(r => r !== address);
                    recent.unshift(address);
                    localStorage.setItem('recent_locations', JSON.stringify(recent.slice(0, 5)));
                } catch (e) { }
            }

            function showRecentIfEmpty(input, target) {
                if (input.value.trim() === '') {
                    const recent = JSON.parse(localStorage.getItem('recent_locations') || '[]');
                    if (recent.length > 0) {
                        const items = recent.map(addr => ({
                            description: addr,
                            type: 'recent',
                            structured_formatting: { main_text: addr, secondary_text: 'Recent Search' }
                        }));
                        displaySuggestions(items, target);
                    }
                }
            }

            function hideSuggestions(target) {
                const section = document.getElementById(target + '-suggestions');
                if (section) section.style.display = 'none';
            }

            function hideAllSuggestions() {
                hideSuggestions('pickup');
                hideSuggestions('destination');
            }

            function saveCurrentBookingToCache() {
                // Save current form state to localStorage so we can restore it after map picker
                const currentTab = window.BookingState?.activeTab || 'hourly';
                const data = {
                    tab: currentTab,
                    formData: BookingState.formData,
                    tripType: BookingState.tripType
                };
                localStorage.setItem('admin_booking_cache', JSON.stringify(data));
            }

            function handleMapPickerReturn() {
                // 1. Restore overall state from cache if exists
                try {
                    const cache = localStorage.getItem('admin_booking_cache');
                    if (cache) {
                        const data = JSON.parse(cache);
                        if (data.tab && window.BookingState) {
                            // Switch tab visually
                            const tabBtn = document.querySelector(`.dropdown-item[data-tab="${data.tab}"]`);
                            if (tabBtn) tabBtn.click();

                            // Restore formData
                            if (data.formData) {
                                window.BookingState.formData = data.formData;
                            }
                            // Restore tripType
                            if (data.tripType) {
                                window.BookingState.tripType = data.tripType;
                                const currentTripType = data.tripType[data.tab];
                                if (window.updateTripDropdownVisuals) window.updateTripDropdownVisuals(currentTripType);
                                if (window.handleTripTypeSideEffects) window.handleTripTypeSideEffects(data.tab, currentTripType);
                            }
                        }
                        localStorage.removeItem('admin_booking_cache');
                    }
                } catch (e) {
                    console.warn('Failed to restore admin booking cache', e);
                }

                // 2. Restore map picker result
                const mapResult = localStorage.getItem('selected_location_picker');
                if (mapResult) {
                    const data = JSON.parse(mapResult);
                    const target = data.target === 'destination_location' ? 'destination' : 'pickup';
                    const input = document.getElementById('global-' + target);

                    if (input) {
                        input.value = data.address || '';
                        updateCoordinates(target, data.lat, data.lng);
                        validateArea(target, data.lat, data.lng);

                        // Sync with BookingState
                        const currentTab = window.BookingState?.activeTab || 'hourly';
                        if (target === 'pickup') {
                            BookingState.formData[currentTab].pickupLocation = input.value;
                        } else {
                            BookingState.formData[currentTab].destination = input.value;
                        }
                    }
                    localStorage.removeItem('selected_location_picker');
                }
            }

            window.initAutocomplete = initAutocomplete;
        </script>
    @endpush

    <!-- Google Maps API -->
    @push('scripts')
        <script async defer
            src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&libraries=places&callback=initAutocomplete">
            </script>
    @endpush

    @push('scripts')
            <script>
                // Provide customers to the typeahead
                window.ADMIN_CUSTOMERS = {!! isset($customers)
            ? json_encode(
                $customers->map(fn($c) => ['id' => $c->id, 'name' => $c->name, 'phone' => $c->phone])->values(),
                JSON_UNESCAPED_SLASHES,
            )
            : '[]' !!};
            </script>
            <script>
                window.FARE_SETTINGS = {!! json_encode(
            $fare ?? [
                'hourly_rates' => array_fill(0, 12, 200),
                'plusMarkup' => 0.1,
                'oneWayDiscount' => 0.3,
            ],
            JSON_UNESCAPED_SLASHES,
        ) !!};
                // Mark this page as admin so client-side pricing previews are enabled here only
                window.IS_ADMIN = true;
                window.CAR_SETTINGS = {!! json_encode(
            \App\Models\CarCategory::where('is_active', true)->orderBy('display_order')->get()->map(
                fn($c) => [
                    'id' => $c->id,
                    'name' => $c->name,
                    'slug' => $c->slug,
                    'transmission' => $c->transmission,
                    'description' => $c->description,
                    'image' => $c->image_path ? asset('storage/' . $c->image_path) : null,
                ],
            )->values() ?? [],
            JSON_UNESCAPED_SLASHES,
        ) !!};
            </script>
            <script src="{{ asset('assets/js/booking.js') }}"></script>
            <script>
                // Ensure BookingState hourly hours is initialized from the select on admin pages
                document.addEventListener('DOMContentLoaded', function () {
                    // Initialize Select2 for driver assignment
                    if (window.jQuery && typeof jQuery.fn.select2 === 'function') {
                        const $ = window.jQuery;
                        $('select[name="driver_id"]').select2({
                            theme: 'bootstrap4',
                            width: '100%',
                            templateResult: function(state) {
                                if (!state.id) return state.text;
                                let $option = $(state.element);
                                let active = $option.data('active');
                                let drive = $option.data('drive');
                                
                                let html = '<div class="driver-option-container">';
                                html += '<span>' + state.text + '</span>';
                                html += '<div class="driver-badges">';
                                if (active > 0) {
                                    html += '<span class="badge-active">Active ' + active + '</span>';
                                }
                                if (drive > 0) {
                                    html += '<span class="badge-on-drive">On Drive ' + drive + '</span>';
                                }
                                html += '</div></div>';
                                return html;
                            },
                            templateSelection: function(state) {
                                if (!state.id) return state.text;
                                let $option = $(state.element);
                                let active = $option.data('active');
                                let drive = $option.data('drive');
                                
                                let html = '<div class="driver-option-container d-inline-flex" style="width: auto; gap: 10px;">';
                                html += '<span>' + state.text + '</span>';
                                html += '<div class="driver-badges">';
                                if (active > 0) {
                                    html += '<span class="badge-active">Active ' + active + '</span>';
                                }
                                if (drive > 0) {
                                    html += '<span class="badge-on-drive">On Drive ' + drive + '</span>';
                                }
                                html += '</div></div>';
                                return html;
                            },
                            escapeMarkup: function(m) { return m; }
                        });
                    }

                    try {
                        const hh = document.getElementById('hourly-hours');
                        if (hh && window.BookingState && window.IS_ADMIN) {
                            const val = hh.value || '1';
                            window.BookingState.formData.hourly.hours = String(parseInt(val, 10) || 1);
                            // Trigger pricing refresh for admin
                            if (typeof updatePricing === 'function') updatePricing('hourly');
                        }
                    } catch (e) {
                        console.error('init hourly hours failed', e);
                    }

                    // Admin: typeahead on customer name to autofill phone

                    const customers = Array.isArray(window.ADMIN_CUSTOMERS) ? window.ADMIN_CUSTOMERS : [];
                    const forms = ['hourly', 'daily', 'outstation'];

                    function attachTypeahead(formKey) {
                        const nameInput = document.getElementById(`${formKey}-name`);
                        const phoneInput = document.getElementById(`${formKey}-phone`);
                        if (!nameInput) return;

                        // Wrap input with a relative container
                        const wrapper = document.createElement('div');
                        wrapper.className = 'typeahead-wrapper';
                        nameInput.parentNode.insertBefore(wrapper, nameInput);
                        wrapper.appendChild(nameInput);

                        const list = document.createElement('div');
                        list.className = 'typeahead-list';
                        list.style.display = 'none';
                        wrapper.appendChild(list);

                        function renderList(query = '') {
                            const q = (query || '').toLowerCase().trim();
                            const filtered = q ?
                                customers.filter(c => ((c.name || '').toLowerCase().includes(q) || (c.phone || '').includes(
                                    q))) :
                                customers.slice(0, 10);
                            list.innerHTML = '';
                            if (filtered.length === 0) {
                                const empty = document.createElement('div');
                                empty.className = 'typeahead-empty';
                                empty.textContent = 'No matches – enter a new customer';
                                list.appendChild(empty);
                                return;
                            }
                            filtered.slice(0, 10).forEach(c => {
                                const item = document.createElement('div');
                                item.className = 'typeahead-item';
                                item.innerHTML =
                                    `<span>${c.name || ''}</span><span style="color:#6b7280">${c.phone || ''}</span>`;
                                item.addEventListener('click', () => {
                                    nameInput.value = c.name || '';
                                    if (phoneInput) phoneInput.value = c.phone || '';
                                    if (window.BookingState?.formData?.[formKey]) {
                                        BookingState.formData[formKey].name = nameInput.value;
                                        BookingState.formData[formKey].phone = phoneInput ? phoneInput
                                            .value : '';
                                    }
                                    list.style.display = 'none';
                                });
                                list.appendChild(item);
                            });
                        }

                        function openList() {
                            renderList(nameInput.value);
                            list.style.display = 'block';
                        }

                        function closeList() {
                            // Delay to allow click events to register
                            setTimeout(() => {
                                list.style.display = 'none';
                            }, 120);
                        }

                        nameInput.addEventListener('focus', openList);
                        nameInput.addEventListener('input', () => {
                            renderList(nameInput.value);
                            list.style.display = 'block';
                        });
                        nameInput.addEventListener('blur', closeList);
                    }

                    forms.forEach(attachTypeahead);
                });
            </script>
    @endpush