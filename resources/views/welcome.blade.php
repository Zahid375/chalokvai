<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chalok Vai - Book Your Driver</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/booking-styles.css') }}">
    <script>
        window.allCarCategories = @json($categories);
        window.availableCoupons = @json($coupons);
    </script>
    @include('partials.pwa_tags')
    <style>
        /* Bottom-sheet date list for outstation quick select (single-select rows + fixed footer) */
        .modal .modal-content.bottom-sheet {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            width: 100vw;
            /* full viewport width */
            max-width: 100vw;
            margin: 0;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
            max-height: 78vh;
            overflow: auto;
            padding: 0;
            /* we'll control spacing inside */
            box-sizing: border-box;
            background: #fff;
        }

        /* Main list container — full width inside modal with comfortable horizontal padding */
        .bottom-date-list {
            display: block;
            width: 100%;
            /* padding: 12px 20px 120px; */
            /* top, sides, bottom for footer spacing */
            box-sizing: border-box;
            margin: 0;
        }

        /* Flat row design to carbon-copy screenshot */
        .bottom-date-item {
            display: block;
            width: 100%;
            margin: 0;
            padding: 20px 22px;
            /* vertical + horizontal spacing matching screenshot */
            background: transparent;
            border: none;
            border-bottom: 1px solid #eef2f6;
            /* thin divider */
            text-align: left;
            transition: background-color 120ms ease;
            cursor: pointer;
        }

        .bottom-date-item:hover {
            background-color: #f3e8ff;
            /* same as selected */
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

        /* Title and subtitle styles matching screenshot */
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
            /* muted grey */
            margin: 0;
        }

        .right-col {
            display: none;
        }

        .radio-dot {
            display: none;
        }

        /* Keep modal header centered like screenshot */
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

        /* Hide any leftover per-item Select buttons if present */
        .select-date-btn {
            display: none !important;
        }

        /* Selected state: light purple background and purple title (persisted selection) */
        .bottom-date-item.selected {
            background: #f3e8ff;
            /* light purple */
        }

        .bottom-date-item.selected .bottom-date-title,
        .bottom-date-item:hover .bottom-date-title {
            color: #7c3aed;
            /* medium purple title */
        }

        /* Make calendar container expand to full width of modal */
        .calendar-container {
            max-width: 80% !important;
            width: 100% !important;
            padding: 0 20px;
            box-sizing: border-box;
        }

        /* Neutralize calendar-grid so JS can control layout; treat as block container */
        .bottom-sheet .calendar-grid {
            display: block !important;
            grid-template-columns: none !important;
            gap: 0 !important;
        }

        /* Pricing options as compact list-tiles */
        .pricing-options {
            display: flex;
            gap: 12px;
            align-items: stretch;
            margin: 8px 0 12px 0;
            flex-direction: column;
        }

        /* Pricing cards rendered as compact list-tiles (two-column grid: left=title+features, right=price) */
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
        }

        .pricing-card-large {
            transition: transform .18s ease, box-shadow .18s ease, border-color .12s ease;
            transform-origin: center;
            will-change: transform, box-shadow;
        }

        /* Hover / focus effect: slight lift and zoom */
        .pricing-card-large:hover,
        .pricing-card-large:focus {
            transform: translateY(-6px) scale(1.03);
            box-shadow: 0 12px 30px rgba(11, 22, 40, 0.12);
            z-index: 5;
        }

        /* Keep active state more prominent (no zoom) */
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

        /* Left column contains title (top row) and compact features (below) */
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

        /* Title will be placed in the top row */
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

        /* On small screens allow features to wrap into two rows for better fit */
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

            /* Slightly reduce right column width on mobile */
            .pricing-card-large .pricing-right {
                min-width: 76px;
            }
        }

        /* Top row containing title and badge (placed above features in left column) */
        .pricing-card-large .pricing-top-row {
            grid-column: 1 / 2;
            grid-row: 1 / 2;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 8px;
            width: 100%;
        }

        /* Price block aligned to the right (spans both rows) */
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

        /* Active badge style when a card is selected */
        .pricing-badge.active {
            background: #2563eb;
            color: #ffffff;
        }

        .pricing-badge.muted {
            opacity: 0.35;
        }

        .pricing-card-large.active {
            border-color: #2563eb;
            box-shadow: 0 4px 20px rgba(37, 99, 235, 0.06);
            background: linear-gradient(180deg, rgba(242, 246, 255, 0.9), rgba(243, 246, 255, 0.95));
        }

        .outstation-note {
            /* Dark yellow warning background */
            background: #f59e0b;
            /* dark yellow / amber */
            border: 1px solid rgba(245, 158, 11, 0.20);
            color: #111827;
            /* dark text for contrast */
            font-weight: 700;
            /* bold for emphasis */
            border-radius: 8px;
            margin-top: 10px;
            padding: 12px 16px;
            text-align: center;
            /* increase font size by ~5% (was 13px) */
            font-size: 13.65px;
        }

        /* Reduce spacing specifically for outstation pricing cards (customer panel) */
        #outstation-pricing .pricing-right .price-large {
            margin-bottom: 4px;
            /* smaller gap between amount and subtitle */
        }

        #outstation-pricing .pricing-right .price-sub {
            font-size: 13px;
            /* slightly smaller subtitle for compactness */
            margin-top: 0;
            /* ensure no extra gap */
            line-height: 1.1;
        }

        /* Layout main amount and mini amount inline and center-align both amounts horizontally */
        #outstation-pricing .pricing-right {
            display: flex;
            align-items: center;
            justify-content: center;
            /* center horizontally within the card */
            gap: 12px;
        }

        /* Compact mini block to the right of price with left separator */
        #outstation-pricing .outstation-mini {
            display: flex;
            flex-direction: column;
            align-items: center;
            /* center mini amount */
            justify-content: center;
            padding-left: 12px;
            margin-left: 12px;
            border-left: 1px solid rgba(15, 23, 36, 0.06);
            min-width: 110px;
            pointer-events: none;
        }

        /* Match visual weight/size and spacing for both main and mini amounts */
        #outstation-pricing .pricing-right .price-large,
        #outstation-pricing .outstation-mini .mini-amount {
            font-weight: 800;
            font-size: 34px;
            color: #0b60ff;
            line-height: 1;
            margin: 0 0 6px 0;
            /* equal spacing to subtitle */
            text-align: center;
        }

        /* Equal subtitle styling */
        #outstation-pricing .pricing-right .price-sub,
        #outstation-pricing .outstation-mini .mini-sub {
            font-size: 13px;
            color: #6b7280;
            margin: 0;
            line-height: 1.2;
            text-align: center;
        }

        /* Make the inline overtime note match the subtitle text styling */
        .overtime-note-inline {
            display: block;
            font-size: 13px;
            color: #6b7280;
            margin-top: 6px;
            line-height: 1.2;
            font-weight: 600;
            /* keep slightly prominent but match size/color */
            text-align: center;
            pointer-events: none;
        }

        /* Make the numeric amount stand out: 200% of the note font-size */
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

        /* Redesign Service Tabs as Badges */
        .tab-navigation {
            display: flex !important;
            justify-content: flex-start;
            gap: 10px;
            background: transparent !important;
            padding: 12px 0 20px;
            height: auto !important;
            border-bottom: none;
            flex-wrap: wrap;
        }

        .tab-button {
            flex: 0 1 auto !important;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            padding: 8px 18px !important;
            border-radius: 50px !important;
            border: 1.5px solid #e2e8f0 !important;
            background: #fff !important;
            color: #64748b !important;
            font-size: 0.88rem !important;
            font-weight: 500 !important;
            cursor: pointer;
            transition: all 0.2s ease !important;
            white-space: nowrap;
            height: auto !important;
        }

        .tab-button:hover {
            background: #f8fafc !important;
            border-color: #cbd5e1 !important;
            color: #334155 !important;
        }

        /* Subtle background colors for inactive badges */
        .tab-button[data-tab="hourly"] {
            background: #fff8e9 !important;
            border-color: #fee2e2 !important;
        }

        .tab-button[data-tab="daily"] {
            background: #fff0f4 !important;
            border-color: #fce7f3 !important;
        }

        .tab-button[data-tab="outstation"] {
            background: #eafff6 !important;
            border-color: #d1fae5 !important;
        }

        .tab-button.active {
            background: #fff !important;
            color: #ff6b35 !important;
            border-color: #ff6b35 !important;
            border-width: 2px !important;
            font-weight: 700 !important;
            box-shadow: 0 4px 12px rgba(255, 107, 53, 0.12) !important;
            transform: translateY(-1px);
        }

        .tab-button i {
            margin-right: 8px !important;
            font-size: 0.95rem !important;
            color: inherit !important;
        }

        /* Trip Type Redesign as Badges */
        .trip-type-tabs {
            display: flex !important;
            justify-content: flex-start !important;
            gap: 10px !important;
            background: transparent !important;
            padding: 0 !important;
            height: auto !important;
            flex-wrap: wrap;
        }

        .trip-tab {
            flex: 0 1 auto !important;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            padding: 8px 18px !important;
            border-radius: 50px !important;
            border: 1.5px solid #e2e8f0 !important;
            background: #fff !important;
            color: #64748b !important;
            font-size: 0.88rem !important;
            font-weight: 500 !important;
            cursor: pointer;
            transition: all 0.2s ease !important;
            white-space: nowrap;
            height: auto !important;
        }

        .trip-tab:hover {
            background: #f8fafc !important;
            border-color: #cbd5e1 !important;
            color: #334155 !important;
        }

        .trip-tab.active {
            background: #fff !important;
            color: #ff6b35 !important;
            border-color: #ff6b35 !important;
            border-width: 2px !important;
            font-weight: 700 !important;
            box-shadow: 0 4px 12px rgba(255, 107, 53, 0.12) !important;
            transform: translateY(-1px);
        }

        .trip-tab i {
            margin-right: 8px !important;
            font-size: 0.95rem !important;
            color: inherit !important;
        }

        @media (max-width: 600px) {
            .trip-tab {
                padding: 6px 12px !important;
                font-size: 0.8rem !important;
            }
        }

        @media (max-width: 600px) {
            .tab-navigation {
                gap: 8px;
                padding: 15px 5px;
            }

            .tab-button {
                padding: 6px 12px !important;
                font-size: 0.8rem !important;
            }
        }

        /* Topbar styles */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 56px;
            border-bottom: 1px solid #eee;
            background: #fff;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            width: 100%;
        }

        .topbar .topbar-container {
            max-width: 1024px;
            margin: 0 auto;
            padding: 0 18px;
            width: 100%;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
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
            text-decoration: none;
            color: var(--primary, #ff6b35);
        }

        .topbar h1 {
            margin: 0;
            font-size: 1.125rem;
            font-weight: 700;
            text-align: center;
            color: #000;
        }

        /* Adjust booking-container for fixed topbar */
        .booking-container {
            padding-top: 5rem !important;
        }

        /* Make Pickup location and Hours fields sit side-by-side on narrow viewports (mobile & tablet) */
        @media (max-width: 900px) {
            .form-row {
                display: flex;
                gap: 12px;
                flex-wrap: wrap;
                align-items: flex-start;
            }

            .form-row .form-group {
                flex: 1 1 50%;
                min-width: 0;
            }

            /* Ensure full-width where necessary on extremely small screens */
            @media (max-width: 420px) {
                .form-row .form-group {
                    flex: 1 1 100%;
                }
            }
        }

        /* Make pickup location and hours appear side-by-side on small and tablet screens */
        @media (max-width: 900px) {
            .form-row {
                display: flex;
                gap: 12px;
                align-items: flex-start;
                flex-wrap: nowrap;
            }

            .form-row .form-group {
                flex: 1 1 0;
                min-width: 0;
            }

            .form-row .form-group input,
            .form-row .form-group select,
            .form-row .form-group .location-input {
                width: 100%;
                box-sizing: border-box;
            }
        }

        /* Service Dropdown Styles */
        .service-dropdown {
            position: relative;
            margin-bottom: 20px;
            width: auto;
            /* Allow sizing to content */
            display: inline-block;
            /* Behave like a badge */
        }

        .service-dropdown-trigger {
            width: auto;
            /* Auto width */
            min-width: 180px;
            /* Minimal width for aesthetics */
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 18px;
            /* Compact padding */
            height: 42px;
            /* Fixed height for consistency */
            white-space: nowrap;
            /* Prevent wrapping */
            box-sizing: border-box;
            background: #fff;
            border: 1.5px solid #e2e8f0;
            border-radius: 50px;
            /* Pill shape */
            font-size: 0.88rem;
            font-weight: 500;
            color: #64748b;
            cursor: pointer;
            transition: all 0.2s;
        }

        /* Specific styles for active selections matching the screenshot */
        .service-dropdown-trigger[data-selected="hourly"] {
            background: #fff8f3;
            /* Very light orange/peach */
            border-color: #ffedd5;
            /* Light orange border */
            color: #ff6b35;
            /* Primary orange text */
            font-weight: 600;
        }

        .service-dropdown-trigger[data-selected="daily"] {
            background: #f0fdf4;
            /* Light green */
            border-color: #dcfce7;
            color: #16a34a;
            font-weight: 600;
        }

        .service-dropdown-trigger[data-selected="outstation"] {
            background: #fefce8;
            /* Light yellow */
            border-color: #fef9c3;
            color: #ca8a04;
            font-weight: 600;
        }

        .service-dropdown-trigger[data-selected="round-trip"] {
            background: #eff6ff;
            /* Light blue */
            border-color: #dbeafe;
            color: #3b82f6;
            font-weight: 600;
        }

        .service-dropdown-trigger[data-selected="one-way"] {
            background: #fdf4ff;
            /* Light purple */
            border-color: #fae8ff;
            color: #a855f7;
            font-weight: 600;
        }

        .service-dropdown-trigger:hover {
            opacity: 0.95;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.03);
        }

        /* The active trigger should look slightly distinct/elevated if preferred, or just clean like an input */

        .service-dropdown-trigger i:not(.dropdown-arrow) {
            margin-right: 8px;
            color: inherit;
            /* Inherit color from parent */
        }

        .service-dropdown-trigger .dropdown-arrow {
            color: #94a3b8;
            transition: transform 0.2s;
            margin-left: 12px;
            font-size: 0.8em;
        }

        /* Inherit arrow color when colored */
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
            /* Smoother shadow */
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
            /* Ensure menu is wide enough */
            margin-top: 8px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            /* Nicer rounded corners */
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            z-index: 50;
            display: none;
            overflow: hidden;
            flex-direction: column;
            padding: 4px;
            /* Inner padding for items */
        }

        /* Full width variant for form fields */
        .service-dropdown.full-width {
            width: 100%;
            display: block;
            margin-bottom: 0;
        }

        .service-dropdown.full-width .service-dropdown-menu {
            width: 100%;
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
            /* Rounded items */
            text-align: left;
            cursor: pointer;
            font-size: 0.9rem;
            color: #475569;
            transition: all 0.15s;
            margin-bottom: 2px;
        }

        .dropdown-item:last-child {
            margin-bottom: 0;
            border-bottom: none;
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
            /* Soft orange/brand bg */
            color: #c2410c;
            /* Darker orange text */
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
    </style>
</head>

<body>
    <div class="topbar" role="banner">
        <div class="topbar-container">
            @auth
                <a href="{{ route('customer.dashboard') }}" class="back-btn" aria-label="Back">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                        stroke-linecap="round" stroke-linejoin="round" style="color:#ff6b35">
                        <path d="M15 18l-6-6 6-6" />
                    </svg>
                </a>
            @else
                <a href="/" class="back-btn" aria-label="Back">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                        stroke-linecap="round" stroke-linejoin="round" style="color:#ff6b35">
                        <path d="M15 18l-6-6 6-6" />
                    </svg>
                </a>
            @endauth
            <h1>Complete your booking</h1>
        </div>
    </div>

    <div class="booking-container">

        <!-- Main Booking Form -->
        <div class="booking-form-container">
            <!-- Tab Navigation -->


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
            <div id="global-location-section" style="margin-bottom: 20px;">
                <div class="form-row">
                    <div class="form-group">
                        <label for="global-pickup">Pickup Location <span class="required">*</span></label>
                        <div class="location-input">
                            <input type="text" id="global-pickup" placeholder="Enter pickup point" required>
                            <span class="maps-indicator">Maps</span>
                        </div>
                    </div>
                    <div class="form-group" id="global-destination-group" style="display: none;">
                        <label for="global-destination">Destination <span class="required">*</span></label>
                        <div class="location-input">
                            <input type="text" id="global-destination" placeholder="Enter destination">
                            <span class="maps-indicator">Maps</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Old Tabs hidden/removed -->
            <!-- <div class="tab-navigation"> ... </div> -->


            <!-- Hourly Driver Form -->
            <div class="tab-content active" id="hourly-tab">
                <div class="form-card">
                    <!-- Trip Type Selector -->


                    <form method="POST" action="{{ route('customer.book-driver') }}" class="booking-form"
                        id="hourly-form">
                        @csrf
                        @if(!empty($editBooking))
                            <input type="hidden" name="booking_id" value="{{ $editBooking->id }}">
                        @endif
                        <input type="hidden" name="car_type_transmission" value="manual">
                        <input type="hidden" name="car_type_category" value="sedan">
                        <input type="hidden" name="pricing_tier" value="classic">
                        <!-- City Selection -->


                        <!-- Pickup Time and Hours -->
                        <div class="form-row">
                            <div class="form-group">
                                <label>Pickup Time</label>
                                <button type="button" class="time-picker-btn" id="hourly-time-picker">
                                    <span id="hourly-selected-time">Select pickup time</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <input type="hidden" id="hourly-pickup-time" name="pickup_time">
                                @if(!empty($editBooking) && !empty($editBooking->pickup_time))
                                    <script>document.addEventListener('DOMContentLoaded', function () { try { document.getElementById('hourly-pickup-time').value = "{{ $editBooking->pickup_time }}"; document.getElementById('hourly-selected-time').textContent = "{{ $editBooking->pickup_time }}"; } catch (e) { } });</script>
                                @endif
                            </div>
                            <div class="form-group">
                                <label for="hourly-hours">Hours</label>
                                <select id="hourly-hours" name="hours">
                                    <option value="">Select hours</option>
                                    <option value="1">1 hour</option>
                                    <option value="2">2 hours</option>
                                    <option value="3">3 hours</option>
                                    <option value="4">4 hours</option>
                                    <option value="5">5 hours</option>
                                    <option value="6">6 hours</option>
                                    <option value="7">7 hours</option>
                                    <option value="8">8 hours</option>
                                    <option value="9">9 hours</option>
                                    <option value="10">10 hours</option>
                                    <option value="11">11 hours</option>
                                    <option value="12">12 hours</option>
                                </select>
                            </div>
                        </div>

                        <!-- Car Type -->
                        <div class="form-group">
                            <label>Car Type</label>
                            <button type="button" class="car-type-btn" id="hourly-car-type">
                                <span id="hourly-selected-car">Manual Sedan</span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                        </div>

                        <!-- Pricing Display -->
                        <div class="pricing-card" id="hourly-pricing" style="display: block;">
                            <div class="pricing-options">
                                <!-- Redesigned pricing cards: Classic (selected) and Plus -->
                                <div class="pricing-card-large pricing-classic active" data-tier="classic">
                                    <div class="pricing-top-row">
                                        <h2 class="pricing-title">Go Driver Classic</h2>
                                        <div class="pricing-badge">Standard</div>
                                    </div>

                                    <div class="pricing-right">
                                        <div class="price-large">৳<span id="hourly-classic-price">—</span></div>
                                        <div class="price-sub" id="hourly-classic-sub">For 1 hour</div>
                                    </div>

                                    <div class="pricing-left">
                                        <ul class="pricing-features">
                                            <li><i class="fas fa-shield-alt text-success"></i> Professional drivers
                                            </li>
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
                                        <div class="price-sub" id="hourly-plus-sub">For 1 hour</div>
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

                        <!-- Customer Details -->
                        <div class="form-row">
                            @if (Auth::check())
                                {{-- For authenticated users: keep name as hidden and do not show a visible name field --}}
                                <input type="hidden" name="customer_name" value="{{ Auth::user()->name }}">
                                <div class="form-group">
                                    <label for="hourly-phone">Phone Number <span class="required">*</span></label>
                                    <input type="tel" id="hourly-phone" name="customer_phone"
                                        value="{{ Auth::user()->phone }}" required>
                                </div>
                            @else
                                <div class="form-group">
                                    <label for="hourly-name">Full Name <span class="required">*</span></label>
                                    <input type="text" id="hourly-name" name="customer_name"
                                        placeholder="Enter your full name" required>
                                </div>
                                <div class="form-group">
                                    <label for="hourly-phone">Phone Number <span class="required">*</span></label>
                                    <input type="tel" id="hourly-phone" name="customer_phone"
                                        placeholder="Enter your phone number" required>
                                </div>
                            @endif
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Payment Method</label>
                                <button type="button" class="payment-btn" id="hourly-payment">
                                    <span id="hourly-selected-payment">Cash</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="form-group">
                                <label>Reward & Offers</label>
                                <!-- State A: No Coupon Selected -->
                                <div id="coupon-trigger-container">
                                    <button type="button" class="coupon-btn" id="hourly-coupon">
                                        <span id="hourly-selected-coupon">Apply Promocode</span>
                                        <i class="fas fa-chevron-down"></i>
                                    </button>
                                </div>
                                <!-- State B: Coupon Applied -->
                                <div id="coupon-applied-container" style="display: none;">
                                    <div class="applied-coupon-card">
                                        <div class="coupon-info-main">
                                            <span class="coupon-code-badge" id="applied-coupon-code">CODE</span>
                                            <span class="coupon-discount-text" id="applied-coupon-desc">Discount applied</span>
                                        </div>
                                        <a href="javascript:void(0)" class="remove-coupon-link" onclick="window.removeCoupon()">Remove</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Book Now Button -->
                        <button type="submit" class="book-now-btn" id="hourly-book-btn">
                            Book Now
                        </button>
                    </form>
                    @if(!empty($editBooking))
                        <script>document.addEventListener('DOMContentLoaded', function () {
                                try {
                                    // hourly form prefill


                                    var hoursEl = document.getElementById('hourly-hours');
                                    if (hoursEl) hoursEl.value = "{{ $editBooking->hours ?? '' }}";
                                    try { document.getElementById('hourly-selected-car').textContent = "{{ addslashes($editBooking->car_type ?? 'Manual Sedan') }}"; } catch (e) { }
                                    try {
                                        var tier = "{{ $editBooking->pricing_tier ?? '' }}";
                                        if (tier) {
                                            document.querySelectorAll('.pricing-card-large').forEach(function (n) { n.classList.remove('active'); });
                                            var el = document.querySelector('.pricing-card-large[data-tier=\"' + tier + '\"]');
                                            if (el) el.classList.add('active');
                                        }
                                    } catch (e) { }
                                    try { var pay = "{{ addslashes($editBooking->payment_method ?? '') }}"; if (pay) document.getElementById('hourly-selected-payment').textContent = pay; } catch (e) { }
                                    try { var coup = "{{ addslashes($editBooking->coupon ?? '') }}"; if (coup) document.getElementById('hourly-selected-coupon').textContent = (coup ? coup : 'No Discount'); } catch (e) { }
                                    @if(!Auth::check())
                                        try { document.getElementById('hourly-name').value = "{{ addslashes($editBooking->customer_name ?? '') }}"; } catch (e) { }
                                        try { document.getElementById('hourly-phone').value = "{{ addslashes($editBooking->customer_phone ?? '') }}"; } catch (e) { }
                                    @endif
                                                                                                                    } catch (e) { }
                            });</script>
                    @endif
                </div>
            </div>

            <!-- Daily Driver Form -->
            <div class="tab-content" id="daily-tab">
                <div class="form-card">
                    <!-- Trip Type Selector (Daily) -->

                    <form method="POST" action="{{ route('customer.book-driver') }}" class="booking-form"
                        id="daily-form">
                        @csrf
                        <input type="hidden" name="dates" id="daily-dates-input">
                        @if(!empty($editBooking))
                            <input type="hidden" name="booking_id" value="{{ $editBooking->id }}">
                        @endif
                        <input type="hidden" name="car_type_transmission" value="manual">
                        <input type="hidden" name="car_type_category" value="sedan">
                        <input type="hidden" name="pricing_tier" value="classic">
                        <!-- City and Daily Hours -->
                        <div class="form-row">

                            <div class="form-group">
                                <label for="daily-hours">Daily Hours</label>
                                <select id="daily-hours" name="daily_hours">
                                    <option value="">Select daily hours</option>
                                    <option value="1" selected>1 hour per day</option>
                                    <option value="2">2 hours per day</option>
                                    <option value="3">3 hours per day</option>
                                    <option value="4">4 hours per day</option>
                                    <option value="5">5 hours per day</option>
                                    <option value="6">6 hours per day</option>
                                    <option value="7">7 hours per day</option>
                                    <option value="8">8 hours per day</option>
                                    <option value="9">9 hours per day</option>
                                    <option value="10">10 hours per day</option>
                                    <option value="11">11 hours per day</option>
                                    <option value="12">12 hours per day</option>
                                </select>
                            </div>
                        </div>

                        <!-- Date Selection -->
                        <div class="form-group">
                            <label>Select Dates</label>
                            <div class="date-grid" id="daily-date-grid">
                                <!-- Dates will be generated by JavaScript -->
                            </div>
                            <button type="button" class="custom-range-btn" id="daily-custom-range">
                                <i class="fas fa-calendar-alt"></i>
                                Custom Range
                            </button>
                        </div>

                        <!-- Car Type -->
                        <div class="form-group">
                            <label>Car Type</label>
                            <button type="button" class="car-type-btn" id="daily-car-type">
                                <span id="daily-selected-car">Manual Sedan</span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                        </div>

                        <!-- Pricing Display -->
                        <div class="pricing-card" id="daily-pricing" style="display: block;">
                            <div class="pricing-options">
                                <div class="pricing-card-large pricing-classic active" data-tier="classic">
                                    <div class="pricing-top-row">
                                        <h2 class="pricing-title">Go Driver Classic</h2>
                                        <div class="pricing-badge">Standard</div>
                                    </div>

                                    <div class="pricing-right">
                                        <div class="price-large">৳<span id="daily-classic-price">600</span></div>
                                        <div class="price-sub" id="daily-classic-sub">For 12 hours</div>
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
                                        <div class="price-large">৳<span id="daily-plus-price">660</span></div>
                                        <div class="price-sub" id="daily-plus-sub">For 12 hours</div>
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

                        <!-- Pickup Location and Time -->
                        <div class="form-row">

                            <div class="form-group">
                                <label for="daily-pickup-time">Pickup Time</label>
                                <select id="daily-pickup-time" name="pickup_time">
                                    <option value="">Select pickup time</option>
                                    <!-- Time slots will be generated by JavaScript -->
                                </select>
                                @if(!empty($editBooking) && !empty($editBooking->pickup_time))
                                    <script>document.addEventListener('DOMContentLoaded', function () { try { var el = document.getElementById('daily-pickup-time'); el.value = "{{ $editBooking->pickup_time }}"; } catch (e) { } });</script>
                                @endif
                            </div>
                        </div>

                        <!-- Destination (One-way only) -->


                        <!-- Customer Details -->
                        <div class="form-row">
                            @if (Auth::check())
                                <input type="hidden" name="customer_name" value="{{ Auth::user()->name }}">
                                <input type="hidden" name="customer_phone" value="{{ Auth::user()->phone }}">
                                <div class="form-group">
                                    <label>Customer Name</label>
                                    <div class="customer-info">{{ Auth::user()->name }}</div>
                                </div>
                                <div class="form-group">
                                    <label>Phone Number</label>
                                    <div class="customer-info">{{ Auth::user()->phone }}</div>
                                </div>
                            @else
                                <div class="form-group">
                                    <label for="daily-name">Full Name <span class="required">*</span></label>
                                    <input type="text" id="daily-name" name="customer_name"
                                        placeholder="Enter your full name" required>
                                </div>
                                <div class="form-group">
                                    <label for="daily-phone">Phone Number <span class="required">*</span></label>
                                    <input type="tel" id="daily-phone" name="customer_phone"
                                        placeholder="Enter your phone number" required>
                                </div>
                            @endif
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Payment Method</label>
                                <button type="button" class="payment-btn" id="daily-payment">
                                    <span id="daily-selected-payment">Cash</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="form-group">
                            <div class="form-group">
                                <label>Reward & Offers</label>
                                <div id="daily-coupon-wrapper">
                                    <!-- State A: No Coupon Selected -->
                                    <div class="coupon-trigger-container">
                                        <button type="button" class="coupon-btn trigger-global-coupon" id="daily-coupon">
                                            <span id="daily-selected-coupon">Apply Promocode</span>
                                            <i class="fas fa-chevron-down"></i>
                                        </button>
                                    </div>
                                    <!-- State B: Coupon Applied -->
                                    <div class="coupon-applied-container" style="display: none;">
                                        <div class="applied-coupon-card">
                                            <div class="coupon-info-main">
                                                <span class="coupon-code-badge applied-coupon-code">CODE</span>
                                                <span class="coupon-discount-text applied-coupon-desc">Discount applied</span>
                                            </div>
                                            <a href="javascript:void(0)" class="remove-coupon-link" onclick="window.removeCoupon()">Remove</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </div>
                        </div>

                        <!-- Book Now Button -->
                        <button type="submit" class="book-now-btn" id="daily-book-btn">
                            Book Now
                        </button>
                    </form>
                </div>
            </div>
            @if(!empty($editBooking))
                <script>document.addEventListener('DOMContentLoaded', function () {
                        try {

                            try { document.getElementById('outstation-selected-car').textContent = "{{ addslashes($editBooking->car_type ?? 'Manual Sedan') }}"; } catch (e) { }
                            try { var tier = "{{ $editBooking->pricing_tier ?? '' }}"; if (tier) { document.querySelectorAll('#outstation-tab .pricing-card-large').forEach(function (n) { n.classList.remove('active'); }); var el = document.querySelector('#outstation-tab .pricing-card-large[data-tier=\"' + tier + '\"]'); if (el) el.classList.add('active'); } } catch (e) { }
                            try { var pay = "{{ addslashes($editBooking->payment_method ?? '') }}"; if (pay) document.getElementById('outstation-selected-payment').textContent = pay; } catch (e) { }
                            try { var coup = "{{ addslashes($editBooking->coupon ?? '') }}"; if (coup) document.getElementById('outstation-selected-coupon').textContent = (coup ? coup : 'No Discount'); } catch (e) { }
                            try { document.getElementById('outstation-pickup').value = "{{ addslashes($editBooking->pickup_location ?? '') }}"; } catch (e) { }
                            try { document.getElementById('outstation-destination').value = "{{ addslashes($editBooking->destination ?? '') }}"; } catch (e) { }
                            @if(!Auth::check())
                                try { document.getElementById('outstation-name').value = "{{ addslashes($editBooking->customer_name ?? '') }}"; document.getElementById('outstation-phone').value = "{{ addslashes($editBooking->customer_phone ?? '') }}"; } catch (e) { }
                            @endif
                                                                                                            } catch (e) { }
                    });</script>
            @endif
            @if(!empty($editBooking))
                <script>document.addEventListener('DOMContentLoaded', function () {
                        try {

                            var dHours = document.getElementById('daily-hours'); if (dHours) dHours.value = "{{ $editBooking->daily_hours ?? '' }}";
                            try { document.getElementById('daily-selected-car').textContent = "{{ addslashes($editBooking->car_type ?? 'Manual Sedan') }}"; } catch (e) { }
                            try { var tier = "{{ $editBooking->pricing_tier ?? '' }}"; if (tier) { document.querySelectorAll('#daily-tab .pricing-card-large').forEach(function (n) { n.classList.remove('active'); }); var el = document.querySelector('#daily-tab .pricing-card-large[data-tier=\"' + tier + '\"]'); if (el) el.classList.add('active'); } } catch (e) { }
                            try { var pay = "{{ addslashes($editBooking->payment_method ?? '') }}"; if (pay) document.getElementById('daily-selected-payment').textContent = pay; } catch (e) { }
                            try { var coup = "{{ addslashes($editBooking->coupon ?? '') }}"; if (coup) document.getElementById('daily-selected-coupon').textContent = (coup ? coup : 'No Discount'); } catch (e) { }
                            @if(!Auth::check())
                                try { document.getElementById('daily-name').value = "{{ addslashes($editBooking->customer_name ?? '') }}"; document.getElementById('daily-phone').value = "{{ addslashes($editBooking->customer_phone ?? '') }}"; } catch (e) { }
                            @endif
                                                                                                            } catch (e) { }
                    });</script>
            @endif

            <!-- Outstation Driver Form -->
            <div class="tab-content" id="outstation-tab">
                <div class="form-card">


                    <form method="POST" action="{{ route('customer.book-driver') }}" class="booking-form"
                        id="outstation-form">
                        @csrf
                        <input type="hidden" name="departure_date" id="outstation-departure-date-input">
                        <input type="hidden" name="arrival_date" id="outstation-arrival-date-input">
                        @if(!empty($editBooking))
                            <input type="hidden" name="booking_id" value="{{ $editBooking->id }}">
                        @endif
                        <input type="hidden" name="car_type_transmission" value="manual">
                        <input type="hidden" name="car_type_category" value="sedan">
                        <input type="hidden" name="pricing_tier" value="classic">
                        <!-- City -->


                        <!-- Departure and Arrival -->
                        <div class="form-row">
                            <div class="form-group">
                                <label>Departure Date & Time</label>
                                <button type="button" class="time-picker-btn" id="outstation-time-picker">
                                    <span id="outstation-selected-time">Select pickup time</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <input type="hidden" id="outstation-pickup-time" name="pickup_time">
                                @if(!empty($editBooking) && !empty($editBooking->pickup_time))
                                    <script>document.addEventListener('DOMContentLoaded', function () { try { document.getElementById('outstation-pickup-time').value = "{{ $editBooking->pickup_time }}"; document.getElementById('outstation-selected-time').textContent = "{{ $editBooking->pickup_time }}"; } catch (e) { } });</script>
                                @endif
                                <!-- The old departure_date value acts as fallback purely for editing compatibility if pickup_date wasn't saved distinctly -->
                                @if(!empty($editBooking) && !empty($editBooking->departure_date))
                                    <script>document.addEventListener('DOMContentLoaded', function () { try { if (!document.getElementById('outstation-selected-time').textContent || document.getElementById('outstation-selected-time').textContent === 'Select pickup time') { document.getElementById('outstation-selected-time').textContent = "{{ $editBooking->departure_date }}"; } } catch (e) { } });</script>
                                @endif
                            </div>
                            <div class="form-group" id="outstation-arrival-group">
                                <label id="outstation-arrival-label">Arrival</label>
                                <!-- Standard Date Picker (for Round Trip) -->
                                <button type="button" class="date-picker-btn" id="outstation-arrival">
                                    <span id="outstation-arrival-date">Select arrival date</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <!-- Duration Picker (for One Way) -->
                                <div class="service-dropdown full-width" id="outstation-duration-dropdown" style="display:none;">
                                    <button type="button" class="date-picker-btn" id="outstation-duration-btn">
                                        <span id="outstation-selected-duration">Select duration</span>
                                        <i class="fas fa-chevron-down"></i>
                                    </button>
                                    <div class="service-dropdown-menu" id="outstation-duration-menu">
                                        <button type="button" class="dropdown-item" data-duration="12h">12 Hours</button>
                                        <button type="button" class="dropdown-item" data-duration="18h">18 Hours</button>
                                        <button type="button" class="dropdown-item" data-duration="2d">2 Days</button>
                                        <button type="button" class="dropdown-item" data-duration="3d">3 Days</button>
                                        <button type="button" class="dropdown-item" data-duration="4d">4 Days</button>
                                        <button type="button" class="dropdown-item" data-duration="5d">5 Days</button>
                                        <button type="button" class="dropdown-item" data-duration="6d">6 Days</button>
                                        <button type="button" class="dropdown-item" data-duration="7d">7 Days</button>
                                    </div>
                                </div>
                                <input type="hidden" name="hours" id="outstation-hours-input">
                                @if(!empty($editBooking) && !empty($editBooking->arrival_date))
                                    <script>document.addEventListener('DOMContentLoaded', function () { try { document.getElementById('outstation-arrival-date').textContent = "{{ $editBooking->arrival_date }}"; } catch (e) { } });</script>
                                @endif
                            </div>
                        </div>

                        <!-- Car Type -->
                        <div class="form-row">
                            <div class="form-group">
                                <label>Car Type</label>
                                <button type="button" class="car-type-btn" id="outstation-car-type">
                                    <span id="outstation-selected-car">Manual Sedan</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                @if(!empty($editBooking) && !empty($editBooking->car_type))
                                    <script>document.addEventListener('DOMContentLoaded', function () { try { document.getElementById('outstation-selected-car').textContent = "{{ addslashes($editBooking->car_type) }}"; } catch (e) { } });</script>
                                @endif
                            </div>
                        </div>

                        <!-- Pricing Display -->
                        <div class="pricing-card" id="outstation-pricing" style="display: none;">
                            <div class="pricing-options">
                                <div class="pricing-card-large pricing-classic active" data-tier="classic">
                                    <div class="pricing-top-row">
                                        <h2 class="pricing-title">Go Driver Classic</h2>
                                        <div class="pricing-badge">Standard</div>
                                    </div>

                                    <div class="pricing-right">
                                        <div>
                                            <div class="price-large">৳<span id="outstation-classic-price">1200</span>
                                            </div>
                                            <div class="price-sub" id="outstation-classic-sub">For 12 hours</div>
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
                                            <div class="price-large">৳<span id="outstation-plus-price">1320</span>
                                            </div>
                                            <div class="price-sub" id="outstation-plus-sub">For 12 hours</div>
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
                            <!-- Special note for same-day return (today -> tomorrow) -->
                            <div id="outstation-note" class="outstation-note" style="display:none;">
                                <!-- JS will inject message here -->
                            </div>
                        </div>

                        <!-- Pickup and Destination -->


                        <!-- Customer Details -->
                        <div class="form-row">
                            @if (Auth::check())
                                <input type="hidden" name="customer_name" value="{{ Auth::user()->name }}">
                                <input type="hidden" name="customer_phone" value="{{ Auth::user()->phone }}">
                                <div class="form-group">
                                    <label>Customer Name</label>
                                    <div class="customer-info">{{ Auth::user()->name }}</div>
                                </div>
                                <div class="form-group">
                                    <label>Phone Number</label>
                                    <div class="customer-info">{{ Auth::user()->phone }}</div>
                                </div>
                            @else
                                <div class="form-group">
                                    <label for="outstation-name">Full Name <span class="required">*</span></label>
                                    <input type="text" id="outstation-name" name="customer_name"
                                        placeholder="Enter your full name" required>
                                </div>
                                <div class="form-group">
                                    <label for="outstation-phone">Phone Number <span class="required">*</span></label>
                                    <input type="tel" id="outstation-phone" name="customer_phone"
                                        placeholder="Enter your phone number" required>
                                </div>
                            @endif
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Payment Method</label>
                                <button type="button" class="payment-btn" id="outstation-payment">
                                    <span id="outstation-selected-payment">Cash</span>
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="form-group">
                            <div class="form-group">
                                <label>Reward & Offers</label>
                                <div id="outstation-coupon-wrapper">
                                    <!-- State A: No Coupon Selected -->
                                    <div class="coupon-trigger-container">
                                        <button type="button" class="coupon-btn trigger-global-coupon" id="outstation-coupon">
                                            <span id="outstation-selected-coupon">Apply Promocode</span>
                                            <i class="fas fa-chevron-down"></i>
                                        </button>
                                    </div>
                                    <!-- State B: Coupon Applied -->
                                    <div class="coupon-applied-container" style="display: none;">
                                        <div class="applied-coupon-card">
                                            <div class="coupon-info-main">
                                                <span class="coupon-code-badge applied-coupon-code">CODE</span>
                                                <span class="coupon-discount-text applied-coupon-desc">Discount applied</span>
                                            </div>
                                            <a href="javascript:void(0)" class="remove-coupon-link" onclick="window.removeCoupon()">Remove</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </div>
                        </div>

                        <!-- Book Now Button -->
                        <button type="submit" class="book-now-btn" id="outstation-book-btn">
                            Book Now
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <!-- Time Picker Modal -->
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
                            <div class="date-list" id="date-list">
                                <!-- Dates will be generated by JavaScript -->
                            </div>
                        </div>
                        <div class="time-column">
                            <div class="column-header">Time</div>
                            <div class="time-list" id="time-list">
                                <!-- Times will be generated by JavaScript -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="display: none;">
                <button class="confirm-btn" id="confirm-time">Set Pickup Time</button>
            </div>
        </div>
    </div>

    <!-- Car Type Modal -->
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
                    <!-- Dynamic categories will be injected here via JS based on selected transmission -->
                </div>
            </div>
            <div class="modal-footer">
                <button class="confirm-btn" id="confirm-car">Confirm Selection</button>
            </div>
        </div>
    </div>

    <!-- Payment Method Modal -->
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
                    {{-- <div class="payment-option" data-method="rocket">
                        <i class="fas fa-rocket"></i>
                        <div>
                            <h4>Rocket</h4>
                            <p>Quick payment with Rocket</p>
                        </div>
                    </div>
                    <div class="payment-option" data-method="card">
                        <i class="fas fa-credit-card"></i>
                        <div>
                            <h4>Card Payment</h4>
                            <p>Secure card transactions</p>
                        </div>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>

    <!-- Coupon Modal (100% Carbon Copy Focus) -->
    <style>
        /* Specific CSS for carbon copy modal */
        .modal-content.carbon-copy-modal {
            border-radius: 20px 20px 0 0; /* Bottom sheet look for mobile */
            background: #ffffff;
            border: none;
            max-width: 450px;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }
        @media (min-width: 600px) {
            .modal-content.carbon-copy-modal {
                border-radius: 16px;
            }
        }
        .carbon-header {
            border-bottom: 0;
            padding: 24px 24px 12px;
        }
        .carbon-header .close-btn-round {
            width: 32px;
            height: 32px;
            background: #f4f4f5;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            color: #52525b;
            font-size: 1.25rem;
            cursor: pointer;
            position: absolute;
            right: 20px;
            top: 20px;
        }
        
        .carbon-input-wrap {
            background: #f4f4f5;
            border-radius: 12px;
            padding: 4px 16px;
            display: flex;
            align-items: center;
        }
        .carbon-input-wrap input {
            background: transparent;
            border: none;
            box-shadow: none;
            padding: 10px 12px;
            font-size: 1rem;
            color: #18181b;
            width: auto;
            flex-grow: 1;
        }
        .carbon-input-wrap input::placeholder {
            color: #a1a1aa;
        }
        .carbon-input-wrap input:focus {
            outline: none;
            box-shadow: none;
        }
        .carbon-apply-manual {
            color: #9ca3af;
            font-weight: 600;
            font-size: 0.9rem;
            background: none;
            border: none;
            padding: 4px 8px;
            cursor: pointer;
        }
        .carbon-apply-green {
            color: #22c55e;
            font-weight: 700;
            font-size: 0.95rem;
            background: none;
            border: none;
            padding: 4px 0;
            cursor: pointer;
            letter-spacing: 0.5px;
        }

        /* 100% Match Ticket CSS - Compacted */
        .coupon-ticket-container {
            display: inline-flex;
            height: 24px;
            filter: drop-shadow(0 1px 1px rgba(0,0,0,0.06));
        }
        .ticket-main {
            background-color: #2dd4bf;
            color: #111827;
            font-weight: 600;
            font-size: 0.7rem;
            padding: 0 12px;
            display: flex;
            align-items: center;
            border-radius: 4px 0 0 4px;
            position: relative;
            mask-image: radial-gradient(circle at right top, transparent 3px, black 3.5px),
                        radial-gradient(circle at right bottom, transparent 3px, black 3.5px);
            mask-size: 100% 51%;
            mask-repeat: no-repeat;
            mask-position: top right, bottom right;
            -webkit-mask-image: radial-gradient(circle at right top, #0000 3px, #000 3.5px),
                                radial-gradient(circle at right bottom, #0000 3px, #000 3.5px);
            -webkit-mask-size: 100% 51%;
            -webkit-mask-repeat: no-repeat;
            -webkit-mask-position: top right, bottom right;
        }
        .ticket-stub {
            background-color: #2dd4bf;
            width: 10px;
            border-radius: 0 4px 4px 0;
            border-left: 1px dashed rgba(255,255,255,0.6);
            mask-image: radial-gradient(circle at left top, transparent 3px, black 3.5px),
                        radial-gradient(circle at left bottom, transparent 3px, black 3.5px);
            mask-size: 100% 51%;
            mask-repeat: no-repeat;
            mask-position: top left, bottom left;
            -webkit-mask-image: radial-gradient(circle at left top, #0000 3px, #000 3.5px),
                                radial-gradient(circle at left bottom, #0000 3px, #000 3.5px);
            -webkit-mask-size: 100% 51%;
            -webkit-mask-repeat: no-repeat;
            -webkit-mask-position: top left, bottom left;
            margin-left: -1px;
        }
        
        .offer-item-cc {
            border-bottom: 1px dotted #e4e4e7;
            padding-bottom: 10px;
            margin-bottom: 10px;
            width: 100%;
            display: block;
        }
        .offer-item-cc:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        /* Applied Coupon Card Styling */
        .applied-coupon-card {
            background: #f0fdfa;
            border: 1.5px dashed #14b8a6;
            border-radius: 12px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 4px;
            position: relative;
            overflow: hidden;
        }
        .applied-coupon-card::before, .applied-coupon-card::after {
            content: '';
            position: absolute;
            width: 12px;
            height: 12px;
            background: white;
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
        }
        .applied-coupon-card::before { left: -7px; border-right: 1.5px dashed #14b8a6; }
        .applied-coupon-card::after { right: -7px; border-left: 1.5px dashed #14b8a6; }

        .coupon-info-main {
            display: flex;
            flex-direction: column;
        }
        .coupon-code-badge {
            font-weight: 800;
            color: #14b8a6;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .coupon-discount-text {
            color: #18181b;
            font-size: 0.7rem;
            font-weight: 600;
        }
        .remove-coupon-link {
            color: #ef4444;
            font-size: 0.7rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: opacity 0.2s;
        }
        .remove-coupon-link:hover {
            opacity: 0.7;
        }
        
        .price-original {
            text-decoration: line-through;
            color: #a1a1aa;
            font-size: 0.85rem;
            margin-right: 5px;
            font-weight: 500;
        }

        .offers-list {
            max-height: 45vh; /* Roughly 400px but responsive to mobile */
            overflow-y: auto;
            overflow-x: hidden;
            padding-right: 6px;
        }
        .offers-list::-webkit-scrollbar {
            width: 4px;
        }
        .offers-list::-webkit-scrollbar-thumb {
            background-color: #d4d4d8;
            border-radius: 4px;
        }
        .offers-list::-webkit-scrollbar-track {
            background: transparent;
        }
    </style>

    <div class="modal" id="coupon-modal">
        <div class="modal-content carbon-copy-modal">
            <div class="carbon-header position-relative" style="padding-top: 24px; text-align: center !important; display: block; width: 100%;">
                <h3 class="m-0 font-weight-bold" style="font-size: 1.15rem; color: #18181b; text-align: center !important; display: block; width: 100%;">Apply Promocode</h3>
                <button class="close-btn-round" data-modal="coupon-modal">&times;</button>
            </div>
            <div style="color: #71717a; font-size: 0.9rem; text-align: center !important; display: block; width: 100%; margin-bottom: 24px;">
                Enter a code below or select from the list
            </div>

            <div class="modal-body px-4 pt-0">
                <!-- Manual Entry -->
                <div class="carbon-input-wrap d-flex align-items-center" style="border: none !important; margin-bottom: 36px !important;">
                    <i class="fas fa-tag" style="color: #18181b; font-size: 1rem; transform: rotate(90deg) scaleY(-1);"></i>
                    <input type="text" id="manual_coupon_input" placeholder="Enter Coupon Code" autocomplete="off" class="flex-grow-1" style="border: none !important; border-bottom: none !important; text-decoration: none !important; outline: none !important; box-shadow: none !important; background: transparent;">
                    <button type="button" id="apply_manual_coupon" class="carbon-apply-manual ml-auto" onclick="window.applyCoupon(document.getElementById('manual_coupon_input').value)">APPLY</button>
                </div>

                <!-- List -->
                <div class="offers-list">
                    @forelse($coupons ?? [] as $coupon)
                        <div class="offer-item-cc">
                            <!-- Code and Apply Button Row -->
                            <div style="display: flex; width: 100%; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                <!-- Exact Ticket Badge -->
                                <div class="coupon-ticket-container">
                                    <div class="ticket-main">{{ $coupon->code }}</div>
                                    <div class="ticket-stub"></div>
                                </div>
                                <button type="button" class="btn apply-coupon-btn carbon-apply-green py-0" 
                                        style="font-size: 0.75rem; margin-left: auto;"
                                        onclick="window.applyCoupon('{{ $coupon->code }}')">APPLY</button>
                            </div>
                            
                            <!-- Details -->
                            <div class="offer-details">
                                <!-- Branding -->
                                <div class="d-flex align-items-center mb-1" style="font-weight: 800; font-size: 0.6rem; letter-spacing: 0.2px; color: #18181b;">
                                    GO<span style="color: #14b8a6;">DRIVER</span><i class="fas fa-steering-wheel ml-1" style="font-size: 0.7rem; color: #14b8a6;"></i>
                                </div>
                                
                                <!-- Headline (Amount) -->
                                <h4 class="font-weight-bold mb-1" style="font-size: 0.8rem; color: #18181b; line-height: 1.1;">
                                    @if($coupon->type == 'flat') Flat ৳{{ number_format($coupon->value, 0) }} @else {{ (int)$coupon->value }}% @endif OFF
                                </h4>
                                
                                <!-- Description from DB -->
                                @if($coupon->description)
                                <p class="mb-1" style="font-size: 0.65rem; color: #18181b; line-height: 1.25; white-space: pre-wrap; font-weight: 600;">{{ $coupon->description }}</p>
                                @endif
                                
                                <!-- Terms & Conditions mapped from DB Rules -->
                                <div class="terms-section mb-1">
                                    <h5 class="mb-0" style="font-size: 0.6rem; font-weight: 700; color: #71717a;">Terms & Conditions</h5>
                                    <ul class="list-unstyled pl-0 mb-0">
                                        <li class="d-flex align-items-center mb-0" style="color: #a1a1aa; font-size: 0.6rem;">
                                            <span style="font-size: 10px; line-height: 1; margin-right: 4px;">&bull;</span> 
                                            Discount value: @if($coupon->type == 'flat') ৳{{ number_format($coupon->value, 0) }} @else {{ (int)$coupon->value }}% @endif.
                                        </li>
                                        @if($coupon->max_discount)
                                        <li class="d-flex align-items-center mb-0" style="color: #a1a1aa; font-size: 0.6rem;">
                                            <span style="font-size: 10px; line-height: 1; margin-right: 4px;">&bull;</span> 
                                            Maximum discount capped at ৳{{ number_format($coupon->max_discount, 0) }}.
                                        </li>
                                        @endif
                                        @if($coupon->usage_limit)
                                        <li class="d-flex align-items-center mb-0" style="color: #a1a1aa; font-size: 0.6rem;">
                                            <span style="font-size: 10px; line-height: 1; margin-right: 4px;">&bull;</span> 
                                            Limited to first {{ $coupon->usage_limit }} bookings.
                                        </li>
                                        @endif
                                        @if($coupon->per_user_limit)
                                        <li class="d-flex align-items-center mb-0" style="color: #a1a1aa; font-size: 0.6rem;">
                                            <span style="font-size: 10px; line-height: 1; margin-right: 4px;">&bull;</span> 
                                            Valid for {{ $coupon->per_user_limit }} usage(s) per customer.
                                        </li>
                                        @endif
                                    </ul>
                                </div>
                                
                                <!-- Validity -->
                                <div style="color: #ef4444; font-size: 0.6rem;">
                                    Offer valid until {{ $coupon->ends_at ? $coupon->ends_at->format('d F Y') : 'Life Time' }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="fas fa-tag fa-3x mb-3" style="color: #e4e4e7;"></i>
                            <p style="color: #a1a1aa;">No offers available currently.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <script>
        window.availableCoupons = {!! json_encode($coupons) !!};
        
        // Handle trigger events for all coupon buttons across tabs
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.coupon-btn, .trigger-global-coupon').forEach(btn => {
                btn.addEventListener('click', function() {
                    const modal = document.getElementById('coupon-modal');
                    if (modal) modal.classList.add('active');
                });
            });
            
            // Move applied container into the active tab's coupon area if needed, 
            // but for now we'll just use the IDs and the first one found.
            // A better way is to move it into a shared global container in the layout.
            const sharedApplied = document.getElementById('coupon-applied-container');
            const sharedTrigger = document.getElementById('coupon-trigger-container');
            
            // Move shared elements to a global spot if they aren't there
            const globalWrapper = document.getElementById('global-coupon-wrapper');
            if (globalWrapper) {
                globalWrapper.appendChild(sharedTrigger);
                globalWrapper.appendChild(sharedApplied);
            }
        });
    </script>

    <!-- Date Picker Modal -->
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
                    <div class="calendar-grid" id="calendar-grid">
                        <!-- Calendar will be generated by JavaScript -->
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="confirm-btn" id="confirm-date">Confirm Date</button>
            </div>
        </div>
    </div>

    <!-- Date Range Picker Modal -->
    <div class="modal" id="date-range-modal">
        <div class="modal-content date-range-modal">
            <div class="modal-header">
                <h3>Select Date Range</h3>
                <button class="close-btn" data-modal="date-range-modal">&times;</button>
            </div>
            <div class="modal-body">
                <!-- Quick Selection Options -->
                <div class="quick-select-section">
                    <div class="quick-select-pills">
                        <button class="quick-select-pill" data-days="1">1 Day</button>
                        <button class="quick-select-pill" data-days="3">3 Days</button>
                        <button class="quick-select-pill" data-days="7">1 Week</button>
                        <button class="quick-select-pill" data-days="14">2 Weeks</button>
                        <button class="quick-select-pill" data-days="30">1 Month</button>
                    </div>
                </div>

                <!-- Selected Range Display -->
                <div class="selected-range-display">
                    <div class="range-dates">
                        <span id="range-start-date">Pick a date</span>
                        <span class="range-separator"> - </span>
                        <span id="range-end-date"></span>
                    </div>
                </div>

                <!-- Dual Calendar Container -->
                <div class="date-range-calendar-container">
                    <div class="dual-calendar">
                        <!-- Left Calendar -->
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
                            <div class="calendar-grid" id="range-calendar-grid-1">
                                <!-- Calendar will be generated by JavaScript -->
                            </div>
                        </div>
                        <!-- Right Calendar -->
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
                            <div class="calendar-grid" id="range-calendar-grid-2">
                                <!-- Calendar will be generated by JavaScript -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="cancel-btn" id="cancel-range">Cancel</button>
                <button class="confirm-btn" id="confirm-range" style="display: none;" disabled>Confirm Range</button>
            </div>
        </div>
    </div>

    <!-- Toast Messages -->
    <div class="toast-container" id="toast-container"></div>

    <script>
        // Provide fare settings to client on customer welcome page so pricing previews work here too
        window.USE_LEGACY_CUSTOMER = false;
        window.FARE_SETTINGS = {!! json_encode(
    $fare ?? [
        'hourly_rates' => array_fill(0, 12, 200),
        'plusMarkup' => 0.1,
        'oneWayDiscount' => 0.3,
    ],
    JSON_UNESCAPED_SLASHES,
) !!};
        // Provide car categories so the dynamic car modal can render on customer page as well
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
        @if(!empty($editBooking))
                window.EDIT_BOOKING_SERVICE = "{{ $editBooking->service_type ?? 'hourly' }}";
                window.EDIT_BOOKING = {!! json_encode([
                'id' => $editBooking->id,
                'service_type' => $editBooking->service_type,
                'trip_type' => $editBooking->trip_type,
                'city' => $editBooking->city,
                'pickup_time' => (string) ($editBooking->pickup_time ?? ''),
                'hours' => (string) ($editBooking->hours ?? ''),
                'daily_hours' => (string) ($editBooking->daily_hours ?? ''),
                'departure_date' => (string) ($editBooking->departure_date ?? ''),
                'arrival_date' => (string) ($editBooking->arrival_date ?? ''),
                'pickup_location' => $editBooking->pickup_location,
                'destination' => $editBooking->destination,
                'customer_name' => $editBooking->customer_name,
                'customer_phone' => $editBooking->customer_phone,
                'payment_method' => $editBooking->payment_method,
                'coupon' => $editBooking->coupon,
                'car_type' => $editBooking->car_type,
                'pricing_tier' => $editBooking->pricing_tier,
                'dates' => $editBooking->dates,
            ], JSON_UNESCAPED_SLASHES) !!};
        @endif
    </script>
    <script src="{{ asset('assets/js/booking.js') }}?v={{ time() }}"></script>
    <script>
        (function () {
            // Unauthenticated Location Selection via Map
            const pickupEl = document.getElementById('global-pickup');
            const destEl = document.getElementById('global-destination');

            // 1. Handle Click -> Redirect to Map Picker
            function openMapPicker(targetType) {
                // Save state so we know where to return and what field to update
                localStorage.setItem('return_url', window.location.href);
                localStorage.setItem('location_target', targetType); // 'pickup' or 'destination'

                // Pre-fill map if we have an address
                const currentVal = targetType === 'pickup' ? pickupEl.value : destEl.value;
                if (currentVal) {
                    localStorage.setItem('selected_location', JSON.stringify({ address: currentVal }));
                }

                // Redirect to Booking Services (Plan your trip)
                window.location.href = '{{ route("customer.booking.services") }}';
            }

            if (pickupEl) {
                pickupEl.addEventListener('click', function (e) {
                    e.preventDefault();
                    openMapPicker('pickup');
                });
                pickupEl.addEventListener('focus', function (e) {
                    // e.preventDefault(); 
                });
            }

            if (destEl) {
                destEl.addEventListener('click', function (e) {
                    e.preventDefault();
                    openMapPicker('destination');
                });
            }

            // 2. Handle Return -> Populate Fields from Selection
            // Check for direct 'pickup_address' and 'destination_address' from booking/services page
            const pickupStored = localStorage.getItem('pickup_address');
            const destStored = localStorage.getItem('destination_address');

            if (pickupStored && pickupEl) {
                pickupEl.value = pickupStored;
            }
            if (destStored && destEl) {
                destEl.value = destStored;
            }

            // Also check for legacy selected_location_picker from map
            const selectionJson = localStorage.getItem('selected_location_picker');
            if (selectionJson) {
                try {
                    const selection = JSON.parse(selectionJson);
                    // Check if this selection is meant for us (optional: add timestamp/ID verification?)
                    // For now, just consume it.

                    if (selection.address) {
                        if (selection.target === 'pickup' && pickupEl) {
                            pickupEl.value = selection.address;
                            // Update booking state storage for persistence
                            localStorage.setItem('pickup_address', selection.address);
                            if (selection.lat && selection.lng) {
                                localStorage.setItem('pickup_lat', selection.lat);
                                localStorage.setItem('pickup_lng', selection.lng);
                            }
                        } else if (selection.target === 'destination' && destEl) {
                            destEl.value = selection.address;
                            // Update booking state storage
                            localStorage.setItem('destination_address', selection.address);
                            if (selection.lat && selection.lng) {
                                localStorage.setItem('destination_lat', selection.lat);
                                localStorage.setItem('destination_lng', selection.lng);
                            }
                        }
                    }

                    // Clear it so we don't re-apply old data on reload
                    localStorage.removeItem('selected_location_picker');
                    localStorage.removeItem('location_target');
                    localStorage.removeItem('return_url'); // clean up

                } catch (e) {
                    console.error('Failed to parse location selection', e);
                }
            }
        })();
    </script>
    <script>
        // Sync with localStorage on load
        window.addEventListener('load', function () {
            if (window.EDIT_BOOKING) return; // Skip if editing an existing booking

            setTimeout(function () {
                try {
                    if (typeof BookingState === 'undefined') return;

                    // 1. Get saved values
                    const savedService = localStorage.getItem('selected_service');
                    const savedTripType = localStorage.getItem('selected_trip_type');
                    const pickup = localStorage.getItem('pickup_address');
                    const destination = localStorage.getItem('destination_address');

                    // 2. Hydrate internal state directly
                    const serviceKey = savedService ? savedService.toLowerCase() : 'hourly';
                    let tripKey = 'round-trip';
                    if (savedTripType && (savedTripType === 'one-way' || savedTripType.toLowerCase().includes('one way'))) tripKey = 'one-way';

                    BookingState.activeTab = serviceKey;

                    ['hourly', 'daily', 'outstation'].forEach(svc => {
                        BookingState.tripType[svc] = tripKey;
                        if (pickup) BookingState.formData[svc].pickupLocation = pickup;
                        if (destination) BookingState.formData[svc].destination = destination;
                    });

                    // 3. Trigger visual updates
                    // 3. Trigger visual updates
                    // Activate Service Tab (Dropdown Option)
                    const tabBtn = document.querySelector(`.dropdown-item[data-tab="${serviceKey}"]`);
                    if (tabBtn) {
                        // Dropdown items logic
                        document.querySelectorAll('.dropdown-item').forEach(btn => btn.classList.remove('active'));
                        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                        tabBtn.classList.add('active');

                        // Update Trigger Label
                        const labelSpan = document.getElementById('service-dropdown-label');
                        const trigger = document.getElementById('service-dropdown-trigger');
                        if (labelSpan) {
                            const clone = tabBtn.cloneNode(true);
                            const check = clone.querySelector('.check-icon');
                            if (check) check.remove();
                            labelSpan.innerHTML = clone.innerHTML;
                        }
                        if (trigger) {
                            trigger.setAttribute('data-selected', serviceKey);
                        }

                        const targetContent = document.getElementById(`${serviceKey}-tab`);
                        if (targetContent) targetContent.classList.add('active');
                    }

                    // Activate Trip Type Tab and Fill Fields
                    ['hourly', 'daily', 'outstation'].forEach(svc => {
                        const container = document.getElementById(svc + '-tab');
                        if (container) {
                            // Trip Tabs
                            container.querySelectorAll('.trip-tab').forEach(t => t.classList.remove('active'));
                            const tripTab = container.querySelector(`.trip-tab[data-trip="${tripKey}"]`);
                            if (tripTab) tripTab.classList.add('active');

                            // Pickup
                            const pInp = document.getElementById(svc + '-pickup');
                            if (pInp && pickup) pInp.value = pickup;

                            // Destination
                            const dInp = document.getElementById(svc + '-destination');
                            if (dInp && destination) dInp.value = destination;

                            // Specific Visibility for Hourly
                            if (svc === 'hourly') {
                                const destGroup = document.getElementById('hourly-destination-group');
                                if (destGroup) {
                                    destGroup.style.display = (tripKey === 'one-way') ? 'block' : 'none';
                                    if (dInp) dInp.required = (tripKey === 'one-way');
                                }
                            }
                        }
                    });

                    // Update global trip dropdown trigger/menu to reflect saved trip type
                    try {
                        const globalTripTrigger = document.getElementById('global-trip-trigger');
                        if (globalTripTrigger) {
                            globalTripTrigger.setAttribute('data-selected', tripKey);
                            const span = globalTripTrigger.querySelector('span');
                            if (span) {
                                if (tripKey === 'one-way') {
                                    span.innerHTML = '<i class=\"fas fa-route\"></i> One Way';
                                } else {
                                    span.innerHTML = '<i class=\"fas fa-undo\"></i> Round Trip';
                                }
                            }
                        }

                        // mark active in menu
                        document.querySelectorAll('#global-trip-menu .dropdown-item').forEach(btn => btn.classList.remove('active'));
                        const activeBtn = document.querySelector(`#global-trip-menu .dropdown-item[data-trip=\"${tripKey}\"]`);
                        if (activeBtn) activeBtn.classList.add('active');
                    } catch (e) {
                        // ignore UI sync errors
                    }

                    // 4. Force Pricing Update
                    // Also sync global inputs so the top-level pickup/destination fields reflect saved values
                    try {
                        const gPickup = document.getElementById('global-pickup');
                        if (gPickup && pickup) gPickup.value = pickup;
                        const gDest = document.getElementById('global-destination');
                        if (gDest && destination) gDest.value = destination;

                        // Show global destination field when outstation selected, one-way trip, or destination exists
                        const globalDestGroup = document.getElementById('global-destination-group');
                        if (globalDestGroup) {
                            if (serviceKey === 'outstation' || (tripKey === 'one-way') || (destination && destination.trim() !== '')) {
                                globalDestGroup.style.display = 'block';
                                if (gDest) gDest.setAttribute('required', 'required');
                            } else {
                                globalDestGroup.style.display = 'none';
                                if (gDest) gDest.removeAttribute('required');
                            }
                        }
                    } catch (e) { /* ignore DOM access errors */ }

                    if (typeof handleTripTypeSideEffects === 'function') {
                        handleTripTypeSideEffects(serviceKey, tripKey);
                    }

                    if (typeof updatePricing === 'function') {
                        updatePricing(serviceKey);
                    }

                    console.log('Successfully synchronized booking page with dashboard selections');
                } catch (e) {
                    console.error('Error syncing with localStorage:', e);
                }
            }, 500);
        });
    </script>
    @include('partials.pwa_scripts')
</body>

</html>