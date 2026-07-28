<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MyDriver Driver - Driving Information</title>
    <link rel="stylesheet" href="{{ asset('assets/css/driver-styles.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ffffff;
            margin: 0;
            padding: 75px 0 0 0;
        }

        .login-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 75px);
            padding: 30px 20px;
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

        .login-card {
            background: transparent;
            border-radius: 12px;
            box-shadow: none;
            width: 500px;
            padding: 30px;
            position: relative;
        }

        .login-header {
            display: flex;
            align-items: center;
            margin-bottom: 18px;
        }

        .login-header .logo {
            font-size: 36px;
            color: #000000;
            margin-right: 15px;
        }

        .login-title {
            margin: 0;
            font-size: 20px;
        }

        .login-subtitle {
            margin: 2px 0 0 0;
            font-size: 14px;
            color: #666;
        }

        .input-group {
            margin-bottom: 14px
        }

        .input-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px
        }

        .phone-input-wrapper {
            display: flex;
            align-items: center;
            background: #ffffff;
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 0 12px;
            height: 44px;
            cursor: text;
        }

        .phone-input-wrapper.location-wrapper {
            position: relative;
        }

        .phone-input-wrapper i {
            margin-right: 10px;
            color: #555;
            min-width: 20px;
            text-align: center
        }

        .phone-input-wrapper input {
            border: none;
            outline: none;
            background: transparent;
            flex: 1;
            font-size: 14px;
            width: 100%;
            height: 100%;
            padding: 0 8px;
            box-sizing: border-box;
            border-radius: 0
        }

        .phone-input-wrapper input:focus {
            outline: none;
            box-shadow: none;
            background: transparent
        }

        /* Select wrapper to match full-field look */
        .phone-input-wrapper.select-wrapper {
            padding: 0 10px;
            height: 44px;
            cursor: pointer;
            /* selects usually have pointer cursor */
        }

        .phone-input-wrapper.select-wrapper select {
            flex: 1;
            padding: 0 6px;
            border-radius: 0;
            border: none;
            background-color: transparent !important;
            width: 100%;
            height: 100%;
            font-size: 14px;
            color: #0f172a !important;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
        }

        .phone-input-wrapper.select-wrapper select:focus {
            outline: none;
            box-shadow: none;
        }

        .driving-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            margin-top: 4px;
            background: #fff;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.08);
            max-height: 220px;
            overflow-y: auto;
            z-index: 50;
            display: none;
        }

        .driving-dropdown.show {
            display: block;
        }

        .driving-dropdown-item {
            padding: 8px 12px;
            font-size: 14px;
            cursor: pointer;
            color: #111827;
        }

        .driving-dropdown-item:hover {
            background: #f3f4f6;
        }

        ::placeholder {
            color: #888;
            opacity: 1;
            background-color: transparent;
        }

        .dob-row {
            display: flex;
            gap: 8px
        }

        .dob-row .dob-year {
            flex: 1
        }

        .btn-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-top: 18px
        }

        .btn {
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 15px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center
        }

        .btn-secondary {
            background: #fff;
            border: 1px solid #e6e9ef;
            color: #000;
            text-decoration: none
        }

        .btn-secondary:hover {
            background: #000;
            color: #fff;
            text-decoration: none
        }

        .btn-primary {
            background: #1a73e8;
            color: #fff;
            border: none
        }

        /* Simple modal popup */
        .app-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 70;
        }

        .app-modal-backdrop.show {
            display: flex;
        }

        .app-modal {
            background: #ffffff;
            border-radius: 12px;
            padding: 18px 20px 14px;
            max-width: 360px;
            width: 90%;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.25);
            text-align: center;
        }

        .app-modal h3 {
            margin: 0 0 8px 0;
            font-size: 16px;
            color: #111827;
        }

        .app-modal h3 .warning-icon {
            margin-right: 6px;
            font-size: 14px;
            color: #dc2626;
        }

        .app-modal p {
            margin: 0 0 16px 0;
            font-size: 14px;
            color: #4b5563;
        }

        .app-modal .btn {
            width: 100%;
        }

        /* Language Switcher */
        .language-switch {
            position: absolute;
            top: 20px;
            left: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
            color: #6b7280;
            /* dark grey for visibility on light bg */
            font-size: 0.875rem;
            font-weight: 500;
            z-index: 100;
        }

        .language-switch span {
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .language-switch span.active {
            color: #f97316;
            font-weight: 700;
        }

        .language-switch .divider {
            height: 12px;
            width: 1px;
            background: #d9d9d9;
            display: block;
            margin: 0 !important;
        }

        @media (max-width: 768px) {
            .header-title {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    <div class="app">
        <!-- Header -->
        <div class="header"
            style="background: #000000; color:#fff; padding:0 20px; display:flex; align-items:center; justify-content:center; position:fixed; top:0; left:0; width:100%; z-index:1000; min-height:75px;">
            <img src="{{ asset('assets/website/header_logo_v2.png') }}" alt="Logo"
                style="height:44px; width:auto; position:absolute; left:20px;">
            <h1 class="header-title" style="margin:0; font-size:20px; font-weight:700; color:#fff;">
                <span data-i18n="header_title">Registration</span>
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

        <div class="login-container">
            <div class="login-card">
                <div class="page-indicator"
                    style="position:absolute;top:12px;right:14px;font-size:13px;color:#6b7280;font-weight:600"
                    data-i18n="text_page_indicator">Page 2 of 3</div>
                <!-- Logo & Header -->
                <div class="login-header">
                    <div class="logo"><i class="fas fa-id-card"></i></div>
                    <div>
                        <h1 class="login-title" data-i18n="title_register">Driving Information</h1>
                    </div>
                </div>

                <div class="login-content">
                    <form method="POST" action="{{ route('driver.register.driving.post') }}" autocomplete="off">
                        @csrf

                        <div class="input-group">
                            <label for="driving_license_number"><span data-i18n="label_license_number">Driving licence
                                    number</span> <span style="color:#000">*</span></label>
                            <div class="phone-input-wrapper">
                                <i class="fas fa-id-card" style="color:#555"></i>
                                <input type="text" id="driving_license_number" name="driving_license_number"
                                    value="{{ old('driving_license_number', $profile->drivers_license ?? '') }}"
                                    placeholder="Your driving licence number" data-i18n="placeholder_license_number">
                            </div>
                            @error('driving_license_number')
                                <div style="color:#dc2626;font-size:13px;margin-top:6px">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="input-group">
                            <label for="dl_expiry"><span data-i18n="label_license_expiry">Driving licence expiry
                                    date</span> <span style="color:#000">*</span></label>
                            <div class="dob-row">
                                <div class="phone-input-wrapper select-wrapper">
                                    <select id="dl_month" name="dl_month" aria-label="Month">
                                        <option value="" data-i18n="option_month">Month</option>
                                    </select>
                                </div>

                                <div class="phone-input-wrapper select-wrapper">
                                    <select id="dl_day" name="dl_day" aria-label="Day">
                                        <option value="" data-i18n="option_day">Day</option>
                                    </select>
                                </div>

                                <div class="phone-input-wrapper select-wrapper">
                                    <select id="dl_year" name="dl_year" aria-label="Year" class="dob-year">
                                        <option value="" data-i18n="option_year">Year</option>
                                    </select>
                                </div>
                            </div>
                            @if ($errors->has('dl_day') || $errors->has('dl_month') || $errors->has('dl_year'))
                                <div style="color:#dc2626;font-size:13px;margin-top:6px">
                                    {{ $errors->first('dl_day') ?? ($errors->first('dl_month') ?? $errors->first('dl_year')) }}
                                </div>
                            @endif
                        </div>

                        <div class="input-group">
                            <label for="driving_state_search"><span data-i18n="label_driving_location">Driving
                                    location</span> <span style="color:#000">*</span></label>
                            <div class="phone-input-wrapper location-wrapper">
                                <i class="fas fa-map-marker-alt" style="color:#555"></i>
                                <div style="flex:1;display:flex;flex-direction:column;">
                                    <input type="text" id="driving_state_search" name="driving_state_search"
                                        value="{{ old('driving_state_search') }}" placeholder="Search location..."
                                        autocomplete="off"
                                        style="border:none;outline:none;background:transparent;font-size:14px;width:100%;"
                                        data-i18n="placeholder_location">
                                    <input type="hidden" id="driving_state_id" name="driving_state_id"
                                        value="{{ old('driving_state_id', $selectedDrivingStateId ?? '') }}">
                                </div>

                                <div id="driving_state_dropdown" class="driving-dropdown">
                                    @foreach ($drivingStates as $state)
                                        <div class="driving-dropdown-item" data-id="{{ $state->id }}">
                                            {{ $state->name }}
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            @error('driving_state_id')
                                <div style="color:#dc2626;font-size:13px;margin-top:6px">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr style="margin:16px 0">
                        <h3><span data-i18n="label_ref1">Reference 1</span> <span style="color:#000">*</span></h3>
                        <div class="input-group">
                            <label for="reference1_name"><span data-i18n="label_name">Name</span> <span
                                    style="color:#000">*</span></label>
                            <div class="phone-input-wrapper">
                                <i class="fas fa-user" style="color:#555"></i>
                                <input type="text" id="reference1_name" name="reference1_name"
                                    value="{{ old('reference1_name', $references->where('reference_number', 1)->first()->name ?? '') }}"
                                    placeholder="Full name" data-i18n="placeholder_name">
                            </div>
                            @error('reference1_name')
                                <div style="color:#dc2626;font-size:13px;margin-top:6px">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="input-group">
                            <label for="reference1_relation"><span data-i18n="label_relationship">Relationship</span>
                                <span style="color:#000">*</span></label>
                            <div class="phone-input-wrapper">
                                <i class="fas fa-user-friends" style="color:#555"></i>
                                <input type="text" id="reference1_relation" name="reference1_relation"
                                    value="{{ old('reference1_relation', $references->where('reference_number', 1)->first()->relation ?? '') }}"
                                    placeholder="Relationship" data-i18n="placeholder_relationship">
                            </div>
                            @error('reference1_relation')
                                <div style="color:#dc2626;font-size:13px;margin-top:6px">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="input-group">
                            <label for="reference1_contact"><span data-i18n="label_contact_number">Contact Number</span>
                                <span style="color:#000">*</span></label>
                            <div class="phone-input-wrapper">
                                <i class="fas fa-phone" style="color:#555"></i>
                                <input type="tel" id="reference1_contact" name="reference1_contact"
                                    value="{{ old('reference1_contact', $references->where('reference_number', 1)->first()->contact_number ?? '') }}"
                                    placeholder="01XXXXXXXXX" oninput="this.value=this.value.replace(/\\D/g,'')"
                                    data-i18n="placeholder_phone">
                            </div>
                            @error('reference1_contact')
                                <div style="color:#dc2626;font-size:13px;margin-top:6px">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr style="margin:16px 0">
                        <h3><span data-i18n="label_ref2">Reference 2</span> <span style="color:#6b7280"
                                data-i18n="text_optional">(Optional)</span></h3>
                        <div class="input-group">
                            <label for="reference2_name" data-i18n="label_name">Name</label>
                            <div class="phone-input-wrapper">
                                <i class="fas fa-user" style="color:#555"></i>
                                <input type="text" id="reference2_name" name="reference2_name"
                                    value="{{ old('reference2_name', $references->where('reference_number', 2)->first()->name ?? '') }}"
                                    placeholder="Full name" data-i18n="placeholder_name">
                            </div>
                        </div>
                        <div class="input-group">
                            <label for="reference2_relation" data-i18n="label_relationship">Relationship</label>
                            <div class="phone-input-wrapper">
                                <i class="fas fa-user-friends" style="color:#555"></i>
                                <input type="text" id="reference2_relation" name="reference2_relation"
                                    value="{{ old('reference2_relation', $references->where('reference_number', 2)->first()->relation ?? '') }}"
                                    placeholder="Relationship" data-i18n="placeholder_relationship">
                            </div>
                        </div>
                        <div class="input-group">
                            <label for="reference2_contact" data-i18n="label_contact_number">Contact Number</label>
                            <div class="phone-input-wrapper">
                                <i class="fas fa-phone" style="color:#555"></i>
                                <input type="tel" id="reference2_contact" name="reference2_contact"
                                    value="{{ old('reference2_contact', $references->where('reference_number', 2)->first()->contact_number ?? '') }}"
                                    placeholder="01XXXXXXXXX" oninput="this.value=this.value.replace(/\\D/g,'')"
                                    data-i18n="placeholder_phone">
                            </div>
                        </div>

                        <div class="btn-row">
                            <a href="{{ route('driver.register') }}" class="btn btn-secondary"
                                data-i18n="btn_back">Back</a>
                            <button type="submit" class="btn btn-primary" data-i18n="btn_continue">Continue</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Location warning popup -->
    <div id="locationWarningModal" class="app-modal-backdrop" aria-hidden="true">
        <div class="app-modal">
            <h3>
                <i class="fas fa-exclamation-triangle warning-icon"></i>
                <span data-i18n="text_coming_soon">Coming soon to your area</span>
            </h3>
            <p data-i18n="text_coming_soon_desc">We didn't start operation in your city yet. We will notify you when we
                start operation in your area!</p>
            <button type="button" id="locationWarningOk" class="btn btn-primary" data-i18n="btn_ok">OK</button>
        </div>
    </div>

    <script>
        (function () {
            const monthEl = document.getElementById('dl_month');
            const dayEl = document.getElementById('dl_day');
            const yearEl = document.getElementById('dl_year');

            const oldMonth =
                '{{ old('dl_month', session('onboard_prefill.dl_month') ?? (isset($profile->drivers_license_expiry) ? \Carbon\Carbon::parse($profile->drivers_license_expiry)->format('n') : '')) }}';
            const oldDay =
                '{{ old('dl_day', session('onboard_prefill.dl_day') ?? (isset($profile->drivers_license_expiry) ? \Carbon\Carbon::parse($profile->drivers_license_expiry)->format('j') : '')) }}';
            const oldYear =
                '{{ old('dl_year', session('onboard_prefill.dl_year') ?? (isset($profile->drivers_license_expiry) ? \Carbon\Carbon::parse($profile->drivers_license_expiry)->format('Y') : '')) }}';

            function pad(n) {
                return n < 10 ? '0' + n : '' + n
            }
            const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September',
                'October', 'November', 'December'
            ];
            for (let i = 0; i < 12; i++) {
                const m = i + 1;
                const opt = document.createElement('option');
                opt.value = m;
                opt.text = monthNames[i];
                if (oldMonth == m || oldMonth == pad(m)) opt.selected = true;
                monthEl.appendChild(opt);
            }

            const currentYear = new Date().getFullYear();
            for (let y = currentYear; y <= currentYear + 50; y++) {
                const opt = document.createElement('option');
                opt.value = y;
                opt.text = y;
                if (oldYear == y) opt.selected = true;
                yearEl.appendChild(opt);
            }

            function daysInMonth(year, month) {
                if (!year) year = new Date().getFullYear();
                return new Date(year, month, 0).getDate();
            }

            function populateDays() {
                const m = parseInt(monthEl.value, 10);
                const y = parseInt(yearEl.value, 10) || new Date().getFullYear();
                const days = (m && y) ? daysInMonth(y, m) : 31;
                const selected = dayEl.value;
                dayEl.innerHTML = '<option value="">Day</option>';
                for (let d = 1; d <= days; d++) {
                    const opt = document.createElement('option');
                    opt.value = d;
                    opt.text = d;
                    if (oldDay == d || (selected == d)) opt.selected = true;
                    dayEl.appendChild(opt);
                }
            }
            monthEl.addEventListener('change', populateDays);
            yearEl.addEventListener('change', populateDays);
            populateDays();
        })();

        // Custom searchable dropdown for Driving location
        (function () {
            const searchInput = document.getElementById('driving_state_search');
            const hiddenId = document.getElementById('driving_state_id');
            const dropdown = document.getElementById('driving_state_dropdown');
            const modal = document.getElementById('locationWarningModal');
            const modalOk = document.getElementById('locationWarningOk');

            if (!searchInput || !hiddenId || !dropdown) return;

            const items = Array.from(dropdown.querySelectorAll('.driving-dropdown-item'));

            function openDropdown() {
                dropdown.classList.add('show');
            }

            function showLocationWarning() {
                if (!modal) return;
                modal.classList.add('show');
            }

            if (modalOk && modal) {
                modalOk.addEventListener('click', function () {
                    modal.classList.remove('show');
                });
            }

            function closeDropdown() {
                dropdown.classList.remove('show');
            }

            function filterItems(term) {
                const t = term.toLowerCase();
                items.forEach(item => {
                    const txt = item.textContent.toLowerCase();
                    item.style.display = txt.includes(t) ? 'block' : 'none';
                });
            }

            function syncFromHidden() {
                if (!hiddenId.value) return;
                const match = items.find(i => i.dataset.id === hiddenId.value);
                if (match) {
                    searchInput.value = match.textContent.trim();
                }
            }

            // Initial sync (pre-select Dhaka, etc.)
            syncFromHidden();

            // Open on focus / click, show all items initially
            searchInput.addEventListener('focus', function () {
                filterItems(this.value || '');
                openDropdown();
            });

            searchInput.addEventListener('click', function () {
                filterItems(this.value || '');
                openDropdown();
            });

            // Filter as user types
            searchInput.addEventListener('input', function () {
                filterItems(this.value || '');
                openDropdown();
            });

            // Item selection
            items.forEach(item => {
                item.addEventListener('click', function () {
                    const id = this.dataset.id || '';
                    const label = this.textContent.trim();
                    hiddenId.value = id;
                    searchInput.value = label;
                    closeDropdown();

                    // Show warning modal if not Dhaka (District/Division)
                    const lower = label.toLowerCase();
                    if (!lower.startsWith('dhaka')) {
                        showLocationWarning();
                    }
                });
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function (e) {
                if (!dropdown.contains(e.target) && e.target !== searchInput) {
                    closeDropdown();
                }
            });
        })();
    </script>
    <script>
        const translations = {
            en: {
                header_title: "Registration",
                text_page_indicator: "Page 2 of 3",
                title_register: "Driving Information",
                subtitle_driving_info: "Driving Information",
                label_license_number: "Driving licence number",
                placeholder_license_number: "Your driving licence number",
                label_license_expiry: "Driving licence expiry date",
                option_month: "Month",
                option_day: "Day",
                option_year: "Year",
                label_driving_location: "Driving location",
                placeholder_location: "Search location...",
                label_ref1: "Reference 1",
                label_ref2: "Reference 2",
                label_name: "Name",
                placeholder_name: "Full name",
                label_relationship: "Relationship",
                placeholder_relationship: "Relationship",
                label_contact_number: "Contact Number",
                placeholder_phone: "01XXXXXXXXX",
                text_optional: "(Optional)",
                btn_back: "Back",
                btn_continue: "Continue",
                text_coming_soon: "Coming soon to your area",
                text_coming_soon_desc: "We didn't start operation in your city yet. We will notify you when we start operation in your area!",
                btn_ok: "OK"
            },
            bn: {
                header_title: "নিবন্ধন",
                text_page_indicator: "পৃষ্ঠা ২ এর ৩",
                title_register: "ড্রাইভিং তথ্য",
                subtitle_driving_info: "ড্রাইভিং তথ্য",
                label_license_number: "ড্রাইভিং লাইসেন্স নম্বর",
                placeholder_license_number: "আপনার ড্রাইভিং লাইসেন্স নম্বর",
                label_license_expiry: "ড্রাইভিং লাইসেন্সের মেয়াদ শেষ হওয়ার তারিখ",
                option_month: "মাস",
                option_day: "দিন",
                option_year: "বছর",
                label_driving_location: "ড্রাইভিং লোকেশন",
                placeholder_location: "লোকেশন খুঁজুন...",
                label_ref1: "রেফারেন্স ১",
                label_ref2: "রেফারেন্স ২",
                label_name: "নাম",
                placeholder_name: "পুরো নাম",
                label_relationship: "সম্পর্ক",
                placeholder_relationship: "সম্পর্ক",
                label_contact_number: "যোগাযোগের নম্বর",
                placeholder_phone: "০১XXXXXXXXX",
                text_optional: "(ঐচ্ছিক)",
                btn_back: "ফিরে যান",
                btn_continue: "চালিয়ে যান",
                text_coming_soon: "শীঘ্রই আপনার এলাকায় আসছে",
                text_coming_soon_desc: "আমরা এখনও আপনার শহরে কার্যক্রম শুরু করিনি। আমরা যখন আপনার এলাকায় কার্যক্রম শুরু করব তখন আপনাকে অবহিত করব!",
                btn_ok: "ঠিক আছে"
            }
        };

        function translatePage(lang) {
            document.querySelectorAll('[data-i18n]').forEach(el => {
                const key = el.getAttribute('data-i18n');
                if (translations[lang] && translations[lang][key]) {
                    if ((el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') && el.getAttribute('placeholder')) {
                        el.placeholder = translations[lang][key];
                    } else if (el.tagName === 'OPTION') {
                        el.text = translations[lang][key];
                    } else {
                        // Check if it has child nodes like spans (e.g., optional text)
                        // If it has only text, replace textContent. 
                        // If it has children and we want to preserve structure, we might need to target specific child.
                        // For labels with nested spans, we put data-i18n on the span itself in previous step.
                        // So straightforward textContent update on data-i18n element is safe.
                        el.textContent = translations[lang][key];
                    }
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

        // Close dropdown when clicking outside
        document.addEventListener('click', function () {
            if (languageMenu) {
                languageMenu.classList.remove('show');
            }
        });

        // Language menu items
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
    </script>
    <script>
        // Make the entire input wrapper clickable
        document.addEventListener('DOMContentLoaded', function () {
            const wrappers = document.querySelectorAll('.phone-input-wrapper');
            wrappers.forEach(function (wrapper) {
                wrapper.addEventListener('click', function (e) {
                    // prevent infinite recursion if the click was on the input itself
                    if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA' || e.target.tagName === 'SELECT') return;

                    const input = wrapper.querySelector('input, textarea, select');
                    if (input) {
                        input.focus();
                        // For selects, focus might not open dropdown in all browsers, 
                        // but usually better than nothing. Some browsers block programmatically opening selects.
                        if (input.tagName === 'SELECT') {
                            input.click();
                        }
                    }
                });
            });
        });
    </script>